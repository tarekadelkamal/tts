<?php
/**
 *
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
/**
 * Controller specific constants
 */
define('OOZ_POR_BASE_URL', 'index.php?controller='.$_GET['controller'].'&subcontroller=administration_portal');
/**
 * Shows administrative portal information
 *
 */
function showAdminPortal (){

	// User Information
	/*$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE role = '0'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$oozGlobalAdminCount = DB::firstResult($result);
	$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE role = '1'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$oozAdminCount = DB::firstResult($result);
	$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE role = '2'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$adminCount = DB::firstResult($result);
	$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE role = '3'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$managerCount = DB::firstResult($result);
	$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE role = '4'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$userCount = DB::firstResult($result);
	$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE role = '5'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$viewerCount = DB::firstResult($result);
	$userRow = Render::tableData('2', '', 'left', '', array('tdcHeadingBottomBorder'), array (OOZ_TXT_428), 'row');
	$userRow .= Render::tableData('', array('50%','50%'), array('left','left'), '', array('tdc2','tdc2'), array (OOZ_TXT_430.': <strong>' .$oozGlobalAdminCount.'</strong>',OOZ_TXT_431.': <strong>' .$oozAdminCount.'</strong>'), 'row');
	$userRow .= Render::tableData('', array('50%','50%'), array('left','left'), '', array('tdc2','tdc2'), array (OOZ_TXT_432.': <strong>' .$adminCount.'</strong>',OOZ_TXT_433.': <strong>' .$managerCount.'</strong>'), 'row');
	$userRow .= Render::tableData('', array('50%','50%'), array('left','left'), '', array('tdc2','tdc2'), array (OOZ_TXT_434.': <strong>' .$userCount.'</strong>',OOZ_TXT_435.': <strong>' .$viewerCount.'</strong>'), 'row');
	$html = Render::table('100%', '0', '0', '0', '', $userRow);
	$sql = "SHOW TABLE STATUS";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$fragmentated = 'No';
	$databaseSize = '';
	while($row = mysql_fetch_array($result)){
		$databaseSize = $databaseSize + ($row['Data_length']+$row['Index_length']);
		if ($row['Data_free'] > 0 AND ($row['Data_free'] > ($row['Data_length'] * 0.2))){//20% fragmentation
			$fragmentated = 'Yes';//Override
		}
	}
	$dataInfoRow = Render::tableData('2', '', 'left', '', array('tdcHeadingBottomBorder'), array (OOZ_TXT_437), 'row');
	$dataInfoRow .= Render::tableData('', array('50%','50%'), array('left','left'), '', array('tdc2','tdc2'), array (OOZ_TXT_439.': <strong>'.round($databaseSize/1024,2).'</strong>',OOZ_TXT_438.': <strong>'.$fragmentated.'</strong>'), 'row');
	$sql = "SELECT COUNT(*) FROM " . OOZ_SET_TABLE_PREFIX . "items";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$rowCount = DB::firstResult($result);
	$dataInfoRow .= Render::tableData('', array('50%','50%'), array('left','left'), '', array('tdc2','tdc2'), array (OOZ_TXT_440.': <strong>'.$rowCount.'</strong>',OOZ_TXT_441.': <strong>'.count(glob(OOZ_SET_ATTACHMENTS_PATH.'*')).'</strong>'), 'row');
	$html .= Render::table('100%', '0', '0', '0', '', $dataInfoRow);
	$portalRow = Render::tableData('', array('90%'), array('center'), '', array('moduleContainer'), array($html), 'row');
	$portalHTML = Render::table('100%', '0', '0', '0', '', $portalRow);
	*/
	// Show page
	define('OOZ_HEADING', OOZ_TXT_429);
	define('OOZ_BODY', $portalHTML);
	Render::renderPage('all_actions_center',  OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
switch (@$_GET['option']) {
	default :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showAdminPortal();
		break;
}
?>