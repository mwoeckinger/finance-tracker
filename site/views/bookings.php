<?php

use Repository\Impl\BookingManager_mysqlpdo as BookingManager;
use Repository\Impl\CategoryManager_mysqlpdo as CategoryManager;
use Services\AuthenticationService;

// Aktuellen Benutzer holen
$user = AuthenticationService::getAuthenticatedUser();

// Filterparameter lesen
$categoryId[] = $_GET['categoryId'] ?? null;
$searchTerm = $_GET['search'] ?? '';
$range = $_GET['range'] ?? '';

// Zeitraum extrahieren
$fromDate = null;
$toDate = null;
if (!empty($range)) {
    [$fromDate, $toDate] = explode(' - ', $range);
    $fromDate = trim($fromDate);
    $toDate = trim($toDate);
}

// Kategorien laden
$categories = CategoryManager::getAll();

// Filter vorbereiten
$selectedCategories = $_GET['categoryId'] ?? [];
if (!is_array($selectedCategories)) {
    $selectedCategories = [$selectedCategories];
}

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Buchungen & Gesamtanzahl laden
$bookings = BookingManager::getFilteredBookings($user->getId(), $selectedCategories, $searchTerm, $limit, $offset, $fromDate, $toDate);
$totalCount = BookingManager::countFilteredBookings($user->getId(), $selectedCategories, $searchTerm, $fromDate, $toDate);
$totalPages = ceil($totalCount / $limit);
?>
<div class="container mt-5">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Buchungsübersicht</h2>

    <form class="d-flex" method="get" action="index.php">
        <input type="hidden" name="view" value="bookings">

        <div class="dropdown me-2">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                Kategorien auswählen
            </button>
            <ul class="dropdown-menu p-3" aria-labelledby="categoryDropdown" style="min-width: 250px">
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="categoryId[]"
                                   value="<?= $cat->getId() ?>"
                                   id="cat<?= $cat->getId() ?>"
                                <?= in_array($cat->getId(), $selectedCategories) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="cat<?= $cat->getId() ?>">
                                <?= Util::escape($cat->getName()) ?>
                            </label>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <input type="text" name="search" class="form-control me-2"
               placeholder="Suche nach Beschreibung"
               value="<?= Util::escape($searchTerm) ?>">

        <input type="text" name="range" id="range" class="form-control me-2" placeholder="Zeitraum wählen"
               value="<?= htmlspecialchars($range) ?>">

        <button type="submit" class="btn btn-primary">Filtern</button>
    </form>
</div>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">Keine Buchungen gefunden.</div>
<?php else: ?>
    <?php include('views/partials/bookinglist.php'); ?>
<?php endif; ?>

<!-- Pagination -->
<nav>
    <ul class="pagination justify-content-center">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                <a class="page-link"
                   href="<?= Util::buildUrlWithParams(['page' => $p]) ?>"><?= $p ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>

<script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
<link href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" rel="stylesheet" />
<script>
    new Litepicker({
        element: document.getElementById('range'),
        singleMode: false,
        format: 'YYYY-MM-DD',
        lang: 'de'
    });
</script>
</div>