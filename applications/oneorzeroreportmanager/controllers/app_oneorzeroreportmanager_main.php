<?php  
/** 
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * /*******************************************************************************
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php"; 
/**
 * Controller specific constants
 */
define('OOZ_REP_BASE_URL', 'index.php?controller=app_oneorzeroreportmanager_main');
/**
 * Initiate Application Constants
 */
Render::setConstantsFromFile(OOZ_SET_INSTALL_PATH . 'applications/oneorzeroreportmanager/language/' . OOZ_SET_LANGUAGE . '.lang.php');
/**
 * Load sub controller based on passed in GET information
 */
function subController()
{
	Render::setController(@$_GET['subcontroller'], 'app_oneorzeroreportmanager_manage', OOZ_SET_INSTALL_PATH);
}
/**
 * Creates secured navigation menu
 */
function showControllerMenu () // CR# 12201
{
	// Reports Options
	$html='<div class="side-menu corner-all">
        <div class="portal-list">
            <h2>'.APP_TXT_1.'</h2>
            <ul>';
	
	//$imageURL = Render::url('http://oneorzero.com/documentation/user_and_administrator_manual/start_here.htm', '', '',OOZ_SET_IMAGE_PATH . '05.png','','_blank');
	$URL = Render::url('http://oneorzero.com/documentation/user_and_administrator_manual/start_here.htm','<span>'.OOZ_TXT_557.'</span>', '','','','_blank');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	
    // for Maintenance Report , the user must be in the group of maintenance group
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{20}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if($row['groups']){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=4', '', '',OOZ_SET_IMAGE_PATH . '06.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=4','<span>'.OOZ_TXT_651.'</span>', '');
	
	//CR# 4014
	$URL.= Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=4014','<span>'.OOZ_TXT_666.'</span>', '');
	
    //CR# 6214
	$URL.= Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=14567','<span>Pending FCC Report</span>', '');
	
	//CR# 6214
	$URL.= Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=145671','<span>Returned From FCC</span>', '');
	
	//Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $row['report_id'], OOZ_TXT_651 , 'URL');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	}
	// for Maintenance Visit , the user must be in the group of maintenance Visit
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{40}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if($row['groups']){	
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=5', '', '',OOZ_SET_IMAGE_PATH . '07.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=5','<span>'.OOZ_TXT_652.'</span>', '');
	$html.=Render::secureReturn($imageURL.$URL, $_SESSION['access_role_id'], 5);
	
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=66','<span>'.OOZ_TXT_677.'</span>', '');
	$html.=Render::secureReturn($imageURL.$URL, $_SESSION['access_role_id'], 66);
	
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=6','<span>'.OOZ_TXT_681.'</span>', '');
	$html.=Render::secureReturn($imageURL.$URL, $_SESSION['access_role_id'], 5);
	}
	
	//$imageURL = Render::url('index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', '', '',OOZ_SET_IMAGE_PATH . '08.png');
	$URL = Render::url('index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_item_search','<span>'.OOZ_TXT_558.'</span>', '');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 3);
	
	//$imageURL = Render::url('index.php?controller=item_management_main', '', '',OOZ_SET_IMAGE_PATH . '09.png');
	$URL = Render::url('index.php?controller=item_management_main','<span>'.OOZ_TXT_559.'</span>','');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 1);
	
	//$imageURL = Render::url('index.php?controller=administration_main&subcontroller=administration_security', '', '',OOZ_SET_IMAGE_PATH . '10.png');
	$URL = Render::url('index.php?controller=administration_main&subcontroller=administration_security','<span>'.OOZ_TXT_560.'</span>','');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 1);
	
	//$imageURL = Render::url('index.php?controller=administration_main&subcontroller=administration_item_settings', '', '',OOZ_SET_IMAGE_PATH . '11.png');
	$URL = Render::url('index.php?controller=administration_main&subcontroller=administration_item_settings','<span>'.OOZ_TXT_50.'</span>','');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 1);
	

	
// for BulkUpdate SLS 
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{31}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6','<span>SLS BulkUpdate</span>', '');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	}
// for BulkUpdate Field Support Supers  
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{420}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=9','<span>'.OOZ_TXT_678.'</span>', '');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=10','<span>'.OOZ_TXT_679.'</span>', '');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	}
// for BulkUpdate Pending Fixing TE - IU
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{416}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=680','<span>'.OOZ_TXT_680.'</span>', '');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	}	
// for BulkUpdate NOC
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{4}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=7', '', '',OOZ_SET_IMAGE_PATH . '13.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=7','<span>NOC BulkUpdate</span>', '');
	$html.= Render::secureReturn($imageURL.$URL, $_SESSION['access_role_id'], 5);
	}
// for BulkUpdate CC Follow UP 
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{49}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=19', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=19','<span>BulkUpdate CC Follow UP</span>', '');
	$html.=Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	}
// for BulkUpdate CC Business Technical Support 
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{33}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20','<span>BulkUpdate CC Business Technical Support</sapn>', '');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	}
	// for BulkUpdate CC online support Support
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{407}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=11','<span>BulkUpdate CC online Support</sapn>', '');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
		
	}
	
	// SSP group
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{".SSPGroupID."}%'";
	//$sql = "SELECT group_id FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id='".SSPGroupID."'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(!empty($row['groups'])){
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id='.SSPGroupID,'<span>'.OOZ_TXT_672.'</span>', '');
	$html.=Render::secureReturn($imageURL.$URL, $_SESSION['access_role_id'], 5);
	}
		
	//for SLA report
	//$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29', '','',OOZ_SET_IMAGE_PATH . '13.png');
	$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29','<span>SLA Report</span>', '');
	$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
	
	//$tableRows = Render::tableData('', '', 'center', '', '', $cellData, 'row');
	//$html = Render::table('auto', '0', '10', '0', '', $tableRows);
	
    $html.='</div>';
	return $html;
}
/**
 * Page rendered from controller
 */
Render::renderPage('all_controllers', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED); 

?>
