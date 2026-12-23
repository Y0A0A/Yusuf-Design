<?php
declare(strict_types=1);

final class StudioView
{
    public function __construct(private AccessManager $access, private PortfolioManager $portfolio,
        private ProjectManager $projects) {}

    public function render(string $page, int $id, string $ref, string $error): void
    {
        $admin = $this->access->admin();
        $mine = $_SESSION['ref'] ?? '';
        $heading = [
            'work'=>'Selected work', 'detail'=>'Design study', 'quote'=>'Request a quote',
            'login'=>'Designer sign in', 'track'=>'Track a project', 'setup'=>'Set up the studio',
            'desk'=>'Designer desk', 'edit'=>'Portfolio editor', 'project'=>'Project room'
        ];
        if (!isset($heading[$page])) {
            throw new DomainException('Page unavailable.');
        }
        $title = $heading[$page];
        require __DIR__.'/layout.php';
    }

    public function form(string $action, bool $upload = false): void
    {
        echo '<form method="post"'.($upload ? ' enctype="multipart/form-data"' : '').'>';
        echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';
        echo '<input type="hidden" name="action" value="'.h($action).'">';
    }

    public function options(array $items, string $selected): void
    {
        foreach ($items as $item) {
            echo '<option value="'.h($item).'"'.($selected === $item ? ' selected' : '').'>'.h(ucfirst($item)).'</option>';
        }
    }

    public function artwork(string $cover): void
    {
        require __DIR__.'/covers.php';
    }
}
