<?php
use Repository\Impl\UserManager_mysqlpdo as UserManager;
use Services\AuthenticationService;

$allUsers = UserManager::getAll();
if (empty($allUsers)) {
    echo '<div class="alert alert-info">Keine Benutzer gefunden.</div>';
    return;
}
?>

<h4 class="d-flex justify-content-between align-items-center">
    Benutzerverwaltung
</h4>

<form method="post" action="" class="d-flex gap-2 mb-3" id="user-actions-form">
    <input type="hidden" name="targetUserId" id="selectedUserId" required>
    <button id="btnGrantAdmin" formaction="<?= Util::action(Controller::ACTION_GRANT_ADMIN) ?>" class="btn btn-sm btn-outline-success">Admin-Rechte</button>
    <button id="btnRevokeAdmin" formaction="<?= Util::action(Controller::ACTION_REVOKE_ADMIN) ?>" class="btn btn-sm btn-outline-warning">Admin entziehen</button>
    <button id="btnEnableUser" formaction="<?= Util::action(Controller::ACTION_ENABLE_USER) ?>" class="btn btn-sm btn-outline-secondary">Aktivieren</button>
    <button id="btnDisableUser" formaction="<?= Util::action(Controller::ACTION_DISABLE_USER) ?>" class="btn btn-sm btn-outline-secondary">Deaktivieren</button>
</form>

<ul class="list-group overflow-auto" style="max-height: 400px;">
    <?php foreach ($allUsers as $u):
        if (AuthenticationService::getAuthenticatedUser()->getUserName() === $u->getUsername()) {
            continue;
        }
        ?>
        <li
            class="list-group-item list-group-item-dark user-item d-flex justify-content-between align-items-center"
            data-user-id="<?= $u->getId() ?>"
            data-admin="<?= $u->isAdmin() ? '1' : '0' ?>"
            data-enabled="<?= $u->isEnabled() ? '1' : '0' ?>"
            onclick="selectUserItem(this)"
        >
            <div>
                <strong><?= Util::escape($u->getUserName()) ?></strong>
                <div class="d-flex gap-2 small mt-1">
                    <span class="badge bg-<?= $u->isAdmin() ? 'warning' : 'secondary' ?>">
                        <?= $u->isAdmin() ? 'Admin' : 'User' ?>
                    </span>
                    <span class="badge bg-<?= $u->isEnabled() ? 'success' : 'danger' ?>">
                        <?= $u->isEnabled() ? 'Aktiviert' : 'Deaktiviert' ?>
                    </span>
                </div>
            </div>
            <form method="post" action="<?= Util::action(Controller::ACTION_DELETE_USER) ?>" class="m-0">
                <input type="hidden" name="userId" value="<?= $u->getId() ?>">
                <button class="btn btn-sm btn-outline-danger">Löschen</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>

<script>
    function selectUserItem(item) {
        document.querySelectorAll('.user-item').forEach(el => el.classList.remove('selected'));
        item.classList.add('selected');

        const userId = item.dataset.userId;
        const isAdmin = item.dataset.admin === '1';
        const isEnabled = item.dataset.enabled === '1';

        document.getElementById('selectedUserId').value = userId;

        document.getElementById('btnGrantAdmin').disabled = isAdmin;
        document.getElementById('btnRevokeAdmin').disabled = !isAdmin;
        document.getElementById('btnEnableUser').disabled = isEnabled;
        document.getElementById('btnDisableUser').disabled = !isEnabled;
    }
</script>