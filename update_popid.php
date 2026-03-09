<?php
header("Cache-Control: no-cache, must-revalidate"); 
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
		define($key, $value);
	}
$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);

$sql = "select item_id,POPId, custom_field_8 from aims_items join aims_Pops_Zone on POPName=custom_field_31 where custom_field_8 ='0' AND custom_field_3 !='Closed' "; 
$userResult =mysql_query($sql,$link);//print_r($userResult);die;
while($TRow = mysql_fetch_array($userResult))
{
   $sqlupdate="update aims_items set custom_field_8='".$TRow['POPId']."' where item_id=".$TRow['item_id'];				
 	mysql_query($sqlupdate,$link);
	echo 'Ticket ID '.$TRow['item_id'].' POP ID '.$TRow['custom_field_8'].' Valid POP ID '.$TRow['POPId']. "</br>";
}

?>
