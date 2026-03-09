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
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_AgentMessages');
/**
 * Shows secured action options
 */
function showSettingsOptions ()
{
    if($_SESSION['TeamLeader']!=1)
	{
	 echo die("You do not have sufficient permissions to access this page");
	}
	$columnArray = array ('*');
	$sql = DB::sqlSelect('aims_agent_messages', $columnArray," order by id");
	//echo $sql;
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	
	$tableRows .= Render::tableData('', '', '', '' , '',array('<a href="index.php?controller=administration_main&subcontroller=administration_AgentMessages&option=NewAgentMessages" class="add-agent">Add Agent Message</a>'), 'row');
	$tableRows .= Render::tableData('',array('50%','40%','10%'), '', 'tdcHeading' , '',array('Title','Message Status','Manegement'), 'row');
	$i=0;
	while ($menuRow = DB::fetchArray($result)) {	
		// Build menu and sub menu item array
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		$manage='<a href="'.OOZ_EVE_BASE_URL .'&option=viewAgentMessage&id='.$menuRow['id'].'" class="edit">Edit</a><a href="'.OOZ_EVE_BASE_URL .'&option=deleteAgentMessage&id='.$menuRow['id'].'" class="delete">Delete</a>';
		$cellData[] =$menuRow['title'];
		$cellData[] =$menuRow['messageStatus'];
		$cellData[] =$manage;
		$tableRows .= Render::tableData('','', '',$class, '', $cellData, 'row');
		unset($cellData);
		$i++;
	}
	
	$html = '<div class="padding-all">'.Render::table('100%', '0', '2', '2', 'tcBorder', $tableRows).'</div>';
	// Show page
	define('OOZ_HEADING',"Agent Messages");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
}


/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */

function NewAgentMessages()
{
    if($_SESSION['TeamLeader']!=1)
	{
	 echo die("You do not have sufficient permissions to access this page");
	}
	$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=addAgentMessage', 'POST', 'NewAgentMessages','NewAgentMessages','');
	//$tableRows = Render::tableData('', array('50%', '50%'), '', '', 'tdcHeading',array('Agent Messages Managment'), 'row');
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	//$html .= '<br>';
	//$tableRows = Render::tableData('2','50%', 'left', '', 'tdcHeading', array('Agent Messages'), 'row');
	
	
		/*$columnArray = array('menu_value','sub_menu_values');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 19 ', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i=0;
		while ($row = DB::fetchArray($result)) {
		$platName[] 	  = $row['menu_value'];
		$problemValue[$row['menu_value']] = explode(',',$row['sub_menu_values']); 
		$i++;
		}
		$platName=array();*/
		
	$cellData = array('<strong>Message Title</strong>: ',Render::textBox('messageTitle" id="messageTitle"', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField float-lt').'<span  id="nameErorr" class="error float-lt" style="display: none;"></span>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$groups=loadMenuData(array("columns"=>array('group_id','group_name'),"tableName"=>"groups","indexColumn"=>"group_id","returnColumn"=>"group_name"));
	$cellData = array('<strong>Groups</strong>: ', Render::menu('groups[]' ,$groups['index'],$groups['values'],'', 'formField',' id="groups" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	//$managers=loadMenuData(array("columns"=>array('user_id','user_name'),"tableName"=>"users","returnColumn"=>"user_name"));
	$cellData = array('<strong>Managers</strong>: ', '<div id="managersDiv">'.Render::menu('managers[]' ,'','','', 'formField',' id="managers"  multiple').'</div>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$platforms=loadMenuData(array("columns"=>array('menu_value'),"tableName"=>"custom_field_menu_values","condition"=>"custom_field_id= 19","returnColumn"=>"menu_value"));
	$cellData = array('<strong>Platforms</strong>: ', Render::menu('platforms[]' ,$platforms,$platforms,'', 'formField',' id="platforms" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	//$problems=loadMenuData(array("columns"=>array('sub_menu_values'),"tableName"=>"custom_field_menu_values","condition"=>"custom_field_id= 19","returnColumn"=>"sub_menu_values","commaSperated"=>""));
	$cellData = array('<strong>Problems</strong>: ', '<div id="problemsDiv">'.Render::menu('problems[]' ,'','','', 'formField',' id="problems" onchange="loadProblem()" multiple').'</div>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>Customer Number(s)</strong>: ',Render::textBox('custNumbers" id="custNumbers"', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField').'<span  id="accountErorr" style="padding-left:10px; color:green;">Customer number(s) should be, integer and comma separated</span>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$pops=loadPOPs();
	$cellData = array('<strong>POPs</strong>: ', Render::menu('pops[]',$pops,$pops,'', 'formField',' id="pops" onchange="loadProblem()" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	
	$cellData = array('<strong>Agent Message</strong>: ',Render::textA('agentMessage" id="agentMessage"', '',15,60, 'formField float-lt').'<span id="messageErorr" class="error float-lt" style="display: none;"></span>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>Message Status</strong>: ','Enabled'.Render::radioButton('messageStatus', 'yes','yes','formField','').'Disabled'.Render::radioButton('messageStatus', 'no','','formField','').'<div  id="messageErorr" style="float:right; margin-right:280px; display: none; color:red;"></div>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	/*$pops=loadMenuData(array("columns"=>array('sub_menu_values'),"tableName"=>"custom_field_menu_values","condition"=>"custom_field_id= 19","returnColumn"=>implode(',',"sub_menu_values")));
	$cellData = array('<strong>Problems</strong>: ', Render::menu('problems' ,$problems,$problems,'', 'formField',' id="problems" onchange="loadProblem()" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);*/
	//print_r(loadPOPs());
	
	$buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endForm = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING',"Agent Messages");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
	
}

function loadMenuData($parameters)
{
 $arr=array();
 $columnArray = $parameters['columns'];
 ($parameters['condition']!='')?$condition=' where  '.$parameters['condition']:$condition='';
 $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX.$parameters['tableName']. $condition , $columnArray);
 //echo $sql.'<br>';
 //$count=0;
 $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 $arrayIndexs[]='';
 $arrayValues[]='All';
 $arr[]='All';
 while ($row=DB::fetchArray($result))
 {
  if($parameters["indexColumn"]!='')
  {
   $arrayIndexs[]=$row[$parameters["indexColumn"]];
   $arrayValues[]=$row[$parameters["returnColumn"]];
   //array("index"=>$row[$parameters["indexColumn"]],"values"=>$row[$parameters["returnColumn"]]);
   //$count++;
  }
  else
  {
   $arr[]=$row[$parameters["returnColumn"]];
  } 
 }
 if($parameters["indexColumn"]!='')
  $arr=array("index"=>$arrayIndexs,"values"=>$arrayValues);
 
 /*echo '<pre>';
 print_r($arr);
 echo '</pre><br>';*/
 return $arr;
}

function EditMenu($name, $values, $displayValues, $selectedValue, $class, $other = '')
{
 $html = '<select name="' . $name . '" class="' . $class . '" ' . $other . '>';
 $i = 0;
 if (!is_array($values)) {
			$html = $html . '<option value="" selected>' . OOZ_TXT_366 . '</option>';
		} else {
			foreach ($values as $a) {
			//if( $name=='platforms')echo '<script>alert("'.$a.'")</script>';
			 (in_array($a,$selectedValue))?$selected='selected':$selected='';
			  $html = $html . '<option value=\'' . $a . '\' '.$selected.'>' . $displayValues[$i] . '</option>';
				$i++;
			}
		}
		$html .= '</select>';
		return $html;
}
	
function loadPOPs()
{
 $arr=array();
 /*require_once('controllers/nusoap.php');
 $client = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
 $resofpop = $client->call("getAllExchanges");*/
 $arr[]='All';
 $sql="select POPId,POPName from aims_Pops_Zone ORDER BY POPName";
 $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 while($row = DB::fetchArray($result))
 {
  $arr[]=$row['POPName'];
 }
 /*foreach($resofpop as $value)
 {
  //echo $value['exchangeName'].'<br>';
  $arr[]=$value['exchangeName'];
 }*/
 /*echo '<pre>';
 print_r($resofpop);
 echo '</pre>';*/
 return $arr;
}

function addAgentMessage()
{
 (@in_array('',$_POST['groups']))?$groups='':$groups=@implode(',',$_POST['groups']);
 (@in_array('',$_POST['managers']))?$managers='':$managers=@implode(',',$_POST['managers']);
 (@in_array('All',$_POST['platforms']))?$platforms='':$platforms=@implode(',',$_POST['platforms']);
 (@in_array('All',$_POST['problems']))?$problems='':$problems=@implode(',',$_POST['problems']);
 (@in_array('All',$_POST['pops']))?$pops='':$pops=@implode(',',$_POST['pops']);
 $columnArray['title']= $_POST['messageTitle'];
 $columnArray['groups']= $groups;
 $columnArray['managers']= $managers;
 $columnArray['platforms']= $platforms;
 $columnArray['problems']= $problems;
 $columnArray['customerNumbers']= $_POST['custNumbers'];
 $columnArray['popNames']= $pops;
 $columnArray['message']= $_POST['agentMessage'];
 $columnArray['messageStatus']= $_POST['messageStatus'];
 $sql = DB::sqlInsert('aims_agent_messages', $columnArray,'');
 //print_r(explode(',',$_POST['managers']));
 //print_r($_POST['groups']);
 //echo $_POST['groups'].'<br><br>';
 //echo die($sql);
 DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 ?>
<script>
  location.href='index.php?controller=administration_main&subcontroller=administration_AgentMessages';
</script>
<?php			
}

function viewAgentMessage()
{	
	if($_SESSION['TeamLeader']!=1)
	{
	 echo die("You do not have sufficient permissions to access this page");
	}
	$columnArray = array ('*');
	$sql = DB::sqlSelect('aims_agent_messages', $columnArray,'where id='.$_GET['id']);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$menuRow = DB::fetchArray($result);

$html = Render::startForm(OOZ_EVE_BASE_URL . '&option=UpdateAgentMessage', 'POST', 'UpdateAgentMessage','','multipart/form-data');
	//$tableRows = Render::tableData('', array('50%', '50%'), '', '', 'tdcHeading',array('Agent Message Managment'), 'row');
	
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	//$html .= '<br>';
	//$tableRows = Render::tableData('2','50%', 'left', '', 'tdcHeading', array('Agent Message'), 'row');
	$cellData = array('<strong>Message Title</strong>: ',Render::textBox('messageTitle" id="messageTitle"', $menuRow['title'], OOZ_SET_FORM_FIELD_WIDTH, 'formField  float-lt').'<span  id="nameErorr" class="error float-lt" style="color:red;"></span>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$groups=loadMenuData(array("columns"=>array('group_id','group_name'),"tableName"=>"groups","indexColumn"=>"group_id","returnColumn"=>"group_name"));
	$groupsArr=explode(',',$menuRow['groups']);
	//print_r($groups['index']);
	$cellData = array('<strong>Groups</strong>: ', EditMenu('groups[]' ,$groups['index'],$groups['values'],$groupsArr, 'formField',' id="groups" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	//$managers=loadMenuData(array("columns"=>array('user_id','user_name'),"tableName"=>"users","returnColumn"=>"user_name"));
	$managersArr=explode(',',$menuRow['managers']);
	$managers=loadMenuData(array("columns"=>array('user_id','user_name'),"tableName"=>"users","indexColumn"=>"user_id","returnColumn"=>"user_name"));
	$cellData = array('<strong>Managers</strong>: ', '<div id="managersDiv">'.EditMenu('managers[]' ,$managers['index'],$managers['values'],$managersArr, 'formField',' id="managers" multiple').'</div>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$platformsArr=explode(',',$menuRow['platforms']);
	$platforms=loadMenuData(array("columns"=>array('menu_value'),"tableName"=>"custom_field_menu_values","condition"=>"custom_field_id= 19","returnColumn"=>"menu_value"));
	//print_r($platforms);
	$cellData = array('<strong>Platforms</strong>: ', EditMenu('platforms[]' ,$platforms,$platforms,$platformsArr, 'formField',' id="platforms" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	//$problems=loadMenuData(array("columns"=>array('sub_menu_values'),"tableName"=>"custom_field_menu_values","condition"=>"custom_field_id= 19","returnColumn"=>"sub_menu_values","commaSperated"=>""));
	$problemsArr=explode(',',$menuRow['problems']);
	$cellData = array('<strong>Problems</strong>: ', '<div id="problemsDiv">'.EditMenu('problems[]' ,$problemsArr,$problemsArr,$problemsArr, 'formField',' id="problems" multiple').'</div>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>Customer Number(s)</strong>: ',Render::textBox('custNumbers" id="custNumbers"', $menuRow['customerNumbers'], OOZ_SET_FORM_FIELD_WIDTH, ' float-lt').'<span  id="accountErorr" class="float-lt" style="padding-left:10px; color:green;">Customer number(s) should be, integer and comma separated</span>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$popsArr=explode(',',$menuRow['popNames']);
	$pops=loadPOPs();
	$cellData = array('<strong>POPs</strong>: ', EditMenu('pops[]' ,$pops,$pops,$popsArr, 'formField',' id="pops" multiple'));
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	
	$cellData = array('<strong>Agent Message</strong>: ',Render::textA('agentMessage" id="agentMessage"', $menuRow['message'],15,60, 'formField').Render::hiddenField('id',$_GET['id']).'<div  id="messageErorr" class="error float-lt" style="color:red;"></div>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$cellData = array('<strong>Message Status</strong>: ','Enabled'.Render::radioButton('messageStatus', 'yes',$menuRow['messageStatus'],'formField','').'Disabled'.Render::radioButton('messageStatus', 'no',$menuRow['messageStatus'],'formField','').'<span id="messageErorr" class="error float-lt" style="color:red;"></span>');
	$tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
	unset($cellData);
	
	$buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endForm = Render::endFormButtons($buttonArray,'1');
	$tableRows .= Render::tableData('2', '', '', '' , 'btn-form-bg', array($endForm), 'row');
	$html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING',"Edit Agent Message");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
}

function UpdateAgentMessage()
{
 (@in_array('',$_POST['groups']))?$groups='':$groups=@implode(',',$_POST['groups']);
 (@in_array('',$_POST['managers']))?$managers='':$managers=@implode(',',$_POST['managers']);
 (@in_array('All',$_POST['platforms']))?$platforms='':$platforms=@implode(',',$_POST['platforms']);
 (in_array('All',$_POST['problems']))?$problems='':$problems=@implode(',',$_POST['problems']);
 (@in_array('All',$_POST['pops']))?$pops='':$pops=@implode(',',$_POST['pops']);
 $columnArray['title']= $_POST['messageTitle'];
 $columnArray['groups']= $groups;
 $columnArray['managers']= $managers;
 $columnArray['platforms']= $platforms;
 $columnArray['problems']= $problems;
 $columnArray['customerNumbers']= $_POST['custNumbers'];
 $columnArray['popNames']= $pops;
 $columnArray['message']= $_POST['agentMessage'];
 $columnArray['messageStatus']= $_POST['messageStatus'];
 $sql = DB::sqlUpdate('aims_agent_messages', $columnArray,'where id='.$_POST['id']);
 //echo die($sql);
 DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 ?>
  <script>
   location.href='index.php?controller=administration_main&subcontroller=administration_AgentMessages';
  </script>
 <?php 
}

function deleteAgentMessage()
{
 if($_SESSION['TeamLeader']!=1)
	{
	 echo die("You do not have sufficient permissions to access this page");
	}
			$sql = 'delete from aims_agent_messages where id='.$_GET['id'];
			
			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
			?>
			<script>
			location.href='index.php?controller=administration_main&subcontroller=administration_AgentMessages';
			</script>
			<?php 
	
}




switch (@$_GET['option']) {

	case 'NewAgentMessages' :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		NewAgentMessages();
		break;
	case 'addAgentMessage' :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		addAgentMessage();
		break;
	case 'viewAgentMessage' :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		viewAgentMessage();
		break;
	
	case 'UpdateAgentMessage' :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		UpdateAgentMessage();
		break;
	case 'deleteAgentMessage' :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		deleteAgentMessage();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		showSettingsOptions();
		break;
}
?>