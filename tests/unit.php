<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__.'/../app/Models.php';
require __DIR__.'/../app/AccessManager.php';
require __DIR__.'/../app/DemoGateway.php';
function check(bool $test, string $name): void
{
    if (!$test) {
        throw new RuntimeException($name);
    }
    echo "PASS $name\n";
}
function rejects(callable $function): bool
{
    try {
        $function();
        return false;
    } catch (DomainException) {
        return true;
    }
}
check(Project::cents('12.5') === 1250, 'Decimal to cents');
check(Project::cents('0.01') === 1, 'One cent');
check(rejects(fn() => Project::cents('0')), 'Zero amount');
check(rejects(fn() => Project::cents('0.001')), 'Excess precision');
check(rejects(fn() => Project::cents('-1')), 'Negative amount');
check(rejects(fn() => new BrandKit('#EEEEEE', '#eeeeee', 'Serif')), 'Identical colours');
check(rejects(fn() => new BrandKit('green', '#ffffff', 'Serif')), 'Invalid HEX');
check(rejects(fn() => Design::validate('Digital','none')), 'Unknown cover');
check(rejects(fn() => AccessManager::email(['email'=>'test'])), 'Invalid email');
check(AccessManager::email(['email'=>' TEST@Example.org ']) === 'test@example.org', 'Email normalisation');
check(rejects(fn() => (new Project(['stage'=>'Active']))->requireStage('Quoted')), 'Repeated deposit');
check(rejects(fn() => (new DemoGateway())->simulate(100,'decline')), 'Declined simulation');
check(str_starts_with((new DemoGateway())->simulate(100,'accept'), 'SIM-'), 'Demo receipt');
