<?php
use Repository\Impl\CategoryManager_mysqlpdo as CategoryManager;
$categories = CategoryManager::getAll();

$incomeCategoryId = null;
foreach ($categories as $cat) {
    if ($cat->getName() === 'Einnahmen') {
        $incomeCategoryId = $cat->getId();
        break;
    }
}
?>

<!-- Modal für Neue Buchung -->
<div class="modal fade" id="newBookingModal" tabindex="-1" aria-labelledby="newBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?php echo Util::action(Controller::ACTION_CREATE_BOOKING) ?>" class="needs-validation" >
            <div class="modal-content bg-dark text-white">
                <div class="modal-header">
                    <h5 class="modal-title">Neue Buchung erstellen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Schließen"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="createBooking">

                    <!-- Betrag -->
                    <div class="mb-3">
                        <label for="amount" class="form-label">Betrag (€)</label>
                        <input type="number" inputmode="decimal" pattern="^\d+([.,]\d{1,2})?$"
                               placeholder="z.B. 10,50" step="0.01" name="amount" id="amount"
                               class="form-control" min="0" required>
                    </div>

                    <!-- Beschreibung -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Beschreibung</label>
                        <input type="text" name="description" id="description" class="form-control" required>
                    </div>

                    <!-- Typ -->
                    <div class="mb-3">
                        <label class="form-label">Typ</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="type" id="expense" value="expense" checked required>
                                <label class="form-check-label" for="expense">Ausgabe</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="type" id="income" value="income" required>
                                <label class="form-check-label" for="income">Einnahme</label>
                            </div>
                        </div>
                    </div>

                    <!-- Unsichtbare Checkbox für Einnahme-Kategorie -->
                    <input type="checkbox" class="d-none" name="categoryId[]" value="<?= $incomeCategoryId ?>" id="incomeCategoryInput">

                    <!-- Kategorien -->
                    <div class="mb-3">
                        <label class="form-label">Kategorien</label>
                        <div class="border rounded p-2" id="categoryBox" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($categories as $cat): ?>
                                <?php if ($cat->getId() === $incomeCategoryId) continue; ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="categoryId[]"
                                           value="<?= $cat->getId() ?>" id="cat<?= $cat->getId() ?>">
                                    <label class="form-check-label" for="cat<?= $cat->getId() ?>">
                                        <?= htmlspecialchars($cat->getName()) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="form-text">Mehrfachauswahl nur bei Ausgaben</div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Buchung speichern</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    const incomeRadio = document.getElementById('income');
    const expenseRadio = document.getElementById('expense');
    const categoryBox = document.getElementById('categoryBox');
    const incomeCategoryInput = document.getElementById('incomeCategoryInput');

    function updateNewBookingFormState() {
        const isIncome = incomeRadio.checked;

        // Alle sichtbaren Kategorien deaktivieren oder aktivieren
        categoryBox.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            cb.disabled = isIncome;
            if (isIncome) cb.checked = false;
        });

        // Stil optisch anpassen
        categoryBox.style.opacity = isIncome ? '0.5' : '1';

        // Unsichtbare Einnahmen-Kategorie setzen
        incomeCategoryInput.disabled = !isIncome;
        incomeCategoryInput.checked = isIncome;
    }

    // Event Listener
    incomeRadio.addEventListener('change', updateNewBookingFormState);
    expenseRadio.addEventListener('change', updateNewBookingFormState);

    // Beim Laden ausführen
    window.addEventListener('DOMContentLoaded', updateNewBookingFormState);
</script>