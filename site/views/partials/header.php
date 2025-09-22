<?php

use Services\AuthenticationService;

$user = AuthenticationService::getAuthenticatedUser();
$view = $_REQUEST['view'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="de" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Haushaltsbuch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap Dark Theme -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/bundle.js"></script>

    <link href="../assets/css/main.css" rel="stylesheet">
</head>
<body style="background-color: #0d1117; color: #c9d1d9;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom shadow-sm mb-4 fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?view=dashboard">
            <img src="../assets/img/logo.png" alt="Logo" width="48" class="me-2 pb-1"> FinanceTracker
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                <li class="nav-item"><a class="nav-link <?= $view === 'dashboard' ? 'active' : '' ?>" href="index.php?view=dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $view === 'bookings' ? 'active' : '' ?>" href="index.php?view=bookings">Buchungen</a></li>
                <li class="nav-item"><a class="nav-link <?= $view === 'statistics' ? 'active' : '' ?>" href="index.php?view=statistics">Auswertungen</a></li>

                <?php if ($user && $user->isAdmin()): ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-3" href="index.php?view=admin">
                            <i class="bi bi-gear me-1"></i> Admin-Bereich
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <button class="btn btn-primary ms-5" data-bs-toggle="modal" data-bs-target="#newBookingModal">
                        <i class="bi bi-plus-circle me-1"></i> Neue Buchung
                    </button>
                </li>
            </ul>

            <ul class="navbar-nav">
                <?php if ($user): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                           href="#" id="profileDropdown" role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <img src="<?= Controller::IMAGE_PATH . ($user->getImage() ?? 'default.png') ?>"
                                 alt="Profilbild"
                                 class="rounded-circle" width="48" height="48" style="object-fit: cover;">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end text-center" aria-labelledby="profileDropdown">
                            <li class="dropdown-header"><?= Util::escape($user->getUserName()) ?></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?view=profile">Profil</a></li>
                            <li>
                                <form method="post" action="<?= Util::action(Controller::ACTION_LOGOUT) ?>">
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?view=login">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<?php require_once('views/partials/modal_new_booking.php'); ?>
