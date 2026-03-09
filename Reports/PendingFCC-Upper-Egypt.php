<?php
$columns='  , MAX(FCC.return_id) AS FCCID ';
$joins=' LEFT JOIN aims_services_items AS FCC ON FCC.item_id=items.item_id ';
$where=" WHERE items.group_security ='20' AND (custom_field_3='Pending FCC' or custom_field_3='Pending FCC Duplicated')  AND (areacode='65' or areacode='88' or areacode='92' or areacode='93' or areacode='95' or areacode='96' or areacode='97' ) AND pop_type = '1' ";
$group=' GROUP BY items.item_id ';
include('header.php');
$reportSql=str_replace(",aims_MVgroup_update_count"," ", $sql);
//echo $reportSql; die;
$rs=mysql_query($reportSql,$link);

mysql_query("UPDATE aims_reports_schedule SET last_update=".time()." WHERE report_id=14567 AND zone_id=4");

$data='';
$header='Ticket Number,FCC ID,Secondary Mobile,Priority,Status,Account Number,Activation Date,IU Count,ADSL Phone,Exchange,Frame,DSLAM,Card,Area Code,Port,Category,Last Log,Transfer Date,Last Group';
$data.=$header."\r\n";
while ( $row= mysql_fetch_row($rs))
{
 foreach ($row as $key)
 {
  $key=str_replace(',',' ',$key);  // remove any comma 
  $data.=trim(preg_replace('/\s\s+/', ' ', $key)).',';  // remove any /n
 }
 $data.=getLastTransferGroup($row[0]); 
 $data.="\r\n";
}
$file = '../ReportsData/PendingFCC-UpperEgypt.csv';
file_put_contents($file, $data,LOCK_EX);


function getLastTransferGroup($itemID)
{
 $rs=mysql_query("SELECT CONCAT(FROM_UNIXTIME(transfareDate),',',group_name) FROM aims_item_group_transfare I LEFT JOIN  aims_groups G ON I.fromGroupId=G.group_id WHERE item_id='".$itemID."' ORDER BY id DESC LIMIT 1");
 $row= mysql_fetch_row($rs);
 return $row[0];
}
?>