<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax', 'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/').'/']);
session_start();
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; object-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
foreach (['Models','Store','AccessManager','DemoGateway','PortfolioManager','ProjectManager','StudioView'] as $unit) {
    require __DIR__.'/../app/'.$unit.'.php';
}

function h(mixed $text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $target): never
{
    header('Location: '.$target, true, 303);
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
$page = is_string($_GET['p'] ?? null) ? $_GET['p'] : 'work';
$ref = is_string($_GET['ref'] ?? null) ? strtoupper($_GET['ref']) : '';
$id = (int)($_GET['id'] ?? 0);
$error = '';
try {
    $store = new Store();
    $access = new AccessManager($store);
    $portfolio = new PortfolioManager($store, $access);
    $projects = new ProjectManager($store, $access, $portfolio, new DemoGateway());
    $view = new StudioView($access, $portfolio, $projects);
    if (!$store->ready()) {
        $page = 'setup';
    } elseif ($page === 'setup') {
        redirect('?p=work');
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
            http_response_code(403);
            exit('Your form expired. Reload the page and try again.');
        }
        try {
            $action = AccessManager::field($_POST, 'action', 20);
            if ($action === 'logout') {
                $_SESSION = [];
                session_destroy();
                redirect('?p=work');
            }
            switch ($page) {
                case 'setup':
                    $store->install(AccessManager::email($_POST), $_POST['password'] ?? '');
                    redirect('?p=login&ready=1');
                case 'login':
                case 'track':
                    redirect($access->login($_POST, $page === 'login'));
                case 'quote':
                    redirect('?p=project&ref='.$projects->request($_POST));
                case 'edit':
                    $portfolio->save($_POST);
                    redirect('?p=desk#portfolio');
                case 'project':
                    $projects->change($ref, $action, $_POST, $_FILES['archive'] ?? []);
                    redirect('?p=project&ref='.rawurlencode($ref));
                default:
                    throw new DomainException('Unknown action.');
            }
        } catch (DomainException $e) {
            $error = $e->getMessage();
        }
    }
    if ($page === 'download') {
        $file = $projects->download($ref);
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="'.$file['filename'].'"');
        echo $file['content'];
        exit;
    }
    ob_start();
    $view->render($page, $id, $ref, $error);
    ob_end_flush();
} catch (Throwable $e) {
    if (ob_get_level()) {
        ob_clean();
    }
    $expected = $e instanceof DomainException;
    http_response_code($expected ? 403 : 500);
    if (!$expected) {
        error_log(get_class($e).' in '.basename($e->getFile()).' line '.$e->getLine());
    }
    echo '<title>Yusuf Design</title><link rel="stylesheet" href="assets/style.css"><main class="wrap"><h1>Yusuf Design</h1><p>';
    echo $expected ? h($e->getMessage()) : 'Check the database connection and PHP extensions in README.md.';
    echo '</p><a class="btn" href="?p=work">Back to the studio</a></main>';
}
