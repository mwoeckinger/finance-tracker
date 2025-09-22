<?php
// views/admin.php

use Services\AuthenticationService;

$user = AuthenticationService::getAuthenticatedUser();
if (!$user || !$user->isAdmin()) {
    Util::redirect('index.php?view=dashboard');
}

$section = $_GET['section'] ?? 'categories';
?>

<h2>Admin-Bereich</h2>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="list-group">
            <a href="index.php?view=admin&section=categories" class="list-group-item list-group-item-action <?= $section === 'categories' ? 'active' : '' ?>">
                Kategorien verwalten
            </a>
            <a href="index.php?view=admin&section=users" class="list-group-item list-group-item-action <?= $section === 'users' ? 'active' : '' ?>">
                Benutzerverwaltung
            </a>
            <a href="index.php?view=admin&section=global_stats" class="list-group-item list-group-item-action <?= $section === 'global_stats' ? 'active' : '' ?>">
                Globale Auswertungen
            </a>
            <a href="index.php?view=admin&section=logs" class="list-group-item list-group-item-action <?= $section === 'logs' ? 'active' : '' ?>">
                Logs
            </a>
        </div>
    </div>

    <div class="col-md-9">
        <?php
        switch ($section) {
            case 'users':
                include 'views/partials/user_management.php';
                break;
            case 'global_stats':
                include 'views/partials/global_stats.php';
                break;
            case 'logs':
                include 'views/partials/logs.php';
                break;
            case 'categories':
            default:
                include 'views/partials/category_management.php';
                break;
        }
        ?>
    </div>
</div>