<?php

use Model\BaseObject;

class Util extends BaseObject {

	public static function escape($string) : string {
		return nl2br(htmlspecialchars($string));
	}

    /**
     * GET parameter "page" adds current page to action so that a redirect
     * back to this page is possible after successful execution of POST action
     * if "page" has been set before then just keep the current value (to avoid
     * problem with "growing URLs" when a POST form is rendered "a second time"
     * e.g. during a forward after an unsuccessful POS action)
     *
     * Be sure to check for invalid / insecure page redirects!!
     *
     * @param string $action uri optional
     * @param array|null $params array key/value pairs
     * @return string
     */
	public static function action(string $action, array $params = null) : string {
		$page = isset($_REQUEST[Controller::PAGE]) ?
			$_REQUEST[Controller::PAGE] :
			$_SERVER['REQUEST_URI'];

		$res = 'index.php?' . Controller::ACTION . '=' . rawurlencode($action) . '&amp;' . Controller::PAGE . '=' .
		       rawurlencode($page);

		if (is_array($params)) {
			foreach ($params as $name => $value) {
				$res .= '&amp;' . rawurlencode($name) . '=' . rawurlencode($value);
			}
		}

		return $res;
	}


    /**
     * redirect mit optionaler url - HINWEIS - redirection attack möglich!
     *
     * @param string|null $page uri optional
     * @return never
     */
	public static function redirect(string $page = null) : never {
		if ($page == null) {
			$page = $_REQUEST[Controller::PAGE] ?? $_SERVER['REQUEST_URI'];
		}
        if (!self::isSafeRedirectTarget($page)) {
            $page = 'index.php'; // oder z. B. auf Dashboard zurück
        }
        header("Location: $page");
		exit();
	}

    private static function isSafeRedirectTarget(string $url): bool {
        // Keine externen URLs erlauben
        if (preg_match('#^(https?:)?//#i', $url)) {
            return false;
        }

        return true;
    }

    public static function buildUrlWithParams(array $params): string {
        $query = $_GET;
        foreach ($params as $key => $value) {
            $query[$key] = $value;
        }

        // Speziell für Arrays wie categoryId[]
        $queryString = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        return 'index.php?' . $queryString;
    }

    public static function showErrors(): void {
        if (!empty($_SESSION['errors'])) {
            echo '<div class="alert alert-danger"><ul class="mb-0">';
            foreach ($_SESSION['errors'] as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul></div>';
            unset($_SESSION['errors']);
        }
    }
}