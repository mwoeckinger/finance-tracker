<?php

use Model\BaseObject;
use Model\Booking;
use Repository\Impl\LogManager_mysqlpdo as LogManager;
use Services\AuthenticationService;
use Repository\Impl\BookingManager_mysqlpdo as BookingManager;
use Repository\Impl\CategoryManager_mysqlpdo as CategoryManager;
use Repository\Impl\UserManager_mysqlpdo as UserManager;

class Controller extends BaseObject {

	public const ACTION = 'action';
	public const PAGE = 'page';
	public const ACTION_LOGIN = 'login';
	public const ACTION_LOGOUT = 'logout';
    public const ACTION_REGISTER = 'register';
	public const ACTION_CREATE_BOOKING = 'createBooking';
    public const ACTION_DELETE_BOOKING = 'deleteBooking';
    public const ACTION_UPDATE_BOOKING = 'updateBooking';
    public const ACTION_PROFILE_UPDATE = 'updateProfile';
    public const ACTION_CHANGE_PASSWORD = 'changePassword';
    public const ACTION_DELETE_USER = 'deleteUser';

    public const ACTION_DISABLE_USER = 'disableUser';

    public const ACTION_ENABLE_USER = 'enableUser';

    public const ACTION_PROFILE_IMAGE_UPLOAD = 'profileImageUpload';

	public const USER_USERNAME = 'username';
	public const USER_FIRST_NAME = 'firstName';
    public const USER_LAST_NAME = 'lastName';
    public const USER_PASSWORD = 'password';
    public const IMAGE_PATH = 'assets/img/user/';

    public const ACTION_CREATE_CATEGORY = 'createCategory';

    public const ACTION_DELETE_CATEGORY = 'deleteCategory';

    public const ACTION_GRANT_ADMIN = 'grantAdmin';
    public const ACTION_REVOKE_ADMIN = 'revokeAdmin';


	private static $instance = false;

	public static function getInstance() : Controller {
		if (!self::$instance) {
			self::$instance = new Controller();
		}
		return self::$instance;
	}

    /**
     *
     * processes POST requests and redirects client depending on selected
     * action
     *
     * PHP 8: returns never because either redirect or exception
     * @throws Exception
     * @throws Exception
     */
	public function invokePostAction(): void
    {

		if ($_SERVER['REQUEST_METHOD'] != 'POST') {
			throw new Exception('Controller can only handle POST requests.');
		}
		elseif (!isset($_REQUEST[self::ACTION])) {
			throw new Exception(self::ACTION . ' not specified.');
		}

		// reset errors
		$_SESSION['errors'] = null;
		$action = $_REQUEST[self::ACTION];

		switch ($action) {
            case self::ACTION_LOGIN :
                if (UserManager::getByUsername( $_REQUEST['username']) === null) {
                    self::forwardRequest(['Benutzername nicht gefunden'], 'index.php?view=login');
                }
                if (!AuthenticationService::isEnabled($_REQUEST['username'])) {
                    self::forwardRequest(['Benutzer ist deaktiviert'], 'index.php?view=login');
                }

                if (!AuthenticationService::authenticate($_REQUEST['username'], $_REQUEST['password'])) {
                    self::forwardRequest(['Wrong username or password'], 'index.php?view=login');
                }
                LogManager::log($_REQUEST['username']);
                Util::redirect();
                break;

            case self::ACTION_LOGOUT :
                LogManager::log(AuthenticationService::getAuthenticatedUser()->getUserName());
                AuthenticationService::signOut();
                Util::redirect();
                break;

            case self::ACTION_REGISTER :
                //Passwort lang genug?
                if (strlen($_REQUEST[self::USER_PASSWORD]) < 6) {
                    self::forwardRequest(['Passwort muss mindestens 6 Zeichen lang sein'], 'index.php?view=register');
                }
                //Benutzername bereits vergeben?
                if (UserManager::getByUserName($_REQUEST[self::USER_USERNAME]) !== null) {
                    self::forwardRequest(['Benutzername bereits vergeben'], 'index.php?view=register');
                }
                //Vorname und Nachname nicht leer?
                if (empty($_REQUEST[self::USER_FIRST_NAME]) || empty($_REQUEST[self::USER_LAST_NAME])) {
                    self::forwardRequest(['Vorname und Nachname dürfen nicht leer sein'], 'index.php?view=register');
                }
                if (!AuthenticationService::register($_REQUEST[self::USER_USERNAME], $_REQUEST[self::USER_PASSWORD],
                    $_REQUEST[self::USER_FIRST_NAME], $_REQUEST[self::USER_LAST_NAME])) {
                    self::forwardRequest(['Registration failed' ]);
                }
                AuthenticationService::authenticate($_REQUEST[self::USER_USERNAME], $_REQUEST[self::USER_PASSWORD]);
                LogManager::log($_REQUEST[self::USER_USERNAME]);
                Util::redirect();
                break;

            case self::ACTION_PROFILE_IMAGE_UPLOAD:
                self::handleProfileImageUpload();
                Util::redirect('index.php?view=profile');
                break;

            case self::ACTION_PROFILE_UPDATE:
                $user = AuthenticationService::getAuthenticatedUser();
                if (!$user) Util::redirect('index.php?view=login');

                $user->setUserName($_POST['userName']);
                $user->setFirstName($_POST['firstName']);
                $user->setLastName($_POST['lastName']);
                UserManager::update($user);
                LogManager::log($user->getUserName() . $user->getFirstName() . $user->getLastName());
                Util::redirect();
                break;

            case self::ACTION_CHANGE_PASSWORD:
                $user = AuthenticationService::getAuthenticatedUser();
                if (!$user) Util::redirect('index.php?view=login');

                $current = $_POST['currentPassword'] ?? '';
                $new = $_POST['newPassword'] ?? '';
                $confirm = $_POST['confirmPassword'] ?? '';
                if (!password_verify($current, $user->getPasswordHash())) {
                    self::forwardRequest(['Aktuelles Passwort ist falsch'], 'index.php?view=profile');
                } elseif ($new !== $confirm) {
                    self::forwardRequest(['Neue Passwörter stimmen nicht überein'], 'index.php?view=profile');
                } elseif (strlen($new) < 6) {
                    self::forwardRequest(['Passwort muss mindestens 6 Zeichen lang sein'], 'index.php?view=profile');
                } else {
                    $user->setPasswordHash(password_hash($new, PASSWORD_DEFAULT));
                    UserManager::update($user);
                    LogManager::log($user->getUserName());
                    Util::redirect('index.php?view=profile');
                }
                break;
            case self::ACTION_CREATE_BOOKING:
                $booking = new Booking(
                    id: 0,
                    userId: AuthenticationService::getAuthenticatedUser()->getId(),
                    bookingDate: new DateTime(), // aktuelles Datum
                    amount: (float)$_POST['amount'],
                    description: $_POST['description'],
                    deleted: false
                );
                if ($booking->getAmount() <= 0) {
                    self::forwardRequest(['Betrag muss größer als 0 sein'], 'index.php?view=bookings');
                }
                if (empty($booking->getDescription())) {
                    self::forwardRequest(['Beschreibung darf nicht leer sein'], 'index.php?view=bookings');
                }
                if (!isset($_POST['categoryId']) || !is_array($_POST['categoryId'])) {
                    self::forwardRequest(['Mindestens eine Kategorie muss ausgewählt sein'], 'index.php?view=bookings');
                }

                BookingManager::create($booking);
                $categoryIds = $_POST['categoryId'] ?? [];

                if (!is_array($categoryIds)) {
                    $categoryIds = [$categoryIds];
                }
                CategoryManager::assignToBooking($booking->getId(), $categoryIds);
                LogManager::log( $booking->getId());
                Util::redirect('index.php?view=bookings');
                break;


            case self::ACTION_DELETE_BOOKING:
                $bookingId = (int)$_POST['bookingId'];
                if ($bookingId <= 0) {
                    self::forwardRequest(['Ungültige Buchungs-ID'], 'index.php?view=bookings');
                }
                $booking = BookingManager::getById($bookingId);
                if (!$booking || $booking->getUserId() !== AuthenticationService::getAuthenticatedUser()->getId()) {
                    self::forwardRequest(['Buchung nicht gefunden oder Zugriff verweigert'], 'index.php?view=bookings');
                }
                BookingManager::softDelete($bookingId);
                LogManager::log($bookingId);
                Util::redirect('index.php?view=bookings');
                break;

            case self::ACTION_UPDATE_BOOKING:
                $bookingId = (int)$_POST['bookingId'];
                if ($bookingId <= 0) {
                    self::forwardRequest(['Ungültige Buchungs-ID'], 'index.php?view=bookings');
                }

                $booking = BookingManager::getById($bookingId);
                if (!$booking || $booking->getUserId() !== AuthenticationService::getAuthenticatedUser()->getId()) {
                    self::forwardRequest(['Buchung nicht gefunden oder Zugriff verweigert'], 'index.php?view=bookings');
                }

                $amount = (float)$_POST['amount'];
                $type = $_POST['type'] ?? 'expense';

                // Betrag abhängig vom Typ setzen
                if ($type === 'expense') {
                    $amount = -abs($amount);
                } else {
                    $amount = abs($amount);
                }

                $booking->setAmount($amount);
                $booking->setDescription($_POST['description']);
                BookingManager::update($booking);

                // Kategorien aktualisieren
                CategoryManager::clearBookingCategories($bookingId);
                $categoryIds = $_POST['categoryId'] ?? [];
                if (!is_array($categoryIds)) {
                    $categoryIds = [$categoryIds];
                }
                CategoryManager::assignToBooking($booking->getId(), $categoryIds);

                LogManager::log($booking->getId());
                Util::redirect('index.php?view=bookings');
                break;
            case self::ACTION_DELETE_USER:
                $user = AuthenticationService::getAuthenticatedUser();
                if (!$user) {
                    self::forwardRequest(['Nicht angemeldet'], 'index.php?view=login');
                }
                $user = UserManager::getById($_REQUEST['userId'] ?? $user->getId());
                UserManager::delete($user->getId());
                AuthenticationService::signOut();
                LogManager::log($user->getId());
                Util::redirect();
                break;

            case self::ACTION_GRANT_ADMIN:
                $user = AuthenticationService::getAuthenticatedUser();
                if (!$user || !$user->isAdmin()) {
                    self::forwardRequest(['Zugriff verweigert']);
                }
                $targetUserId = (int)$_POST['targetUserId'];
                $targetUser = UserManager::getById($targetUserId);
                if (!$targetUser) {
                    self::forwardRequest(['Benutzer nicht gefunden']);
                }
                $targetUser->setRole('admin');
                UserManager::update($targetUser);
                LogManager::log($targetUserId);
                Util::redirect();
                break;

            case self::ACTION_REVOKE_ADMIN:
                $user = AuthenticationService::getAuthenticatedUser();
                if (!$user || !$user->isAdmin()) {
                    self::forwardRequest(['Zugriff verweigert'], 'index.php?view=dashboard');
                }
                $targetUserId = (int)$_POST['targetUserId'];
                $targetUser = UserManager::getById($targetUserId);
                if (!$targetUser) {
                    self::forwardRequest(['Benutzer nicht gefunden'], 'index.php?view=users');
                }
                $targetUser->setRole('user');
                UserManager::update($targetUser);
                LogManager::log($targetUserId);
                Util::redirect();
                break;

            case self::ACTION_CREATE_CATEGORY:
                $name = trim($_POST['name'] ?? '');
                if (empty($name)) {
                    self::forwardRequest(['Kategorie-Name darf nicht leer sein'], 'index.php?view=categories');
                }
                if (CategoryManager::exists($name)) {
                    self::forwardRequest(['Kategorie existiert bereits'], 'index.php?view=categories');
                }
                CategoryManager::create($name);
                LogManager::log($name);
                Util::redirect();
                break;

            case self::ACTION_DELETE_CATEGORY:
                $categoryId = (int)$_POST['id'] ?? 0;
                if ($categoryId <= 0) {
                    self::forwardRequest(['Ungültige Kategorie-ID'], 'index.php?view=categories');
                }
                if (!CategoryManager::existsById($categoryId)) {
                    self::forwardRequest(['Kategorie nicht gefunden'], 'index.php?view=categories');
                }
                CategoryManager::delete($categoryId);
                LogManager::log($categoryId);
                Util::redirect();
                break;

            case self::ACTION_DISABLE_USER:
                $userId = (int)$_POST['targetUserId'] ?? 0;
                if (!UserManager::getById($userId)) {
                    self::forwardRequest(['Benutzer nicht gefunden']);
                }
                UserManager::disable($userId);
                LogManager::log($userId);
                Util::redirect();
                break;

            case self::ACTION_ENABLE_USER:
                $userId = (int)$_POST['targetUserId'] ?? 0;

                if (!UserManager::getById($userId)) {
                    self::forwardRequest(['Benutzer nicht gefunden']);
                }
                UserManager::enable($userId);
                LogManager::log($userId);
                Util::redirect();
                break;

        }
	}


    /**
     *
     * @param array|null $errors : optional assign it to
     * @param string|null $target : url for redirect of the request
     * @return never
     * @throws Exception
     */
    protected function forwardRequest(array $errors = null, string $target = null) : never {
        if ($target === null) {
            if (!isset($_REQUEST[self::PAGE])) {
                throw new Exception('Missing target for forward.');
            }
            $target = $_REQUEST[self::PAGE];
        }

        // Fehler in der Session speichern (statt URL)
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
        }

        header('location: ' . $target);
        exit();
    }

    /**
     * @throws Exception
     */
    protected static function handleProfileImageUpload(): string {
        $user = AuthenticationService::getAuthenticatedUser();

        if (!$user || !isset($_FILES['profileImage'])) {
            (new Controller)->forwardRequest(['Kein Bild hochgeladen.']);
        }
        $file = $_FILES['profileImage'];
        $errors = [];

        // Validierung
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Fehler beim Hochladen.';
        }

        $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!array_key_exists($file['type'], $allowedTypes)) {
            $errors[] = 'Nur JPG und PNG erlaubt.';
        }

        // Speichern
        if (empty($errors)) {
            $ext = $allowedTypes[$file['type']];
            $targetDir = 'assets/img/user/';
            $fileName = 'user_' . $user->getId() . '.' . $ext;
            $targetPath = $targetDir . $fileName;

            // Bild speichern
            if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                $errors[] = 'Fehler beim Speichern des Bildes.';
            } else {
                // Bildpfad beim User speichern
                $user->setImage($fileName);
                UserManager::update($user);
                LogManager::log($fileName);
            }
        }

        (new Controller)->forwardRequest($errors, 'index.php?view=profile');
    }
}