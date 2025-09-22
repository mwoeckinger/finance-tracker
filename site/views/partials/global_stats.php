<?php

use Repository\Impl\UserManager_mysqlpdo as UserManager;
use Repository\Impl\BookingManager_mysqlpdo as BookingManager;

$allUsers = UserManager::getAll();
$totalUsers = count($allUsers);
$activeUsers = count(array_filter($allUsers, fn($u) => $u->isEnabled()));
$inactiveUsers = $totalUsers - $activeUsers;
$adminUsers = count(array_filter($allUsers, fn($u) => $u->isAdmin()));

$totalBookings = BookingManager::countAll(); // Du brauchst eine countAll-Methode dafür
$averageBookingsPerUser = $totalUsers > 0 ? round($totalBookings / $totalUsers, 2) : 0;

?>

<h4>Globale Auswertungen</h4>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card text-bg-dark h-100">
            <div class="card-body">
                <h5 class="card-title">Benutzer</h5>
                <p class="card-text">Gesamt: <strong><?= $totalUsers ?></strong></p>
                <p class="card-text text-success">Aktiv: <?= $activeUsers ?></p>
                <p class="card-text text-danger">Inaktiv: <?= $inactiveUsers ?></p>
                <p class="card-text text-warning">Admins: <?= $adminUsers ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card text-bg-dark h-100">
            <div class="card-body">
                <h5 class="card-title">Buchungen</h5>
                <p class="card-text">Gesamt: <strong><?= $totalBookings ?></strong></p>
                <p class="card-text">Ø Buchungen pro Nutzer: <?= $averageBookingsPerUser ?></p>
            </div>
        </div>
    </div>
</div>


<hr>
<h5 class="mt-4">Top aktive Benutzer (nach Anzahl Buchungen)</h5>
<ul class="list-group list-group-flush">
    <?php
    $topUsers = BookingManager::getTopUsers(5);
    foreach ($topUsers as $entry): ?>
        <li class="list-group-item bg-dark text-white d-flex justify-content-between">
            <span><?= Util::escape($entry['user']) ?></span>
            <span><?= $entry['count'] ?> Buchungen</span>
        </li>
    <?php endforeach; ?>
</ul>