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
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_FCC');
/**
 * Shows secured action options
 */
 
$settings = parse_ini_file('configuration/server_settings.php');
$FCCRequestsUsersArray=explode(',',$settings['FCCRequestsAccess']);
$columnArray = array ('user_name');
$condition = "WHERE user_id = '".$_SESSION['access_user_id']."'";
$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
$row = DB::fetchArray($result);
if (!in_array($row['user_name'],$FCCRequestsUsersArray)) {	
 echo "<script>
  alert('You do not have permission');
  history.go(-1);</script>";
} 
function showSettingsOptions (){
	$form = Render::startForm(OOZ_EVE_BASE_URL . '', 'POST', 'fccrequests');
	$form .= 'Ticket ID:  &nbsp;&nbsp;'.Render::textBox('ticket_id', $_POST['ticket_id'], $size = '20', $class = '').'&nbsp;&nbsp;&nbsp;';
	//	$tableRows .= Render::tableData('', array('30%', '70%'), 'left', '' , 'tdc1', $tableData, 'row');
	$buttonArray[] = Render::formButton('submit','submit_button','Show','formButton');
	$form .= Render::endFormButtons($buttonArray, '2');
	$tableRows .= Render::tableData('', '', '', '' , 'tdc1', array($form), 'row');
	//$html = Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
	if($_POST['ticket_id']!='')
	{
	 $html.='<br><br><br>................<br>';
	 $sql = "SELECT service_response,service_request,R.created AS requesTime FROM aims_services_request_response R JOIN aims_services_error_logs E ON R.services_logs_id=E.id WHERE log_type=1 AND item_id=".$_POST['ticket_id'];	
	 //echo $sql;
	 $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	 if(DB::numRows($result)>0)
	 {
	  $tableRows .= Render::tableData('', '', '', 'tdcHeading' , '',array('Request Time', 'Request', 'Response'), 'row');
	  while ($menuRow = DB::fetchArray($result))
	  {
	   $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
	   $cellData[] =date('Y-m-d H:i:s',$menuRow['requesTime']);
	   $cellData[] ='<textarea rows="6" cols="50">'.$menuRow['service_request'].'</textarea>';
	   $cellData[] ='<textarea rows="6" cols="50">'.$menuRow['service_response'].'</textarea>';
	   $tableRows .= Render::tableData('', '', '', $class , '', $cellData, 'row');
	   unset($cellData);
	  }
	 }
     else
	 {
	  $cellData[]='<font color="red"><center>No data found for ticket number: '.$_POST['ticket_id'].'</center></font>';
	  $tableRows .= Render::tableData('', '', '', $class , '', $cellData, 'row');
	 }	 
	}
	$html = Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', 'FCC Request/Responses');
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}


function viewPops()
{
	$sql = 'SELECT apz.Id, apz.POPId, apz.POPName, az.id AS zoneId, az.zone,SDM, FCC, fcc_migrate FROM aims_Pops_Zone AS apz JOIN aims_Zones AS az ON apz.Zone = az.Id WHERE apz.Id='.$_GET['id'];
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$menuRow = DB::fetchArray($result);

	$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=updatePops', 'POST', 'UpdatePops','','multipart/form-data');
	$html .= Render::table('', '0', '5', '0', 'tcBorder', $tableRows);

	$columnArray = array('*');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'Zones', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$zone[] 	= $row['zone'];
		$id[] 	    = $row['Id'];
	}
	$cellData = array('<strong>Zone</strong>: ', $menuRow['zone']);
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
		
	$cellData = array('<strong>POP Name</strong>: ',Render::textBox('POPName', $menuRow['POPName'], OOZ_SET_FORM_FIELD_WIDTH, 'formField" readonly '));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>POP Id</strong>: ',Render::textBox('POPId', $menuRow['POPId'], OOZ_SET_FORM_FIELD_WIDTH, 'formField" readonly '));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('',Render::hiddenField('id',$_GET['id']));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	($menuRow['SDM']=='1')?$selectedValue=$menuRow['SDM']:$selectedValue='';
	$cellData = array('SDM',Render::checkBox('SDM', $menuRow['SDM'], $selectedValue, 'formField',''));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	($menuRow['FCC']=='1')?$selectedValue=$menuRow['FCC']:$selectedValue='';
	$cellData = array('FCC',Render::checkBox('FCC', $menuRow['FCC'], $selectedValue, 'formField',''));
	//checkBox($name, $value, $selectedValue, $class, $javascript = '')
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	if ($menuRow['FCC']=='1') {
		($menuRow['fcc_migrate']=='1')?$selectedValue=$menuRow['fcc_migrate']:$selectedValue='';
		$cellData = array('FCC Migrate',Render::checkBox('fcc_migrate', $menuRow['fcc_migrate'], $selectedValue, 'formField',''));
		$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
		unset($cellData);
	}
	$buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endForm = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING',"Edit Closing Reason");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function updatePops()
{
	//$columnArray['zone']= $_POST['zone'];
	//$columnArray['POPId']= $_POST['POPId'];
	//$columnArray['POPName']= $_POST['POPName'];
	(isset($_POST['SDM'])) ? $columnArray['SDM'] = '1': $columnArray['SDM'] = '0';
	(isset($_POST['FCC'])) ? $columnArray['FCC'] = '1': $columnArray['FCC'] = '0';
	(isset($_POST['fcc_migrate'])) ? $columnArray['fcc_migrate'] = '1': $columnArray['fcc_migrate'] = '0';
	$columnArray['modified'] = time();
	$sql = DB::sqlUpdate('aims_Pops_Zone', $columnArray,'where Id='.$_POST['id']);
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	?>
	<script>
	location.href='index.php?controller=administration_main&subcontroller=administration_Pops';
	</script>
	<?php 
}

/*function deletePops()
{
	$sql = 'delete from aims_Pops_Zone where Id='.$_GET['id'];
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	?>
	<script>
	location.href='index.php?controller=administration_main&subcontroller=administration_Pops';
	</script>
	<?php 
}*/

switch (@$_GET['option']) {

	case 'NewPops' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		NewPops();
		break;
	case 'addPops' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		addPops();
		break;
	case 'viewPops' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		viewPops();
		break;
	
	case 'updatePops' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		updatePops();
		break;
	case 'deletePops' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		deletePops();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showSettingsOptions();
		break;
}
?>