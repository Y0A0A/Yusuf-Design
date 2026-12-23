<?php
declare(strict_types=1);

final class AccessManager
{
    public function __construct(private Store $store) {}

    public static function field(array $data, string $key, int $length): string
    {
        $value = is_string($data[$key] ?? null) ? trim($data[$key]) : '';
        if ($value === '' || mb_strlen($value, 'UTF-8') > $length) {
            throw new DomainException("Check $key. Enter 1 to $length characters.");
        }
        return $value;
    }

    public static function email(array $data): string
    {
        $value = strtolower(self::field($data, 'email', 180));
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Enter a valid email address.');
        }
        return $value;
    }

    public function admin(): bool
    {
        return ($_SESSION['admin'] ?? false) === true;
    }

    public function authorize(string $ref = ''): void
    {
        if (!$this->admin() && ($ref === '' || $ref !== ($_SESSION['ref'] ?? null))) {
            throw new DomainException('Sign in to use this workspace.');
        }
    }

    public function start(string $ref = ''): void
    {
        session_regenerate_id(true);
        $_SESSION = ['admin' => $ref === '', 'ref' => $ref, 'csrf' => bin2hex(random_bytes(24))];
    }

    public function login(array $input, bool $designer): string
    {
        if ($designer) {
            $email = self::email($input);
            $record = $this->store->one('SELECT password_hash FROM admins WHERE email=?', [$email]);
            $password = $input['password'] ?? '';
            if ($record && is_string($password) && password_verify($password, $record['password_hash'])) {
                $this->start();
                return '?p=desk';
            }
        } else {
            $ref = strtoupper(self::field($input, 'ref', 11));
            $record = $this->store->one('SELECT key_hash FROM projects WHERE ref=?', [$ref]);
            $key = self::field($input, 'key', 40);
            if ($record && password_verify($key, $record['key_hash'])) {
                $this->start($ref);
                return '?p=project&ref='.$ref;
            }
        }
        throw new DomainException('Details did not match. Check both fields.');
    }
}
