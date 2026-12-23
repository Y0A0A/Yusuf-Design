<?php
declare(strict_types=1);

final class Store
{
    public PDO $db;

    public function __construct()
    {
        $host = getenv('YD_HOST') ?: '127.0.0.1';
        $port = (int)(getenv('YD_PORT') ?: 3306);
        $user = getenv('YD_USER') ?: 'root';
        $name = getenv('YD_DB') ?: 'yusuf_design';
        if (!preg_match('/^[a-zA-Z0-9_]+$/D', $name)) {
            throw new RuntimeException('Invalid database name');
        }
        $this->db = new PDO("mysql:host=$host;port=$port;charset=utf8mb4",
            $user, (string)getenv('YD_PASS'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        try {
            $this->db->exec("USE `$name`");
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) !== 1049) {
                throw $e;
            }
            $this->db->exec("CREATE DATABASE `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->db->exec("USE `$name`");
        }
        $this->db->exec("SET time_zone = '+00:00'");
    }

    public function query(string $sql, array $args = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($args);
        return $statement;
    }

    public function one(string $sql, array $args = []): ?array
    {
        return $this->query($sql, $args)->fetch() ?: null;
    }

    public function ready(): bool
    {
        return (bool)$this->query("SHOW TABLES LIKE 'admins'")->fetchColumn()
            && (bool)$this->one("SELECT id FROM admins WHERE id=1");
    }

    public function install(string $email, string $password): void
    {
        if ($this->ready() || !in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) {
            throw new DomainException('Setup is available locally only, once.');
        }
        if (strlen($password) < 10 || strlen($password) > 72 || str_contains($password, "\0")) {
            throw new DomainException('Choose a password between 10 and 72 bytes.');
        }
        $schema = file_get_contents(__DIR__.'/schema.sql');
        foreach (explode(';', $schema) as $sql) {
            if (trim($sql) !== '') {
                $this->db->exec($sql);
            }
        }
        $this->db->beginTransaction();
        $this->query('INSERT INTO admins VALUES (1,?,?)', [$email, password_hash($password, PASSWORD_DEFAULT)]);
        $rows = [
            ['Aster Press','Identity','aster','A modular flower for an independent print house. Its petals also work as registration marks on paper.'],
            ['Dune Coffee','Packaging','dune','A sun rising over layered hills gives each bag a recognisable shelf silhouette.'],
            ['Forma Studio','Digital','forma','A bold launch identity for a movement studio, built from elastic loops and compact lettering.'],
            ['Tide Radio','Digital','tide','An online radio identity that turns the rhythm of a broadcast into a striped blue signal.'],
            ['Olive & Co.','Packaging','olive','A simple pair of leaves ties together a family of pantry labels for a local olive grove.'],
            ['Orbit Works','Identity','orbit','An orbital symbol and a narrow wordmark for a small design and engineering practice.']
        ];
        foreach ($rows as $row) {
            $this->query('INSERT INTO designs(title,category,cover,summary) VALUES(?,?,?,?)', $row);
        }
        $this->db->commit();
    }
}
