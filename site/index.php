<?php
require_once('inc/bootstrap.php');
require_once __DIR__ . '/lib/Util.php';
use Services\AuthenticationService;
use Repository\Impl\LogManager_mysqlpdo as LogManager;

$view = $_REQUEST['view'] ?? 'dashboard';
$action = $_REQUEST[Controller::ACTION] ?? null;
$user = AuthenticationService::getAuthenticatedUser();

$publicViews = ['login', 'register'];

// POST-Verarbeitung
if ($action) {
    try {
        Controller::getInstance()->invokePostAction();
    } catch (Exception $e) {
        $_SESSION['errors'] = [$e->getMessage()];
        Util::redirect('index.php?view=' . $view);
    }
    exit;
} else {
    LogManager::log();
}

// Zugriffsschutz
if (!$user && !in_array($view, $publicViews)) {
    Util::redirect('index.php?view=login');
}

if (!in_array($view, $publicViews)) {
    require_once('views/partials/header.php');
} else {
    require_once('views/partials/header_public.php');
}
?>

    <main class="container-fluid py-5">
        <div class="container">

            <?php
            $viewFile = 'views/' . basename($view) . '.php';
            if (file_exists($viewFile)) {
                Util::showErrors();
                include $viewFile;
            } else {
                echo "<div class='alert alert-danger'>View '$view' nicht gefunden.</div>";
            }
            ?>
        </div>
    </main>

<?php
if (!in_array($view, $publicViews)) {
    require_once('views/partials/footer.php');
} else {
    require_once('views/partials/footer_public.php');
}
?>