<?php
use Repository\Impl\BookingManager_mysqlpdo as BookingManager;
use Services\AuthenticationService;

$user = AuthenticationService::getAuthenticatedUser();

// Gesamtdaten
$sums = BookingManager::getTotalSums($user->getId());
$income = $sums['income'];
$expenses = $sums['expenses'];
$balance = $sums['balance'];

// Monatsdaten
$now = new DateTimeImmutable();
$month = $now->format('m');
$year = $now->format('Y');
$key = sprintf('%s-%02d', $year, $month);
$monthSums = BookingManager::getMonthlySummary($user->getId(), $month, $month, $year, $year);

//immer gültige Werte
$monthIncome   = $monthSums[$key]['income']   ?? 0.0;
$monthExpenses = $monthSums[$key]['expenses'] ?? 0.0;
$monthBalance  = $monthSums[$key]['balance']  ?? 0.0;


$latestBookings = BookingManager::getLatest($user->getId(), 5);
?>

<div class="container-fluid" style="padding-top: 60px">
    <div class="row mb-4">
        <div class="col">
            <h2 class="mb-3">Willkommen zurück, <?= Util::escape($user->getFirstName()) ?>!</h2>
            <p class="text-muted">Hier findest du eine Übersicht über deine aktuellen Ausgaben.</p>
        </div>
    </div>

    <!-- Gesamtbereich -->
    <h4 class="mb-3">Gesamt</h4>
    <div class="row mb-4 row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Gesamtausgaben</h5>
                    <p class="display-6"><?= number_format(abs($expenses), 2, ',', '.') ?> €</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Gesamteinnahmen</h5>
                    <p class="display-6"><?= number_format($income, 2, ',', '.') ?> €</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Bilanz</h5>
                    <p class="display-6 <?= $balance >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= number_format($balance, 2, ',', '.') ?> €
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Monatsbereich -->
    <?php setlocale(LC_ALL, 'de_DE'); // Set locale for German formatting ?>
    <h4 class="mb-3"><?= $now->format('F Y') ?></h4>
    <div class="row mb-4 row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Ausgaben</h5>
                    <p class="display-6"><?= number_format(abs($monthExpenses), 2, ',', '.') ?> €</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Einnahmen</h5>
                    <p class="display-6"><?= number_format($monthIncome, 2, ',', '.') ?> €</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Bilanz</h5>
                    <p class="display-6 <?= $monthBalance >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= number_format($monthBalance, 2, ',', '.') ?> €
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <h4>Letzte Buchungen</h4>
            <?php if (empty($latestBookings)): ?>
                <div class="alert alert-info">Keine Buchungen vorhanden.</div>
            <?php else: ?>
                <table class="table table-dark table-striped table-hover">
                    <thead>
                    <tr>
                        <th>Datum</th>
                        <th>Betrag</th>
                        <th>Beschreibung</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($latestBookings as $booking): ?>
                        <?php
                        $amount = $booking->getAmount();
                        $amountFormatted = number_format(abs($amount), 2, ',', '.');
                        $amountClass = $amount < 0 ? 'text-danger' : 'text-success';
                        ?>
                        <tr>
                            <td><?= Util::escape($booking->getBookingDate()->format('d.m.Y')) ?></td>
                            <td class="<?= $amountClass ?>"><?= $amountFormatted ?> €</td>
                            <td><?= Util::escape($booking->getDescription()) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>