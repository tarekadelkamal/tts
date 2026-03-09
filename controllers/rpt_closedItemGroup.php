<?php 
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_file.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
if($_SESSION['TeamLeader']==1)
{

$html = Render::startForm('index.php?controller=' . $_GET['controller'].'&subcontroller='. $_GET['subcontroller'],'POST','repform');
		// Show Query Option 
		$columnArray = array('group_id', 'group_name');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
		$groupValue[] = $row['group_id'];
		$groupName[] = $row['group_name'];
		}
		
		if($_POST['startDate'])
		{
		$startDateStr=date('d-m-Y',strtotime($_POST['startDate']))." 00:00:00";
		}
		else
		{
		$startDateStr=date('d-m-Y')." 00:00:00";
		}
		
		if($_POST['endDate'])
		{
		$endDateStr=date('d-m-Y',strtotime($_POST['endDate']))." 23:59:59";
		}
		else
		{
		$endDateStr=date('d-m-Y')." 23:59:59";
		}
		
		if(strtotime($_POST['endDate'])-strtotime($_POST['startDate'])>2678400)
	  {
	    $html ='Date interval have to be less than 30 day';
	    define('OOZ_BODY', $html);
	    define('OOZ_HEADING', OOZ_TXT_307);
	    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	    return;

	
	}
		
		$columnArray = array('menu_value','sub_menu_values');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 19 ', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		//$i=0;
		while ($row = DB::fetchArray($result)) {
		$platName[] 	  = $row['menu_value'];
		$problemValue[$row['menu_value']] = explode(',',$row['sub_menu_values']); 
		//$i++;
		}
		
	
		$tableRows = Render::tableData('', array('25%', '25%','25%', '25%'), array('left', 'left','left', 'left'), '', 'tdc2', array('<strong>Group :</strong>',Render::menu('GroupId' , $groupValue, $groupName,"0", 'formField',''),'<strong>Product :</strong>',Render::menu('platform' ,$platName,$platName,'', 'formField',' id="platform" onchange="loadProblem()"')), 'row',' Valign="top" ') ;
		$tableRows.= Render::tableData('', array('25%', '25%','25%', '25%'), array('left', 'left','left', 'left'), '', 'tdc1', array('<strong>problem :</strong>',Render::menu('problem' , @array('ALL'), @array('ALL'),'', 'formField','id="problem" onchange="listClosingReason()"'),'<strong>closing reason :</strong>',Render::menu('closingReason' ,array('ALL'),array('ALL'),'', 'formField','id="closingReason"')), 'row',' Valign="top" ') ;
		$tableRows.= Render::tableData('', array('25%', '25%','25%', '25%'), array('left', 'left','left', 'left'), '', 'tdc2', array('<strong>Start Date :</strong>',Render::textBox('startDate',$startDateStr, '20', 'formField'),'<strong>End Date :</strong>',Render::textBox('endDate',$endDateStr, '20', 'formField')), 'row',' Valign="top" ') ;
		$tableRows .=Render::tableData('', array('25%'), array('left'), '', 'tdc1', array('<input type="submit" value="Search" class="formField">'), 'row',' Valign="top" ');
		
				
		
	
	
	if($_SERVER['REQUEST_METHOD']=="POST")
		{
		$tableRows .= Render::tableData('', array('25%', '25%','25%','%25'), array('left', 'left','left','left'), 'tdcHeading', '', array('Product','problem','closing Reason','counter'), 'row',' ') ;
		
		$sql ="select custom_field_19 as Product,custom_field_18 as problem ,custom_field_48 as closingReason, count(item_id)  as counter from aims_items where custom_field_3='Closed'  and core_log_updated>='".strtotime($_POST['startDate'])."' and  core_log_updated <='".strtotime($_POST['endDate'])."' and custom_field_19='".$_POST['platform']."' ";
		
		if($_POST['GroupId']!='0')
		{
			$cdn1="and group_security='".$_POST['GroupId']."'";
		}
		$sql.=$cdn1;
		
		if($_POST['closingReason']!='ALL')
		{
			$cdn="and custom_field_48='".$_POST['closingReason']."'";
		}
		
		if($_POST['problem']!='')
		{
			$cdn="and custom_field_18='".$_POST['problem']."'";
		}

		$sql.=$cdn;
		$sql.= ' group by custom_field_19,custom_field_18,custom_field_48';
		//echo $sql;
		
		$result= DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i=0;
		while ($row = DB::fetchArray($result)) {
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		$tableRows .= Render::tableData('', array('25%', '25%','25%','25%'), array('left', 'left','left','left'),$class, '', array($row['Product'],$row['problem'],$row['closingReason'],$row['counter'] ), 'row',' Valign="top" ') ;
		$i++;
		}
		
		}
		$html .= Render::table('100%', '0', '5', '0', '', $tableRows);
		$html .='</form>';
		$html.="<script>
	function loadProblem()
	{
		selecteValue=document.getElementById('platform').options[document.getElementById('platform').selectedIndex].value;
		for(j=document.getElementById('problem').options.length-1;j>=0;j--)
			{
			document.getElementById('problem').remove(j);
			};
			";
		// CR#3756
		$html .="
						var optn = document.createElement('OPTION');
			   			optn.text = 'All';
						optn.value = '';
						document.getElementById('problem').options.add(optn);";
        // End of CR
		foreach($platName as $plat)
		{
		
						
		$html .=" if (selecteValue=='".$plat."'){";
			foreach($problemValue[$plat] as $val){
			$html .="
						var optn = document.createElement('OPTION');
			   			optn.text = '".$val."';
						optn.value = '".$val."';
						document.getElementById('problem').options.add(optn);";
			}
		           
		           
		$html .=" listClosingReason();}";
		}
		
		
	

	$html.="}
	loadProblem();
	</script>";
		
	}
	else
	{
		$html ='Only Team Leaders have access to this Page';
	}
	
		define ('OOZ_HEADING','Closed Items By Closing Reasons');
		define ('OOZ_BODY', $html);
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);		
?>