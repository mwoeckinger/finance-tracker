<?php
use Services\AuthenticationService;
use Services\StatisticsService;

$user = AuthenticationService::getAuthenticatedUser();
$year = (int)($_GET['year'] ?? date('Y'));
$month = isset($_GET['month']) ? (int)$_GET['month'] : null;

$data = StatisticsService::getStatistics($user->getId(), $year, $month);
?>

<div class="container mt-5">
    <h2 class="mb-4">Auswertungen</h2>

    <form method="get" action="<?php echo Util::action(Controller::ACTION_CREATE_BOOKING); ?>" class="row g-3 align-items-end mb-4">
        <input type="hidden" name="view" value="statistics">
        <div class="col-md-3">
            <label for="year">Jahr:</label>
            <select name="year" id="year" class="form-select" onchange="this.form.submit()">
                <?php foreach ($data['availableYears'] as $y): ?>
                    <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="month">Monat:</label>
            <select name="month" id="month" class="form-select" onchange="this.form.submit()">
                <option value="">Alle Monate</option>
                <?php foreach ($data['availableMonths'] as $m): ?>
                    <option value="<?= $m ?>" <?= $m == $month ? 'selected' : '' ?>>
                        <?= DateTime::createFromFormat('!n', $m)->format('F') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <!-- Zusammenfassung -->
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-5">
        <!-- Ausgaben -->
        <div class="col">
            <div class="card bg-dark text-white text-center shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Gesamtausgaben</h6>
                    <p class="display-6 text-danger mb-0"><?= number_format($data['expensesTotal'], 2, ',', '.') ?> €</p>
                </div>
            </div>
        </div>
        <!-- Einnahmen -->
        <div class="col">
            <div class="card bg-dark text-white text-center shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Gesamteinnahmen</h6>
                    <p class="display-6 text-success mb-0"><?= number_format($data['incomeTotal'], 2, ',', '.') ?> €</p>
                </div>
            </div>
        </div>
        <!-- Bilanz -->
        <div class="col">
            <div class="card bg-dark text-white text-center shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Bilanz</h6>
                    <p class="display-6 <?= $data['balanceTotal'] >= 0 ? 'text-success' : 'text-danger' ?> mb-0">
                        <?= number_format($data['balanceTotal'], 2, ',', '.') ?> €
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="card bg-dark text-white mb-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Cashflow</h5>
            <canvas id="cashflowChart" height="100"></canvas>
        </div>
    </div>

    <div class="card bg-dark text-white mb-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Ausgaben nach Kategorie</h5>
            <canvas id="categoryChart" height="100"></canvas>
        </div>
    </div>

    <!-- Chart-Daten als JSON übergeben -->
    <script>
        window.cashflowData = {
            labels: <?= json_encode($data['labels']) ?>,
            income: <?= json_encode($data['income']) ?>,
            expenses: <?= json_encode($data['expenses']) ?>,
            balance: <?= json_encode($data['balance']) ?>
        };

        window.categoryData = {
            labels: <?= json_encode(array_keys($data['expensesCategorySums'])) ?>,
            values: <?= json_encode(array_values($data['expensesCategorySums'])) ?>
        };
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/statistics.js"></script>
</div>