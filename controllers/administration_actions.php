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
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
/**
 * Controller specific constants
 */
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_actions');
/**
 * Shows secured action options
 */
function showSettingsOptions ()
{
	// Security Options
	$securityOption = Render::url(OOZ_EVE_BASE_URL . '&option=show_action_packages', OOZ_TXT_255, 'URL');
	// Secure for users for role 1 (Users) and above
	$tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 1);
	$securityOption = Render::url(OOZ_EVE_BASE_URL . '&option=show_defined_actions', OOZ_TXT_411, 'URL');
	// Secure for users for role 0 (Viewers) and above
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 1);
	$html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
	// Show page
	define('OOZ_HEADING', OOZ_TXT_128);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Creates a form with all available action packages
 */
function showactionPackages()
{
	// Setup a selection form which displays available action packages.  Selected package then shows the available actions in that package
	$form = Render::startForm(OOZ_EVE_BASE_URL . '&option=show_package_action_list', 'POST', 'actionPackages');
	//$tableRows = Render::tableData('', '', array('left'), '', 'tdcHeading', array(OOZ_TXT_250), 'row');
	// Fetch list of action packages by action package filename
	$directory = opendir(OOZ_SET_INSTALL_PATH . '/actions');
	$i = 0;
	while ($actionPackage = readdir($directory)) {
		if (is_file(OOZ_SET_INSTALL_PATH . '/actions/' . $actionPackage) AND ereg('\.actions\.php$', OOZ_SET_INSTALL_PATH . 'actions/' . $actionPackage)) {
			// Set name of file
			$actionPackageArray[$i] = str_replace('.actions.php', '', $actionPackage);
			// Set visual name removing underscore
			$displayNameArray[$i] = str_replace('_', ' ', $actionPackageArray[$i]);
			$i++;
		}
	}
	$form .= Render::menu('action_package', $actionPackageArray, $displayNameArray, '', 'formField').' ';




	//	$tableRows .= Render::tableData('', array('30%', '70%'), 'left', '' , 'tdc1', $tableData, 'row');

	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_69,'formButton');
	$form .= Render::endFormButtons($buttonArray, '2');
	$tableRows .= Render::tableData('', '', '', '' , 'tdc1', array($form), 'row');
	$html = Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_253);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showPackageactionList($actionPackage)
{
	// Setup a list of actions for the selected package
	require_once OOZ_SET_INSTALL_PATH . '/actions/' . $actionPackage . '.actions.php';
	// $actionName and $description are arrays set in the action package file
	$tableRows = '';
	$count=0;
	foreach($actionName as $descriptorName => $value) {
		// Create action URL and information for user
		$actionName = Render::url(OOZ_EVE_BASE_URL . '&option=new_action&action_package=' . $actionPackage . '&descriptor_name=' . $descriptorName, $value, 'URL');
		$description = $actionDescription[$descriptorName];
		//$tableRows .= Render::tableData('2', '', '', 'trc1', 'tdc1', array($actionName), 'row');
		$class = Render::setOddEvenClass($count, 'trc1', 'trc2');
		$tableRows .= Render::tableData('2', '', '', $class, 'search-list', array($actionName.'<p>'.$description.'</p>'), 'row');
		$count++;
	}
	$html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_253 . ' - ' . str_replace('_', ' ', $actionPackage));
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showDefinedactions ()
{
	// Get defined actions from database and create a list
	$columnArray = array('action_id', 'action_name', 'package_file', 'package_function');
	$condition = 'ORDER BY package_file ASC';
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	if (DB::numRows($result) == 0){
		$tableRows = Render::tableData('3', '', '', 'trc1', '', array(OOZ_TXT_412), 'row');
	}else{
		$i = 0;
		while ($row = DB::fetchArray($result)) {
			// Create action URL with ID to update the action
			$actionArray[] = Render::url(OOZ_EVE_BASE_URL . '&option=defined_action&action_id=' . $row['action_id'], $row['action_name'], 'URL');
			$actionArray[] = str_replace('_',' ', str_replace('.actions.php','' , $row['package_file'])).'-'.$row['package_function'];
			if ($_SESSION['access_role_id'] <=1){
				$actionArray[] = Render::url(OOZ_EVE_BASE_URL . '&option=delete_action&action_id=' . $row['action_id'], OOZ_TXT_315, 'URL','','onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')"');
				if($i == 0){
					$tableRows = Render::tableData('', '', '', '', 'tdcHeading', array(OOZ_TXT_299,OOZ_TXT_250,OOZ_TXT_388), 'row');
				}
				$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
				$tableRows .= Render::tableData('', '', '', '', $class, $actionArray, 'row');
			}else{
				if ($i == 0){
					$tableRows = Render::tableData('', '', '', '', 'tdcHeading', array(OOZ_TXT_299,OOZ_TXT_250,OOZ_TXT_388), 'row');
				}
				$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
				$tableRows .= Render::tableData('', '', '', '', $class, $actionArray, 'row');
			}
			$i++;
			unset($actionArray);
		}
	}
	$html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_83);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showDefinedaction ($actionID)
{
	// Get action details from database and open the update function
	$columnArray = array('package_function', 'action_name', 'package_file');
	$condition = "WHERE action_id = '$actionID'";
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	$functionName = 'showSetup' . $row['package_function'];
	require_once OOZ_SET_INSTALL_PATH . '/actions/' . $row['package_file'];
	// Run the function to show the update page for actions
	$functionName($actionID);
}
function deleteAction($actionID)
{
	$sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "action_definitions WHERE action_id = '$actionID'";
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	showDefinedactions();
}
/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
switch (@$_GET['option']) {
	case 'show_package_action_list' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showPackageactionList($_POST['action_package']);
		break;
	case 'show_action_packages' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showactionPackages();
		break;
	case 'new_action' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		require_once OOZ_SET_INSTALL_PATH . '/actions/' . $_GET['action_package'] . '.actions.php';
		$functionName = 'showSetup' . $_GET['descriptor_name'];
		$functionName(@$_GET['action_id']);
		break;
	case 'add_action' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		require_once OOZ_SET_INSTALL_PATH . '/actions/' . $_GET['action_package'] . '.actions.php';
		$functionName = 'addUpdate' . $_GET['descriptor_name'];
		$functionName('', true);
		break;
	case 'show_defined_actions' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showDefinedactions();
		break;
	case 'defined_action' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showDefinedaction($_GET['action_id']);
		break;
	case 'update_action' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		require_once OOZ_SET_INSTALL_PATH . '/actions/' . $_GET['action_package'] . '.actions.php';
		$functionName = 'addUpdate' . $_GET['descriptor_name'];
		$functionName($_GET['action_id'], false);
		break;
	case 'delete_action' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		deleteAction($_GET['action_id']);
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showSettingsOptions();
		break;
}
?>