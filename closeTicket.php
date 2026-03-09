<?php
session_start();
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value)
{
 define($key, $value);
}

$advancedSettings = parse_ini_file('writeable/configuration/advanced_settings.php');
foreach($advancedSettings as $key => $value)
{
 define($key, $value);
}
	
define('OOZ_SET_FRAMEWORK_PATH', OOZ_SET_INSTALL_PATH . 'oozfw'); //OneOrZero Framework Installation Path
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
define('DSN', 'Driver={' . OOZ_SET_DRIVER . '};Server=[' . OOZ_SET_DATABASE_HOST . '];Database=[' . OOZ_SET_DATABASE_NAME . '];UID=[' . OOZ_SET_DATABASE_USER . '];PWD=[' . OOZ_SET_DATABASE_PWD . '];Port=[' . OOZ_SET_DATABASE_PORT . ']'); //DSN format connection string for Database connection

/// close buis tickets
//$sql1 = "select item_id from aims_items where custom_field_3='waiting for reseller response' and core_log_updated<=UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 3 day))  and group_security=33";
//$userResult1 =mysql_query($sql1,$link);
$columnArrayBusiness=array('item_id');
$conditionBusiness ="WHERE  custom_field_3='waiting for reseller response' AND core_log_updated<=UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 3 day)) AND group_security=33";
$sqlBusiness = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayBusiness, $conditionBusiness);
$resultBusiness =DB::query($sqlBusiness, DSN, OOZ_SET_SHOW_SQL);
echo '=======================<br/>';
while($TRowBusiness =DB::fetchArray($resultBusiness))
{     
	  echo 'Ticket Number: '.$TRowBusiness['item_id'].'<br/>';
	 //$sqlSequenceLog1="SELECT MAX(log_item_sequence) as sequenceLog  FROM aims_core_log WHERE item_id=".$TRow1['item_id']; // get the max log_item_sequence for that item_id;
     //$resultSequenceLog1=mysql_query($sqlSequenceLog1,$link);
	 $columnArraySequenceLogBusiness=array('MAX(log_item_sequence) as sequenceLog');
     $conditionSequenceLogBusiness = "WHERE item_id=".$TRowBusiness['item_id'];
     $sqlSequenceLogBusiness = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArraySequenceLogBusiness, $conditionSequenceLogBusiness);
     $resultSequenceLogBusiness =DB::query($sqlSequenceLogBusiness, DSN, OOZ_SET_SHOW_SQL);
	 $rowSequenceLogBusiness = DB::fetchArray($resultSequenceLogBusiness);
	 
	 //$sqlSequence1="SELECT MAX(log_status_sequence) as sequence  FROM aims_core_log WHERE item_id=".$TRow1['item_id']; // get the max log_status_sequence for that item_id;
     //$resultSequence1=mysql_query($sqlSequence1,$link);
	 $columnArraySequenceBusiness=array('MAX(log_status_sequence) as sequence');
     $conditionSequenceBusiness = "WHERE item_id=".$TRowBusiness['item_id'];
     $sqlSequenceBusiness = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArraySequenceBusiness, $conditionSequenceBusiness);
     $resultSequenceBusiness =DB::query($sqlSequenceBusiness, DSN, OOZ_SET_SHOW_SQL);
	 $rowSequenceBusiness = DB::fetchArray($resultSequenceBusiness);

     $sequenceLogBusiness=$rowSequenceLogBusiness['sequenceLog']+1;
	 $sequenceBusiness=$rowSequenceBusiness['sequence']+1;
     
	 //$sequenceLog1=mysql_result($resultSequenceLog1,0,'sequenceLog')+1;
	 //$sequence1=mysql_result($resultSequence1,0,'sequence')+1;
	 
     /*$sqlADD1="INSERT INTO  `aims_core_log` 
     	   (`id`,`item_id`,`create_date`,`item_identifier`,`log_item_sequence`,`log_text`,`security_id`,`role_id`,`log_status_sequence`,`status_text`,`log_supportgroup_sequence`,`support_group`,`log_priority_sequence`,`priority_text`,`log_supporter_sequence`,`supporter_text`,`sla_sequence`,`sla_text`)
		VALUES 
		(NULL,'".$TRow1['item_id']."','".time()."','0','".$sequenceLog1."', 'Closed by Admin','1','1','0', NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL
)";
     
     mysql_query($sqlADD1,$link);*/
	 $columnArrayAddSequenceLogBusiness['id'] =NULL ;
     $columnArrayAddSequenceLogBusiness['item_id'] = $TRowBusiness['item_id'];
     $columnArrayAddSequenceLogBusiness['create_date'] = time();
     $columnArrayAddSequenceLogBusiness['item_identifier'] = '0';
	 $columnArrayAddSequenceLogBusiness['log_item_sequence'] = $sequenceLogBusiness;
	 $columnArrayAddSequenceLogBusiness['log_text'] ='Closed by Admin';
     $columnArrayAddSequenceLogBusiness['security_id'] = '1';
     $columnArrayAddSequenceLogBusiness['role_id'] = '1';
	 $columnArrayAddSequenceLogBusiness['log_status_sequence'] = '0';
     $sqlBusinessADD = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArrayAddSequenceLogBusiness);
     DB::query($sqlBusinessADD, DSN, OOZ_SET_SHOW_SQL);
	 
	 /*$sqlADD21="INSERT INTO  `aims_core_log` 
     	   (`id`,`item_id`,`create_date`,`item_identifier`,`log_item_sequence`,`log_text`,`security_id`,`role_id`,`log_status_sequence`,`status_text`,`log_supportgroup_sequence`,`support_group`,`log_priority_sequence`,`priority_text`,`log_supporter_sequence`,`supporter_text`,`sla_sequence`,`sla_text`)
		VALUES 
		(NULL,'".$TRow1['item_id']."','".time()."','0','0',NULL,'1','1','".$sequence1."', 'Closed' , NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL
)";
	
     mysql_query($sqlADD21,$link);*/
	 $columnArrayAddSequenceBusiness2['id'] =NULL ;
     $columnArrayAddSequenceBusiness2['item_id'] = $TRowBusiness['item_id'];
     $columnArrayAddSequenceBusiness2['create_date'] = time();
     $columnArrayAddSequenceBusiness2['item_identifier'] = '0';
	 $columnArrayAddSequenceBusiness2['log_item_sequence'] = 0;
     $columnArrayAddSequenceBusiness2['security_id'] = '1';
     $columnArrayAddSequenceBusiness2['role_id'] = '1';
	 $columnArrayAddSequenceBusiness2['log_status_sequence'] = $sequenceBusiness;
	 $columnArrayAddSequenceBusiness2['status_text'] = 'Closed';
     $sqlBusinessADD2 = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArrayAddSequenceBusiness2);
     DB::query($sqlBusinessADD2, DSN, OOZ_SET_SHOW_SQL);
	 
     //$sqlUpdate1="UPDATE aims_items SET custom_field_3='Closed', custom_field_48='Closed by Admin', core_log_updated='".time()."' WHERE item_id=".$TRow1['item_id'];
	 //mysql_query($sqlUpdate1,$link);
	 $columnArrayBusinessUpdate['custom_field_3'] = 'Closed';
	 $columnArrayBusinessUpdate['custom_field_48'] = 'Closed by Admin';
	 $columnArrayBusinessUpdate['core_log_updated'] = time();
     $conditionBusinessUpdate = "WHERE item_id = '".$TRowBusiness['item_id']."'";
	 $sqlBusinessUpdate = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayBusinessUpdate, $conditionBusinessUpdate);
	 $resultBusinessUpdate = DB::query($sqlBusinessUpdate, DSN, OOZ_SET_SHOW_SQL);

}


 /// CR# 3597
/*$sql2 = "select item_id from aims_items where custom_field_3='Waiting for customer' and core_log_updated<=UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 5 day))  and group_security=33";
$userResult2 =mysql_query($sql2,$link);
while($TRow2 = mysql_fetch_array($userResult2))*/
$columnArrayBusiness3597=array('item_id');
$conditionBusiness3597 ="WHERE  custom_field_3='Waiting for customer' and core_log_updated<=UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 5 day))  and group_security=33";
$sqlBusiness3597 = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayBusiness3597, $conditionBusiness3597);
$resultBusiness3597 =DB::query($sqlBusiness3597, DSN, OOZ_SET_SHOW_SQL);
echo '=======================<br/>';
while($TRowBusiness3597 =DB::fetchArray($resultBusiness3597))
{     
	 echo $TRowBusiness3597['item_id'].'<br>';
	 //$sqlSequenceLog2="SELECT MAX(log_item_sequence) as sequenceLog  FROM aims_core_log WHERE item_id=".$TRow2['item_id']; // get the max log_item_sequence for that item_id;
     //$resultSequenceLog2=mysql_query($sqlSequenceLog2,$link);
	 $columnArraySequenceLogBusiness3597=array('MAX(log_item_sequence) as sequenceLog');
     $conditionSequenceLogBusiness3597 = "WHERE item_id=".$TRowBusiness3597['item_id'];
     $sqlSequenceLogBusiness3597 = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArraySequenceLogBusiness3597, $conditionSequenceLogBusiness3597);
     $resultSequenceLogBusiness3597 =DB::query($sqlSequenceLogBusiness3597, DSN, OOZ_SET_SHOW_SQL);
	 $rowSequenceLogBusiness3597 = DB::fetchArray($resultSequenceLogBusiness3597);
	 
	 //$sqlSequence2="SELECT MAX(log_status_sequence) as sequence  FROM aims_core_log WHERE item_id=".$TRow2['item_id']; // get the max log_status_sequence for that item_id;
     //$resultSequence2=mysql_query($sqlSequence2,$link);
	 
	 $columnArraySequenceBusiness3597=array('MAX(log_status_sequence) as sequence');
     $conditionSequenceBusiness3597 = "WHERE item_id=".$TRowBusiness3597['item_id'];
     $sqlSequenceBusiness3597 = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArraySequenceBusiness3597, $conditionSequenceBusiness3597);
     $resultSequenceBusiness3597 =DB::query($sqlSequenceBusiness3597, DSN, OOZ_SET_SHOW_SQL);
	 $rowSequenceBusiness3597 = DB::fetchArray($resultSequenceBusiness3597);
     
	 $sequenceLogBusiness3597=$rowSequenceLogBusiness3597['sequenceLog']+1;
	 $sequenceBusiness3597=$rowSequenceBusiness3597['sequence']+1;
	 
	 //$sequenceLog2=mysql_result($resultSequenceLog2,0,'sequenceLog')+1;
	 //$sequence2=mysql_result($resultSequence2,0,'sequence')+1;
	 
     /*$sqlADD2="INSERT INTO  `aims_core_log` 
     	   (`id`,`item_id`,`create_date`,`item_identifier`,`log_item_sequence`,`log_text`,`security_id`,`role_id`,`log_status_sequence`,`status_text`,`log_supportgroup_sequence`,`support_group`,`log_priority_sequence`,`priority_text`,`log_supporter_sequence`,`supporter_text`,`sla_sequence`,`sla_text`)
		VALUES 
		(NULL,'".$TRow2['item_id']."','".time()."','0','".$sequenceLog2."', 'Closed by Admin','1','1','0', NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL
)";
     mysql_query($sqlADD2,$link);*/
	 $columnArrayAddSequenceLogBusiness3597['id'] =NULL ;
     $columnArrayAddSequenceLogBusiness3597['item_id'] = $TRowBusiness3597['item_id'];
     $columnArrayAddSequenceLogBusiness3597['create_date'] = time();
     $columnArrayAddSequenceLogBusiness3597['item_identifier'] = '0';
	 $columnArrayAddSequenceLogBusiness3597['log_item_sequence'] = $sequenceLogBusiness3597;
	 $columnArrayAddSequenceLogBusiness3597['log_text'] ='Closed by Admin';
     $columnArrayAddSequenceLogBusiness3597['security_id'] = '1';
     $columnArrayAddSequenceLogBusiness3597['role_id'] = '1';
	 $columnArrayAddSequenceLogBusiness3597['log_status_sequence'] = '0';
     $sqlBusinessADD3597 = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArrayAddSequenceLogBusiness3597);
     DB::query($sqlBusinessADD3597, DSN, OOZ_SET_SHOW_SQL);
	 
	 /*$sqlADD22="INSERT INTO  `aims_core_log` 
     	   (`id`,`item_id`,`create_date`,`item_identifier`,`log_item_sequence`,`log_text`,`security_id`,`role_id`,`log_status_sequence`,`status_text`,`log_supportgroup_sequence`,`support_group`,`log_priority_sequence`,`priority_text`,`log_supporter_sequence`,`supporter_text`,`sla_sequence`,`sla_text`)
		VALUES 
		(NULL,'".$TRow2['item_id']."','".time()."','0','0',NULL,'1','1','".$sequence2."', 'Closed' , NULL , NULL , NULL , NULL , NULL , NULL , NULL , NULL
)";
     mysql_query($sqlADD22,$link);*/
	 $columnArrayAddSequenceBusiness23597['id'] =NULL ;
     $columnArrayAddSequenceBusiness23597['item_id'] = $TRowBusiness3597['item_id'];
     $columnArrayAddSequenceBusiness23597['create_date'] = time();
     $columnArrayAddSequenceBusiness23597['item_identifier'] = '0';
	 $columnArrayAddSequenceBusiness23597['log_item_sequence'] = 0;
     $columnArrayAddSequenceBusiness23597['security_id'] = '1';
     $columnArrayAddSequenceBusiness23597['role_id'] = '1';
	 $columnArrayAddSequenceBusiness23597['log_status_sequence'] = $sequenceBusiness3597;
	 $columnArrayAddSequenceBusiness23597['status_text'] = 'Closed';
     $sqlBusinessADD23597 = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArrayAddSequenceBusiness23597);
     DB::query($sqlBusinessADD23597, DSN, OOZ_SET_SHOW_SQL);
	 
     //$sqlUpdate2="UPDATE aims_items SET custom_field_3='Closed', custom_field_48='Closed by Admin', core_log_updated='".time()."' WHERE item_id=".$TRow2['item_id'];
	 //mysql_query($sqlUpdate2,$link);
	 
	 $columnArrayBusiness3597Update['custom_field_3'] = 'Closed';
	 $columnArrayBusiness3597Update['custom_field_48'] = 'Closed by Admin';
	 $columnArrayBusiness3597Update['core_log_updated'] = time();
     $conditionBusiness3597Update = "WHERE item_id = '".$TRowBusiness3597['item_id']."'";
	 $sqlBusiness3597Update = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayBusiness3597Update, $conditionBusiness3597Update);
	 $resultBusiness3597Update = DB::query($sqlBusiness3597Update, DSN, OOZ_SET_SHOW_SQL);
}
echo 'Done';
?>