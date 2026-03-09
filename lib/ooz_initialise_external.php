<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
// Direct to setup page if the server settings do not exist
if (!file_exists('../configuration/server_settings.php')) {
	$protocol = (isset($_SERVER['HTTPS']) AND ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1)) ? 'https://' : 'http://';
	$port = ($_SERVER['SERVER_PORT']!='80') ? ':'.$_SERVER['SERVER_PORT'] : '';
	$redirectPath = str_replace('index.php', 'setup/setup.php', $protocol.$_SERVER['SERVER_NAME'] .$port. $_SERVER['PHP_SELF']);
	echo '<html><head><script type="text/javascript">';
	echo 'alert(\'We have detected that your OneOrZero IMS Server Configuration file does not exist.  Click OK to go to the Setup Management page to build your configuration file...\');';
	echo 'setTimeout("location.replace(\''.$redirectPath.'\')",0);';
	echo '</script></head>';
} else {
	// Handle server_settings.php in a special way
	if (file_exists('../configuration/server_settings.php')) {
		$settings = parse_ini_file('../configuration/server_settings.php');
		foreach($settings as $key => $value) {
			define($key, $value);
		}
		if (!defined('OOZ_SET_INSTALL_PATH')) {
			require_once '../oozfw/lib/ooz_render.class.php';
			$protocol = (isset($_SERVER['HTTPS']) AND ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1)) ? 'https://' : 'http://';
			$port = ($_SERVER['SERVER_PORT']!='80') ? ':'.$_SERVER['SERVER_PORT'] : '';
			$redirectPath = $protocol.$_SERVER['SERVER_NAME'] .$port. $_SERVER['PHP_SELF'];
			$url = Render::url($redirectPath, 'here', 'URL');
			$html .= 'You have an empty configuration/server_settings.php file or a required variable saved in this file is corrupted. Delete the configuration/server_settings.php file and click ' . $url . ' to return to the settings page to recreate the file.';
			define('OOZ_HEADING', 'Server Settings Problem');
			define('OOZ_BODY', $html);
			include('../controllers/utilities.php');
			die;
		}
	} else {
		echo "The configuration/server_settings.php was not found !";
		exit;
	}
	$imsSettingsDirectory = OOZ_SET_WRITEABLE_DIRECTORY . 'configuration/';
	$settingFileArray = array('advanced_settings.php', 'aims_settings.php', 'email_settings.php');
	foreach($settingFileArray as $file) {
		if (file_exists($imsSettingsDirectory . $file)) {
			$settings = parse_ini_file($imsSettingsDirectory . $file);
			foreach($settings as $key => $value) {
				define($key, $value);
			}
		} else {
			echo 'The '.$imsSettingsDirectory.$file.' file was not found !';
			exit;
		}
	}
	// Set our include path requirements for Zend
	ini_set('include_path', ini_get('include_path') . ':' . OOZ_SET_INSTALL_PATH . 'extensions:');
	// Set default values
	if (!defined('OOZ_SET_DEFAULT_THEME')) {
		define ('OOZ_SET_DEFAULT_THEME', 'oneorzero');
	}
	// These constants should not need to be changed
	define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw'); //OneOrZero Framework Installation Path
	define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection
	// Set required classes
	require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
	require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
	require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
	// Start session
	session_start();
	// Start output buffering as HTML headers can be modified during execution
	ob_start();
	// Override php magic quotes and and add slashes our way
	if (get_magic_quotes_gpc()) {
		// Apply stripMagicQuotes() to all data
		$_GET = Shared::stripMagicQuotes($_GET);
		$_POST =Shared::stripMagicQuotes($_POST);
		$_COOKIE = Shared::stripMagicQuotes($_COOKIE);
		$_REQUEST = Shared::stripMagicQuotes($_REQUEST);
	}
	// Apply addslashesRecursive() to all data and strip scripts
	$_GET = Shared::stripScriptsRecursive(Shared::addslashesRecursive($_GET, OOZ_SET_DB_TYPE));
	$_POST = Shared::stripScriptsRecursive(Shared::addslashesRecursive($_POST, OOZ_SET_DB_TYPE));
	
	$_COOKIE = Shared::stripScriptsRecursive(Shared::addslashesRecursive($_COOKIE, OOZ_SET_DB_TYPE));
	$_REQUEST = Shared::stripScriptsRecursive(Shared::addslashesRecursive($_REQUEST, OOZ_SET_DB_TYPE));
	// Set Timezone
	date_default_timezone_set(OOZ_SET_TIMEZONE);
	// Setup the error reporting
	ini_set('error_reporting', OOZ_SET_ERROR_REPORTING_LEVEL);
	if (OOZ_SET_ENABLE_ERROR_LOG == 'Yes') {
		// log_errors = TRUE;
		ini_set('error_log', OOZ_SET_ERROR_LOG_PATH);
		ini_set('log_errors', true);
	}
	// Ouput superglobals for OOZ_SET_DEBUG_MODE
	if (OOZ_SET_DEBUG_MODE == 'Yes') {
		echo 'POST:<br>';
		print_r($_POST);
		echo '<br>GET:<br>';
		print_r($_GET);
		echo '<br>SESSION:<br>';
		print_r($_SESSION);
		echo '<br>REQEST:<br>';
		print_r($_REQUEST);
	}
	// load language file as constants
	Render::setConstantsFromFile(OOZ_SET_INSTALL_PATH.'language/'. OOZ_SET_DEFAULT_LANGUAGE . '.lang.php');
}
?>