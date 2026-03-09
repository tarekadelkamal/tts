<?php

/**
 * file: teWSClient.php
 * 		This file Holds the TE-WebService Cleint
 * 
 * @author Elhussein M. Hashem
 * @since 31/12/2008
 * 
 */
	
	// Turn off all error reporting
	//error_reporting(0);
	
	require_once("teWSConfigurations.php");
	require_once("controllers/nusoap.php");
	session_start(); 
	
	$settings = parse_ini_file('configuration/server_settings.php');
	foreach($settings as $key => $value) {
		define($key, $value);
	}
	global $serverURL,$nameSpace,$soapAction,$teWSGroupId;
	
	$dd = "-//-"; // delimiter
	
	header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");             // Date in the past
	header ("Last-Modified: " . gmdate("D, d M Y H:i:s"). " GMT"); // always modified
	header ("Cache-Control: no-store, no-cache, must-revalidate"); // HTTP/1.1
	header ("Cache-Control: post-check=0, pre-check=0", false);
	header ("Pragma: no-cache");                                   // HTTP/1.0
	header ("Content-type: text/html");
	
	$result = "success".$dd;
	
	switch ($_GET['act']) {
		case "getLineInfo":
			
			$cityCode = $_GET['cityCode'];
			$phoneNumber = $_GET['phoneNumber'];
			
			if(!ereg("^[0-9]+$",$cityCode) || !ereg("^[0-9]+$",$phoneNumber)) {
				makeError("The City Code & Phone Number must be a vailed numbers.");
			}
			
			$res = executeWS("TE_GetLineInformation",array("citycode" => $cityCode,
														"telno" => $phoneNumber, 
														)
			);
			var_dump($res);
			$res = fieldMapping($res);
			
			foreach ($res AS $k => $v) {
				if($k == "error") {
					if($v != "") {
						makeError($v);
					}
				} else {
					
					$result .= $k.$dd.$v.$dd;
				}
			}
		;
		break;
		
		case "createTicket":
			
			//if(!inGroup($cookie_name, 'sgroup'.$teWSGroupId)) {
			//	$result = "error".$dd.
			//				"This user don't have permission to use this Web Service.";
		//		break;
		//	}
			$time           = time();
			$user_id        = $_SESSION['access_user_id'];
			$cityCode		= $_GET['cityCode'];
			$phoneNumber	= $_GET['phoneNumber'];
			$faultCode		= $_GET['faultCode'];
			$Comment        = $_GET['Comment'];
			
			if(!ereg("^[0-9]+$",$cityCode) || !ereg("^[0-9]+$",$phoneNumber) || !ereg("^[0-9]+$",$faultCode)) {
				makeError("The City Code , Phone Number and Fault Code must be a vailed numbers.");
			}
			
			$res = executeWS("TE_CreateComplain_withnotes", array("telno" => $phoneNumber,
														"citycode" => $cityCode,
														"fault_code" => $faultCode,
														"notes" => $Comment));
			
			$res = fieldMapping($res);
			
			if($res['complainno'] != '')
			{
				$sqlinsert="INSERT INTO `TE_tickets` (`area_code`, `dsl_phone`, `complain_no`, `created_at`, `created_by`) 
				VALUES ('".$cityCode."', '".$phoneNumber."', '".$res['complainno']."', '".$time."', '".$user_id."')";
				mysql_query($sqlinsert);
			}

			foreach ($res AS $k => $v) {
				if($k == "error") {
					if($v != "") {
						makeError($v);
					}
				} else {
					$result .= $k.$dd.$v.$dd;
				}
			}
		;
		break;
		
		case "getComplainStage":
			
		//	if(!inGroup($cookie_name, 'sgroup'.$teWSGroupId)) {
			//	$result = "error".$dd.
		//					"This user don't have permission to use this Web Service.";
		//		break;
		//	}
			
			
			$complainno = $_GET['complainno'];
			
			if(!ereg("^[0-9]+$",$complainno)) {
				makeError("The Complainno must be a vailed numbers.");
			}
			
			$res = executeWS("TE_GetComplainStage",array("complainno" => $complainno));
			
			
			$res = fieldMapping($res);
			
			foreach ($res AS $k => $v) {
				if($k == "error") {
					if($v != "") {
						makeError($v);
					}
				} else {
					$result .= $k.$dd.$v.$dd;
				}
			}
		;
		break;
		
		default:
			$result = "error".$dd."No action defined.";
			;
		break;
	}
	
	// Print the result and exit;
	echo $result;
	
	
	
	
	  /***********************************************************************/
	 /*						WEB SERVICE CLIENT								*/
	/***********************************************************************/
	
	
	/*
	 *	function excuteWS
	 *		Excute the web service and get the result
	 * 
	 *	@param	string	$webServiceName Web Service Name
	 *	@param	mixed	$attributes	the attributes to be sent to the web service
	 *	@return	mixed	Web Service Result -OR- false if Failed.
	 *	@access	public
	 * 
	 */
	
	function executeWS($webServiceName,$attributes) {
		
		// Create Client Object :
		$client = new nusoap_client('http://10.97.56.101/te_interface/te_interface.asmx?WSDL', true);
		
		$client->soap_defencoding 	= 'UTF-8';
		$client->decode_utf8 		= false;
		
		// If Error happened in Connecting :
		if($client->getError()){
			// Make Error Messasge
			makeError("Couldn't Connect to TE Web Service.");
		}
		
		if(!is_array($attributes)) {
			$attributes = array($attributes);
		}
	
		$result = $client->call($webServiceName, array('parameters' => $attributes), $nameSpace, $soapAction.$webServiceName);
		
		if($client->fault) {
			makeError("Couldn't Get the TE result.");
			return false;
		} else {
		    // Check for errors
		    if ($client->getError() || $result == "" || $result == false) {
		        makeError("Error happened in the TE - Web Service.");
				return false;
		    } else {
		        return $result;
		    }
		}
	}
	
	
	/*
	 *	function makeError
	 * 		Generate Fault/Error Message
	 * 
	 *	@param	string $msg (optional) message to be sent
	 *  @return	void
	 */
	
	function makeError($msg="") {
		global $dd;
		echo "error".$dd.$msg;
		exit;
	}
	
	
	/**
	 * Mapping the returned fields from Web Service to there values
	 * 
	 * @param	Array	$fields Fields array
	 * @param	String	$wsName Web Service Name
	 * @return	Array	Holds the fields with the new values 
	 */
	
	function fieldMapping($fields) {
		
		$link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		mysql_select_db(OOZ_SET_DATABASE_NAME);
		mysql_query("SET CHARACTER SET utf8'");
		mysql_query("SET NAMES 'utf8'");
		
		
		$mapping['lineconnectivitydetail'] = 1;
		$mapping['linetypecode'] = 1;
		$mapping['closecode'] = 1;
		$mapping['exchangename'] = 1;
		$mapping['vascode'] = 2;
		print_r($fields);
		foreach($fields AS $k => $v) {
			
			if(isset($mapping[$k])) {
				switch ($mapping[$k]) {
					
					// Plain DB Value :
					case 1: 
						// Select the mapped value
						$sql  = "SELECT `value` FROM aims_fieldsmapping WHERE fieldName = '$k' AND `key` = '$v'";
						$res  = mysql_query($sql,$link);
						$newV = mysql_fetch_array($res);
						$newV = $newV['value'];
						// if the value not found
						if(!$newV) {
							$fields[$k] = $v;
						} else {
							$fields[$k] = $newV;
						}
					break;
					
					// Comma Seperated Value:
					case 2: 
						$vs = explode(',',$v);
						if(count($vs) < 1) {
							$fields[$k] = $v;
						} else {
							
							// Get All the matched values
							$sql  = "SELECT `value`, `key` FROM aims_fieldsmapping 
									 WHERE fieldName = '$k'
										AND ( `key` = '".$vs[0]."'";
							for($i=1; $i < count($vs); $i++) {
								$sql .= " OR `key` = '".$vs[$i]."'";
							}
							$sql .= " )";
							
							$res  = mysql_query($sql,$link);
							
							// Put the result into array:
							while($row = mysql_fetch_array($res)) {
								$newVs[$row['key']] = $row['value'];
							}
							
							$fields[$k] = "";
							
							// Put the mapped value if found or the old value if not found
							for($i=0; $i < count($vs); $i++) {
								if(isset($newVs[$vs[$i]]) && $newVs[$vs[$i]] != "" && $vs[$i] != '') {
									$fields[$k] .= $newVs[$vs[$i]].", ";
								} elseif($vs[$i] != '') {
									$fields[$k] .= $vs[$i].", ";
								}
							}
						}
					break;
					
					// The Field Not Mapped
					default:
						$fields[$k] = $v;
				}
			}
		}
		return $fields;
	}
	
	
	
	
	

?>