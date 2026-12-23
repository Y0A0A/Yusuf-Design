<?php
declare(strict_types=1);

final class Design
{
    public const CATEGORIES = ['Identity','Packaging','Digital'];
    public const COVERS = ['aster','dune','forma','tide','olive','orbit'];

    public static function validate(string $category, string $cover): void
    {
        if (!in_array($category, self::CATEGORIES, true) || !in_array($cover, self::COVERS, true)) {
            throw new DomainException('Select a category and a cover from the list.');
        }
    }
}

final class Project
{
    public function __construct(public array $row) {}

    public function requireStage(string ...$allowed): void
    {
        if (!in_array($this->row['stage'], $allowed, true)) {
            throw new DomainException('This action is unavailable at the current stage.');
        }
    }

    public static function cents(string $amount): int
    {
        if (!preg_match('/^\d{1,5}(\.\d{1,2})?$/D', $amount) || (float)$amount <= 0) {
            throw new DomainException('Use a deposit from 0.01 to 99999.99 USD.');
        }
        $parts = explode('.', $amount);
        return (int)$parts[0] * 100 + (int)str_pad($parts[1] ?? '', 2, '0');
    }
}

final class BrandKit
{
    public function __construct(public string $ink, public string $paper, public string $typeface)
    {
        foreach ([$ink, $paper] as $hex) {
            if (!preg_match('/^#[a-fA-F0-9]{6}$/D', $hex)) {
                throw new DomainException('Use two six-digit HEX colours.');
            }
        }
        if (strcasecmp($ink, $paper) === 0) {
            throw new DomainException('Choose different colours for ink and paper.');
        }
    }
}

final class Delivery
{
    public const LIMIT = 1048576;

    public static function readZip(array $file): string
    {
        if (($file['error'] ?? 1) !== UPLOAD_ERR_OK || $file['size'] > self::LIMIT
            || !is_uploaded_file($file['tmp_name']) || !str_ends_with(strtolower($file['name']), '.zip')) {
            throw new DomainException('Choose a ZIP file up to 1 MiB.');
        }
        $zip = new ZipArchive();
        if ($zip->open($file['tmp_name'], ZipArchive::CHECKCONS) !== true || !$zip->numFiles) {
            throw new DomainException('Please provide a readable, nonempty ZIP.');
        }
        $zip->close();
        return file_get_contents($file['tmp_name']);
    }
}
