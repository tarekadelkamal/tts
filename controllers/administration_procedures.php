<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
/**
 * Controller Constants
 */
define('OOZ_PROC_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_procedures');

/**
 * optimiseMySQLDatabase()
 *
 * Optimises the OneOrZero database (MySQL only).  Controller logic: optimise_mysql_database
 */
function optimiseMySQLDatabase()
{
	$sql = "SHOW TABLES FROM " . OOZ_SET_DATABASE_NAME;
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$html = '';
	while ($row = DB::fetchArray($result)) {
		$html .= OOZ_TXT_372 . ' - <strong>' . $row[0] . '</strong>';
		$sql = "OPTIMIZE TABLE $row[0]";
		DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$html .= OOZ_TXT_371;
	}
	$html .='<strong>'. OOZ_TXT_368 . '</strong>';
	// Show page
	define('OOZ_HEADING', OOZ_TXT_369);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showProcedureOptions ()
{
	// Procedure Options
	$prodecureOptions = Render::url(OOZ_PROC_BASE_URL . '&option=optimise_mysql_database', OOZ_TXT_369, 'URL');
	$tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($prodecureOptions), 'row'), $_SESSION['access_role_id'], 5);
	$html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
	// Show page
	define('OOZ_HEADING', OOZ_TXT_370);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Logic to load the appropriate template
 */
// Options are either GET or POST so combine to cover all
// $option = $_GET['option'] . $_POST['option'];
switch (@$_GET['option']) {
	case 'optimise_mysql_database' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		optimiseMySQLDatabase();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showProcedureOptions();
		break;
}

?>
