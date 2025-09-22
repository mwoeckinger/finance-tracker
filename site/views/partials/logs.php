<?php
use Repository\Impl\LogManager_mysqlpdo as LogManager;

$page = isset($_GET['logPage']) ? max(1, intval($_GET['logPage'])) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$totalLogs = LogManager::countAll();
$logs = LogManager::getLogsPaginated($offset, $perPage);
$totalPages = ceil($totalLogs / $perPage);
?>

<h4>Logs</h4>

<div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
    <table class="table table-dark table-striped align-middle">
        <thead>
        <tr>
            <th>Zeitstempel</th>
            <th>Benutzer</th>
            <th>Aktion</th>
            <th><span class="bi-info-circle-fill"></span></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= Util::escape($log['timestamp']) ?></td>
                <td><?= Util::escape($log['username'] ?? 'System') ?></td>
                <td><?= Util::escape($log['action']) ?></td>
                <td>
                    <?php if (!empty($log['meta'])): ?>
                        <?=Util::escape($log['meta']) ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<nav>
    <ul class="pagination mt-3">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                <a class="page-link"
                   href="index.php?view=admin&section=logs&logPage=<?= $p ?>">
                    <?= $p ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>