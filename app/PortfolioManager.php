<?php
declare(strict_types=1);

final class PortfolioManager
{
    public function __construct(private Store $store, private AccessManager $access) {}

    public function browse(string $category = '', bool $all = false): array
    {
        if ($all) {
            $this->access->authorize();
            return $this->store->query('SELECT * FROM designs ORDER BY id DESC')->fetchAll();
        }
        if ($category !== '') {
            return $this->store->query('SELECT * FROM designs WHERE published=1 AND category=? ORDER BY id', [$category])->fetchAll();
        }
        return $this->store->query('SELECT * FROM designs WHERE published=1 ORDER BY id')->fetchAll();
    }

    public function find(int $id, bool $edit = false): array
    {
        if ($edit) {
            $this->access->authorize();
        }
        $sql = 'SELECT * FROM designs WHERE id=?'.($edit ? '' : ' AND published=1');
        return $this->store->one($sql, [$id]) ?? throw new DomainException('This design is unavailable.');
    }

    public function save(array $input): void
    {
        $this->access->authorize();
        $id = (int)($input['id'] ?? 0);
        $title = AccessManager::field($input, 'title', 70);
        $category = AccessManager::field($input, 'category', 20);
        $cover = AccessManager::field($input, 'cover', 20);
        $summary = AccessManager::field($input, 'summary', 500);
        Design::validate($category, $cover);
        $args = [$title, $category, $cover, $summary, isset($input['published']) ? 1 : 0];
        if ($id) {
            $this->find($id, true);
            $args[] = $id;
            $this->store->query('UPDATE designs SET title=?,category=?,cover=?,summary=?,published=? WHERE id=?', $args);
        } else {
            $this->store->query('INSERT INTO designs(title,category,cover,summary,published) VALUES(?,?,?,?,?)', $args);
        }
    }
}
