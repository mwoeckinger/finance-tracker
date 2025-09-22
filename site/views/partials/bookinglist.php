<?php if (empty($bookings)): ?>
    <div class="alert alert-info">Keine Buchungen gefunden.</div>
<?php else: ?>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
        <tr>
            <th scope="col">Datum</th>
            <th scope="col">Betrag</th>
            <th scope="col">Kategorie(n)</th>
            <th scope="col">Beschreibung</th>
            <th scope="col">Aktionen</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?= Util::escape($booking->getBookingDate()->format('d.m.Y')) ?></td>
                <td class="<?= $booking->getAmount() < 0 ? 'text-danger' : 'text-success' ?>">
                    <?= number_format(abs($booking->getAmount()), 2, ',', '.') ?> €
                </td>
                <td>
                    <?php
                    $cats = $booking->getCategories();
                    if (empty($cats)) {
                        echo '-';
                    } else {
                        echo implode(', ', array_map(fn($c) => htmlspecialchars($c->getName()), $cats));
                    }
                    include __DIR__ . '/modal_edit_booking.php';
                    ?>
                </td>
                <td><?= htmlspecialchars($booking->getDescription()) ?></td>
                <td>
                    <!-- Richtiger Button: Öffnet Modal per ID -->
                    <button class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modal_edit_booking<?= $booking->getId() ?>">
                        Bearbeiten
                    </button>
                    <form method="post" action="<?= Util::action(Controller::ACTION_DELETE_BOOKING) ?>" class="d-inline">
                        <input type="hidden" name="bookingId" value="<?= $booking->getId() ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Wirklich löschen?')">Löschen</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>