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
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_file.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_xml.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
/**
 * Controller specific constants
 */
define('OOZ_SUM_BASE_URL', 'index.php?controller=app_oneorzerohelpdesk_main&subcontroller=app_oneorzerohelpdesk_manage');
/**
 * /**
 * Controller Template Wrapper Functions
 */
function showAnnouncementSummary()
{
	// Get data from database
	$columnArray = array ('id', 'subject', 'message');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'announcements', $columnArray); // Grab data from database
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$headingRow = Render::tableData('', '', 'left', '', array('tdcHeadingBottomBorder'), array (APP_TXT_6), 'row');
	$html = Render::table('98%', '0', '0', '0', '', $headingRow);
	if (DB::numRows($result) == 0) {
		$tableRows = Render::tableData('3', '', 'left', '', 'tdc1BottomBorder', array(APP_TXT_41), 'row', '', 'saved_searches');
	} else {
		$tableRows = '';
		while ($row = DB::fetchArray($result)) {
			$cellData = '<a href="' . OOZ_SUM_BASE_URL . '&option=show_announcement_item&id=' . $row['id'] . '" class="URL">' . $row['subject'] . '</a>';
			$tableRows .= Render::tableData('3', '', 'left', '', 'tdc1BottomBorder', array($cellData), 'row', '', 'announcements');
		}
	}
	$html .= Render::table('98%', '0', '0', '0', '', $tableRows);

	return $html;
}
function showHelpdeskModules(){
	$html = '';
	if (is_numeric(HELPDESK_SET_SAVED_SEARCH)) {
		$savedSearch[] = showTopTen();
		$tableRows = Render::tableData('2', array('95%'), array('center'), '', array('moduleContainer'), $savedSearch, 'row');
		$html .= Render::table('100%', '0', '0', '0', 'moduleTable', $tableRows);
	}
	if (HELPDESK_SET_SAVED_SEARCHES == 'Yes') {
		$modules[] = showSavedSearches();
	}
	if (HELPDESK_SET_ANNOUNCEMENTS == 'Yes') {
		$modules[] = showAnnouncementSummary();
	}
	if (count($modules) == 1) {
		$tableRows = Render::tableData('', array('100%'), array('center'), '', array('moduleContainer'), $modules, 'row');
		$html .= Render::table('100%', '0', '0', '0', 'moduleTable', $tableRows);
	} else {
		$i = 0;
		foreach($modules as $cell) {
			$cellData[] = $cell;
			$i++;
			if ($i == 2) {
				$tableRows = Render::tableData('', array('50%', '50%'), array('center', 'center'), '', array('moduleContainer', 'moduleContainer'), $cellData, 'row');
				$html .= Render::table('100%', '0', '0', '0', 'moduleTable', $tableRows) ;
				$i = 0;
				unset($cellData);
			}
		}
	}

	define ('OOZ_HEADING', APP_TXT_65);
	define ('OOZ_BODY', $html);
	Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showHelpdeskQuickLaunch(){
  /*$modules[]='<div class="right-side corner-all">
    <div class="breadcrumb">
        <a href="#">Application Home</a>
        <h5>Help Desk launch pad</h5>
    </div>
	<div class="title">Help Desk Launch pad</div>
	<div class="content">';*/
	$modules='<div>
    <div class="breadcrumb">
        <a href="#">Application Home</a>
        <h5>Help Desk launch pad</h5>
    </div>
	<div class="title">Help Desk Launch pad</div>
	<div class="content">';

	/*$imageURL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_saved_searches', '', 'launchURL',OOZ_SET_IMAGE_PATH . 'pad-itm-02.jpg');
	$text = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_saved_searches', APP_TXT_60, 'URLHeading'). '<br />'.APP_TXT_66;
	$tableRows = Render::tableData('', array('64px','100%'), array('left','left'), '', array('tdc1Top','tdc1Top'), array($imageURL,$text), 'row');
	$modules[] = Render::table('100%', '0', '10', '0', '', $tableRows);

	$imageURL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_quick_search', '', 'launchURL',OOZ_SET_IMAGE_PATH . 'pad-itm-03.jpg');
	$text = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_quick_search', APP_TXT_62, 'URLHeading'). '<br />'.APP_TXT_63;
	$tableRows = Render::tableData('', array('64px','100%'), array('left','left'), '', array('tdc1Top','tdc1Top'), array($imageURL,$text), 'row');
	$modules[] = Render::table('100%', '0', '10', '0', '', $tableRows);*/
	$modules.='<div class="box corner-all">
            <div class="box-content">
                <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=search_management_manage&option=show_saved_searches">View My Ticket Searches</a>
                <h4>Access specific tickets based on a search previously saved</h4>
            </div>
            <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=search_management_manage&option=show_saved_searches"><img src="themes/oneorzero/images/pad-itm-02.jpg"/></a>
        </div><div class="box corner-all">
            <div class="box-content">
                <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=search_management_manage&option=show_quick_search">Quick Ticket Search</a>
                <h4>Quickly search using ID, Title or Log Entries only</h4>
            </div>
            <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=search_management_manage&option=show_quick_search"><img src="themes/oneorzero/images/pad-itm-03.jpg"/></a>
        </div>';

	if($_SESSION['access_role_id'] < 5){
		/*$imageURL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_item_search&item_types=' . HELPDESK_SET_ITEM_TYPE, '', 'launchURL',OOZ_SET_IMAGE_PATH . 'pad-itm-04.jpg');
		$text = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_item_search&item_types=' . HELPDESK_SET_ITEM_TYPE, APP_TXT_61, 'URLHeading'). '<br />'.APP_TXT_64;
		$tableRows = Render::tableData('', array('64px','100%'), array('left','left'), '', array('tdc1Top','tdc1Top'), array($imageURL,$text), 'row');
		$modules[] = Render::table('100%', '0', '10', '0', '', $tableRows);

		$imageURL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements','', 'launchURL',OOZ_SET_IMAGE_PATH . 'pad-itm-05.jpg');
		$text = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements', APP_TXT_68, 'URLHeading'). '<br />'.APP_TXT_69;
		$tableRows = Render::tableData('', array('64px','100%'), array('left','left'), '', array('tdc1Top','tdc1Top'), array($imageURL,$text), 'row');
		$modules[] = Render::table('100%', '0', '10', '0', '', $tableRows);*/
		$modules.='<div class="box corner-all">
            <div class="box-content">
                <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=search_management_manage&option=show_item_search&item_types=1">Create A Ticket Search</a>
                <h4>Create a more complex search that can be saved if required</h4>
            </div>
            <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=search_management_manage&option=show_item_search&item_types=1"><img src="themes/oneorzero/images/pad-itm-04.jpg"/></a>
        </div>
        <div class="box corner-all">
            <div class="box-content">
                <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements">Check For Announcements</a>
                <h4>View the latest Help Desk announcements</h4>
            </div>
            <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements"><img src="themes/oneorzero/images/pad-itm-05.jpg"/></a>
        </div>';
	}

	/*$imageURL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal','', 'launchURL',OOZ_SET_IMAGE_PATH . 'pad-itm-06.jpg');
	$text = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal', APP_TXT_55, 'URLHeading'). '<br />'.APP_TXT_71;
	$tableRows = Render::tableData('', array('64px','100%'), array('left','left'), '', array('tdc1Top','tdc1Top'), array($imageURL,$text), 'row');
	$modules[] = Render::table('100%', '0', '10', '0', '', $tableRows);*/
    $modules.='<div class="box corner-all">
            <div class="box-content">
                <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal">Information Portal</a>
                <h4>Access high level Help Desk information</h4>
            </div>
            <a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal"><img src="themes/oneorzero/images/pad-itm-06.jpg"/></a>
        </div>';
	$modules.='</div>
    
<div class="clear">
</div>
</div>';
	/*$modules[]='</div>
    
<div class="clear">
</div>
</div>';*/
	//$html = '';
	/*if (count($modules) == 1) {
		$tableRows = Render::tableData('', array('100%'), array('left'), '', '', $modules, 'row');
		$html .= Render::table('33%', '0', '0', '0', '', $tableRows);
	} else {
		$i = 0;
		$moduleCount = count($modules);
		$count = 1;
		foreach($modules as $cell) {
			$cellData[] = $cell;
			$i++;
			if ($i == 3) {
				$tableRows = Render::tableData('', array('33%', '33%','33%'), array('center', 'center', 'center'), '', '', $cellData, 'row');
				$html .= Render::table('100%', '0', '0', '0', '', $tableRows) ;
				$i = 0;
				unset($cellData);
			}elseif(($moduleCount == $count) AND (count($cellData) == 2)){
				$tableRows = Render::tableData('', array('50%', '50%'), array('center', 'center'), '', '', $cellData, 'row');
				$html .= Render::table('66%', '0', '0', '0', '', $tableRows);
				unset($cellData);
			}elseif(($moduleCount == $count) AND (count($cellData) == 1)){
				$tableRows = Render::tableData('', array('100%'), array('left'), '', '', $cellData, 'row');
				$html .= Render::table('33%', '0', '0', '0', '', $tableRows);
				unset($cellData);
			}
			$count++;
		}
	}*/

	if (is_numeric(HELPDESK_SET_SAVED_SEARCH)) {
		$savedSearch[] = showTopTen();
		$tableRows = Render::tableData('2', array('95%'), array('center'), '', '', $savedSearch, 'row');
		//$html .= '<br>';
		$html .= Render::table('100%', '0', '0', '0', '', $tableRows);
	}


	define ('OOZ_HEADING', '');
	define ('OOZ_BODY', $modules);
	Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);


}
function showAnnouncementItem($id = '')
{
	// Grab data from database
	$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "announcements WHERE id='" . $id . "'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	$heading = date(OOZ_SET_DATE_FORMAT, $row[1]) . ': ' . $row[4];
	$tableRows = Render::tableData('', array('100%'), array('left'), '', array('tdc1'), array($row[2]), 'row');
	$html = Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows) ;
	define('OOZ_HEADING', $heading);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function addAnnouncement()
{
	// Add announcemnent and refresh announcements page
	$columnArray['id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'announcements', 'id');
	$columnArray['time'] = time();
	$columnArray['message'] = $_POST['message'];
	$columnArray['subject'] = $_POST['subject'];
	$columnArray['type'] = 'user';
	$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'announcements', $columnArray);
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	showAnnouncements();
}
function showAnnouncements($userID = '')
{
	// Grab data from database
	$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "announcements";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$tableRows = '';
	$html = '';
	while ($row = DB::fetchArray($result)) {
		// Only show delete to OneOrZero Administrator and above
		if ($_SESSION['access_role_id'] < 2) { // anything less than 2 is an administrator
			$editURL = '- (' . Render::url(OOZ_SUM_BASE_URL . '&option=edit_announcement&id=' . $row['id'], APP_TXT_22, 'URL') . ')';
			$deleteURL = ' (' . Render::url(OOZ_SUM_BASE_URL . '&option=delete_announcement&id=' . $row['id'], OOZ_TXT_47, 'URL','','onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')"') . ')';
		}
		$tableRows .= Render::tableData('2', '', 'left', 'tdcHeading', 'tdc1BottomBorder', array ('&nbsp;'.$row['subject'] .' ('.date(OOZ_SET_DATE_FORMAT, $row['time']).')'. @$editURL . @$deleteURL), 'row');
		$tableRows .= Render::tableData('2', '', 'left', '', 'tdc1Padded', array(str_replace("","",$row['message'])), 'row');
	}
	$html .= Render::table('100%', '0', '0', '0', '', $tableRows);
	$javascript = "";
	// Show add new announcement to managers (3) and above only
	if ($_SESSION['access_role_id'] <= 3) { // anything less than 2 is an administrator
		//$html .= '<br />';
		$html .= Render::startForm(OOZ_SUM_BASE_URL . '&option=add_announcement');
		$tableRows = Render::tableData('2', '', 'left', '', 'tdcHeadingBottomBorder', array (OOZ_TXT_344), 'column');
		$cellData[OOZ_TXT_346] = Render::textBox('subject', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField');
		$cellData[OOZ_TXT_347] = Render::textArea('message', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
		$jsFieldNameArray = "['subject']";
		$jsTestTypeArray = "['']";
		$jsErrorMsgArray = "['']";
		$jsRequiredMsgArray = "['". OOZ_TXT_547."']";
		$jsRequiredArray = "[true]";
		$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
		foreach ($cellData as $name => $field) {
			$cellData = array ($name, $field);
			$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
		}
		$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_345,'formButton',$javascript);
		$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
		$endFormButtons = Render::endFormButtons($buttonArray);
		$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($endFormButtons), 'row');
		$html .= Render::table('100%', '0', '0', '0', '', $tableRows);
	}
	define('OOZ_HEADING', APP_TXT_6);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Deletes an announcement
 *
 * @param integer $id Announcement ID
 */
function deleteAnnouncement($id)
{
	$sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "announcements WHERE id = '$id'";
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	showAnnouncements();
}
function editAnnouncement($id)
{
	$sql = "SELECT subject, message FROM " . OOZ_SET_TABLE_PREFIX . "announcements WHERE id = '$id'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	$html = Render::startForm(OOZ_SUM_BASE_URL . '&option=update_announcement');
	$tableRows = Render::tableData('2', '', 'left', '', 'tdcHeading', array (OOZ_TXT_344), 'column');
	$cellData[OOZ_TXT_346] = Render::textBox('subject', $row['subject'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$cellData[OOZ_TXT_347] = Render::textArea('message', $row['message'], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	foreach ($cellData as $name => $field) {
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
	}
	$html .= Render::hiddenField('id',$id);
	$jsFieldNameArray = "['subject']";
	$jsTestTypeArray = "['']";
	$jsErrorMsgArray = "['']";
	$jsRequiredMsgArray = "['". OOZ_TXT_547."']";
	$jsRequiredArray = "[true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_348,'formButton',$javascript);
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray, '1');
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_349);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function updateAnnouncement()
{
	// Update announcemnent and refresh announcements page
	$columnArray['message'] = $_POST['message'];
	$columnArray['subject'] = $_POST['subject'];
	$condition = "WHERE id ='{$_POST['id']}'";
	$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'announcements', $columnArray, $condition);
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	showAnnouncements();
}
/**
 * Generates a saved searches table with items such as my open items etc
 *
 * @return Saved searches table
 */
function showSavedSearches()
{
	// Get data from database and create statistics table
	// Get favourite searches
	$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE (user ='" . $_SESSION['access_user_id'] . "' OR user = 'all' OR user = 'system') AND application = 'app_oneorzerohelpdesk_main' ORDER BY search_name ASC";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$headerRow = Render::tableData('', '', 'left', '', array('tdcHeadingBottomBorder'), array (APP_TXT_5), 'row');
	$html = Render::table('98%', '0', '0', '0', '', $headerRow);
	if (DB::numRows($result) == 0) {
		$tableRows = Render::tableData('3', '', 'left', '', 'tdNavigationInsetShaded', array(APP_TXT_40), 'row', '', 'saved_searches');
	} else {
		$tableRows = '';
		while ($row = DB::fetchArray($result)) {
			//			$searchResult = DB::query($row['saved_search_sql'], DSN, OOZ_SET_SHOW_SQL);
			//			$searchCount = DB::numRows($searchResult);
			if ($row['user'] == 'all'){
				$url = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=saved_search&global=1&id=' . $row['search_id'], $row['search_name'].' ('.OOZ_TXT_408.')', 'URL');
			}else{
				$url = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=saved_search&id=' . $row['search_id'], $row['search_name'], 'URL');
			}
			//			if ($_SESSION['access_role_id'] <= 3){ //Managers and above can see count
			//				$url .= ': (<strong>' . $searchCount . '</strong>)';
			//			}
			$tableRows .= Render::tableData('3', '', 'left', '', 'tdc1BottomBorder', array($url), 'row', '', 'saved_searches');
		}
	}
	$html .= Render::table('98%', '0', '0', '0', '', $tableRows);

	return $html;
}
/**
 * Generates the top ten search results ordered by highest to lowest id
 *
 * @return Top Ten table
 */
function showTopTen()
{
/*
	//Set heading

	$tableHeadings = array(
	    //Render::secureReturn('<a href ="javascript:document.getElementById(\'top_ten\').value=\'item_id\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('APP_TXT_27', 'APP_TXT_27'). '</strong></a>', $_SESSION['access_role_id'], 4),
		Render::languageAlias('APP_TXT_27', 'APP_TXT_27'),
		Render::languageAlias('APP_TXT_95', 'APP_TXT_95'),
		Render::languageAlias('OOZ_LA_226', 'OOZ_LA_226'),
		Render::languageAlias('APP_TXT_28', 'APP_TXT_28')
		
	    );
	    
	
	
	
	$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'top_ten\');return false;"');
	$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'top_ten\');return false;"');
	$tableRows = Render::tableData(count(@$tableHeadings), '', 'left', '', 'tdcHeadingBottomBorder', array (APP_TXT_53.' - '.'Tickets'.' ('.$show.'\\'.$hide.' '.Tickets.')'), 'row');
	$tableRows .= (count(@$tableHeadings) > 0) ? Render::tableData('', '', 'left', 'tdcHeading', 'tdc1BottomBorder',@$tableHeadings , 'row') : '';
		// get ticket for logged user
		$sqlgroup = "select groups From aims_group_members Where user_id ='".$_SESSION['access_user_id']."'";
		$groupResult = DB::query($sqlgroup, DSN, OOZ_SET_SHOW_SQL);
		$groupsrow = DB::fetchArray($groupResult);
		$groupArray = explode('}-{',$groupsrow['groups']);
		
		$sql = "SELECT item_id , create_date , item_type_id , item_title FROM aims_items WHERE creator_security = '" . $_SESSION['access_user_id'] . "' 
				OR user_security = '".$_SESSION['access_user_id']."' ";
		foreach($groupArray as $group) {
		$sql.=" OR group_security = '".$group."' ";
			
		}
		$sql.=" and custom_field_3<>'closed' and custom_field_3<>'Pending Closing'";
		$sql.=" ORDER BY create_date DESC LIMIT 10";
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i = 0;
		if (DB::numRows($result) > 0){
		//while to get all logs
		while($row = DB::fetchArray($result)){
			$logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
			$attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
			$itemID = stripcslashes(stripcslashes($row['item_id']));
			$cellData[] = $itemID;
			$createdTime = date("d - m - Y",$row['create_date']);
			$cellData[] = $createdTime;
			$ticketType = ($row['item_type_id'] == '1') ? 'Trouble ticketing System' : 'Knowledge Base Article';
			$cellData[] = $ticketType;
			$cellData[] = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=show_item&item_id=' . $itemID. $logEntry.$attachments,$row['item_title'], 'URL');
			$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
			$tableRows .= Render::tableData('', '10%', 'left', $class, '', $cellData, 'row','style="display:visible;"', 'top_ten');
			//$html .= Render::table('98%', '0', '0', '0', '', $tableRows);
			$i++;
			//echo $row[0];die();
			unset($cellData);
			
		}
		}
	
		
		
		

	$html = Render::table('98%','0', '0', '0', '', $tableRows);

	return $html;
*/}
function showSearchItems($id, $userID, $rss = false)
{
	// Do a check to see if the calling user has a matching search
	$sql = "SELECT saved_search_sql, search_name FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE user = '$userID' OR user = 'all' AND search_id ='$id'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if (DB::numRows($result) > 0) {
		$html = showItems(DB::buildArray($row['saved_search_sql'], DSN, OOZ_SET_SHOW_SQL), 'create_date DESC', $rss, $row['search_name']);
		define ('OOZ_BODY', $html);
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	} else {
		// Set blank placeholder for template as there are no summary views configured
		define ('OOZ_BODY', '');
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	}
}
/**
 * showHelpdeskSettings()
 *
 * Render helpdesk settings page
 */
function showHelpdeskSettings()
{
	// Get Helpdesk Settings from file
	$settings = @parse_ini_file(OOZ_SET_WRITEABLE_DIRECTORY . 'applications/oneorzerohelpdesk/configuration/helpdesk_settings.php');
	// Get all item types
	$columnArray = array ('item_type_id', 'item_type_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$valueArray[] = $row['item_type_id'];
		$displayArray[] = $row['item_type_name'];
	}
	$fields[APP_TXT_32] = Render::menu('HELPDESK_SET_ITEM_TYPE', $valueArray, $displayArray, $settings['HELPDESK_SET_ITEM_TYPE'], 'formField');
	$columnArray = array ('item_type_id', 'item_type_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types',$columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$i = 0;
	while ($row = DB::fetchArray($result)) {
		$listValues[$i] = $row[0];
		$listDisplayValues[$i] = $row[1];
		$i++;
	}
	$fields[APP_TXT_36] = Render::multiRadio('HELPDESK_SET_SAVED_SEARCHES', array('Yes', 'No'), array(APP_TXT_42, APP_TXT_43), $settings['HELPDESK_SET_SAVED_SEARCHES'], 'No', 'formField');
	$fields[APP_TXT_38] = Render::multiRadio('HELPDESK_SET_ANNOUNCEMENTS', array('Yes', 'No'), array(APP_TXT_42, APP_TXT_43), $settings['HELPDESK_SET_ANNOUNCEMENTS'], 'No', 'formField');
	$listValues[0] = '';
	$listDisplayValues[0] = APP_TXT_52;
	$sql = "SELECT search_id, search_name FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE user = 'all' OR user = 'system' ORDER BY search_name ASC";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$i = 1;
	while ($row = DB::fetchArray($result)){
		$listValues[$i] = $row['search_id'];
		$listDisplayValues[$i] = $row['search_name'];
		$i++;
	}
	$fields[APP_TXT_51] = Render::menu('HELPDESK_SET_SAVED_SEARCH', $listValues, $listDisplayValues, $settings['HELPDESK_SET_SAVED_SEARCH'], 'formField');
	$fields[APP_TXT_57] = Render::menu('HELPDESK_SET_DEFAULT_SCREEN', array('portal','quick_launch'), array(APP_TXT_55,APP_TXT_56), $settings['HELPDESK_SET_DEFAULT_SCREEN'], 'formField');
	// Create two column table with heading
	$html = Render::startForm(OOZ_SUM_BASE_URL . '&option=update_helpdesk_settings', 'POST', 'update_helpdesk_settings');
	$tableRows = '';
	foreach ($fields as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ($name, $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
	}
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray, '1');
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', APP_TXT_31);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function updateSettings()
{
	// remove so is not added to config file
	unset ($_POST['submit_button'], $_POST['reset']);
	// Write config file based on form created in showAIMSSettings
	$header = 'OneOrZero Helpdesk Settings File - this file is generated by the OneOrZero Helpdesk.  You can update manually if desired.';
	$configurationDirectory = OOZ_SET_WRITEABLE_DIRECTORY . 'applications/oneorzerohelpdesk/configuration/';
	if (!is_dir($configurationDirectory)) {
		if (!mkdir($configurationDirectory, 0755, 1)) {
			echo 'ERROR: Could not create directory: ' . $configurationDirectory;
		}
	}
	$i = 0;
	foreach ($_POST as $key=>$value){
		if (stristr($key,'item_type_id_')){
			@$_POST['HELPDESK_SET_ITEM_TYPE'] .= ($i == 0) ? $value: ','.$value;
			unset($_POST[$key]);
		}
		$i++;
	}
	if (File::writeFileFromArray($configurationDirectory . 'helpdesk_settings.php', $header, $_POST)) {
		$message = OOZ_TXT_201;
	} else {
		$message = OOZ_TXT_203;
	}
	$html = Render::showResponse($message, Render::url(OOZ_SUM_BASE_URL . '&option=helpdesk_settings', OOZ_TXT_202, 'URL'));
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_139);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
// function to get line information from TE though Webservice
function getLineInfo(){
	define('OOZ_HEADING', APP_TXT_76);
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzerohelpdesk_manage&option=getLineInfo','POST','teform' , 'form" onsubmit="return getLineInformationTE();" onkeydown="if(event.keyCode == 13) { getLineInformationTE(); return false; }"');
	//$js = 'onclick="return ( checkNumber(\'sCityCode\') , getLineInformationTE()) ;"';
	$js = 'onclick="return getLineInformationTE() ;"';
	$class = Render::setOddEvenClass('', 'trc1', 'trc2');
	$btn= Render::formButton('button','',APP_TXT_73,'',$js);
	$cellda[] = Render::languageAlias('APP_TXT_77','APP_TXT_77').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp" .Render::textBox('sCityCode', '','5', 'formField"  id = "sCityCode');
	$cellda[] = Render::languageAlias('APP_TXT_78','APP_TXT_78')."&nbsp;&nbsp;&nbsp;".Render::textBox('sPhoneNumber', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "sPhoneNumber')."&nbsp;&nbsp;&nbsp;".$btn;
	$tRow1 = Render::tableData('', array('20%','60%'), 'left', $class, '', $cellda, 'row','', 'ticketId');
	$html .= Render::table('100%', '0', '5', '5', '', $tRow1);
	$cell[] = Render::languageAlias('APP_TXT_79','APP_TXT_79').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp" .Render::textBox('ownername', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "ownername');
	$tableRow  = Render::tableData('2', array('20%','60%'), 'left', $class, '', $cell, 'row','', 'ticketId');
	//$html .= Render::table('100%', '0', '5', '5', '', $tableRow);
	$cellE[] = Render::languageAlias('APP_TXT_80','APP_TXT_80').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp" .Render::textBox('exchangename', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "exchangename');
	$cellE[] = Render::languageAlias('APP_TXT_81','APP_TXT_81')."&nbsp;&nbsp;&nbsp;".Render::textBox('lineconnectivitydetail', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "lineconnectivitydetail');
	$tableRow .= Render::tableData('', array('40%','60%'), 'left', $class, '', $cellE, 'row','', 'ticketId');
	
	$cellL[] = Render::languageAlias('APP_TXT_82','APP_TXT_82').": &nbsp;&nbsp;&nbsp" .Render::textBox('lineconnectivity', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "lineconnectivity');
	$cellL[] = Render::languageAlias('APP_TXT_83','APP_TXT_83').": &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".Render::textBox('vascode', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "vascode');
	$tableRow .= Render::tableData('', array('20%','60%'), 'left', $class, '', $cellL, 'row','', 'ticketId');
	$cellH[] = Render::languageAlias('APP_TXT_84','APP_TXT_84').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp" .Render::textBox('hasComplains', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "hasComplains');
	$cellH[] = Render::languageAlias('APP_TXT_85','APP_TXT_85').": &nbsp;&nbsp;&nbsp;".Render::textBox('mdfinfo', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "mdfinfo');
	$tableRow .= Render::tableData('', array('20%','60%'), 'left', $class, '', $cellH, 'row','', 'ticketId');
	$cellC[] = Render::languageAlias('APP_TXT_86','APP_TXT_86').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp" .Render::textBox('linetypecode', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "linetypecode');
	$tableRow  .= Render::tableData('2', array('20%','60%'), 'left', $class, '', $cellC, 'row','', 'ticketId');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none; "id = "resultDataHolder', $tableRow);
	
	// table of loading
	$URL = Render::languageAlias('APP_TXT_87','APP_TXT_87');
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'indicator.GIF', OOZ_SET_SHOW_IMAGES);
	$tableLoading = Render::secureReturn(Render::tableData('', '', 'left', '', '', array($image . $URL), 'row', '', ''),'','');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none; "id = "loadingHolder', $tableLoading);
	
	// table of error
	$cellEr[] = Render::languageAlias('APP_TXT_88','APP_TXT_88');
	$cellEr[] = "";
	$tableError = Render::secureReturn(Render::tableData('', '', 'left', '', '', $cellEr, 'row', '', 'errorMsg'),'','');
	$html .= Render::table('100%', '0', '5', '5', '"  style = "display: none; "id = "errorHolder', $tableError);
	
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_139);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
// another TE webservice to create ticket 
// getting firstly the mapping values through using mapping function
function showMappingMenu(){
	$columnArray = array ('*');
	$condition = " WHERE fieldName = 'faultCode' ORDER BY 'key' ASC";
	//to be able to view arabic menu 
	$result = mysql_query("SET NAMES 'utf8'"); 
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'fieldsmapping', $columnArray,$condition);
	
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 	$i='0';
	while ($row = DB::fetchArray($result)) {
			
			$listValues[$i] = $row['key'];
			$listDisplayValues[$i] = $row['value'];
			$i++;
			
		}
		return Render::menu('sFaultCode', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "sFaultCode" , dir="rtl"');
}
function createTicket(){
	
	define('OOZ_HEADING', APP_TXT_76);
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzerohelpdesk_manage&option=createTicket','POST','teform' , 'form" onsubmit="return getComplainStageTE();" onkeydown="if(event.keyCode == 13) { getComplainStageTE(); return false; }"');
	$js = 'onclick="return createTicketTE();"';
	$class = Render::setOddEvenClass('', 'trc1', 'trc2');
	$btn= Render::formButton('button','action',APP_TXT_74,'',$js);
	$cellda[] = Render::languageAlias('APP_TXT_77','APP_TXT_77').":&nbsp;&nbsp;".
				Render::textBox('sCityCode', '','3', 'formField"  id = "sCityCode');
	$cellda[]=	Render::languageAlias('APP_TXT_78','APP_TXT_78').":&nbsp;&nbsp;&nbsp;".
				Render::textBox('sPhoneNumber', '','20', 'formField"  id = "sPhoneNumber');
	$cellda[] = Render::languageAlias('APP_TXT_93','APP_TXT_93').":&#160;&#160;&#160;".showMappingMenu()."&nbsp;&nbsp;";
	$cellda[]=	Render::languageAlias('APP_TXT_96','APP_TXT_96').":&nbsp;&nbsp;&nbsp;".
				Render::textArea('sComment', '','3', 'formField"  id = "sComment');
	$cellda[] = $btn;
	$tRow1 = Render::tableData('', array('15%','25%','30%','30%'), 'left', $class, '', $cellda, 'row','', 'ticketId');
	$html .= Render::table('100%', '0', '5', '5', '', $tRow1);
	// draw table for data
	$cellC[] = Render::languageAlias('APP_TXT_90','APP_TXT_90').": &nbsp;&nbsp;&nbsp" .Render::textBox('complainno', '','20', 'formField"  id = "complainno');
	$cellC[] = Render::languageAlias('APP_TXT_94','APP_TXT_94').": &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".Render::textBox('errorcode', '','20', 'formField"  id = "errorcode');
	$tableRow = Render::tableData('', array('20%','60%'), 'left', $class, '', $cellC, 'row','', 'ticketId');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none;" id = "resultDataHolder', $tableRow);
	
	// table of loading
	$URL = Render::languageAlias('APP_TXT_87','APP_TXT_87');
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'indicator.GIF', OOZ_SET_SHOW_IMAGES);
	$tableLoading = Render::secureReturn(Render::tableData('', '', 'left', '', '', array($image . $URL), 'row', '', ''),'','');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none; "id = "loadingHolder', $tableLoading);
	
	// table of error
	$cellEr[] = Render::languageAlias('APP_TXT_88','APP_TXT_88');
	$cellEr[] = "";
	$tableError = Render::secureReturn(Render::tableData('', '', 'left', '', '', $cellEr, 'row', '', 'errorMsg'),'','');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none; "id = "errorHolder', $tableError);
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_139);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
// last TE webservice 
function getComplainStage(){
	define('OOZ_HEADING', APP_TXT_76);
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzerohelpdesk_manage&option=getComplainStage','POST','teform' , 'form" onsubmit="return getComplainStageTE();" onkeydown="if(event.keyCode == 13) { getComplainStageTE(); return false; }"');
	$js = 'onclick="return getComplainStageTE();"';
	$class = Render::setOddEvenClass('', 'trc1', 'trc2');
	$btn= Render::formButton('button','action',APP_TXT_89,'',$js);
	$cellda[] = Render::languageAlias('APP_TXT_90','APP_TXT_90').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp" .Render::textBox('sComplainno', '','20', 'formField"  id = "sComplainno')."&nbsp;&nbsp;&nbsp;&nbsp;".$btn;;
	$tRow1 = Render::tableData('', array('20%','60%'), 'left', $class, '', $cellda, 'row','', 'ticketId');
	$html .= Render::table('100%', '0', '5', '5', '', $tRow1);
	
	$cellS[] = Render::languageAlias('APP_TXT_91','APP_TXT_91').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" .Render::textBox('stage', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "stage');
	$tableRow  = Render::tableData('', array('20%','60%'), 'left', $class, '', $cellS, 'row','', 'ticketId');
	//$html .= Render::table('100%', '0', '5', '5', '', $tableRow);
	
	$cellC[] = Render::languageAlias('APP_TXT_92','APP_TXT_92').":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" .Render::textBox('closecode', '',OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "closecode');
	$tableRow  .= Render::tableData('', array('20%','60%'), 'left', $class, '', $cellC, 'row','', 'ticketId');
	$html .= Render::table('100%', '0', '5', '5', '"  style = "display: none;" id = "resultDataHolder', $tableRow);
	
	// table of loading
	$URL = Render::languageAlias('APP_TXT_87','APP_TXT_87');
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'indicator.GIF', OOZ_SET_SHOW_IMAGES);
	$tableLoading = Render::secureReturn(Render::tableData('', '', 'left', '', '', array($image . $URL), 'row', '', ''),'','');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none; "id = "loadingHolder', $tableLoading);
	
	// table of error
	$cellEr[] = Render::languageAlias('APP_TXT_88','APP_TXT_88');
	$cellEr[] = "";
	$tableError = Render::secureReturn(Render::tableData('', '', 'left', '', '', $cellEr, 'row', '', 'errorMsg'),'','');
	$html .= Render::table('100%', '0', '5', '5', '"  style = " display: none; "id = "errorHolder', $tableError);
	
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_139);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
}

/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
switch (@$_GET['option']) {
	case 'show_announcement_item' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showAnnouncementItem($_GET['id']);
		break;
	case 'show_announcements' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showAnnouncements();
		break;
	case 'add_announcement' :
		Render::secureEnd($_SESSION['access_role_id'], 2);
		addAnnouncement();
		break;
	case 'edit_announcement' :
		Render::secureEnd($_SESSION['access_role_id'], 2);
		editAnnouncement($_GET['id']);
		break;
	case 'update_announcement' :
		Render::secureEnd($_SESSION['access_role_id'], 2);
		updateAnnouncement();
		break;
	case 'delete_announcement' :
		Render::secureEnd($_SESSION['access_role_id'], 2);
		deleteAnnouncement($_GET['id']);
		break;
	case 'show_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showSearchItems($_GET['id'], $_SESSION['access_user_id'], $_GET['rss']);
		break;
	case 'helpdesk_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showHelpdeskSettings();
		break;
	case 'update_helpdesk_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings();
		break;
	case 'show_quick_launch' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showHelpdeskQuickLaunch();
		break;
	case 'show_portal' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showHelpdeskModules();
		break;
	case 'getLineInfo' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		getLineInfo();
		break;
	case 'createTicket' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		createTicket();
		break;
	case 'getComplainStage' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		getComplainStage();
		break;
	default;
	if (OOZ_HDESK_CONFIGURED == true){
		if (HELPDESK_SET_DEFAULT_SCREEN == 'portal'){
			showHelpdeskModules();
		}else{
			showHelpdeskQuickLaunch();
		}
	}else{
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showHelpdeskSettings();
	}
}
?>