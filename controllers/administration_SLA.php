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
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_SLA');
/**
 * Shows secured action options
 */
function showSettingsOptions ()
{
	// Security Options
	$securityOption = Render::url(OOZ_EVE_BASE_URL . '&option=NewSLA', OOZ_TXT_620, 'URL');
	// Secure for users for role 1 (Users) and above
	$tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 1);
	$securityOption = Render::url(OOZ_EVE_BASE_URL . '&option=ShowSLA', OOZ_TXT_621, 'URL');
	// Secure for users for role 0 (Viewers) and above
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 1);
	$html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
	// Show page
	define('OOZ_HEADING', OOZ_TXT_619);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function NewSLA($massage='')
{

$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=AddSLA', 'POST', 'AddSLA','');
//$tableRows = Render::tableData('2', '', array('left'), '', 'tdcHeading', array(Render::languageAlias('OOZ_TXT_620', 'OOZ_TXT_620') ), 'row');
//$tableRows .= Render::tableData('2', '', array('left'), '', '', array($massage), 'row');

		//platform
		$menuValueId['0'] = '0';
		$menuValue['0'] = 'please Select ';
		$sql = 'select menu_value_id ,menu_value from '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as custom_field_menu_values left join '.OOZ_SET_TABLE_PREFIX .'custom_fields as custom_fields on custom_fields.custom_field_id = custom_field_menu_values.custom_field_id where custom_field_name=\'Platform\'';
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
			$menuValueId[] = $row['menu_value_id'];
			$menuValue[] = $row['menu_value'];
		} // while
		
		$itemField[Render::languageAlias('OOZ_TXT_622', 'OOZ_TXT_622')] = Render::menu('Platform' , $menuValueId, $menuValue,'', 'formField');
		unset($menuValueId);
		unset($menuValue);
		//
		//groups
		$menuValueId['0'] = '0';
		$menuValue['0'] = 'please Select ';
		$columnArray = array ('group_id', 'group_name');
		$condition = 'ORDER BY group_name';
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
		
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	    while ($row = DB::fetchArray($result)) {
		$menuValueId[] = $row[0];
		$menuValue[] = $row[1];
		}
		// Create the list box
		
		$itemField[Render::languageAlias('OOZ_TXT_624', 'OOZ_TXT_624')]= Render::menu('security_groups', $menuValueId, $menuValue, '', 'formField'); 
		unset($menuValueId);
		unset($menuValue);
		//
		//status
		$menuValueId['0'] = '0';
		$menuValue['0'] = 'please Select ';
		$sql = 'select menu_value_id ,menu_value from '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as custom_field_menu_values left join '.OOZ_SET_TABLE_PREFIX .'custom_fields as custom_fields on custom_fields.custom_field_id = custom_field_menu_values.custom_field_id where custom_field_name=\'Status\'';
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
			$menuValueId[] = $row['menu_value_id'];
			$menuValue[] = $row['menu_value'];
		} // while
		$itemField[Render::languageAlias('OOZ_TXT_623', 'OOZ_TXT_623')] = Render::menu('status' , $menuValueId, $menuValue,'', 'formField');
		unset($menuValueId);
		unset($menuValue);
		
		
		//
		
		$itemField[Render::languageAlias('OOZ_TXT_625', 'OOZ_TXT_625')] = Render::textBox('sla1','','3', 'formField');
		$itemField[Render::languageAlias('OOZ_TXT_626', 'OOZ_TXT_626')] = Render::textBox('sla','','3', 'formField');
		
		
		foreach ($itemField as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . ' :</strong>', $field);
		$tableRows .= Render::tableData('', array('',''), array('left','left'), '', array('tdform','tdform'), $cellData,'row');
		}
	
		
	$html .= Render::table('', '0', '0', '0', 'sla-form', $tableRows);
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$html .= Render::endFormButtons($buttonArray, '1','2');
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', Render::languageAlias('OOZ_TXT_620', 'OOZ_TXT_620'));
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

}



function AddSLA()
{
// Remove unwanted form variables
	unset ($_POST['submit_button'], $_POST['reset']);
	
	if ($_POST['Platform']!='0'& $_POST['security_groups']!='0'& $_POST['status']!='0' & $_POST['sla1']!='' & $_POST['sla']!='')
 	{
 		if(repeatedSLA($_POST['Platform'],$_POST['security_groups'],$_POST['status']))
 		{
	 	$columnArray['platform_id'] = $_POST['Platform'];
		$columnArray['group_id']    = $_POST['security_groups'];
		$columnArray['Status_id']   = $_POST['status'];
		$columnArray['first_sla']   = $_POST['sla1'];
		$columnArray['sla'] 		= $_POST['sla'];
		 
		// Insert into SLA table
		$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'sla_rules', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		
		ShowSLA();
		}
		else
 		{
 		NewSLA('this SLA was defined before' );	
 		}
 }
 	else
 	{
 	
 	 NewSLA('please fill all Data');
 
 	}
 	






 
 

}



function ShowSLA()
{

	$sql = 'select '.OOZ_SET_TABLE_PREFIX .'sla_rules.id, platformtable.menu_value as platform ,'.OOZ_SET_TABLE_PREFIX .'groups.group_name, Statustable.menu_value as Statusval ,'.OOZ_SET_TABLE_PREFIX .'sla_rules.first_sla,'.OOZ_SET_TABLE_PREFIX .'sla_rules.sla
            from  '.OOZ_SET_TABLE_PREFIX .'sla_rules left join   '.OOZ_SET_TABLE_PREFIX .'groups on '.OOZ_SET_TABLE_PREFIX .'groups.group_id= '.OOZ_SET_TABLE_PREFIX .'sla_rules.group_id left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as platformtable on platformtable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.platform_id
            left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as Statustable on Statustable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.Status_id where platformtable.custom_field_id=19 and Statustable.custom_field_id=3';
	
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	if (DB::numRows($result) == 0){
		$tableRows = Render::tableData('3', '', '', 'trc1', 'tdc1', array(OOZ_TXT_627), 'row');
	}else{
		$i = 0;
		while ($row = DB::fetchArray($result)) {
			    $actionArray[]=$row['id'];
			    $actionArray[]=$row['platform'];
			    $actionArray[]=$row['Statusval'];
			    $actionArray[]=$row['group_name'];
			    $actionArray[]=$row['first_sla'];
			    $actionArray[]=$row['sla'];
			    
			if ($_SESSION['access_role_id'] <=1){
				$actionArray[] = Render::url(OOZ_EVE_BASE_URL . '&option=EditSLA&id=' . $row['id'], OOZ_TXT_629 , 'edit').' '. Render::url(OOZ_EVE_BASE_URL . '&option=deleteSLA&id=' . $row['id'], OOZ_TXT_315, 'delete','','onClick="javascript:return confirm(\''.OOZ_TXT_628.'\')"');
				if($i == 0){
					$tableRows = Render::tableData('', '', '', 'tdcHeading', '', array(OOZ_TXT_152,OOZ_TXT_622,OOZ_TXT_623,OOZ_TXT_624,OOZ_TXT_625,OOZ_TXT_626,OOZ_TXT_621), 'row');
				}
				$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
				$tableRows .= Render::tableData('', '', '', $class, '', $actionArray, 'row');
			}else{
				if ($i == 0){
					$tableRows = Render::tableData('', '', '', '', 'tdcHeading', array(OOZ_TXT_152,OOZ_TXT_622,OOZ_TXT_623,OOZ_TXT_624,OOZ_TXT_625,OOZ_TXT_626), 'row');
									}
				$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
				$tableRows .= Render::tableData('', '', '', $class, '', $actionArray, 'row');
			}
			$i++;
			unset($actionArray);
		}
	}
	$html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_621);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}



function EditSLA()
{
$sql = 'select '.OOZ_SET_TABLE_PREFIX .'sla_rules.id, platformtable.menu_value as platform ,'.OOZ_SET_TABLE_PREFIX .'groups.group_name, Statustable.menu_value as Statusval ,'.OOZ_SET_TABLE_PREFIX .'sla_rules.first_sla,'.OOZ_SET_TABLE_PREFIX .'sla_rules.sla
            from  '.OOZ_SET_TABLE_PREFIX .'sla_rules left join   '.OOZ_SET_TABLE_PREFIX .'groups on '.OOZ_SET_TABLE_PREFIX .'groups.group_id= '.OOZ_SET_TABLE_PREFIX .'sla_rules.group_id left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as platformtable on platformtable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.platform_id
            left join '.OOZ_SET_TABLE_PREFIX .'custom_field_menu_values as Statustable on Statustable.menu_value_id ='.OOZ_SET_TABLE_PREFIX .'sla_rules.Status_id where platformtable.custom_field_id=19 and Statustable.custom_field_id=3 and  '.OOZ_SET_TABLE_PREFIX .'sla_rules.id=\''.$_GET['id'].'\'';
$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
$rowVals = DB::fetchArray($result);
$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=updateSLA', 'POST', 'updateSLA','');
//$tableRows = Render::tableData('2', '', array('left'), 'tdcHeading', '', array(Render::languageAlias('OOZ_TXT_630', 'OOZ_TXT_630') ), 'row');
//$tableRows .= Render::tableData('2', '', array('left'), '', '', array($massage), 'row');

		
		
		$itemField[Render::languageAlias('OOZ_TXT_625', 'OOZ_TXT_625')] = Render::textBox('sla1',$rowVals['first_sla'],'3', 'formField');
		$itemField[Render::languageAlias('OOZ_TXT_626', 'OOZ_TXT_626')] = Render::textBox('sla',$rowVals['sla'],'3', 'formField');
		
		$topTableRows = Render::tableData('', array('', ''), array('left', 'left'), '', array('tdform', 'tdformIndent'), array ('<strong>Platform :</strong>', $rowVals['platform']),'row');
		$topTableRows .= Render::tableData('', array('', '%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), array ('<strong>Group :</strong>', $rowVals['group_name'] ),'row');
		$topTableRows .= Render::tableData('', array('', ''), array('left', 'left'), '', array('tdform', 'tdformIndent'), array ('<strong>Status:</strong>', $rowVals['Statusval'] ),'row');
		$html .= Render::table('', '0', '5', '0', 'form-data', $topTableRows);
		
		foreach ($itemField as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . ' :</strong>', $field);
		//$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdform'), $cellData,'');
		$tableRows .= Render::tableData('', array('',''), array('left','left'), '', array('tdform','tdform'), $cellData,'row');
		}
	
		
	$html .= Render::table('', '0', '5', '0', 'sla-form', $tableRows);
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$html .=Render::hiddenField('id',$rowVals['id']);
	$html .= Render::endFormButtons($buttonArray, '1','2');
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', Render::languageAlias('OOZ_TXT_630', 'OOZ_TXT_630'));
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
	
}


function updateSLA()
{
	unset ($_POST['submit_button'], $_POST['reset']);
	
	if ($_POST['sla1']!='' & $_POST['sla']!='')
 	{
 	
	 $sql = 'update  '.OOZ_SET_TABLE_PREFIX .'sla_rules set first_sla='.$_POST['sla1'].',sla='.$_POST['sla'].'  where id=\''.$_POST['id'].'\'';
	 $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	
	 ShowSLA();
 	}
	
}


function deleteSLA()
{
	
	$sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "sla_rules WHERE id = '".$_GET['id']."'";
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	ShowSLA();
}

function repeatedSLA($platform_id,$group_id,$Status_id )
{
	$sql = 'select * from  '.OOZ_SET_TABLE_PREFIX .'sla_rules  where platform_id='.$platform_id.' and group_id='.$group_id.' and Status_id='.$Status_id;
	
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	if (DB::numRows($result) != 0){
		
		return false;
	}
	else
	{
		return true;
	}
	
}


switch (@$_GET['option']) {
	case 'NewSLA' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		NewSLA();
		break;
	case 'AddSLA' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		AddSLA();
		break;
	case 'ShowSLA' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		ShowSLA();
		break;
	case 'EditSLA' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		EditSLA();
		break;
	case 'updateSLA' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		updateSLA();
		break;
	case 'deleteSLA' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		deleteSLA();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showSettingsOptions();
		break;
}
?>