<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
(phpversion() >= "5.1.4") or exit
('ERROR: You must have PHP Verson 5.1.4 or higher installed!');
// Initialize OneOrZero
require_once '../lib/ooz_initialise_external.php';
//Fetches query based on token,IP and GET variables
$dataLinkArray = @parse_ini_file('../configuration/data_sharing_settings.php');
$tokenKey = str_replace('TOKEN_','',array_search(html_entity_decode($_GET['token'], ENT_COMPAT, 'UTF-8'),$dataLinkArray));
$ipHostName = $dataLinkArray['IP_ADDRESS_'.$tokenKey];
$sql = $dataLinkArray['SQL_QUERY_'.$tokenKey];
$start = strpos($sql,'{');
$finish = strpos($sql,'}');
$variable = substr($sql,$start+1,($finish-1) - $start);
$variableValue = $_GET[$variable];
$sql = str_replace('{'.$variable.'}',$variableValue,$sql);
// Only execute if the recorded IP matches the requesting IP
if ($_SERVER['REMOTE_ADDR'] == $ipHostName OR $_SERVER['REMOTE_HOST'] == $ipHostName){
	// Execute search and create XML feed
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$data = '<?xml version="1.0" encoding="UTF-8"?>';
	$data .= '<items>';
	while($row = DB::fetchArray($result)){
		$data .= '<item>';
		// Set defined column names
		$data .= '<item_id>'.$row['item_id'].'</item_id>';
		$data .= '<create_date>'.$row['create_date'].'</create_date>';
		$data .= '<core_log_updated>'.$row['core_log_updated'].'</core_log_updated>';
		$data .= '<item_type_id>'.$row['item_type_id'].'</item_type_id>';
		$data .= '<user_security>'.$row['user_security'].'</user_security>';
		$data .= '<group_security>'.$row['group_security'].'</group_security>';
		$data .= '<item_title>'.$row['item_title'].'</item_title>';
		unset($row['item_id'],$row['create_date'],$row['core_log_updated'],$row['item_type_id'],$row['user_security'],$row['group_security'],$row['item_title']);
		// Set dynamic column names (custom fields)
		foreach ($row as $key=>$value){
			// Use only associated key not numeric key
			if (!is_numeric($key) AND $value != ''){
			$data .= '<'.$key.'>'.$value.'</'.$key.'>';
			}
		}
		$data .= '</item>';
	}
	$data .= '</items>';
echo $data;


}else{
	echo 'You are not allowed access to this resource';
}
?>