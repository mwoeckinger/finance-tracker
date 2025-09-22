<?php


use Services\AuthenticationService;

// Weiterleitung bei bereits angemeldetem Benutzer
if (AuthenticationService::isAuthenticated()) {
    Util::redirect('index.php?view=dashboard');
}

// Fehler aus GET lesen
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>

<div class="container d-flex justify-content-center">
    <div class="login-container text-center">
        <img src="assets/img/logo.png" alt="Logo" width="48" class="mb-3">
        <h3 class="mb-4">Login</h3>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger text-start">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= Util::escape($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" action="<?= Util::action(Controller::ACTION_LOGIN); ?>">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                <label for="username">Benutzername</label>
            </div>

            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <label for="password">Passwort</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Sign in</button>
        </form>

        <div class="text-muted small">
            Neu hier? <a href="?view=register">Account erstellen</a>
        </div>
    </div>
</div>