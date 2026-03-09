<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

$settings = parse_ini_file('configuration/server_settings.php');

foreach ($settings as $key => $value) {
	define($key, $value);
}
$link = mysql_connect(OOZ_SET_DATABASE_HOST, OOZ_SET_DATABASE_USER, OOZ_SET_DATABASE_PWD);
mysql_select_db(OOZ_SET_DATABASE_NAME);
$groups=getActiveGroups();
/*echo '<pre>';
 print_r($groups);
 echo '</pre>';
 die();*/
foreach ($groups as $key=>$group)
{
 $tickets = getActiveGroupTickets($group[0]);
 foreach($tickets as $key => $ticket)
 { 
 /*echo '<pre>tickets=';
 print_r($ticket);
 echo '</pre>';*/

  $users=getActiveUser($group[0], $ticket[1], $group[1]);
  /*echo '<pre>users=';
 print_r($users);
 echo '</pre>';*/
 if($users[1]!='' && $users[0]!='')
 {
   echo 'Ticket number ' . $ticket[0] . '  has assigned to user ' . $users[1].'<br>';
   mysql_query("UPDATE aims_users SET assignCounter=assignCounter+1 WHERE user_id=" . $users[0]);
   mysql_query("UPDATE aims_items SET user_security=".$users[0]." WHERE item_id=".$ticket[0]);

   $sqlSequenceLog1 = "SELECT MAX(log_item_sequence) as sequenceLog  FROM aims_core_log WHERE item_id=" . $ticket[0];
   $resultSequenceLog1 = mysql_query($sqlSequenceLog1, $link);
   $sequenceLog1 = mysql_result($resultSequenceLog1, 0, 'sequenceLog') + 1;
   $sqlADD1 = "INSERT INTO  `aims_core_log`(`id`,`item_id`,`create_date`,`item_identifier`,`log_item_sequence`,`log_text`,`security_id`,`role_id`,`log_status_sequence`,`status_text`,`log_supportgroup_sequence`,`support_group`,`log_priority_sequence`,`priority_text`,`log_supporter_sequence`,`supporter_text`,`sla_sequence`,`sla_text`)
		VALUES
		(NULL,'" . $ticket[0] . "','".time()."','0','" . $sequenceLog1 . "', 'Transferred by auto- asgin script','1','1','0', NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL
   )";
   mysql_query($sqlADD1, $link);
 
   //Add user log
   $sqlSequenceLog2 = "SELECT MAX(log_item_sequence) as sequenceLog  FROM aims_core_log WHERE item_id=".$ticket[0];
   // get the max log_item_sequence for that item_id;
   $resultSequenceLog2 = mysql_query($sqlSequenceLog2, $link);
   $sqlSequence2 = "SELECT MAX(log_supporter_sequence) as sequence  FROM aims_core_log WHERE item_id=".$ticket[0];
   // get the max log_status_sequence for that item_id;
   $resultSequence2 = mysql_query($sqlSequence2, $link);
   $sequenceLog2 = mysql_result($resultSequenceLog2, 0, 'sequenceLog') + 1;
   $sequence2 = mysql_result($resultSequence2, 0, 'sequence') + 1;
   $sqlADD2 = "INSERT INTO  `aims_core_log`(`id`,`item_id`,`create_date`,`item_identifier`,`log_item_sequence`,`log_text`,`security_id`,`role_id`,`log_status_sequence`,`status_text`,`log_supportgroup_sequence`,`support_group`,`log_priority_sequence`,`priority_text`,`log_supporter_sequence`,`supporter_text`,`sla_sequence`,`sla_text`)
		VALUES
    (NULL,'" . $ticket[0] . "','".time()."','0','', '','1','1','0', NULL , NULL , NULL , NULL , NULL , '" . $sequenceLog2 . "' , '" . $users[1] . "' , NULL , NULL
   )";
   //echo $sqlADD2.'<br>***************************************************<br/>';
   mysql_query($sqlADD2, $link);
  }
 }
}

function getActiveGroupTickets($groupID) {
	global $link;
	$arr = array();
	$sql = "SELECT item_id,custom_field_3 FROM aims_items WHERE custom_field_3!='Closed' AND user_security=3 AND group_security='" . $groupID . "' ORDER BY custom_field_3 = 'Waiting for response' DESC, custom_field_3 = 'In Progress' DESC, custom_field_3 = 'Open' DESC, core_log_updated DESC";
	$result = mysql_query($sql, $link);
	//$row=mysql_fetch_array($result);
	while ($row = mysql_fetch_array($result)) {
		$arr[] = array($row['item_id'],$row['custom_field_3']);
	}
	return $arr;
}

function getActiveGroups() {
	global $link;
	$sqlGroup = "SELECT group_id,maxTickets FROM aims_groups WHERE automaticAssign=1";
	//echo die($sqlGroup);
	$resultGroup = mysql_query($sqlGroup, $link);
	while ($rowGroup = mysql_fetch_array($resultGroup))
	{
			$arr[] = array($rowGroup["group_id"],$rowGroup["maxTickets"]);
	}
	/*echo '<pre>';
	 print_r($arr);
	 echo '</pre>';
	 die();*/
	return $arr;
}

function getActiveUser($groupID, $ticketStatus, $groupMax)
{
 global $link;
 $sqlUsers = "SELECT aims_users.user_id,user_name,assignedStatuses,assignCounter FROM aims_users WHERE online='1' AND user_id!=3 AND assignCounter<'".$groupMax."' AND (assignedStatuses LIKE '%".$ticketStatus."%' OR assignedStatuses='') AND assignedGroup=".$groupID." ORDER BY assignCounter ASC";
 //echo $sqlUsers.'<br>';
 $resultUsers = mysql_query($sqlUsers, $link);
 $rowUsers = mysql_fetch_array($resultUsers);
 $arr=array($rowUsers['user_id'], $rowUsers['user_name']);
 return $arr;
}
?>