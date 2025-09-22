<?php

use \Services\AuthenticationService;

$user = AuthenticationService::getAuthenticatedUser();
if (!$user) {
    Util::redirect('index.php?view=login');
}
?>

<div class="container mt-5">
    <h2 class="mb-4">Mein Profil</h2>

    <div class="row">
        <!-- Profilbild mit Hover-Overlay -->
        <div class="col-md-4 text-center position-relative">
            <form method="post" action="<?= Util::action(Controller::ACTION_PROFILE_IMAGE_UPLOAD) ?>"
                  enctype="multipart/form-data">
                <label for="profileImageInput"
                       class="position-relative d-inline-block profile-image-wrapper"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       title="Profilbild hochladen"
                       style="cursor: pointer;">
                    <img src="assets/img/user/<?= Util::escape($user->getImage() ?? 'default.png') ?>"
                         alt="Profilbild"
                         class="rounded-circle border profile-image"
                         style="width: 200px; height: 200px; object-fit: cover;">
                    <i class="bi bi-camera-fill position-absolute top-50 start-50 translate-middle text-white fs-3 icon-overlay"></i>
                </label>

                <input type="file" name="profileImage" id="profileImageInput" class="d-none"
                       accept="image/png, image/jpeg" onchange="this.form.submit()">
            </form>
        </div>
        <!-- Profildaten -->
        <div class="col-md-8">
            <form method="post" action="<?= Util::action(Controller::ACTION_PROFILE_UPDATE) ?>">
                <div class="mb-3">
                    <label class="form-label">Benutzername
                        <input type="text" name="userName" class="form-control" value="<?= Util::escape($user->getUserName()) ?>" required>
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Vorname
                        <input type="text" name="firstName" class="form-control" value="<?= Util::escape($user->getFirstName()) ?>" required>
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nachname
                        <input type="text" name="lastName" class="form-control" value="<?= Util::escape($user->getLastName()) ?>" required>
                    </label>
                </div>

                <button type="submit" class="btn btn-outline-light mb-5">Profil aktualisieren</button>
            </form>

            <hr class="my-4">

            <h5>Passwort ändern</h5>

            <form method="post" action="<?= Util::action(Controller::ACTION_CHANGE_PASSWORD) ?>">
                <div class="mb-3">
                    <label class="form-label">Aktuelles Passwort
                        <input type="password" name="currentPassword" class="form-control" required>
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Neues Passwort
                        <input type="password" name="newPassword" class="form-control" required>
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Neues Passwort bestätigen
                        <input type="password" name="confirmPassword" class="form-control" required>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">Passwort ändern</button>
            </form>
        </div>
    </div>
</div>
