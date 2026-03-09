<?php
/**
 * Controller page for OneOrZero security management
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
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_xml.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
require_once OOZ_SET_INSTALL_PATH .'/controllers/search_management_manage.php';
require_once('controllers/nusoap.php');


/**
 *
 * This routine will double check that the ID's are for knowledgebase items and if they are update
 * the database to say that they have been returned
 *
 * @param $knowledgeIds
 * @return none
 */
function updateKnoweldgeCount($knowledgeIds) {

	foreach ($knowledgeIds as $values) {
		if (substr($values,-1) == '*') {
			$values = substr($values,0,-1);
			$validId = false;
			if (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'items','WHERE item_id =' . $values . ' AND item_type_id = ' . APP_COUNT_ITEM_TYPE,DSN, OOZ_SET_SHOW_SQL)) {
				$validId = true;
			}
		} else {
			$validId = True;
		}
		$event_id = (isset($_GET['event_id'])) ? $_GET['event_id'] : '';
		$selectionCriteria = 'WHERE item_id =' . $values . ' AND event_id = "' . $event_id . '"';
		if ($validId == True) {
			if (DB::sqlLookup(OOZ_SET_TABLE_PREFIX .'system_log',$selectionCriteria,DSN, OOZ_SET_SHOW_SQL)) {
				$sql = 'UPDATE ' . OOZ_SET_TABLE_PREFIX . 'system_log SET event_counter = event_counter + 1 ' . $selectionCriteria;
			} else {
				unset($columnArray);
				$columnArray['item_id'] = $values;
				$columnArray['create_date'] = time();
				$columnArray['event_counter'] = 1;
				$columnArray['event_id'] = $event_id;
				$columnArray['security_id'] = $_SESSION['access_user_id'];
				$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX .'system_log',$columnArray);
				unset($columnArray);
			}
			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		}
	}
}
/**
 * showQuickSearch()
 */
function showQuickSearch()
{
	header("Location: new/index.php/static_pages/Search_tickets");  
    die("quick search");  
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=quick_search');
	$form = Render::menu('search_type', array('item_id','custom_field_25','custom_field_22','custom_field_45','custom_field_9') , array('Ticket Number', 'DSL Phone','Account Number','User Name','Domain Name') , '', 'formField') . ' ';
	$form .= Render::textBox('search_value', '', '20', 'formField') . ' ';
	$jsFieldNameArray = "['search_value']";
	$jsTestTypeArray = "['']";
	$jsErrorMsgArray = "['']";
	$jsRequiredMsgArray = "['". OOZ_TXT_206."']";
	$jsRequiredArray = "[true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$html .= Render::hiddenField('search','Search');
	$html .= Render::hiddenField('sortOrder','DESC');
	$html .= Render::hiddenField('sort_field','sort_item_id');
	$buttonArray[] = Render::formButton('submit','search',OOZ_TXT_3,'formButton margin-lt',$javascript);
	$form .= Render::endFormButtons($buttonArray);
	$tableRows = Render::tableData('', array('100%'), array('left'), '', array('tdc1'), array($form), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows) ;
	// Show page
	define('OOZ_HEADING', OOZ_TXT_376);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showGroupSearch()
{
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=quick_Group_search');
	// Show Query Option
	$columnArray = array('group_id', 'group_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$groupValue[] = $row['group_id'];
		$groupName[] = $row['group_name'];
	}
	
	
	$sql ="SELECT  menu_value FROM  `aims_custom_field_menu_values` WHERE  `custom_field_id` =3";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		if($row['menu_value']!='Closed')
		$status[] = $row['menu_value'];
	}
	
	$boolarray=array('','No','Yes');
	
	$html .=Render::tableData('', array('30%','30%','20%','20%'), array('left','left','left','left'),'', 'tdc1',array('Group:&nbsp;'.Render::menu('GroupId' , $groupValue, $groupName,'formField',''),'Status:&nbsp;'.Render::menu('status' , $status, $status, 'formField',''),'Is business :&nbsp;'.Render::menu('Isbusiness' , $boolarray, $boolarray,'formField',''),'Is Premium:&nbsp;'.Render::menu('IsPremium' , $boolarray, $boolarray, 'formField','')), 'row',' Valign="top" ');
	$html .= Render::hiddenField('search','Search');
	$html .= Render::hiddenField('sortOrder','DESC');
	$html .= Render::hiddenField('sort_field','sort_item_id');
	$buttonArray[] = Render::formButton('submit','search',OOZ_TXT_3,'formButton',$javascript);
	$form .= Render::endFormButtons($buttonArray);
	$tableRows = Render::tableData('', array('100%'), array('left'), '', array('tdc1'), array($form), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows) ;
	// Show page
	define('OOZ_HEADING', 'Group Search');
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}



/**
 * Shows a list of items defined by item id, filtered by specific item where applicable
 *
 * @param integer $itemIDArray Item ID array
 * @param integer $itemID Item ID to show specifically - must exist in array
 * @param string $orderSQL Order by clause
 * @param $userID User ID
 */
function showItems($itemIDArray,$insql, $itemID = '', $orderSQL = '', $userID, $savedSearch='')
{
    if ((@$_GET['option'] != 'show_search_results')){
		unset($_SESSION['item_search_sql']);
}
  
	$knowledgeArticlesArray = array();
	if (is_array($itemIDArray)){
		$columnArray = array();
		$headTitle = array();
		$headFields = array();
		if ($savedSearch != '') {
			
						$columnArray=array('item_id','item_title','custom_field_3','custom_field_19','custom_field_22','custom_field_25','custom_field_45','custom_field_18','create_date','item_type_id','creator_security','user_security','custom_field_31');
						/*
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_title\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_3\'; document.repform.submit()" class="URL"><strong>Status</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_19\'; document.repform.submit()" class="URL"><strong>Product</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_22\'; document.repform.submit()" class="URL"><strong>Account Number</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_25\'; document.repform.submit()" class="URL"><strong>Phone</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_28\'; document.repform.submit()" class="URL"><strong>Mobile</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_45\'; document.repform.submit()" class="URL"><strong>user Name</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_18\'; document.repform.submit()" class="URL"><strong>Problem</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'create_date\'; document.repform.submit()" class="URL"><strong>' . OOZ_TXT_225 . '</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_type_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226') . '</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'creator_security\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551') . '</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'user_security\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269') . '</strong></a>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_36\'; document.repform.submit()" class="URL"><strong>Reseller Name</strong></a>', $_SESSION['access_role_id'], 4);
						*/
						$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>Status</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>Product</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>Account Number</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>Phone</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>user Name</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>Problem</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>' . OOZ_TXT_225 . '</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226') . '</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551') . '</strong>', $_SESSION['access_role_id'], 4);
						$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269') . '</strong>', $_SESSION['access_role_id'], 4);
                        // CR# 4351
                        $headTitle[] = Render::secureReturn('<strong>DSL Exchange</strong>', $_SESSION['access_role_id'], 4);
						
				
		} else {
			//build POSTed search hading
			if (is_array($_POST)) {
				foreach($_POST as $key => $value) {
					if (substr($key,0,4)== "disp") {
						$columnArray[] = substr($key,5);
						$columnArray [] = ('group_security');
						$headFields[] = $key;
						if($_POST['sortOrder']=='DESC')
							  $newVal='ASC';
							 else
							  $newVal='DESC';
						
						if (substr($key,5,6) == "custom") {
							$tmpvars = explode("_",$key);
							$headsql = "SELECT custom_field_name FROM " . OOZ_SET_TABLE_PREFIX . "custom_fields WHERE custom_field_id = " . $tmpvars[count($tmpvars) - 1];
							$headresult = DB::query($headsql, DSN, OOZ_SET_SHOW_SQL);
							//$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'sort_field\');fieldArray[0].value=\'sort_custom_field_' . $tmpvars[count($tmpvars) - 1] . '\'; var fieldArray1 = document.getElementsByName(\'sortOrder\');fieldArray1[0].value=\''.$newVal.'\'; document.repform.submit()" class="URL"><strong>' . DB::firstResult($headresult) . '</strong></a>', $_SESSION['access_role_id'], 4);
							$headTitle[] = Render::secureReturn('<strong>' . DB::firstResult($headresult) . '</strong>', $_SESSION['access_role_id'], 4);
							unset($tmpvars);
						} else {
							
							switch($key) {
								case 'disp_item_id':
									//$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'sort_field\');fieldArray[0].value=\'sort_item_id\'; var fieldArray1 = document.getElementsByName(\'sortOrder\');fieldArray1[0].value=\''.$newVal.'\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong></a>', $_SESSION['access_role_id'], 4);
									$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong>', $_SESSION['access_role_id'], 4);
									break;
								case 'disp_item_title':
									//$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'sort_field\');fieldArray[0].value=\'sort_item_title\';var fieldArray1 = document.getElementsByName(\'sortOrder\');fieldArray1[0].value=\''.$newVal.'\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong></a>', $_SESSION['access_role_id'], 4);
									$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong>', $_SESSION['access_role_id'], 4);
									break;
								case 'disp_create_date':
									//$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'sort_field\');fieldArray[0].value=\'sort_create_date\'; var fieldArray1 = document.getElementsByName(\'sortOrder\');fieldArray1[0].value=\''.$newVal.'\'; document.repform.submit()" class="URL"><strong>' . OOZ_TXT_225 . '</strong></a>', $_SESSION['access_role_id'], 4);
									$headTitle[] = Render::secureReturn('<strong>' . OOZ_TXT_225 . '</strong>', $_SESSION['access_role_id'], 4);
									break;
								case 'disp_item_type_id':
									//$headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'sort_field\');fieldArray[0].value=\'sort_item_type_id\'; var fieldArray1 = document.getElementsByName(\'sortOrder\');fieldArray1[0].value=\''.$newVal.'\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226') . '</strong></a>', $_SESSION['access_role_id'], 4);
									$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226') . '</strong>', $_SESSION['access_role_id'], 4);
									break;
								case 'disp_creator_security':
									$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551') . '</strong>',$_SESSION['access_role_id'], 4);
									break;
								case 'disp_user_security':
									$headTitle[] = Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269') . '</strong>',$_SESSION['access_role_id'], 4);
									break;
								case 'disp_areacode':
									$headTitle[] = Render::secureReturn('<strong>Area Code</strong></a>', $_SESSION['access_role_id'], 4);
									break;

									
							}
						}
					}
				}
			}
		}
		// Override item id list if a specific id has been requested
		if ($itemID != '') {
			if (itrue){
				$condition = "WHERE item_id = '$itemID'";
			}else{
				$condition = "WHERE item_id = ''";//don't return any, we aren't allowed to see it
			}
		} else {
			if (isset($_POST['pageset']) && $_POST['pageset'] !=1) {
			$i = (($_POST['pageset'] - 1) * OOZ_SET_ITEMS_PAGE);
			}
			else
			{
			$i = 0;
			}
			// handle empty arrays (i.e. no result returned)
			
		   
			if (!is_array($itemIDArray)) {
				$condition = "WHERE item_id = ''";
			} else {
				$condition =' Where 1!= 1 ';
				for ($j=$i;$j<($i+100);$j++) {
							$condition .= " OR item_id = '".$itemIDArray[$j]."'";
						
				}
			}
		}
		//If no condition exists set one to return no items
		if (!isset($condition)){
			$condition = "WHERE item_id = ''";
		}
		if($_POST['countrecs']=='')
		$countrecs =count($itemIDArray);
		else
		$countrecs =$_POST['countrecs'];
		
		if(($countrecs / OOZ_SET_ITEMS_PAGE) > 1)
		   $countBoolean=1;
		  else
		    $countBoolean=0;
		
		if ($orderSQL != '') {
			$condition .= " ORDER BY $orderSQL";
		}else{
			//make query with id 11 get result by oldest tickets first
			if($_GET['id'] !='11')
			{
				$condition .= " ORDER BY item_id DESC";
				$orderSQL = "item_id DESC";
			}
		}
		
		
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		if (isset($_SESSION['item_search_sql'])){
			$origSQL = $_SESSION['item_search_sql'];
			$origSQL = str_replace("\'","'",$origSQL);
			$condition = '';
			
		} else {
			$origSQL = $sql;
		}

		if (isset($_POST['currsort']) && trim($_POST['currsort'] != "")) {
			if ($_POST['currsort'] == substr($currsort,0,strpos($currsort," "))) {
				$newsort = (strpos($currsort,"DESC") == 0) ? $currsort . " DESC " : $_POST['currsort'] . " ";
			} else {
				$newsort = (strpos($currsort,"DESC") == 0) ? $_POST['currsort'] . " DESC " : $_POST['currsort'] . " ";
			}
		}
		
			$origSQL = str_replace("ORDER BY " . $currsort,"ORDER BY " . $newsort,$origSQL);
		

		// Create Table and populate with data (and formatting)
		// Set required style info
		$headHtml = "";
		if ($countrecs >= 1) {
			$tableHeadings = array();
			foreach($headTitle as $key => $value) {
				$tableHeadings[] = $value;
				$headHtml .= Render::hiddenField($headFields[$key],$headFields[$key]);
			}
			$tableHeadings[] = OOZ_TXT_388;
		} else {
			$tableHeadings = array(Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102'),Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84'),OOZ_TXT_225,Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226'),OOZ_TXT_388);
		}

		$tableRows = Render::tableData('', '', 'left', 'tdcHeading', '', $tableHeadings, 'row');
		$i = 0;
		$countUpdate = (defined('APP_COUNT_ITEM_TYPE')) ? '&event_id=view_item' : '';
		if (DB::numRows($result) > 0) {
			$itemTypeID = '';
			while ($row = DB::fetchArray($result)) {
				foreach ($columnArray as $value) {
					switch ($value){
						case 'item_id':
							$cellData[] = $row['item_id'];
							break;
						case 'item_title':
							if ($row['item_title'] == '') {
								$title = OOZ_TXT_357;
							} else {
								$title = $row['item_title'];
							}
							$logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
							$attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
							///////////////////////////////////////// 
							//// CR// 2058, TTS Integration with IVR
							//// By Hassan on December 9th, 2012/////
							/////////////////////////////////////////
							 $newURL='';
							 if($_POST['callerID']!='')
							 {
							  $newURL='&callerID='.$_POST['callerID'];
							 }
							
							 if($_POST['VDN']!='')
							 {
							  $newURL.='&VDN='.$_POST['VDN'];
							 }
							////////////////////////////////////////////
							/////////// End of CR# 2058/////////////////
							//////////////////////////////////////////// 	 
//							$cellData[] = '<a href ="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=show_item&&item_id=' . $row[0] . $logEntry . $attachments. $countUpdate .$newURL. '" class="URL" dir="auto">' . $title . '</a>';
							$cellData[] = '<a href ="new/index.php/tickets/edit_ticket?ticket_id=' . $row[0] .'" class="URL" dir="auto">' . $title . '</a>';
							break;
						case 'create_date':
							$cellData[] = date(OOZ_SET_DATE_FORMAT, $row['create_date']);
							break;
						case 'item_type_id':
							if ($itemTypeID != $row['item_type_id']){  // We don't need to recheck as the last check was for the same item type id
								$tmpcolumnArray = array ('item_type_name');
								$condition = "WHERE item_type_id = '" . $row['item_type_id'] . "'";
								$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $tmpcolumnArray, $condition);
								$itemTypeResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
								$itemTypeRow = DB::fetchArray($itemTypeResult);
								$itemTypeName = $itemTypeRow['item_type_name']; //We set this so we can use it later if the next check is the same item type
								$cellData[] = $itemTypeName;
								$itemTypeID = $row['item_type_id'];
							} else {
								$cellData[] = $itemTypeName;
							}
							break;

						case 'creator_security':
							$creatorColumnArray = array ('user_name');
							$condition = "WHERE user_id = '" . $row['creator_security'] . "'";
							$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $creatorColumnArray, $condition);
							$creatorResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
							$creatorRow = DB::fetchArray($creatorResult);
							$cellData[] = $creatorRow['user_name'];
							break;

						case 'user_security':
							$userColumnArray = array ('user_name');
							$condition = "WHERE user_id = '" . $row['user_security'] . "'";
							$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $userColumnArray, $condition);
							$userResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
							$userRow = DB::fetchArray($userResult);
							$cellData[] = $userRow['user_name'];
							break;
						case 'custom_field_3':
							$status = $row['custom_field_3'];
						    $cellData[]=$row['custom_field_3'];
							break;
						case 'custom_field_19':
							$product = $row['custom_field_19'];
						    $cellData[]=$row['custom_field_19'];
							break;
						case 'group_security':
							$group=$row['group_security'];
							break;
						default:
							$urlColumnArray = array ('field_type','data');
							$condition = "WHERE custom_field_id = '" .    str_replace('custom_field_','',$value) . "'";
							$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $urlColumnArray, $condition);
							$urlResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
							$urlRow = DB::fetchArray($urlResult);
							if ($urlRow['field_type'] == 'URL'){
								if ($row[$value] != ''){
									$http = (!stristr($value,'http') AND !stristr($value,'https')) ? 'http://' : '';
									$cellData[] = Render::url($http.$row[$value] , $row[$value], 'URL','','','_blank');
								}else{
									$cellData[] = $row[$value];
								}
							}elseif ($urlRow['field_type'] == 'dynamicURL'){
								if ($row[$value] != ''){
									$cellData[] = Render::url(str_replace('{-INSERT-}',$row[$value],$urlRow['data']),$row[$value],'URL','','','_blank');
								}else{
									$cellData[] = $row[$value];
								}
							}else{
								$cellData[] = $row[$value];
							}
					}
				}
				// Record items returned if Knowledgebase or unknown
				if (defined('APP_COUNT_ITEM_TYPE')) {
					if (isset($row['item_type_id']) && $row['item_type_id'] == APP_COUNT_ITEM_TYPE) {
						$knowledgeArticlesArray[] = $row['item_id'];
					}
					if (! isset($row['item_type_id'])) {
						$knowledgeArticlesArray[] = $row['item_id'] . '*';
					}
				}
//				$action = Render::secureReturn('<a href ="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=get_Logs&id=' . $row[0] . '" class="URL">' . OOZ_TXT_246 . '</a>', $_SESSION['access_role_id'], 4);
				$action = Render::secureReturn('<a href ="new/index.php/logs/core_log/get_all_ticket_logs?ticket_id=' . $row[0] . '" class="URL">' . OOZ_TXT_246 . '</a>', $_SESSION['access_role_id'], 4);
				//if($row['custom_field_3']!='Closed') //CR# 12201
//				$action .= Render::secureReturn(' - <a href="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=show_attachments&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_389 . '</a>', $_SESSION['access_role_id'], 4);
				$action .= Render::secureReturn(' - <a href="new/index.php/tickets/attach_file/attach?ticket_id=' . $row[0] . '" class="URL">' . OOZ_TXT_389 . '</a>', $_SESSION['access_role_id'], 4);
				//$action .= Render::secureReturn(' - <a href="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=change_security&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_28 . '</a>', $_SESSION['access_role_id'], 3);
				//$action .= Render::secureReturn(' - ' . Render::url('index.php?controller=full_page_view&option=print_item&item_id=' . $row[0] , OOZ_TXT_625, 'URL','','','_blank'), $_SESSION['access_role_id'], 5);
				if( $_SESSION['access_role_id'] == '1')
				{
					$action .= Render::secureReturn(' - <a href ="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=delete_item&item_id=' . $row[0] . '" class="URL" onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')">' . OOZ_TXT_315 . '</a>', $_SESSION['access_role_id'], 2);
				}
				$action .= "- <A href='' target=myWindow onclick='OpenPopUpWindow(\"index.php?controller=". $_GET['controller'] . "&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=&id=".$row['item_id']."&account=".$row['custom_field_22']."\");return false;' >Log At. Speed</A>";
				$cellData[] = $action;
				
				$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
				if($status=='Closed'){
					$tableRows .= Render::tableData('', '', 'left', 'block', '', $cellData, 'row','');
				}else{
					if($product=='Wi-Fi')
					$tableRows .= Render::tableData('', '', 'left', 'trcY', '', $cellData, 'row');
					else if($product=='FTTH')
					$tableRows .= Render::tableData('', '', 'left', 'trcO', '', $cellData, 'row');
					
					else
					$tableRows .= Render::tableData('', '', 'left', $class, '', $cellData, 'row');
				}
				
				$i++;
				unset($cellData, $action);
			}
		} else {
			$tableRows .= Render::tableData('5', '', 'left', '', 'tdc1', array(OOZ_TXT_115), 'row');
		}
		$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=show_search_results','POST','repform');
		$html .= Render::table('100%', '0', '2', '2', '', $tableRows);
		unset($tableRows,$cellData);
		 
		if ($countBoolean) {
		
			$pageset = (isset($_POST['pageset'])) ? $_POST['pageset'] : 1;
			
			if ($pageset > 1) {
				
				$cellData[0] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'pageset\');fieldArray[0].value--; document.repform.submit()" class="URL"><strong><< Prev </strong></a>', $_SESSION['access_role_id'], 5);
			} else {
				$cellData[0] = "";
			}
			
			$istart = max(1,($pageset - 3));
			$iend = max(6,$pageset + 3);
			$iend = ($iend > (int)(($countrecs / OOZ_SET_ITEMS_PAGE) + 1)) ? (int)($countrecs / OOZ_SET_ITEMS_PAGE) + 1 : $iend;
			if ($istart > 1 && $iend - $istart < 6) {
				$istart = max($iend - 6,1);
			}
			for ($i = $istart; $i <= $iend; $i++) {
				if ($i == $pageset) {
					$cellData[0] .= "<strong> $i </strong>";
				} else {
					$cellData[0] .= Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'pageset\');fieldArray[0].value=' . $i . '; document.repform.submit()" class="URL"><strong> ' . $i . ' </strong></a>', $_SESSION['access_role_id'], 5);
				}
			}
			if ($pageset == $iend) {
				$cellData[0] .=  "";
			} else {
				$cellData[0] .= Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'pageset\');fieldArray[0].value++; document.repform.submit()" class="URL"><strong> Next >></strong></a>', $_SESSION['access_role_id'], 5);
			}
			$cellData[0] .=  ' ('.$countrecs.' '.OOZ_TXT_655.')';
			$tableRows = Render::tableData('','','','','msg',$cellData,'row');
			$html .= Render::table('100%','0','1','0','',$tableRows);
			$html .= Render::hiddenField('pageset',$pageset);
		}else{
			$cellData[0] =  ' ('.$countrecs.' '.OOZ_TXT_655.')';
			$tableRows = Render::tableData('','','','','msg',$cellData,'row');
			$html .= Render::table('100%','0','1','0','',$tableRows);
		}
		if($savedSearch!="")
		{
		$html .= Render::hiddenField('currsort','');
		$html .= Render::hiddenField('sortOrder','DESC');
		$html .= Render::hiddenField('sort_field','sort_item_id');	
		$html .= Render::hiddenField('sort_field','sort_item_id');
		
		$html .= Render::hiddenField('disp_item_id','disp_item_id');
		$html .= Render::hiddenField('disp_item_title','disp_item_title');
                $html .= Render::hiddenField('disp_custom_field_3','disp_custom_field_3');
                // CR# 4351
		$html .= Render::hiddenField('disp_custom_field_19','disp_custom_field_19');
                $html .= Render::hiddenField('disp_custom_field_22','disp_custom_field_22');
                $html .= Render::hiddenField('disp_custom_field_25','disp_custom_field_25');
                $html .= Render::hiddenField('disp_custom_field_28','disp_custom_field_28');
                $html .= Render::hiddenField('disp_custom_field_45','disp_custom_field_45');
                $html .= Render::hiddenField('disp_custom_field_18','disp_custom_field_18');
		$html .= Render::hiddenField('disp_create_date','disp_create_date');
                $html .= Render::hiddenField('disp_item_type_id','disp_item_type_id');
		$html .= Render::hiddenField('disp_creator_security','disp_creator_security');
		$html .= Render::hiddenField('disp_user_security','disp_user_security');
		$html .= Render::hiddenField('disp_custom_field_36','disp_custom_field_36');
                $html .= Render::hiddenField('disp_custom_field_31','disp_custom_field_31');
		}
		else
		{
		$html .= Render::hiddenField('currsort','');
		$html .= Render::hiddenField('sortOrder',$_POST['sortOrder']);
		$html .= Render::hiddenField('sort_field',$_POST['sort_field']);
		}
		
		$html .= Render::hiddenField('sess',htmlentities($insql,ENT_COMPAT, 'UTF-8'));
		$_SESSION['item_search_sql'] = $insql;
		$html .= Render::hiddenField('search',@$pageset);
		$html .= Render::hiddenField('countrecs',$countrecs);
		$html .= Render::hiddenField('search_type',$_GET['option']);
		$html .= $headHtml;
		$html .= '</form>';
	}else{
		$tableHeadings = array (Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102'),Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84'),OOZ_TXT_225,Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226'),OOZ_TXT_388);
		$tableRows = Render::tableData('', '', 'left', '', 'tdc1', array($tableHeadings), 'row');
		$tableRows = Render::tableData('5', '', 'left', '', 'tdc1', array(OOZ_TXT_115), 'row');
		$html = Render::table('100%','0','1','0','',$tableRows);

	}
	if (defined('APP_COUNT_ITEM_TYPE') && count($knowledgeArticlesArray) > 0) {
		updateKnoweldgeCount($knowledgeArticlesArray);
	}
	
	$columnArrayExport ='i.item_id, item_title,custom_field_3,custom_field_19,custom_field_22,custom_field_25,custom_field_28,custom_field_45,custom_field_18,FROM_UNIXTIME(create_date),item_type_id,u.user_name,u1.user_name,custom_field_36,custom_field_31,cs.customer_segment_name';
	$exportTitleArray= array ('ID','Ticket Title','status','Product','Account Number','ADSL Phone','Mobile','User Name','Problem','Date Created','Item Type	','Creator','Ticket Manager','Reseller Name','Exchange','Customer Segment');
    $exportsql='select '.$columnArrayExport.' '.stristr ($insql,'from ');
	$exportsql=str_ireplace("I", "i", $exportsql);
	$exportsql=str_ireplace(" FROM aims_items i", " FROM aims_items", $exportsql);
    $exportsql=str_ireplace(" FROM aims_items", " FROM aims_items i LEFT JOIN aims_users u ON i.creator_security=u.user_id Left JOIN aims_users u1 ON i.user_security=u1.user_id LEFT JOIN customer_segment cs ON i.customer_segment = cs.customer_segment_id", $exportsql);
	$exportsql=$exportsql.' LIMIT 600';
    //echo '========================='.$exportsql.'================================';
    $_SESSION['SQL']=$exportsql;
    $_SESSION['exportTitle']=$exportTitleArray;
    $html.= Render::formButton('button','exportToExcel',"Export To Excel",'formButton btn','onclick=window.open(\'exportExcel.php\')');
	$heading = (defined('SEARCH_NAME')) ? SEARCH_NAME : Render::languageAlias('OOZ_LA_44', 'OOZ_TXT_44');
	// CR# 2058 
	($_POST['createButton']=='yes')?$createButton='&nbsp;&nbsp;&nbsp;&nbsp;'.Render::formButton('button','exportToExcel',"Create New Ticket ",'formButton btn','onclick=window.open(\'index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item_types&default_item_type=1&ADSLPhone='.$_POST['search_value'].'&areaCode='.$_POST['areaCode'].'&callerID='.$_POST['callerID'].'&by=search&VDN='.$_POST['VDN'].'\',\'_self\')'):$createButton='';
	define('OOZ_HEADING', $heading.$createButton);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function quickSearch()
{
	// Takes criteria from quick search field and returns items
	$_POST['disp_item_id'] = "disp_item_id";
	$_POST['disp_item_title'] = "disp_item_title";
	$_POST['disp_custom_field_19'] = "disp_item_title";
	$_POST['disp_custom_field_18'] = "disp_item_title";
	$_POST['disp_create_date'] = "disp_create_date";
	$_POST['disp_custom_field_3'] = "disp_custom_field_3";
	$_POST['disp_custom_field_31'] = "disp_custom_field_31";
	$_POST['disp_custom_field_25'] = "disp_custom_field_25";
	$_POST['disp_areacode'] = "disp_custom_areacode";
	$_POST['disp_custom_field_23'] = "disp_custom_field_23";
	$_POST['disp_custom_field_45'] = "disp_custom_field_45";
	$_POST['disp_custom_field_28'] = "disp_custom_field_28";
	$_POST['disp_custom_field_22'] = "disp_custom_field_22";
	$sql = "";
	switch ($_POST['search_type']) {
		case 'item_id':
			$_POST['item_id'] = $_POST['search_value'];
			$_POST['id_operator'] = '=';
			break;
		/*case 'item_title':
			$_POST['item_title'] =  $_POST['search_value'] ;
			$_POST['item_title_operator'] = '=';
			break;
			*/
		case 'custom_field_22':
			$sql = 'SELECT ' . OOZ_SET_TABLE_PREFIX . 'items.item_id, item_title, ' . OOZ_SET_TABLE_PREFIX . 'items.create_date, item_type_id FROM ' . OOZ_SET_TABLE_PREFIX .
					'items ' ." WHERE custom_field_22 = '" . $_POST['search_value'] . "'"; 
			break;
			
		case 'custom_field_9':
			$sql = 'SELECT ' . OOZ_SET_TABLE_PREFIX . 'items.item_id, item_title, ' . OOZ_SET_TABLE_PREFIX . 'items.create_date, item_type_id FROM ' . OOZ_SET_TABLE_PREFIX .
					'items ' ." WHERE custom_field_9 = '" . $_POST['search_value'] . "'"; 
			break;
				
		case 'custom_field_25':
			$sql = 'SELECT ' . OOZ_SET_TABLE_PREFIX . 'items.item_id, item_title, ' . OOZ_SET_TABLE_PREFIX . 'items.create_date, item_type_id FROM ' . OOZ_SET_TABLE_PREFIX .
					'items ' ." WHERE custom_field_25 = '" . $_POST['search_value'] . "'"; 
			break;
		case 'custom_field_28':
			$sql = 'SELECT ' . OOZ_SET_TABLE_PREFIX . 'items.item_id, item_title, ' . OOZ_SET_TABLE_PREFIX . 'items.create_date, item_type_id FROM ' . OOZ_SET_TABLE_PREFIX .
					'items ' ." WHERE custom_field_28 = '" . $_POST['search_value'] . "'"; 
			break;
		case 'custom_field_45':
			$sql = 'SELECT ' . OOZ_SET_TABLE_PREFIX . 'items.item_id, item_title, ' . OOZ_SET_TABLE_PREFIX . 'items.create_date, item_type_id FROM ' . OOZ_SET_TABLE_PREFIX .
					'items ' ." WHERE custom_field_45 = '" . $_POST['search_value'] . "'"; 
			break;
		case 'log_entries':
			$sql = 'SELECT ' . OOZ_SET_TABLE_PREFIX . 'items.item_id, item_title, ' . OOZ_SET_TABLE_PREFIX . 'items.create_date, item_type_id FROM ' . OOZ_SET_TABLE_PREFIX .
					'items JOIN ' . OOZ_SET_TABLE_PREFIX . 'core_log ON ' . OOZ_SET_TABLE_PREFIX . 'items.item_id = '. OOZ_SET_TABLE_PREFIX .
					"core_log.item_id WHERE log_text = '" . $_POST['search_value'] . "'";   
			break;
		default :
		$_POST['item_id'] = $_POST['search_value'];
		$_POST['id_operator'] = '=';
		 

	}
	
	 searchResults($sql);
}

function groupSearch()
{

	
		// Takes criteria from quick search field and returns items
		$_POST['disp_item_id'] = "disp_item_id";
		$_POST['disp_item_title'] = "disp_item_title";
		$_POST['disp_custom_field_19'] = "disp_item_title";
		$_POST['disp_custom_field_18'] = "disp_item_title";
		$_POST['disp_create_date'] = "disp_create_date";
		$_POST['disp_custom_field_3'] = "disp_custom_field_3";
		$_POST['disp_custom_field_31'] = "disp_custom_field_31";
		$_POST['disp_custom_field_25'] = "disp_custom_field_25";
		$_POST['disp_areacode'] = "disp_custom_areacode";
		$_POST['disp_custom_field_23'] = "disp_custom_field_23";
		$_POST['disp_custom_field_45'] = "disp_custom_field_45";
		
		$_POST['disp_custom_field_22'] = "disp_custom_field_22";		
		

		$sql = "select item_id from aims_items where group_security='".$_POST['GroupId']."' and  custom_field_3='".$_POST['status']."' ";
		if($_POST['Isbusiness']!='')
			$sql .= " custom_field_5='".$_POST['Isbusiness']."' ";
		if($_POST['IsPremium']!='')
			$sql .= " custom_field_23='".$_POST['IsPremium']."'";		

		//echo $sql;
		//die();
		searchResults($sql,$_POST['GroupId'],$_POST['status']);
		
	
	
	
}
/**
 * Wrapper function for template: search_item_search.html
 *
 * Creates a table with results from a search
 */
function searchResults($sql = '',$group='',$status='')
{
	$sql_result=$sql;
	
	
 
	if (empty($_POST['search']) AND empty($_POST['new_favourite']) AND @$_POST['item_type_id'] == '' AND empty($_POST['search_type'])){
		if (($_POST['search_type'] == 'quick_search' || $_POST['search_type'] == 'show_search_results') && $_POST['sess'] != '') {
			$_POST['search'] = 'log_entries';
			echo $_POST['sess'];
			die();
		} else {
			$html = Render::showResponse(OOZ_TXT_548);
			define('OOZ_BODY', $html);
			define('OOZ_HEADING', OOZ_TXT_307);
			Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
			return;
		}
	}
	
    if((empty($_POST['date_2'])|| empty($_POST['date_1'])) && $_GET['option']!='quick_search' && $_GET['option']!='quick_Group_search' && empty($_POST['pageset']))
	{
	 $html ='Date is require to search and have to be less than 90 day';
	 define('OOZ_BODY', $html);
	 define('OOZ_HEADING', OOZ_TXT_307);
	 Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	 return;
	}
    if(strtotime($_POST['date_2'])-strtotime($_POST['date_1'])>8035200)
	{
	 $html ='Date interval have to be less than 90 day';
	 define('OOZ_BODY', $html);
	 define('OOZ_HEADING', OOZ_TXT_307);
	 Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	 return;

	
	}
	
	if(empty($_POST['security_groups']) && $_GET['option']!='quick_search' && $_GET['option']!='quick_Group_search'  && empty($_POST['pageset']))
	{
	 $html = Render::showResponse(OOZ_TXT_548);
	 define('OOZ_BODY', $html);
	 define('OOZ_HEADING', OOZ_TXT_307);
	 Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	 return;
	}
	
	// Handle item id filtering
	if ((!empty($_POST['item_type_id']) OR @$_POST['item_type_id'] == '0') AND empty($_POST['search']) AND empty($_POST['new_favourite'])){
		
		showItemSearch($_POST['item_type_id']);
		return;
	}
	// Generate from form based values or pre defined sql
	$andOr = '';

	if ($sql == '') {
		$condition = 'WHERE';
		// Item types

		if (!empty($_POST['item_type_id'])) {
			$condition .= " item_type_id = '" . $_POST['item_type_id'] . "' ";
			$andOr = 'AND';
		}
		// Item ID
		if (!empty($_POST['item_id'])) {
			if ($_POST['id_operator'] == '=') {
				$condition .= $andOr . " item_id = '" . $_POST['item_id'] . "' ";
			} else {
				$condition .= $andOr . " item_id LIKE '%" . $_POST['item_id'] . "%' ";
			}
			$andOr = @$_POST['id_andor'];
		}
		/*// Hour Range
		if (!empty($_POST['hour_range'])) {
			$condition .= $andOr . " ".$_POST['hour_type']." " .html_entity_decode($_POST['hour_range_operator'], ENT_COMPAT, 'UTF-8')." (UNIX_TIMESTAMP() - " .intval($_POST['hour_range']*60*60) . ") ";
			$andOr = $_POST['hour_range_andor'];
		}*/
		// Date Created 1
		if (!empty($_POST['date_1'])) {
			//$Date1_array=split(' ',$_POST['date_1']);
			//$Date1_date_array=split('-',$Date1_array[0]);
			//$Date1_Time_array=split(':',$Date1_array[1]);
			//$time = mktime(intval($Date1_Time_array[0]),intval($Date1_Time_array[1]),intval($Date1_Time_array[2]),intval($Date1_date_array[1]),intval($Date1_date_array[0]),intval($Date1_date_array[2]));
			$condition .= $andOr . " ".$_POST['date_type_1']." " .html_entity_decode($_POST['date_operator_1'], ENT_COMPAT, 'UTF-8')." '" . strtotime($_POST['date_1']) . "' ";
			$andOr = $_POST['date_andor_1'];
		}
		// Date Created 2
		if (!empty($_POST['date_2'])) {
			//$Date2_array=split(' ',$_POST['date_2']);
			//$Date2_date_array=split('-',$Date2_array[0]);
			//$Date2_Time_array=split(':',$Date2_array[1]);
			//$time = mktime(intval($Date2_Time_array[0]),intval($Date2_Time_array[1]),intval($Date2_Time_array[2]),intval($Date2_date_array[1]),intval($Date2_date_array[0]),intval($Date2_date_array[2]));
			 $condition .= $andOr . " ".$_POST['date_type_2']." " .html_entity_decode($_POST['date_operator_2'], ENT_COMPAT, 'UTF-8')." '" . strtotime($_POST['date_2']) . "' ";
			$andOr = $_POST['date_andor_2'];
		}
		
		//echo die($condition);
		// Creator User
		if (!empty($_POST['creator_security'])) {
			$condition .= $andOr . " creator_security " .html_entity_decode($_POST['security_creators_operator'], ENT_COMPAT, 'UTF-8')." '" . $_POST['creator_security'] . "' ";
			$andOr = $_POST['security_creators_andor'];
		}
		// Security User
		if (!empty($_POST['user_security'])) {
			$condition .= $andOr . " user_security " .html_entity_decode($_POST['security_users_operator'], ENT_COMPAT, 'UTF-8')." '" . $_POST['user_security'] . "' ";
			$andOr = $_POST['security_users_andor'];
		}
		// Security Group
		if (!empty($_POST['security_groups'])) {
			if (html_entity_decode($_POST['security_groups_operator'], ENT_COMPAT, 'UTF-8') == '='){
				$condition .= $andOr . " group_security = '" . $_POST['security_groups'] . "' ";
			}else{
				$condition .= $andOr . " group_security !='" . $_POST['security_groups'] . "'";
			}
			$andOr = $_POST['security_groups_andor'];
		}
	if (!empty($_POST['status'])) {
			if (html_entity_decode($_POST['status_operator'], ENT_COMPAT, 'UTF-8') == '='){
				$condition .= $andOr . " custom_field_3 = '" . $_POST['status'] . "' ";
			}else{
				$condition .= $andOr . " custom_field_3 !='" . $_POST['status'] . "'";
			}
			$andOr = $_POST['status_andor'];
		}
	if (!empty($_POST['platform'])) {
			if (html_entity_decode($_POST['platform_operator'], ENT_COMPAT, 'UTF-8') == '='){
				$condition .= $andOr . " custom_field_19 = '" . $_POST['platform'] . "' ";
			}else{
				$condition .= $andOr . " custom_field_19 !='" . $_POST['platform'] . "'";
			}
			$andOr = $_POST['platform_andor'];
		}
	if (!empty($_POST['drpExch'])) {
			if (html_entity_decode($_POST['pop_operator'], ENT_COMPAT, 'UTF-8') == '='){
				$condition .= $andOr . " custom_field_8 = '" . $_POST['drpExch'] . "' ";
			}else{
				$condition .= $andOr . " custom_field_8 !='" . $_POST['drpExch'] . "'";
			}
			$andOr = $_POST['pop_andor'];
		}	
		// Item Title
		if (!empty($_POST['item_title'])) {
			if ($_POST['item_title_operator'] == '=') {
				$condition .= $andOr . " item_title = '" . $_POST['item_title'] . "' ";
			} else {
				$condition .= $andOr . " item_title LIKE '%" . $_POST['item_title'] . "%' ";
			}
			$andOr = @$_POST['title_andor'];
		}

		// Custom Fields
		$i = 0;
		while ($i < @$_POST['custom_field_count']) {
			if (!empty($_POST['custom_field_value_' . $i]) OR $_POST['custom_field_value_' . $i] != '') {
				switch (html_entity_decode($_POST['custom_field_operator_' . $i], ENT_COMPAT, 'UTF-8')) {
					case '=':
						$condition .= $andOr . " custom_field_" . $_POST['custom_field_' . $i] . " = '" . $_POST['custom_field_value_' . $i] . "' ";
						break;
					case 'LIKE':
						$condition .= $andOr . " custom_field_" . $_POST['custom_field_' . $i] . " LIKE '%" . $_POST['custom_field_value_' . $i] . "%' ";
						break;
					case '!=':
						$condition .= $andOr . " custom_field_" . $_POST['custom_field_' . $i] . " != '" . $_POST['custom_field_value_' . $i] . "' ";
						break;
					case '>':
						$condition .= $andOr . " custom_field_" . $_POST['custom_field_' . $i] . " > '" . $_POST['custom_field_value_' . $i] . "' ";
						break;
					case '<':
						$condition .= $andOr . " custom_field_" . $_POST['custom_field_' . $i] . " < '" . $_POST['custom_field_value_' . $i] . "' ";
						break;
					default: ;
				} // switch
				$andOr = $_POST['custom_field_andor_' . $i];
			}
			$i++;
		}
		$columnArray = array ();
		foreach($_POST as $key => $value) {
			if (substr($key,0,4)== "disp") {
				$columnArray[] = substr($key,5);
			}
		}
		$condition = ($condition == 'WHERE') ? '' : $condition;  // If condition is equal to where it means we have set no field values
		 
		
		if($_POST['pageset']!='')
		{
		 $sql=htmlspecialchars_decode($_POST['sess']);
		}
		else
		{
		if ($condition=='')
		 {
		 echo 'enter search values';
		 die();
		 }
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
		}
		

		
	}
		
	// Execute sql query only if user is admin and sql query field is used
	if ((isset($_POST['sql_query']) AND $_POST['sql_query'] != '') AND $_SESSION['access_role_id'] == 0){
	 	$sql = htmlspecialchars_decode($_POST['sql_query']);
		 
	} else {
		if (isset($_SESSION['item_search_sql']) AND (@$_GET['option'] == 'show_search_results')){
			$sql = str_replace("\'","'",$sql);
			
		}
	}

	
		$newsort = "";
		
		if($_POST[currsort]=='')
		{
			if($_POST['sortOrder']=='DESC')
			{
				$orderway='DESC';
			}
			else
			{
				$orderway='';
			}
		$currsort= substr($_POST['sort_field'],5) . ' '. $orderway;	
		}
		
		if (isset($_POST['currsort']) && trim($_POST['currsort'] != "")) {
			if (trim($_POST['currsort']) == trim(substr($currsort,0,strpos($currsort," ")))) {
				$newsort = (strpos($currsort,"DESC") == 0) ? $currsort ." DESC " : $_POST['currsort'] . " ";
			} else {
				$newsort = (strpos($currsort,"DESC") == 0) ? $_POST['currsort'] . " DESC " : $_POST['currsort'] . " ";
			}
			$sql = str_replace("ORDER BY " . $currsort,"ORDER BY " . $newsort,$sql);
		} else {
			$newsort = (isset($currsort)) ? $currsort : "";
		}
		
	// Show search results or move to save search page
	if (isset($_POST['search'])) {
		if(!empty($group))
		{
			
			$groupArray = array ('group_name');
			$groupcondition = 'where group_id='.$group.'' ;
			$sql_group = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $groupArray, $groupcondition);
			$group_data = DB::query($sql_group, DSN, OOZ_SET_SHOW_SQL);
          if($group_data)
           {

			while ($row = DB::fetchArray($group_data)) {
					$groupName = $row['group_name'];
				}
			}	
				$userArray = array ('user_name');
			$user_id=$_SESSION['access_user_id'];
		$usercondition = 'where user_id='.$user_id.'' ;
		$usersql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $userArray, $usercondition);
		$user_data = DB::query($usersql, DSN, OOZ_SET_SHOW_SQL);

			while ($row = DB::fetchArray($user_data)) {
				$userName = $row['user_name'];
			}
			
	$data_result = DB::query($sql_result, DSN, OOZ_SET_SHOW_SQL);
	if($data_result)
	{
		
		$count=mysql_num_rows($data_result);
		if($count >600)
		{
			$count=600;
		}

	}
	else
	{
		
		$count=0;
	}
$logdata['user_name']=$userName;
$logdata['tickets_count']=$count;
$logdata['created_at']=time();
$logdata['search_criteria']= ' serch by group ( '.$groupName.')  and  status ('.$status.')';

$logsql = DB::sqlInsert('search_groups_logs', $logdata);

DB::query($logsql, DSN, OOZ_SET_SHOW_SQL);

		}
		
			/*********log */
				

/*********** */
$sql = str_replace('session_user',$_SESSION['access_user_id'],$sql) ;
		
		showItems(DB::buildArray($sql.' order by '.$newsort.' LIMIT 600', DSN, OOZ_SET_SHOW_SQL),$sql,'',$newsort,$_SESSION['access_user_id']);
	} elseif (isset($_POST['new_favourite'])) {
		$sql = addslashes($sql);
		addSavedSearch($_SESSION['access_user_id'], $sql, $_POST['search_name'], $_POST['search_description'], $_POST['application'],$_POST['security']);
	} else {
		echo Render::showInformation(OOZ_TXT_375, 'tcBorder', 'tdcHeading', 'tdc2', 'Yes', '', '', false);
	}
}


function showSavedSearches($userID, $application = '')
{
	// RA Team2
	 
	$user_access = array();
	$sql = "SELECT search_id FROM  aims_saved_searches_access where user_id = " . $_SESSION['access_user_id'];
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	 
	while ($row = DB::fetchArray($result)) {
		$user_access[] = $row[0];
	}
	 $access =  implode("','" ,$user_access) ;
	
		// Start table
		if ($_SESSION['access_role_id'] <= '1'){
			$applicationClause = ($application != '') ? " WHERE application = '".$application."'" : "";
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches where search_id IN('$access') and active = '1' $applicationClause  ORDER BY search_name ASC";
			 
		}else{
			$applicationClause = ($application != '') ? " AND application = '".$application."'" : "";
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE (user = '$userID' OR user = 'all') $applicationClause and search_id IN('$access') and active = '1' ORDER BY search_name ASC";
		}
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i = 0;
		if (DB::numRows($result) > 0) {
			$tableRows = '';
			$searchUrl = '';
			while ($row = DB::fetchArray($result)) {
				if ($row['user'] == 'all'){
					$searchUrl = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=saved_search&global=1&id=' . $row['search_id'], $row['search_name'].' ('.OOZ_TXT_408.')', 'URL');
				}else{
					$searchUrl = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=saved_search&id=' . $row['search_id'], $row['search_name'], 'URL');
				}
				if (($row['user'] == 'all' OR $row['user'] == 'system') AND $_SESSION['access_role_id'] <=1) {//Global Search
					$url = $searchUrl.' - (' .Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=delete_saved_search&id=' . $row['search_id'].'&scope=global', OOZ_TXT_315, 'URL','','onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')"'). ')';
				}elseif ($row['user'] == $_SESSION['access_user_id']) {
					$url = $searchUrl .' - (' .Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=delete_saved_search&id=' . $row['search_id'], OOZ_TXT_315, 'URL','','onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')"'). ')';
				}else{
					$url = $searchUrl;
				}
				if ($_SESSION['access_role_id'] ==0) {
					$editURL = ' - ('.Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=edit_saved_search&id=' . $row['search_id'], OOZ_TXT_626, 'URL').')';
					$url .= $editURL;
				}
				$savedSearch = $url. '<p>&nbsp;' . $row['search_description'].'</p>';
				$i++;
				$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
				$tableRows .= Render::tableData('', '', 'left', $class, '', array($savedSearch), 'row');
			}
		} else {
			$tableRows = OOZ_TXT_115;
		}
		$html = Render::table('100%', '0', '5', '0', 'search-list', $tableRows);
		define('OOZ_BODY', $html);
		define('OOZ_HEADING', OOZ_TXT_313);
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
		
}


function addSavedSearch($userID, $savedSearchSQL, $searchName, $searchDescription, $application, $security)
{
	// Check for duplicate and respond with a return message if exists
	$sql = "SELECT user FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_name = '$searchName' AND user = '$userID'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	if (DB::numRows($result) > 0) {
		$html = Render::showResponse(OOZ_TXT_311, Render::url('javascript: history.go(-1)', OOZ_TXT_306, 'URL'));
	} elseif ($searchName == '') {
		$html = Render::showResponse(OOZ_TXT_367, Render::url('javascript: history.go(-1)', OOZ_TXT_306, 'URL'));
	} else {
		// Add to database and return success message
		$columnArray['search_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'saved_searches', 'search_id');
		if ($security == 'all'){
			$columnArray['user'] = 'all';
		}elseif($security == 'mine'){
			$columnArray['user'] = $userID;
		}else{
			$columnArray['user'] = 'system';
		}
		$columnArray['search_name'] = $searchName;
		$columnArray['search_description'] = $searchDescription;
		$columnArray['saved_search_sql'] = $savedSearchSQL;
		$columnArray['application'] = $application;
		$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'saved_searches', $columnArray);
		DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		// Success messagae
		$html = Render::showResponse(OOZ_TXT_25, Render::url('javascript: history.go(-1)', OOZ_TXT_404, 'URL'));
	}
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_307);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function savedSearch($searchID, $userID,$global = false,$rss = false)
{
	
	
	$user_access = array();
	$sql = "SELECT search_id,user_id FROM  aims_saved_searches_access where user_id = " . $_SESSION['access_user_id'] . " and search_id = ".$searchID ;
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	 $row = DB::fetchArray($result);
	
	
	if ($_SESSION['access_user_id']  == $row['user_id'] AND $searchID == $row['search_id'] )
	{
		 
	 
		$num = "";
		 //// RA Team
		 
		unset($_SESSION['item_search_sql']);

		// Show item search based based on stored sql
		if (@$_GET['global'] == true){
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_id = '$searchID' AND user = 'all'";
		}elseif ($_SESSION['access_role_id'] <=2){
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_id = '$searchID'";
		}else{
			$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_id = '$searchID' AND (user = 'system' OR user = 'all' OR user = '$userID')";
		}
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$row = DB::fetchArray($result);
		$linkName = $row[2];
		 
			
		if ($rss == false){
			 
			// Set title constant for language alias in showitems function
			define('SEARCH_NAME',$row['search_name']);
			$sql = str_replace('session_user',$_SESSION['access_user_id'],$row['saved_search_sql']);
			if (strpos($sql,'order by')) {
				$sql2 = substr ($sql,0,strpos($sql,'order by'));
			} else {
				$sql2 = $sql;
			}
			//make query with id 11 get result by oldest tickets first
			if($searchID == '11')
			{
				//$resl = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
				$resl = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				showItems(DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL),$sql2, '', '', $_SESSION['access_user_id'],'yes');
				$num = DB::numRows($resl);
				 
			}
			else
			{
				 
				$resl = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				$num =  DB::numRows($resl);
				showItems(DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL),$sql2, '', ' item_id DESC ', $_SESSION['access_user_id'],'yes');
			}
			//showItems(DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL),$sql,'',$newsort,$_SESSION['access_user_id']);
		}else{
			 
			//Prep for output of XML RSS feed
			ob_clean();
			$itemArray = DB::buildArray($row['saved_search_sql'],DSN, OOZ_SET_SHOW_SQL);
			foreach ($itemArray as $id){
				$sql = "SELECT item_id, item_title FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '$id'";
				$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
				$row = DB::fetchArray($result);
				$linkArray[] = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=saved_search&id=' . $row['item_id'], '', 'URL');
				$titleArray[] = $row['item_title'];
			}
			XML::rssFeed(OOZ_SET_DATE_FORMAT,$row['search_name'],$row['search_description'],'www.oneorzero.com',$titleArray,$linkArray);
		}
		// get user name 
		$users = "SELECT user_name FROM aims_users WHERE user_id=".$_SESSION['access_user_id']." limit 1 ";
		$results = DB::query($users, DSN, OOZ_SET_SHOW_SQL);
		$user_name = DB::fetchArray($results);
		// log user action 
	  
			$columnsArray['user_name'] = $user_name[0] ;
			$columnsArray['count_reslt'] = $num;
			$columnsArray['link_name'] = $linkName;
			//$columnsArray['url'] = "index.php?controller=app_oneorzerohelpdesk_main&subcontroller=search_management_manage&option=show_saved_searches";
			$columnsArray['created_at'] = time();
			$sqluser_actions = DB::sqlInsert('aims_saved_searches_action_logs', $columnsArray);
			DB::query($sqluser_actions, DSN, OOZ_SET_SHOW_SQL);
		 }
	else
	{
		 echo "You Have No Access";
	}	 
}

function deleteSavedSearch($searchID, $userID,$scope)
{
	// Delete favourite search
	if ($scope == 'global' AND $_SESSION['access_role_id'] <=1){
		$sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_id = '$searchID'";
	}else{
		$sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_id = '$searchID' AND user = '$userID'";
	}
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	showSavedSearches($userID);
}
function showItemTypeMenu($filter = '')
{
	if (is_array($filter)) {
		$i = 0;
		foreach($filter as $id) {
			// Remove special characters
			if ($i == 0) {
				$condition = "WHERE item_type_id = '$id'";
			} else {
				$condition .= " OR item_type_id = '$id'";
			}
			$i++;
		}
	}elseif($filter != '' AND $filter != '0'){
		$condition = "WHERE item_type_id = '$filter'";
	}else{
		$condition = '';
	}
	$columnArray = array ('item_type_id', 'item_type_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray,$condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	if($filter != '' AND $filter != '0'){
		$i = 0;
		while ($row = DB::fetchArray($result)) {
			$listValues[$i] = $row[0];
			$listDisplayValues[$i] = $row[1];
			$i++;
		}
		$listValues[$i] = '0';
		$listDisplayValues[$i] = OOZ_TXT_100;
	}else{
		// Set the selected option to 'All item definitions'
		$i = 0;
		$listValues[0] = '';
		$listDisplayValues[0] = OOZ_TXT_100;
		$i = 1;
		// Display all item types or only a single item type
		while ($row = DB::fetchArray($result)) {
			$listValues[$i] = $row[0];
			$listDisplayValues[$i] = $row[1];
			$i++;
		}
	}
	// Create the list box
	return Render::menu('item_type_id', $listValues, $listDisplayValues, @$itemTypeID, 'formField', 'onChange="document.itemSearch.submit();"');
}
function showSecurityGroups()
{
	// Get security groups from database
	$columnArray = array ('group_id', 'group_name');
	$condition = 'ORDER BY group_name';
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Set the selected option to 'All item definitions'
	//$listValues[0] = '';
	//$listDisplayValues[0] = OOZ_TXT_104;
	$i = 0;
	while ($row = DB::fetchArray($result)) {
		$listValues[$i] = $row[0];
		$listDisplayValues[$i] = $row[1];
		$i++;
	}
	// Create the list box
	return Render::menu('security_groups', $listValues, $listDisplayValues, '', 'formField');
}
function showStatus()
{
	// Get security groups from database
	$columnArray = array ('menu_value');
	$condition = ' where custom_field_id=3 ORDER BY menu_value';
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Set the selected option to 'All item definitions'
	
	$i = 0;
	while ($row = DB::fetchArray($result)) {
		$listValues[$i] = $row[0];
		$listDisplayValues[$i] = $row[0];
		$i++;
	}
	// Create the list box
	return Render::menu('status', $listValues, $listDisplayValues, '', 'formField');
}

function showProduct()
{
	// Get security groups from database
	$columnArray = array ('menu_value');
	$condition = ' where custom_field_id=19 ORDER BY menu_value';
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Set the selected option to 'All item definitions'
	$listValues[0] = '';
	$listDisplayValues[0] ='Any';
	$i = 1;
	while ($row = DB::fetchArray($result)) {
		$listValues[$i] = $row[0];
		$listDisplayValues[$i] = $row[0];
		$i++;
	}
	// Create the list box
	return Render::menu('platform', $listValues, $listDisplayValues, '', 'formField');
}

function showExchangeMenu(){
	
	$client = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
	$resofpop = $client->call("getAllExchanges", array());
	$listValues['0']="";
	$listDisplayValues['0'] = "Any";
	foreach($resofpop as $respop ) {
			
			$listValues[] = $respop['exchangeId'];
			$listDisplayValues[] = $respop['exchangeName'];
		}	
	return Render::menu('drpExch', $listValues, $listDisplayValues,'', 'formField', '');
}

function showCustomFieldsAsList($itemTypeID = '',$fieldData, $dispRows)
{
	$condition = '';
	if ($itemTypeID != '' AND $itemTypeID != '0'){
		$columnArray = array ('custom_field_id');
		if (is_array($itemTypeID)) {
			$condition = "WHERE ";
			foreach($itemTypeID as $value) {
				$condition .= "item_type_id = " . $value . " OR ";
			}
			$condition = substr($condition,0,-4);
		} else {
			$condition = "WHERE item_type_id = $itemTypeID";
		}
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i = 0;
		$condition = "";
		while ($row = DB::fetchArray($result)) {
			if ($i == 0){
				$condition = "WHERE custom_field_id = '".$row['custom_field_id']."'";
			}else{
				$condition .= " OR custom_field_id = '".$row['custom_field_id']."'";
			}
			$i++;
		}
	}
	// Get custom fields from database
	$columnArray = array ('custom_field_id', 'custom_field_name');
	if ($condition != ''){
		$condition .= "AND field_type NOT LIKE 'worker%' AND field_type != 'fieldSeparator' ORDER BY custom_field_name ASC";
	}else{
		$condition = "WHERE field_type NOT LIKE 'worker%' AND field_type != 'fieldSeparator' ORDER BY custom_field_name ASC";
	}
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Build list based on the defined amount of custom field lists to display
	$html = '';
	$i=0;
	while ($row = DB::fetchArray($result)) {
		$fieldData[] = $row[1];
		if($row[0]==3 or $row[0]==23 )
		$fieldData[] = Render::checkBox('disp_custom_field_' . $row[0], true, true, 'formField');
		else
		$fieldData[] = Render::checkBox('disp_custom_field_' . $row[0], false, true, 'formField');
		if(in_array ($row[0],array(3,25,22,8)))
		$fieldData[] = Render::radioButton('sort_field','sort_custom_field_' . $row[0],'','');
		else
		$fieldData[] ='';
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		if (count($fieldData) == 9) {
			$dispRows .= Render::tableData('1', array("15%","10%","10%","10%","10%","10%","10%","10%","15%"), array('right','center','left','right','center','left','right','center','left'), $class, '', $fieldData, 'row');
			unset($fieldData);
		}
		$i++;
	}
	if (isset($fieldData)) {
		$dispRows .= Render::tableData('1', array("15%","10%","10%","10%","10%","10%","10%","10%","15%"), array('right','center','left','right','center','left','right','center','left'), $class, '', $fieldData, 'row');
	 
	}

	return $dispRows;
}
function showCustomFields($itemTypeID = '')
{
	$condition = '';
	if ($itemTypeID != '' AND $itemTypeID != '0'){
		$columnArray = array ('custom_field_id');
		if (is_array($itemTypeID)) {
			$condition = "WHERE ";
			foreach($itemTypeID as $value) {
				$condition .= "item_type_id = " . $value . " OR ";
			}
			$condition = substr($condition,0,-4);
		} else {
			$condition = "WHERE item_type_id = $itemTypeID";
		}
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $columnArray, $condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i = 0;
		$condition = '';
		while ($row = DB::fetchArray($result)) {
			
			if ($i == 0){
				$condition = "WHERE custom_field_id = '".$row['custom_field_id']."'";
			}else{
				$condition .= " OR custom_field_id = '".$row['custom_field_id']."'";
			}
			$i++;
		}
	}
	// Get custom fields from database
	$columnArray = array ('custom_field_id', 'custom_field_name');
	if ($condition != ''){
		$condition .= " AND field_type NOT LIKE 'worker%' ORDER BY custom_field_name ASC";
	}else{
		$condition = " WHERE field_type NOT LIKE 'worker%' ORDER BY custom_field_name ASC";
	}
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Build list based on the defined amount of custom field lists to display
	$html = '';
	for($a = 0; $a < OOZ_SET_CUSTOM_FIELDS_IN_SEARCH ; $a++) {
		// Set the selected option to 'All item definitions'
		$listValues[0] = '';
		$listDisplayValues[0] = OOZ_TXT_108;
		$i = 1;
		while ($row = DB::fetchArray($result)) {
			//edit by mzaki to remove status,platform and popid
			if(($row[0]==3)or($row[0]== 19)or($row[0]== 8)or($row[0]== 31))
			{
				continue;
			}
			$listValues[$i] = $row[0];
			$listDisplayValues[$i] = $row[1];
			$i++;
		}
		// Create the list box
		$customFieldList = Render::menu('custom_field_' . $a, $listValues, $listDisplayValues, OOZ_TXT_108, 'formField');
		$customFieldTextBox = Render::textBox('custom_field_value_' . $a, '', '30', 'formField');
		$andOrDisplayValues = array(OOZ_TXT_109, OOZ_TXT_110);
		$andOr = array('AND');
		$operatorValues = array('=');
		$operatorDisplayValues = array(OOZ_TXT_418);
		$customFieldAndOr = Render::menu('custom_field_andor_' . $a , $andOr, $andOrDisplayValues, 'AND', 'formField');
		$customFieldOperator = Render::menu('custom_field_operator_' . $a , $operatorValues, $operatorDisplayValues, '=', 'formField');
		$styleAdvanceUser = (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'users', 'WHERE user_id = ' . $_SESSION['access_user_id'] . ' AND settings LIKE "%{SHOW-HIDE=TRUE}%"', DSN, OOZ_SET_SHOW_SQL)) ? "" : 'style="display:none;"';
		$html .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('',$customFieldList. ' ' .  $customFieldOperator . ' ' . $customFieldTextBox.' '. $customFieldAndOr), 'row',$styleAdvanceUser, 'custom_criteria');
	} // for
	$html .= Render::hiddenField('custom_field_count', $a);
	return $html;
}

function showItemSearch($filter = '')
{
	// Greater than 30-11-2010
	// Less than  03-01-2011
	//$rsMaxDate=mysql_query("SELECT MAX(create_date) AS LastCreatedTicketDate From aims_items");
	//$rowMaxDate=mysql_fetch_array($rsMaxDate);
	//echo $rowMaxDate['LastCreatedTicketDate'].'dddddddddddd<br>'.date('d-m-Y h:i:s', $rowMaxDate['LastCreatedTicketDate']).'<br>';
	//echo date('d-m-Y h:i:s', 104400).'<br>';
	//echo date('d-m-Y h:i:s', 1340841102).'<br>';
	
	if ((@$_GET['option'] != 'show_search_results')){
		unset($_SESSION['item_search_sql']);
	}
	// Reusable menu arrays
	$operatorValues = array('=');
	$operatorDisplayValues = array(OOZ_TXT_81);
	$andOrValues = array('AND');
	$andOrDisplayValues = array(OOZ_TXT_109);
	$eventId = (isset($_GET['event_id'])) ? '&event_id=' . $_GET['event_id'] : '';
	// Create form
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=show_search_results' . $eventId, 'POST', 'itemSearch','itemSearch');
	// Show item types
	$tableRows = Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>'.OOZ_TXT_99.':</strong>', showItemTypeMenu($filter)), 'row');
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	// Show system criteria
	$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'sys_field_criteria\');return false;"');
	$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'sys_field_criteria\');return false;"');
	$styleAdvanceUser = (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'users', 'WHERE user_id = ' . $_SESSION['access_user_id'] . ' AND settings LIKE "%{SHOW-HIDE=TRUE}%"', DSN, OOZ_SET_SHOW_SQL)) ? "" : 'style="display:none;"';
	$tableRows = Render::tableData('3', '', array('left'), '', 'section-title', array('<div>'.$show.$hide . ' <span>' . OOZ_TXT_529.'</span></div>'), 'row');
	// Item ID
	$operator = Render::menu('id_operator', $operatorValues, $operatorDisplayValues, '', 'formField') . '&nbsp;';
	$value = Render::textBox('item_id', '', '30', 'formField') . '&nbsp;';
	$andOr = Render::menu('id_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array(OOZ_TXT_102, $operator . $value. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	// Item title
	$operator = Render::menu('item_title_operator', $operatorValues, $operatorDisplayValues, '', 'formField') . '&nbsp;';
	$value = Render::textBox('item_title', '', '30', 'formField') . '&nbsp;';
	$andOr = Render::menu('title_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array(OOZ_TXT_84, $operator . $value. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	// Users
	// Grab data from database
	$sql = "select user_id, user_name FROM " . OOZ_SET_TABLE_PREFIX . "users ORDER BY user_name ASC";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Set the selected option to 'All item definitions'
	$listValues[0] = '';
	$listDisplayValues[0] = OOZ_TXT_105;
	$listValues[1] = 'session_user';
	$listDisplayValues[1] = OOZ_TXT_600;
	$i = 2;
	while ($row = DB::fetchArray($result)) {
		$listValues[$i] = $row[0];
		$listDisplayValues[$i] = $row[1];
		$i++;
	}
	// Create the list box
	$operator = Render::menu('security_creators_operator', $operatorValues, $operatorDisplayValues, '', 'formField') . '&nbsp;';
	$andOr = Render::menu('security_creators_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array(OOZ_TXT_551, $operator . Render::menu('creator_security', $listValues, $listDisplayValues, '', 'formField')	.' '. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	$operator = Render::menu('security_users_operator', $operatorValues, $operatorDisplayValues, '', 'formField') . '&nbsp;';
	$andOr = Render::menu('security_users_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array(OOZ_TXT_269, $operator . Render::menu('user_security', $listValues, $listDisplayValues, '', 'formField')	.' '. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	// Groups
	$groupValues = array('=');
	$groupDisplayValues = array(OOZ_TXT_81);
	$operator = Render::menu('security_groups_operator', $groupValues, $groupDisplayValues, '', 'formField') . '&nbsp;';
	$andOr = Render::menu('security_groups_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array(OOZ_TXT_79,$operator. showSecurityGroups().' '. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	
	//edit by mzaki to add status & platform andd pop 
	$PlatFormValues = array('=');
	$PlatFormDisplayValues = array(OOZ_TXT_81);
	$operator = Render::menu('platform_operator',$PlatFormValues,$PlatFormDisplayValues, '', 'formField') . '&nbsp;';
	$andOr = Render::menu('platform_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('Platform',$operator. showProduct().' '. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	$popValues = array('=');
	$popDisplayValues = array(OOZ_TXT_81);
	$operator = Render::menu('pop_operator',$popValues,$popDisplayValues, '', 'formField') . '&nbsp;';
	$andOr = Render::menu('pop_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('popId',$operator. showExchangeMenu().' '. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
	$StatusValues = array('=');
	$StatusDisplayValues = array(OOZ_TXT_81);
	$operator = Render::menu('status_operator',$StatusValues,$StatusDisplayValues, '', 'formField') . '&nbsp;';
	$andOr = Render::menu('status_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('Status',$operator. showStatus().' '. $andOr), 'row',$styleAdvanceUser, 'sys_field_criteria');
			
	
	
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	
	// Date criteria
	$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'date_criteria\');return false;"');
	$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'date_criteria\');return false;"');
	//$tableRows = Render::tableData('2', '', array('left'), '', 'tdcHeading', array($show . '\\' . $hide . ' ' . OOZ_TXT_406), 'row');
	$tableRows = Render::tableData('2', '', array('left'), '', 'section-title', array('<div>'.$show.$hide . ' <span>' . OOZ_TXT_406.'</span></div>'), 'row');
	// Hour Range
	/*$operator = Render::menu('hour_range_operator', array('<=','=','>='), array(OOZ_TXT_111,OOZ_TXT_81,OOZ_TXT_405), '<=', 'formField') . '&nbsp;';
	$value = Render::textBox('hour_range',date('d-m-Y h:i:s', ($rowMaxDate['LastCreatedTicketDate']-(5184000))) , '30', 'formField') . '&nbsp;';
	$andOr = Render::menu('hour_range_andor', $andOrValues, $andOrDisplayValues, '', 'formField');
	$dateType = Render::menu('hour_type', array('create_date','core_log_updated'), array(OOZ_TXT_103,OOZ_TXT_420), '', 'formField').'&nbsp;';
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array(OOZ_TXT_419 , $dateType.$operator . $value. $andOr), 'row',$styleAdvanceUser, 'date_criteria');*/
	// Create date 1
	$operator = Render::menu('date_operator_1', array('>='), array(OOZ_TXT_111), '>=', 'formField') . '&nbsp;';
	$value = Render::textBox('date_1',date('d-m-Y H:i:s',strtotime('-90 days')), '30', 'formField') . '&nbsp;';
	$andOr = Render::menu('date_andor_1', $andOrValues, $andOrDisplayValues, '', 'formField');
	$dateType = Render::menu('date_type_1', array('create_date'), array(OOZ_TXT_103), '', 'formField'). '&nbsp;';
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('',$dateType. $operator . $value. $andOr), 'row',$styleAdvanceUser, 'date_criteria');
	// Create date 2
	$operator = Render::menu('date_operator_2', array('<='), array(OOZ_TXT_405,OOZ_TXT_81,OOZ_TXT_111), '<=', 'formField') . '&nbsp;';
	$value = Render::textBox('date_2',date('d-m-Y H:i:s'), '30', 'formField') . '&nbsp;';
	$andOr = Render::menu('date_andor_2', $andOrValues, $andOrDisplayValues, '', 'formField');
	$dateType = Render::menu('date_type_2', array('create_date'), array(OOZ_TXT_103), '', 'formField'). '&nbsp;';
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('', $dateType.$operator . $value. $andOr), 'row',$styleAdvanceUser, 'date_criteria');
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', array('', OOZ_TXT_407.' -  dd-mm-yyyy hh:mm:ss'), 'row',$styleAdvanceUser, 'date_criteria');
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	// Custom field table
	$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'custom_criteria\');return false;"');
	$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'custom_criteria\');return false;"');
	//$tableRows = Render::tableData('3', '', array('left'), '', 'tdcHeading', array($show . '\\' . $hide . ' ' . OOZ_TXT_106), 'row');
	$tableRows = Render::tableData('3', '', array('left'), '', 'section-title', array('<div>'.$show.$hide . ' <span>' . OOZ_TXT_106.'</span></div>'), 'row');
	$postedItemTypeID = (isset($_POST['item_type_id'])) ? $_POST['item_type_id'] : $filter;  //if we have changed the item type
	$tableRows .= showCustomFields($postedItemTypeID);
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	// Display fields and sort
	$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'fields_disp_and_sort\');return false;"');
	$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'fields_disp_and_sort\');return false;"');
	//$tableRows = Render::tableData('3', '', array('left'), '', 'tdcHeading', array($show . '\\' . $hide . ' ' . OOZ_TXT_527), 'row');
	$tableRows = Render::tableData('3', '', array('left'), '', 'section-title', array('<div>'.$show.$hide . ' <span>' . OOZ_TXT_527.'</span></div>'), 'row');
	$tableRows .= Render::tableData('1', array("20%","20%","60%"), array('right','center','left'), '', '', array('',OOZ_TXT_533,OOZ_TXT_534), 'row',$styleAdvanceUser, 'fields_disp_and_sort');
	$tableRows .= Render::tableData('1', array("20%","20%","60%"), array('right','center','left'), '', 'tdc1', array('',Render::radioButton('sortOrder','ASC','ASC',''),Render::radioButton('sortOrder','DESC','','')), 'row',$styleAdvanceUser, 'fields_disp_and_sort');
	$tableRows .= Render::tableData('3', '', '', '', 'tdc1', array(''), 'row',$styleAdvanceUser,'fields_disp_and_sort');
	// Creates fields to display table
	$dispRows = Render::tableData('1', array("15%","10%","10%","10%","10%","10%","10%","10%","15%"), '', 'tdcHeading', '', array(OOZ_TXT_530,OOZ_TXT_531,OOZ_TXT_532,OOZ_TXT_530,OOZ_TXT_531,OOZ_TXT_532,OOZ_TXT_530,OOZ_TXT_531,OOZ_TXT_532), 'row',$styleAdvanceUser, 'fields_disp_and_sort');
	$fieldData[] = Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102');
	$fieldData[] = Render::checkBox('spec_item_id', true, true, 'formField', ' disabled ') . Render::hiddenField('disp_item_id', 'disp_item_id');;
	$fieldData[] = Render::radioButton('sort_field', 'sort_item_id', 'sort_item_id','');
	$fieldData[] = Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84');
	$fieldData[] = Render::checkBox('spec_item_title', true, true, 'formField',' disabled ') . Render::hiddenField('disp_item_title', 'disp_item_title');
	$fieldData[] = '';//Render::radioButton('sort_field', 'sort_item_title', '','');
	$fieldData[] = OOZ_TXT_225;
	$fieldData[] = Render::checkBox('disp_create_date', true, true, 'formField');
	$fieldData[] = Render::radioButton('sort_field', 'sort_create_date', '','');
	//$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
	$dispRows .= Render::tableData('1', array("15%","10%","10%","10%","10%","10%","10%","10%","15%"), array('right','center','left','right','center','left','right','center','left'), '', 'tdc1', $fieldData, 'row');
	unset($fieldData);
	$fieldData[] = Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226');
	$fieldData[] = Render::checkBox('disp_item_type_id', true, true, 'formField');
	$fieldData[] ='';// Render::radioButton('sort_field', 'sort_item_type_id', '','');

	$fieldData[] = Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551');
	$fieldData[] = Render::checkBox('disp_creator_security', true, true, 'formField');
	$fieldData[] = Render::radioButton('sort_field', 'sort_creator_security', 'sort_item_id','');
	$fieldData[] = Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269');
	$fieldData[] = Render::checkBox('disp_user_security', true, true, 'formField');
	$fieldData[] = Render::radioButton('sort_field', 'sort_user_security', '','');
	$dispRows .= Render::tableData('1', array("15%","10%","10%","10%","10%","10%","10%","10%","15%"), array('right','center','left','right','center','left','right','center','left'), 'trc2', '', $fieldData, 'row');

	unset($fieldData);

	$dispRows = showCustomFieldsAsList($postedItemTypeID,@$fieldData,$dispRows);
	$dispTable = Render::table('100%', '0', '0', '0', '', $dispRows);
	$tableRows .= Render::tableData('3', '', '', '', 'tdc1', array($dispTable), 'row',$styleAdvanceUser, 'fields_disp_and_sort');
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	unset($tableRows);
	// Favourite search table
	/*$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'saved_search\');return false;"');
	$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'saved_search\');return false;"');
	$tableRows = Render::tableData('2', '', array('left'), '', 'tdcHeading', array($show . '\\' . $hide . ' ' . Render::languageAlias('OOZ_LA_307', 'OOZ_TXT_307')), 'row');
	$cellData = array(Render::languageAlias('OOZ_LA_310', 'OOZ_TXT_310'), Render::textBox('search_name', '', '30', 'formField'));
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', $cellData, 'row',$styleAdvanceUser, 'saved_search');
	$cellData = array(Render::languageAlias('OOZ_LA_312', 'OOZ_TXT_312'), Render::textArea('search_description', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', $cellData, 'row',$styleAdvanceUser, 'saved_search');
	if ($_SESSION['access_role_id'] <= '1'){//Administrator or Global Administrator
		$securityMenu = array(OOZ_TXT_403,Render::menu('security', array('mine','all','system'), array(OOZ_TXT_402,OOZ_TXT_401,OOZ_TXT_482), '1', 'formField'));
		$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', $securityMenu, 'row',$styleAdvanceUser, 'saved_search');
	}else{
		$html .= Render::hiddenField('security','mine');
	}
   */	
	// Get all application xml files and create a application array
	$directories = opendir(OOZ_SET_INSTALL_PATH . '/applications/');
	$i = 0;
	while ($a = readdir($directories)) {
		$appXMLFile = $a . '.xml';
		if (is_file(OOZ_SET_INSTALL_PATH . '/applications/' . $a . '/' . $appXMLFile)) {
			$applicationFileArray[$i++] = OOZ_SET_INSTALL_PATH . '/applications/' . $a . '/' . $appXMLFile;
		}
	}
	// If any applications are found read them and create the applications array to set a home page
	if (is_array($applicationFileArray)) {
		foreach($applicationFileArray as $filename) {
			$fp = fopen($filename, "r") or die("Cannot open " . $filename);
			$xmlparser = xml_parser_create('UTF-8') or die ("Cannot create parser");
			$xml = fread($fp, 4096);
			xml_parser_set_option($xmlparser, XML_OPTION_SKIP_WHITE, 1);
			xml_parse_into_struct($xmlparser, $xml, $values);
			xml_parser_free($xmlparser);
			// Get the required xml values for each of the tags and build an array for the menu
			foreach($values as $key => $value) {
				switch ($value['tag']) {
					// Name of appplication
					case 'NAME':
						$nameArray[] = $value['value'];
						break;
						// Base url of the application (controller file GET value)
					case 'BASE_URL':
						$baseURLArray[] = $value['value'];
						break;
					default: ;
				} // switch
			}
		}
	}
	$applicationMenu = Render::menu('application', $baseURLArray, $nameArray, $_GET['controller'], 'formField');
	$cellData = array(OOZ_TXT_350, $applicationMenu);
	//$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', $cellData, 'row',$styleAdvanceUser, 'saved_search');
	// Show SQL free form area for admin only
	//if ($_SESSION['access_role_id'] == 0){
	//	$cellData = array(OOZ_TXT_421, Render::textArea ('sql_query', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
	//	$tableRows .= Render::tableData('', array('20%', '80%'), array('right', 'left'), '', 'tdc1', $cellData, 'row',$styleAdvanceUser, 'saved_search');
	//}
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	$jsFieldNameArray = "['search_name']";
	$jsTestTypeArray = "['']";
	$jsErrorMsgArray = "['']";
	$jsRequiredMsgArray = "['". OOZ_TXT_367."']";
	$jsRequiredArray = "[true]";
	$javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
	$submitButton = Render::formButton('submit','search',OOZ_TXT_3,'formButton').' ';
	$resetButton = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$tableRows = Render::tableData('', '', '', '' , 'tdc1', array($submitButton.' '.$resetButton), 'row');
	//$saveButton = Render::formButton('submit','new_favourite',OOZ_TXT_309,'formButton',$javascript);
	$tableRows .= Render::tableData('', '', '', '' , 'tdc1', array($saveButton), 'row');
	$html .= Render::table('95%', '0', '', '', 'tableIndent', $tableRows);
	$html .= '</form>';
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', Render::languageAlias('OOZ_LA_96', 'OOZ_TXT_96'));
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function editSavedSearch($id){
	$columnArray = array ('search_name','saved_search_sql');
	$condition = "WHERE search_id = '" . $id. "'";
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'saved_searches', $columnArray, $condition);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	// Create form
	$html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=update_saved_search&id='.$id, 'POST', 'updateSavedSearch');
	$tableRows = Render::tableData('2', '', array('left'), '', 'tdcHeading', array(OOZ_TXT_627), 'row');
	$tableRows .= Render::tableData('', array('100%'), array('left'), '', array('tdc1'), array(Render::textBox('search_name', $row['search_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
	$tableRows .= Render::tableData('', array('100%'), array('left'), '', array('tdc1'), array(Render::textArea('saved_search_sql', $row['saved_search_sql'], '10', '100', 'formField')), 'row');
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$buttons = Render::endFormButtons($buttonArray);

	$tableRows .= Render::tableData('', array('100%'), array('left'), '', array('tdc1'), array($buttons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows) ;


	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_628.' - '.$row['search_name']);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function updateSavedSearch($id)
{
	$columnArray['saved_search_sql'] = html_entity_decode($_POST['saved_search_sql'], ENT_COMPAT, 'UTF-8');
	$columnArray['search_name'] = html_entity_decode($_POST['search_name'], ENT_COMPAT, 'UTF-8');
	$condition = "WHERE search_id = '".$id."'";
	$sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'saved_searches', $columnArray,$condition);
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	// Success messagae
	$html = Render::showResponse(OOZ_TXT_629);
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_628);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
switch (@$_GET['option']) {
	case 'show_item_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		@$filter = (stristr($_GET['item_types'],',')) ? explode(',', $_GET['item_types']) : $_GET['item_types'];
		//showItemSearch($filter);
		echo 'Advanced search is temporarily disabled.';
		break;
	case 'show_search_results' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		searchResults();
		break;
	case 'show_saved_searches' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showSavedSearches($_SESSION['access_user_id'],@$_GET['application']);
		break;
	case 'saved_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		savedSearch($_GET['id'], $_SESSION['access_user_id'],@$_GET['global']);
		break;
	case 'delete_saved_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		deleteSavedSearch($_GET['id'], $_SESSION['access_user_id'], @$_GET['scope']);
		break;
	case 'quick_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		quickSearch();
		break;
	case 'show_quick_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showQuickSearch();
		break;
	case 'quick_Group_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		groupSearch();
		break;
	case 'show_quick_Group_search' :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showGroupSearch();
		break;
	case 'edit_saved_search' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		editSavedSearch($_GET['id']);
		break;
	case 'update_saved_search' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSavedSearch($_GET['id']);
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 5);
		showQuickSearch();
		break;
}

?>