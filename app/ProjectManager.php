<?php
declare(strict_types=1);

final class ProjectManager
{
    public const SERVICES = ['Brand identity','Packaging design','Digital campaign'];

    public function __construct(private Store $store, private AccessManager $access,
        private PortfolioManager $portfolio, private DemoGateway $gateway) {}

    public function request(array $input): string
    {
        if ($this->access->admin()) {
            throw new DomainException('Open a separate client window to make a request.');
        }
        $name = AccessManager::field($input, 'name', 80);
        $email = AccessManager::email($input);
        $service = AccessManager::field($input, 'service', 40);
        $brief = AccessManager::field($input, 'brief', 1500);
        if (!in_array($service, self::SERVICES, true) || mb_strlen($brief) < 10) {
            throw new DomainException('Choose a service and enter at least 10 characters in the brief.');
        }
        $design = (int)($input['design'] ?? 0);
        if ($design) {
            $this->portfolio->find($design);
        }
        $ref = 'YD-'.strtoupper(bin2hex(random_bytes(4)));
        $key = bin2hex(random_bytes(12));
        $sql = 'INSERT INTO projects(ref,key_hash,name,email,service,design_id,brief) VALUES(?,?,?,?,?,?,?)';
        $this->store->query($sql, [$ref, password_hash($key, PASSWORD_DEFAULT),
            $name, $email, $service, $design ?: null, $brief]);
        $this->access->start($ref);
        $_SESSION['new_key'] = $key;
        return $ref;
    }

    public function inbox(): array
    {
        $this->access->authorize();
        return $this->store->query('SELECT ref,name,service,stage FROM projects ORDER BY id DESC')->fetchAll();
    }

    public function details(string $ref): array
    {
        $this->access->authorize($ref);
        $sql = 'SELECT p.id,p.ref,p.name,p.email,p.service,p.brief,p.stage,p.deposit_cents,
                d.title,k.ink,k.paper,k.typeface,t.receipt FROM projects p
                LEFT JOIN designs d ON d.id=p.design_id LEFT JOIN kits k ON k.project_id=p.id
                LEFT JOIN deposits t ON t.project_id=p.id WHERE p.ref=?';
        $row = $this->store->one($sql, [$ref]) ?? throw new DomainException('Project unavailable.');
        $row['history'] = $this->store->query('SELECT author,note,created_at FROM entries
            WHERE project_id=? ORDER BY id DESC', [$row['id']])->fetchAll();
        return $row;
    }

    public function change(string $ref, string $action, array $input, array $file = []): void
    {
        $this->access->authorize($ref);
        $designer = $this->access->admin();
        $actions = $designer ? ['quote','kit','review','deliver'] : ['pay','revise','approve'];
        if (!in_array($action, $actions, true)) {
            throw new DomainException('This action is reserved for the other participant.');
        }
        $this->store->db->beginTransaction();
        try {
            $row = $this->store->one('SELECT * FROM projects WHERE ref=? FOR UPDATE', [$ref]);
            $project = new Project($row ?? throw new DomainException('Project unavailable.'));
            $id = $row['id'];
            $stage = $row['stage'];
            switch ($action) {
                case 'quote':
                    $project->requireStage('Requested');
                    $cents = Project::cents(AccessManager::field($input, 'amount', 8));
                    $note = AccessManager::field($input, 'note', 1200);
                    $this->store->query('UPDATE projects SET deposit_cents=? WHERE id=?', [$cents, $id]);
                    $stage = 'Quoted';
                    break;
                case 'pay':
                    $project->requireStage('Quoted');
                    $receipt = $this->gateway->simulate($row['deposit_cents'], $input['outcome'] ?? '');
                    $this->store->query('INSERT INTO deposits VALUES(?,?,?)', [$id, $receipt, $row['deposit_cents']]);
                    $note = 'Deposit approved in demo mode. Receipt '.$receipt;
                    $stage = 'Active';
                    break;
                case 'kit':
                    $project->requireStage('Active');
                    $kit = new BrandKit(AccessManager::field($input, 'ink', 7),
                        AccessManager::field($input, 'paper', 7), AccessManager::field($input, 'typeface', 80));
                    $this->store->query('INSERT INTO kits VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE
                        ink=?,paper=?,typeface=?', [$id, $kit->ink, $kit->paper, $kit->typeface,
                        $kit->ink, $kit->paper, $kit->typeface]);
                    $note = "Brand kit updated. $kit->ink / $kit->paper / $kit->typeface";
                    break;
                case 'review':
                    $project->requireStage('Active');
                    if (!$this->store->one('SELECT project_id FROM kits WHERE project_id=?', [$id])) {
                        throw new DomainException('Save a brand kit before requesting a review.');
                    }
                    $note = AccessManager::field($input, 'note', 1500);
                    $stage = 'Review';
                    break;
                case 'revise':
                    $project->requireStage('Review');
                    $note = AccessManager::field($input, 'note', 1500);
                    $stage = 'Active';
                    break;
                case 'approve':
                    $project->requireStage('Review');
                    $note = 'Brand kit approved for delivery.';
                    $stage = 'Approved';
                    break;
                case 'deliver':
                    $project->requireStage('Approved');
                    $bytes = Delivery::readZip($file);
                    $this->store->query('INSERT INTO deliveries VALUES(?,?,?)', [$id, $ref.'.zip', $bytes]);
                    $note = 'Final archive available for download.';
                    $stage = 'Delivered';
                    break;
            }
            $this->store->query('UPDATE projects SET stage=? WHERE id=?', [$stage, $id]);
            $this->store->query('INSERT INTO entries(project_id,author,note) VALUES(?,?,?)',
                [$id, $designer ? 'Designer' : 'Client', $note]);
            $this->store->db->commit();
        } catch (Throwable $error) {
            $this->store->db->rollBack();
            throw $error;
        }
    }

    public function download(string $ref): array
    {
        $this->access->authorize($ref);
        $sql = "SELECT d.filename,d.content FROM deliveries d JOIN projects p ON p.id=d.project_id
            WHERE p.ref=? AND p.stage='Delivered'";
        return $this->store->one($sql, [$ref]) ?? throw new DomainException('No archive is available yet.');
    }
}
