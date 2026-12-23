<?php
declare(strict_types=1);

final class DemoGateway
{
    public function simulate(int $cents, string $outcome): string
    {
        if ($outcome !== 'accept' || $cents < 1) {
            throw new DomainException('Demo declined. No payment was recorded.');
        }
        return 'SIM-'.strtoupper(bin2hex(random_bytes(6)));
    }
}
