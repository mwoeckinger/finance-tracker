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

$selectedCategoryIds = array_map(fn($c) => $c->getId(), $booking->getCategories());
$isIncome = in_array($incomeCategoryId, $selectedCategoryIds);
?>

    <!-- Modal zum Bearbeiten -->
    <div class="modal fade" id="modal_edit_booking<?= $booking->getId() ?>" tabindex="-1" aria-labelledby="editBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="<?= Util::action(Controller::ACTION_UPDATE_BOOKING) ?>" class="needs-validation">
                <div class="modal-content bg-dark text-white">
                    <div class="modal-header">
                        <h5 class="modal-title">Buchung bearbeiten</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Schließen"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="updateBooking">
                        <input type="hidden" name="bookingId" value="<?= $booking->getId() ?>">

                        <!-- Betrag -->
                        <div class="mb-3">
                            <label for="amount" class="form-label">Betrag (€)</label>
                            <input type="number" inputmode="decimal" pattern="^\d+([.,]\d{1,2})?$"
                                   step="0.01" name="amount" id="amount"
                                   class="form-control" min="0" value="<?= abs($booking->getAmount()) ?>" required>
                        </div>

                        <!-- Beschreibung -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Beschreibung</label>
                            <input type="text" name="description" id="description" class="form-control"
                                   value="<?= htmlspecialchars($booking->getDescription()) ?>" required>
                        </div>

                        <!-- Typ -->
                        <div class="mb-3">
                            <label class="form-label">Typ</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="expense<?= $booking->getId() ?>" value="expense"
                                        <?= !$isIncome ? 'checked' : '' ?> required>
                                    <label class="form-check-label" for="expense<?= $booking->getId() ?>">Ausgabe</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="income<?= $booking->getId() ?>" value="income"
                                        <?= $isIncome ? 'checked' : '' ?> required>
                                    <label class="form-check-label" for="income<?= $booking->getId() ?>">Einnahme</label>
                                </div>
                            </div>
                        </div>

                        <!-- Einnahmen-Kategorie -->
                        <input type="checkbox" class="d-none" name="categoryId[]" value="<?= $incomeCategoryId ?>"
                               id="incomeCategoryInput<?= $booking->getId() ?>" <?= $isIncome ? 'checked' : '' ?>>

                        <!-- Kategorien -->
                        <div class="mb-3">
                            <label class="form-label">Kategorien</label>
                            <div class="border rounded p-2" id="categoryBox<?= $booking->getId() ?>" style="max-height: 200px; overflow-y: auto;">
                                <?php foreach ($categories as $cat): ?>
                                    <?php if ($cat->getId() === $incomeCategoryId) continue; ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categoryId[]"
                                               value="<?= $cat->getId() ?>" id="cat<?= $booking->getId() ?>_<?= $cat->getId() ?>"
                                            <?= in_array($cat->getId(), $selectedCategoryIds) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="cat<?= $booking->getId() ?>_<?= $cat->getId() ?>">
                                            <?= htmlspecialchars($cat->getName()) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="form-text">Mehrfachauswahl nur bei Ausgaben</div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Änderung speichern</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const incomeRadio<?= $booking->getId() ?> = document.getElementById('income<?= $booking->getId() ?>');
        const expenseRadio<?= $booking->getId() ?> = document.getElementById('expense<?= $booking->getId() ?>');
        const categoryBox<?= $booking->getId() ?> = document.getElementById('categoryBox<?= $booking->getId() ?>');
        const incomeCategoryInput<?= $booking->getId() ?> = document.getElementById('incomeCategoryInput<?= $booking->getId() ?>');

        function updateEditFormState<?= $booking->getId() ?>() {
            const isIncome = incomeRadio<?= $booking->getId() ?>.checked;

            categoryBox<?= $booking->getId() ?>.querySelectorAll('input[type="checkbox"]').forEach(cb => {
                cb.disabled = isIncome;
                if (isIncome) cb.checked = false;
            });
            categoryBox<?= $booking->getId() ?>.style.opacity = isIncome ? '0.5' : '1';
            incomeCategoryInput<?= $booking->getId() ?>.disabled = !isIncome;
            incomeCategoryInput<?= $booking->getId() ?>.checked = isIncome;
        }

        incomeRadio<?= $booking->getId() ?>.addEventListener('change', updateEditFormState<?= $booking->getId() ?>);
        expenseRadio<?= $booking->getId() ?>.addEventListener('change', updateEditFormState<?= $booking->getId() ?>);
        window.addEventListener('DOMContentLoaded', updateEditFormState<?= $booking->getId() ?>);
    </script>
