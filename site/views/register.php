<?php


use Services\AuthenticationService;

// Weiterleitung bei bereits angemeldetem Benutzer
if (AuthenticationService::isAuthenticated()) {
    Util::redirect('index.php?view=dashboard');
}

?>


<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 dark -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        .btn-primary {
            background-color: #238636;
            border-color: #238636;
        }
        .btn-primary:hover {
            background-color: #2ea043;
        }
    </style>

</head>
<body>
<?php // Fehler aus GET lesen
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
if (empty($errors)) {
    $errors = [];
}
?>
<div class="container d-flex justify-content-center">
    <div class="register-container text-center">
        <img src="../assets/img/logo.png" alt="Logo" width="48" class="mb-3">
        <h3 class="mb-4">Account erstellen</h3>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger ">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li ><?= Util::escape($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" action="<?php echo Util::action(Controller::ACTION_REGISTER); ?>" >
            <div class="form-floating mb-1">
                <input type="text" class="form-control" id="firstname" name="firstName" placeholder="First Name" required>
                <label for="firstname">Name</label>
            </div>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="lastname" name="lastName" placeholder="Last Name" required>
                <label for="lastname">Nachname</label>
            </div>


            <div class="form-floating mb-1">
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                <label for="username">Benutzername</label>
            </div>


            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <label for="password">Passwort</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Account erstellen</button>
        </form>

        <div class="text-muted small">
            Sie haben schon einen Account? <a href="?view=login">Login</a>
        </div>
    </div>
</div>

</body>
</html>