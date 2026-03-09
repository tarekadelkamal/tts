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

require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_error_handler.class.php';
/**
 * Controller specific constants
 */
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_GroupOnlineAgents');
/**
 * Shows secured action options
 */
if($_SESSION['TeamLeader']==1)
{
function showSettingsOptions ()
{

	$html = Render::startForm('index.php?controller=' . $_GET['controller'].'&subcontroller='. $_GET['subcontroller'],'POST','repform');
	// Show Query Option
	$sqlG = "select groups From aims_group_members WHERE user_id = ".$_SESSION['access_user_id'];
	$resultOfG = DB::query($sqlG, DSN, OOZ_SET_SHOW_SQL);
	$rowG = DB::fetchArray($resultOfG);
	$groupArray = explode('}-{',$rowG['groups']);
	$groupSTR   =implode(",", $groupArray);
	$groupSTR=substr($groupSTR,0,-1);
	$groupSTR=substr($groupSTR,1);
	$columnArray = array('group_id', 'group_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups where group_id in ('.$groupSTR.')', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$groupValue[] = $row['group_id'];
		$groupName[] = $row['group_name'];
	}
	($_POST['GroupId']=='')?$groupID=$groupValue[0]:$groupID=$_POST['GroupId'];
	$maxTickets=getMaxTickets($groupID);
	($maxTickets==0)? $maxTicketValue=MAXTICKETS:$maxTicketValue=$maxTickets;
	$maxArray=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15);
	if((count($groupValue)==1) && ($_SERVER['REQUEST_METHOD']=="GET"))
	{
	 $html .='<input type="hidden" name="GroupId" value="'.$groupValue[0].'"><script>repform.submit();</script>';
	}
	else
	{ 
		$tableRows= Render::tableData('4', array('100%'), array('left'), '', 'section-title', array('<div><span>'.OOZ_TXT_665.'</span></div>'), 'row',' Valign="top" ') ;
		$URL = Render::url('?controller=administration_main&subcontroller=administration_onlineUsersReport', 'here', 'URLNav');
		$tableRows.= Render::tableData('4', array('100%'), array('left'), '', 'tdc1', array('To view reports for each agent click '.Render::secureReturn($URL, $_SESSION['access_role_id'], 5),'' ), 'row',' Valign="top" ') ;
		$tableRows.= Render::tableData('4', array('10%'), array('left'), '', 'section-title', array('<div><span>Online Agents</span></div>'), 'row',' Valign="top" ') ;
		$tableRows.= Render::tableData('', array('10%', '20%','10%','60%'), array('left','left', 'left','left'), '', 'tdc1', array('<strong>Group :</strong>',Render::menu('GroupId' , $groupValue, $groupName,$_POST['GroupId'], 'formField" onchange="repform.submit();',''),'The maximum tickets per round for this group is: '.$maxTicketValue.', to modify it <a href="#" id="maxTrigger">click here</a>','' ), 'row',' Valign="top" ') ;
		if($_SERVER['REQUEST_METHOD']=="POST")
		{		
			$sqlUsers = "select aims_group_members.user_id,user_name From aims_group_members left join aims_users on aims_group_members.user_id=aims_users.user_id  WHERE aims_group_members.groups like '%{".$_POST['GroupId']."}%' AND aims_users.user_id != 3";
			$result= DB::query($sqlUsers, DSN, OOZ_SET_SHOW_SQL);
			$userValue[] = 'all';
			$userName[]  = 'All Users';
			while ($row = DB::fetchArray($result)) {
				$userValue[] = $row['user_id'];
				$userName[]  = $row['user_name'];
			}
			$tableRows .= Render::tableData('', array('10%', '20%','10%','60%'), array('left','left', 'left','left'), '', 'tdc1', array('<strong>Filter :</strong>',Render::menu('UserID' , $userValue, $userName,$_POST['UserID'], 'formField" onchange="repform.submit();','') ), 'row',' Valign="top" ') ;
		}
		$tableRows.= Render::startForm('index.php?controller=' . $_GET['controller'].'&subcontroller='. $_GET['subcontroller'],'POST','','').Render::tableData('', array('20%', '20%'), array('left', 'left'), '', 'tdc1', array('<strong>Maximum tickets/Round :</strong>',Render::hiddenField('groupID', $groupID).Render::menu('maxTicketsPerRound' , $maxArray, $maxArray,$maxTicketValue, 'formField',''),Render::formButton('submit','save','Save', $class, $javascript) ), 'row',' id="maxRow" Valign="top" style="display:none;"').'</form>';
	}
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	$html .='</form>';
	$tableRows="";
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
		//$sqlUsers = "select aims_group_members.user_id,user_name,first_name,last_name,online,assignCounter,assignedStatuses From aims_group_members left join aims_users on aims_group_members.user_id=aims_users.user_id  WHERE aims_group_members.groups like '%{".$_POST['GroupId']."}%' AND aims_users.user_id != 3 ";
		$sqlUsers = "select aims_group_members.user_id,user_name,first_name,last_name,online,assignCounter,assignedStatuses,assignedGroup From aims_group_members left join aims_users on aims_group_members.user_id=aims_users.user_id  WHERE aims_group_members.groups like '%{".$_POST['GroupId']."}%' AND aims_users.user_id != 3";
		if ( ! empty($_POST['UserID']) && $_POST['UserID'] != 'all') {
			$sqlUsers .= " AND aims_group_members.user_id = ".$_POST['UserID']." ";
		}
		$result= DB::query($sqlUsers, DSN, OOZ_SET_SHOW_SQL);
		$html .= Render::startForm('index.php?controller=' . $_GET['controller'].'&subcontroller='. $_GET['subcontroller'].'&option=updateAgents','POST','UpdateStatus');
		$tableRows .= Render::tableData('', array('15%', '15%','10%','10%','10%','10%'), array('left','left','left','left','left','left'), 'tdcHeading', '', array('User Name','Name','assigned Tickets','Availability','Online','Offline' ), 'row',' Valign="top" ') ;
		while ($row = DB::fetchArray($result)) {
		    if($row['assignedStatuses']!='')
			 $statuses=explode(',',$row['assignedStatuses']);
			else
			 $statuses='';
			$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
			$tableRows .= Render::tableData('', array('5%', '5%','5%','5%','10%','10%'), array('left','left','left','left','left','left'),$class,'', array($row['user_name'],$row['first_name'].' '.$row['last_name'] ,$row['assignCounter'],Render::image(OOZ_SET_IMAGE_PATH . $row['online'].'.png' ,OOZ_SET_SHOW_IMAGES),Render::radioButton('online['.$row['user_id'].']','1',$row['online'],'formField" id="online['.$row['user_id'].']" "'),Render::radioButton('online['.$row['user_id'].']','0',$row['online'],'formField" id="online['.$row['user_id'].']" "')  ), 'row','') ;
			//$tableRows .= Render::tableData('1', array('20%', '20%', '10%', '10%', '10%', '10%'), array('left','left','left','left','left','left'),$class,'', array('Statuses',listStatuses($statuses,$row['user_id'],'','','','')), '','') ;
			$tableRows .='<tr><td colspan="8">'.listStatuses($statuses,$row['user_id'],$class).'</td></tr>';
			$tableRows .='<tr><td colspan="8">'.listGroups($row['assignedGroup'],$row['user_id'],$class).'</td></tr>';
			$i++;
		}
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		$buttons= '<div class="margin-top"><input type="button" value="Make All Offline " class="off-btn" onclick="changeRadioStatus(0);">&nbsp;&nbsp;<input type="button" value="Make All Online" class="on-btn" onclick="changeRadioStatus(1);">&nbsp;&nbsp;<input type="submit" value="Update" class="formField"><input type="hidden" name="groupID" value="'.$groupID.'" id="groupID" /></Form>' ;
	}
	else
	{
		$html .='<script>repform.submit();</script>';
	}
	$html .= Render::table('100%', '0', '2', '2', 'tcBorder', $tableRows);
	$html .=$buttons;
	$html .='<script>function changeRadioStatus(val)
	{
	var myInputArray = document.forms[2].getElementsByTagName("INPUT");
  		for (var i=0; i<myInputArray.length; i++) {
    			if (myInputArray[i].type == "radio") {
    			if(myInputArray[i].value == val.toString()) {
    			 myInputArray[i].checked=true; 
    			}
			 }
  		}
	}
	</script>';
	// Show page
	define('OOZ_HEADING',"My Group Online Agents");
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function updateAgents()
{
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
	  /*echo '<pre>';
	  print_r($_POST);
	  echo '</pre>';*/
	  //echo die('</pre>hh');
	 foreach($_POST['online'] as  $key => $value)
	 {
	  $sqlupdate="UPDATE aims_users SET online='".$value."'";
	  
	  if(is_array($_POST['statuses'][$key]))
	  {
	   $statusesValue=implode(',',$_POST['statuses'][$key]);
	   $sqlupdate.=" , assignedStatuses='".$statusesValue."'";
	  }
	  else
	  {
	   $sqlupdate.=" , assignedStatuses=''";
	  }
	  $sqlupdate.=" WHERE user_id='".$key."'";
	  //echo $sqlupdate.'<br>';
	  DB::query($sqlupdate, DSN, OOZ_SET_SHOW_SQL);
	  
	  if($_POST['groups'][$key]!='')
	  {
	   $sqlupdateGroup="UPDATE aims_users SET ";
	   $groupsValue=explode('_',$_POST['groups'][$key]);
	   $sqlupdateGroup.="  assignedGroup=".$groupsValue[1];
	   $sqlupdateGroup.=" WHERE user_id=".$key;
	   //echo $sqlupdateGroup.'<br>';
	  }
	  DB::query($sqlupdateGroup, DSN, OOZ_SET_SHOW_SQL);
	  
	  reccordUserInterval($key,$value);
	 }
    }
	header("Location: index.php?controller=administration_main&subcontroller=administration_GroupOnlineAgents");
	exit();
}


switch (@$_GET['option']) {

	case 'updateAgents' :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		updateAgents();
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 3);
		showSettingsOptions();
		break;
}
}
else
{
	define('OOZ_HEADING',"My Group Online Agents");
	define('OOZ_BODY', 'Only Team Leaders have access to this Page');
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
	
}

if($_POST['save']!='')
{
 $sqlupdate="update aims_groups set maxTickets=".$_POST['maxTicketsPerRound']." where group_id=".$_POST['groupID'];
 //echo '<script>alert("'.$sqlupdate.'")<//script>';
 DB::query($sqlupdate, DSN, OOZ_SET_SHOW_SQL); 
 header("Location: index.php?controller=administration_main&subcontroller=administration_GroupOnlineAgents");
}

function getMaxTickets($groupID)
{
 $sql="SELECT  maxTickets FROM aims_groups WHERE group_id='".$groupID."'";
 $result=DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 $row=mysql_fetch_array($result);
 return $row["maxTickets"];
}

function listStatuses($selectedValue='',$user_id,$class)
{
 $sql="SELECT menu_value FROM aims_custom_field_menu_values WHERE custom_field_id=3";
 $result=DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 $i=0;
 //$tableRows='';
 $table='<table cellspacing="0" cellpadding="0"><tr class="'.$class.'">';
 while($row=mysql_fetch_array($result))
 {
  if($row["menu_value"]!='Closed')
  {
   if(is_array($selectedValue))
   {
    if(in_array($row["menu_value"],$selectedValue))
    $selected=$row["menu_value"];
   } 
 
   $table.='<td>'.Render::checkBox('statuses['.$user_id.']['.$i.']',$row["menu_value"], $selected, '', '').'</td>
   <td><font style="font-size:11px;">'.$row["menu_value"].'</font></td>';
   if ($i == 6) {
	$table .= '</tr><tr>';
   }
   //$tableRows.= Render::tableData('', array('10%', '20%','10%'), array('left', 'left','left'), '', 'tdc1', array($row["menu_value"],'',Render::checkBox('statuses['.$user_id.']['.$i.']',$row["menu_value"], $selected, '', '')), 'row',' Valign="top" ');
   $i++;
  }
 }
 //$table=Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
 $table.='</tr></table>';
 return $table;
}

function listGroups($selectedValue='',$user_id,$class)
{
 $i=0;
 $columnArray[]='groups';
 $condition=" WHERE user_id=".$user_id;
 $sql=DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
 $result=DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 $row=mysql_fetch_array($result);
 $groupsArray=explode('}-{',$row["groups"]);
 $groupsArray=array_filter($groupsArray);
 /*echo '<pre>';
 print_r($groupsArray);
 echo '</pre><br>';*/
 $table='<table cellspacing="0" cellpadding="0"><tr class="'.$class.'">';
 foreach ($groupsArray as $groupID)
 {
  $columnGroupData[]='group_name';
  $conditionGroupData=" WHERE group_id=".$groupID;
  $sqlGroupData=DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnGroupData, $conditionGroupData);
  $resultGroupData=DB::query($sqlGroupData, DSN, OOZ_SET_SHOW_SQL);
  $rowGroupData=mysql_fetch_array($resultGroupData);
  //unset($columnGroupData);
  $table.='<td>'.Render::radioButton('groups['.$user_id.']','groups_'.$groupID,'groups_'.$selectedValue, 'formField', '').$rowGroupData["group_name"].'</td>';
 }
 //$table=Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
 $table.='</tr></table>';
 return $table;
}

function reccordUserInterval($userID,$status)
{
 if($status=='1') // online
 {
  $sql="SELECT COUNT(*) AS counter FROM users_online_intervals WHERE userID=".$userID." AND offline=''";
  $result=DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
  $row=mysql_fetch_array($result);
  if($row["counter"]==0)
  {
   $columnArray['userID'] = $userID;
   $columnArray['online'] = time();
   $columnArray['offline'] = '';
   $columnArray['groupID'] = $_POST['groupID'];
   $sql=DB::sqlInsert('users_online_intervals', $columnArray);
   //echo $sql.'<br>';
   //die(print_r($_POST));
   DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
  }
 }
 else
 {
  $columnArray['offline'] = time();
  $condition = "WHERE userID =".$userID." AND offline=''";
  $sql = DB::sqlUpdate('users_online_intervals', $columnArray, $condition);
  //echo $sql.'<br>';
  DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 }
}
?>