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
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_Pops');
/**
 * Shows secured action options
 */
function showSettingsOptions (){
	$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=bulk_update_pops','POST', 'showSettingsOptions','','multipart/form-data');
	$sql = "SELECT apz.Id, apz.POPId, apz.POPName, az.zone, apz.SDM, apz.FCC, apz.average_sla, apz.sla 
	FROM aims_Pops_Zone AS apz 
	JOIN aims_Zones AS az ON apz.Zone = az.Id
	WHERE apz.pop_type = '1'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	//$tableRows .= Render::tableData('', '', '', '' , '',array('<a href="index.php?controller=administration_main&subcontroller=administration_Pops&option=NewPops" class="add-agent">Add Pops</a>'), 'row');
	$tableRows .= Render::tableData('', '', '', 'tdcHeading' , '',array('POP Name', 'POPId', 'Zone', 'SLA', 'SLA Average', 'Manegement', 'Action'), 'row');
	while ($menuRow = DB::fetchArray($result)) {
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		// Build menu and sub menu item array
		($menuRow['SDM']=='1') ? $SDM='<font color="red">SDM</font>':$SDM='';
		($menuRow['FCC']=='1') ? $FCC=' <font color="red">FCC</font>':$FCC='';
		$manage='<a href="'.OOZ_EVE_BASE_URL .'&option=viewPops&id='.$menuRow['Id'].'" class="edit"><img src="'.OOZ_SET_IMAGE_PATH.'/icons/Write.png" border=0 width=16 hieght=16 alt="Edit" title="Edit" /></a>   '.$SDM.$FCC;
		$action=Render::checkBox('action[]', $menuRow['Id'],'','formField" id="action[]" "');
		$cellData[] =$menuRow['POPName'];
		$cellData[] =$menuRow['POPId'];
		$cellData[] =$menuRow['zone'];
		$cellData[] =$menuRow['sla'];
		$cellData[] =$menuRow['average_sla'];
		$cellData[] =$manage;
		$cellData[] =$action;
		$tableRows .= Render::tableData('', '', '', $class , '', $cellData, 'row');
		unset($cellData);
		
	}
	//$tableRows .= Render::formButton('submit','update','Update Bulk POPs','formButton','');
	$html .= '<div class="padding-all">'.Render::table('100%', '0', '2', '2', 'tcBorder', $tableRows).'</div>';
	$html .= Render::formButton('submit','edit_bulk','Edit Bulk POPs','formButton','');
	// Show page
	define('OOZ_HEADING',"Pops");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
}


/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */

/*function NewPops(){
	$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=addPops', 'POST', 'NewPops','','multipart/form-data');
	$html .= Render::table('', '0', '5', '0', 'tcBorder', $tableRows);

	$columnArray = array('*');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'Zones', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$zone[] 	= $row['zone'];
		$id[] 	    = $row['Id'];
		$i++;
	}
		
	$cellData = array('<strong>Zone</strong>: ', Render::menu('zone' , $id, $zone,'', 'formField',' id="platform" onchange="loadProblem()"'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
		
	$cellData = array('<strong>POP Name</strong>: ',Render::textBox('POPName', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>POP Id</strong>: ',Render::textBox('POPId', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endForm = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);

	define('OOZ_HEADING',"Closing Reason");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function addPops()
{
	$columnArray['zone']= $_POST['zone'];
	$columnArray['POPId']= $_POST['POPId'];
	$columnArray['POPName']= $_POST['POPName'];
	$sql = DB::sqlInsert('aims_Pops_Zone', $columnArray,'');
	DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	?>
	<script>
	location.href='index.php?controller=administration_main&subcontroller=administration_Pops';
	</script>
	<?php
}*/

function viewPops()
{
	$sql = 'SELECT apz.Id, apz.POPId, apz.POPName, az.id AS zoneId, az.zone, apz.SDM, apz.FCC, apz.fcc_migrate, apz.average_sla, apz.sla FROM aims_Pops_Zone AS apz JOIN aims_Zones AS az ON apz.Zone = az.Id WHERE apz.Id='.$_GET['id'];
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
		
	$cellData = array('<strong>POP Name</strong>: ',$menuRow['POPName']);
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);

	$cellData = array('<strong>POP Id</strong>: ',$menuRow['POPId']);
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>Average SLA</strong>: ',$menuRow['average_sla']);
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
		
	$cellData = array('<strong>SLA</strong>: ',Render::textBox('sla', $menuRow['sla'], OOZ_SET_FORM_FIELD_WIDTH, 'formField"  '));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);

	$cellData = array('',Render::hiddenField('id',$_GET['id']));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	/*($menuRow['SDM']=='1')?$selectedValue=$menuRow['SDM']:$selectedValue='';
	$cellData = array('SDM',Render::checkBox('SDM', $menuRow['SDM'], $selectedValue, 'formField". disabled=disabled' ,''));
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
	*/
	$buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endForm = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING',"Edit Closing Reason");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function bulk_update_pops()
{
	print_r($_POST['action']);
	$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=update_bulk_pops', 'POST', 'update_bulk_pops','','multipart/form-data');
	$html .= Render::table('', '0', '5', '0', 'tcBorder', $tableRows);
	
	$cellData = array('<strong>SLA</strong>: ',Render::textBox('sla', $menuRow['sla'], OOZ_SET_FORM_FIELD_WIDTH, 'formField"  '));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	foreach ($_POST['action'] as $action) 
	{
		$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', array('','<input name="id[]" id="update_action" type="hidden" value='.$action.'>'), 'row');
	}
	$buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endForm = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING',"Edit Bulk Pops SLA");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
}
function update_bulk_pops()
{
	$pops[]= $_POST['id'];
	print_r($pops[0]);
	$columnArray['sla'] = $_POST['sla'];
	$columnArray['modified'] = time();
	//print_r($columnArray);
	foreach ($pops[0] as $value) 
	{
		$sql = DB::sqlUpdate('aims_Pops_Zone', $columnArray,'where Id='.$value);
		//echo $sql;
		DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	}
	
}

function updatePops()
{
	//$columnArray['zone']= $_POST['zone'];
	//$columnArray['POPId']= $_POST['POPId'];
	//$columnArray['POPName']= $_POST['POPName'];
	$columnArray['sla'] = $_POST['sla'];
	//(isset($_POST['SDM'])) ? $columnArray['SDM'] = '1': $columnArray['SDM'] = '0';
	//(isset($_POST['FCC'])) ? $columnArray['FCC'] = '1': $columnArray['FCC'] = '0';
	//(isset($_POST['fcc_migrate'])) ? $columnArray['fcc_migrate'] = '1': $columnArray['fcc_migrate'] = '0';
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
		Render::secureEnd($_SESSION['access_role_id'], 4);
		viewPops();
		break;
	
	case 'updatePops' :
		Render::secureEnd($_SESSION['access_role_id'], 4);
		updatePops();
		break;
	case 'deletePops' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		deletePops();
		break;
	case 'bulk_update_pops' :
		Render::secureEnd($_SESSION['access_role_id'], 4);
		bulk_update_pops();
		break;
	case 'update_bulk_pops' :
		Render::secureEnd($_SESSION['access_role_id'], 4);
		update_bulk_pops();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 4);
		showSettingsOptions();
		break;
}
?>