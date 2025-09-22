<?php
use Repository\Impl\CategoryManager_mysqlpdo as CategoryManager;
$allCategories = CategoryManager::getAll();
?>

<h4>Kategorien verwalten</h4>

<form method="post" action="<?= Util::action(Controller::ACTION_CREATE_CATEGORY) ?>" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="name" placeholder="Neue Kategorie" required>
        <button type="submit" class="btn btn-success">Hinzufügen</button>
    </div>
</form>

<ul class="list-group overflow-auto" style="max-height: 400px">
    <?php foreach ($allCategories as $cat): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <?= Util::escape($cat->getName()) ?>
            <form method="post" action="<?= Util::action(Controller::ACTION_DELETE_CATEGORY) ?>" class="m-0">
                <input type="hidden" name="id" value="<?= $cat->getId() ?>">
                <button type="submit" class="btn btn-sm btn-danger">Entfernen</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>