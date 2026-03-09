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
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
/**
 * Controller Template Wrapper Functions
 */
/**
 * login()
 *
 * @return
 */
function login($usingCookie=false,$cookieName='')
{
   
	if (empty($_POST['NewLogon'])){
          
		if ($usingCookie == false) {
                    
			$LDAPAuthorised = false;
                        //echo OOZ_SET_LDAP_ENABLED; die;
			if (OOZ_SET_LDAP_ENABLED == 'Yes') {
                           
				for ($i = 1; $i <= OOZ_SET_LDAP_SEARCH_COUNT AND $LDAPAuthorised == false; $i++) {
					$protocol = (constant('OOZ_SET_LDAP_SSL_'.$i) == 'Yes') ? 'ldaps://' : 'ldap://';
					$serverName = constant('OOZ_SET_LDAP_SERVER_NAME_'.$i);
					$ldap_connect = constant('OOZ_SET_LDAP_ldap_connect_'.$i);
					//$ldapConnection = ldap_connect($protocol.$serverName);
					$ldapConnection = ldap_connect($ldap_connect);
					if (constant('OOZ_SET_LDAP_ADLDAP_'.$i) == 'AD'){
                                           
                                           
						//if (constant('OOZ_SET_LDAP_DOMAIN_NAME_'.$i) != $_POST['domain']){
						//	continue;
						//}
						ldap_set_option($ldapConnection, LDAP_OPT_PROTOCOL_VERSION, 3);
						ldap_set_option($ldapConnection, LDAP_OPT_REFERRALS, 0);
						$searchFilter = '(sAMAccountName='.stripslashes(html_entity_decode($_POST['access_user_name'],ENT_COMPAT,'UTF-8')).')';
						$attributesArray = array ('givenname', 'sn', 'mail', 'physicaldeliveryofficename', 'telephonenumber');
						$name = (stristr(stripslashes(html_entity_decode($_POST['access_user_name'],ENT_COMPAT,'UTF-8')),'@')) ? stripslashes(html_entity_decode($_POST['access_user_name'],ENT_COMPAT,'UTF-8')) : stripslashes(html_entity_decode($_POST['access_user_name'],ENT_COMPAT,'UTF-8')).'@'.constant('OOZ_SET_LDAP_DOMAIN_NAME_'.$i);
						$username = (empty($_POST['access_user_name'])) ? 'nouser' : $name;
						$password = (empty($_POST['access_password'])) ? 'nopassword' : stripslashes(html_entity_decode($_POST['access_password'],ENT_COMPAT,'UTF-8'));
					}else{
						$searchFilter = '(cn='.stripslashes(html_entity_decode($_POST['access_user_name'],ENT_COMPAT,'UTF-8')).')';
						$attributesArray = array ('givenname', 'sn', 'mail', 'l', 'telephone','cn');
					}
					//Check to see if the user is in the use database, if they are not add the and if they are sync the information
					if (@ldap_bind($ldapConnection, constant('OOZ_SET_LDAP_USERNAME_'.$i), constant('OOZ_SET_LDAP_PASSWORD_'.$i))){
                                            $columnArray = array();
                                            
						$search = @ldap_search($ldapConnection, constant('OOZ_SET_LDAP_BASE_DN_'.$i), $searchFilter, $attributesArray) ;
                                               // echo $search; die;
						$attributeResultArray = ldap_get_entries($ldapConnection, $search);
                                               // print_r($attributeResultArray);die;
						// Sync user attributes only if retrieved from LDAP
						$columnArray = array();
						if(@$attributeResultArray['count']>0)
						{
                                                    
						$columnArray['first_name'] = @addslashes($attributeResultArray[0][$attributesArray[0]][0]);
						$columnArray['last_name'] = @addslashes($attributeResultArray[0][$attributesArray[1]][0]);
						$columnArray['email'] = @$attributeResultArray[0][$attributesArray[2]][0];
						$columnArray['pager_email'] = @$attributeResultArray[0][$attributesArray[2]][0];
						$columnArray['office'] = @addslashes($attributeResultArray[0][$attributesArray[2]][0]);
						$columnArray['phone'] = @($attributeResultArray[0][$attributesArray[4]][0]);
                                                } 
						////// End of Waleed Raslan ////////
						if (constant('OOZ_SET_LDAP_ADLDAP_'.$i) == 'LDAP'){
							$username = (empty($_POST['access_user_name'])) ? 'nouser' : $attributeResultArray[0]['dn'];
							$password = (empty($_POST['access_password'])) ? 'nopassword' : stripslashes(html_entity_decode($_POST['access_password'],ENT_COMPAT,'UTF-8'));
						}
                                                $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_name = '" . $_POST['access_user_name'] . "' and active='1'";
							$userResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                                                       $tts_active= DB::numRows($userResult);
                                                       $AD=@ldap_bind($ldapConnection,$username , $password);
                                                      // echo ($t1&&$t2); die('ff');
						if($tts_active && $AD){
                                                    
                                                    
                                                     $LDAPAuthorised = true;
								if (DB::numRows($userResult) > 0) {

        $row = DB::fetchArray($userResult);

        /* logout for user if not assign to any group CR#21937 */
        $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $row['user_id'] . "'";
        $groups_result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $groupRow = DB::fetchArray($groups_result);
        $groupArray = explode('}-{', $groupRow[0]);
        $groupArray = array_filter($groupArray);
        if (!(DB::numRows($groups_result) > 0) || empty($groupArray)) {
            define('OOZ_LOGON_ERROR', "User not assign to any group");
            Render::renderPage('login', OOZ_SET_INSTALL_PATH, OOZ_SET_DEFAULT_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            exit();
        }
        /* end of CR#21937 */

		if ($_POST['rememberme'] == "true" && OOZ_REMEMBERME_ACTIVE == "Yes" ) {
			$val = gzcompress(serialize($_POST['access_user_name']) . OOZ_COOKIE_CODE);
			$val = urlencode(base64_encode($val));
			setcookie('oozimsrememberme',$val,time()+60*60*24*OOZ_COOKIE_LENGTH,'',$_SERVER['HTTP_HOST'],false);
		}
		$_SESSION['access_user_id'] = $row['user_id'];
		$_SESSION['access_theme'] = $row['theme'];
		$_SESSION['access_language'] = $row['language'];
		$_SESSION['access_home_controller_name'] = $row['home_controller_name'];
		$_SESSION['access_show_header'] = $row['show_header'];
		$_SESSION['TeamLeader']=$row['TeamLeader'];
		$_SESSION['access_show_graphics'] = $row['show_graphics'];
		
		 $ip_address = $_SERVER['REMOTE_ADDR'];
		$user_id = $_SESSION['access_user_id'];
		$sql = "UPDATE ".OOZ_SET_TABLE_PREFIX."users"." SET  `ip_address` = '$ip_address '  WHERE user_id = '$user_id' ";
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		
		
		if ($row['home_controller'] == '') {
			$_SESSION['access_home_controller'] = 'launch';
		} else {
			$_SESSION['access_home_controller'] = $row['home_controller'];
		}
		if (!isset($_GET['controller'])) {
			if (OOZ_SET_DEFAULT_START_PAGE == 'application'){
				$homeURL = '?controller=' . $_SESSION['access_home_controller'];
			}else{
				$homeURL = 'new/index.php/quick_launch';
			}
		}

		// Sets the user role on either the user profile or the group memberships, depending which is greater
		$sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $row['user_id'] . "'";
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		if (DB::numRows($result) > 0) {
			$groupRow = DB::fetchArray($result);
			$groupArray = explode('}-{', $groupRow[0]);
			// Finds the lowest role value from the users group memberships
			foreach ($groupArray as $a) {
				if ($a != '') {
					$sql = "SELECT role FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id = '" . $a . "'";
					$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					$roleRow = DB::fetchArray($result);
					// Default to highest level of permissions then override with the lowest the group security provides
					$lowestRoleValue = 0;
					if ($lowestRoleValue < $roleRow[0]) {
						$lowestRoleValue = $roleRow[0];
					}
				}
			}
		}
		// Set access role to the highest available, where user profile may override group memberships.  If no group memberships exist set to users role
		if ($row['role'] < $lowestRoleValue OR !isset($lowestRoleValue)) {
			$_SESSION['access_role_id'] = $row['role'];
		} else {
			$_SESSION['access_role_id'] = $lowestRoleValue;
		}
		if ($usingCookie == true) {
			if (stristr($_SERVER['HTTP_REFERER'],'controller=')){
				header('Location: ' . $_SERVER['HTTP_REFERER']);  //Handle bookmarked links
			}else{
				header('Location: '  . $homeURL);
			}
		} else {
			if (stristr($_SERVER['HTTP_REFERER'],'controller=')){
				header('Location: ' . $_SERVER['HTTP_REFERER']);  //Handle bookmarked links
			}else{
				header('Location: '  . $homeURL);
			}
		}
	}
						
						}else{
                                                    if(!$tts_active && $AD){
                                                        $errorMessage='login error, please contact help desk';
                                                    }
                                                    elseif ($tts_active && !$AD) {
                                                    $errorMessage='login error, please contact help desk';
                                                }
                                                  else{
                                                      $errorMessage ='login error, please contact help desk';
                                                  }
                                                    
							//$errorMessage = OOZ_TXT_498.'walid : '.ldap_error($ldapConnection).' ('.ldap_errno($ldapConnection).')';
						}
					}
				}
			}
                          
			//We've either not authenticated through LDAP and we have to fall back to DB or we are not using LDAP
			
		} 

	}

	 
		if (isset($errorMessage)){
			define('OOZ_LOGON_ERROR', $errorMessage);
		}else{
			define('OOZ_LOGON_ERROR', OOZ_TXT_219);
		}
		Render::renderPage('login', OOZ_SET_INSTALL_PATH, OOZ_SET_DEFAULT_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	
}



	//We've either got the result from the LDAP check or from a normal DB check
	

function createAdhocUser() {
	if (!empty($_POST['NewLogon'])){
          
		if ($_POST['new_password'] != $_POST['new_confirm']) {
			$errorMessage = OOZ_TXT_610;
		} else {
                    
			if (base64_decode($_POST['OOZ_CODE']) != $_POST['new_unique']) {
				$errorMessage = OOZ_TXT_611;
			} else {
				if (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'users',' WHERE user_name = "' . $_POST['new_username'] . '"',DSN,OOZ_SET_SHOW_SQL)) {
					$errorMessage = OOZ_TXT_612;
				} else {
					$userArray['user_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'users', 'user_id');
					$userArray['password'] = md5($_POST['new_password']);
					$userArray['first_name'] = $_POST['new_firstname'];
					$userArray['last_name'] = $_POST['new_lastname'];
					$userArray['user_name'] = $_POST['new_username'];
					$userArray['email'] = $_POST['new_email'];
					$userArray['theme'] = OOZ_SET_THEME;
					$userArray['theme'] = OOZ_SET_DEFAULT_THEME;
					$userArray['language'] = OOZ_SET_DEFAULT_LANGUAGE;
					$userArray['show_header'] = 'Yes';
					$userArray['show_graphics'] = 'Yes';
					$userArray['role']=4;
					$defaultApplicationArray = explode('}-{',OOZ_SET_DEFAULT_APPLICATION);
					$userArray['home_controller'] = $defaultApplicationArray[0];
					$userArray['home_controller_name'] = $defaultApplicationArray[1];
					$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'users',$userArray);
					DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					$columnArray['groups'] = OOZ_USER_REG_ACTION;
					$columnArray['user_id'] = $userArray['user_id'];
					$sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray);
					//					require_once OOZ_SET_INSTALL_PATH . 'actions/Email_Notifications.actions.php';
					//					$sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "action_definitions WHERE action_id = '" . OOZ_USER_REG_ACTION . "' AND enabled = 'Yes'";
					//					$resultactionPackage = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
					//					$rowActionPackage = DB::fetchArray($resultactionPackage);
					//					executeSendEmail($userArray['user_id'], $userArray, $rowActionPackage['action_condition_pre'], $rowActionPackage['action_condition_post'], $rowActionPackage['action_parameters'], $rowActionPackage['action_data'],$rowActionPackage['action_type'], '');
				}
			}
		}
		return $errorMessage;
	}
}

function showLoginData(){
    
	//$tableRows = Render::tableData('2', array('100%'), array('center'), '', 'tdcHeading', array(OOZ_TXT_614), 'row');
	$tableRows = Render::tableData('', array('', ''), array('left', 'left'), '', '', array(OOZ_TXT_38.':',Render::textBox('access_user_name', '', '20', 'user corner-all')), 'row');
	$tableRows .= Render::tableData('', array('', ''), array('left', 'left'), '', '', array(OOZ_TXT_39.':',Render::passwordBox('access_password', '', '20', 'pass corner-all')), 'row');
	//	if (OOZ_SET_LDAP_ENABLED == 'Yes') {
	//		for ($i = 1; $i <= OOZ_SET_LDAP_SEARCH_COUNT; $i++) {
	//			$domain = constant('OOZ_SET_LDAP_DOMAIN_NAME_'.$i);
	//			if($domain != ''){
	//				$domainNameArray[] = constant('OOZ_SET_LDAP_DOMAIN_NAME_'.$i);
	//			}
	//		}
	//		$tableRows .= (isset($domainNameArray)) ? Render::tableData('', array('50%', '50%'), array('right', 'left'), '', '', array(OOZ_TXT_602.':',Render::menu('domain', $domainNameArray, $domainNameArray, '','formField')), 'row') : '';
	//	}
	if (OOZ_REMEMBERME_ACTIVE == "Yes"){
	$rememberMe='<div class="remember">
                                '.Render::checkBox('rememberme', 'true', '', 'formField').'
                                <span>'.OOZ_TXT_544.'</span>
                                </div>';
		
	}
	else
	{
	 $rememberMe='';
	}
	
	$tableRows .= Render::tableData('2', array(''), array('left', 'left'), '', 'btn-row', array('<a href="#" class="login-btn shadow corner-all">
                                '.Render::formButton('submit','Login',OOZ_TXT_543,'').'
                                </a>
                                '.$rememberMe), 'row');
	//$tableRows .= Render::tableData('2', array('100%'), array('center'), '', '', array(Render::formButton('submit','Login',OOZ_TXT_543,'formField')), 'row');
	$loginTable = Render::table('300px', '0', '3', '0', '', $tableRows);

	if (OOZ_ALLOW_USER_REG == "yes") {
		define('UNIQUE_ID', time() . rand(10, 20) . rand(30, 40));
		$styleShowUser = (OOZ_SHOW_USER_REG == "yes") ? "" : 'style="display:none;"';
		$fields[OOZ_TXT_38] = Render::textBox('new_username' , '', 20, 'formField');
		$fields[OOZ_TXT_39] = Render::passwordBox('new_password' , '', 20, 'formField');
		$fields[OOZ_TXT_166] = Render::passwordBox('new_confirm' , '', 20, 'formField');
		$fields[OOZ_TXT_167] = Render::textBox('new_firstname' , '', 20, 'formField');
		$fields[OOZ_TXT_168] = Render::textBox('new_lastname' , '', 20, 'formField');
		$fields[OOZ_TXT_169] = Render::textBox('new_email' , '', 20, 'formField');
		$fields[OOZ_TXT_615] = Render::textBox('new_unique' , '', 20, 'formField');
		$fields[OOZ_TXT_606 . " "] = UNIQUE_ID;
		$show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'createLogin\');return false;"');
		$hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'createLogin\');return false;"');
		$tableRows = Render::tableData('2', array('100%'), array('center'), '', 'tdcHeading', array(OOZ_TXT_607 . ' ' . $show . '\\' . $hide), 'row');
		foreach ($fields as $name => $field) {
			// $a in this case represents the defined variables above
			$cellData = array ($name, $field);
			$tableRows .= Render::tableData('', array('50%', '50%'), array('left', 'left'), '', '', $cellData, 'row',$styleShowUser,'createLogin');
		}
		$tableRows .= Render::tableData('2', array('100%'), array('center'), '', '', array(Render::formButton('submit','NewLogon',OOZ_TXT_543,'formField','onClick="javascript:return fieldCheck(\'' . OOZ_TXT_468 . '\',[\'\',\'\',\'\',\'email\',\'\'],[\'new_username\',\'new_firstname\',\'new_lastname\',\'new_email\',\'new_unique\'],[\'\',\'\',\'\',\'' . OOZ_TXT_475 . '\',\'\'],[\'' . OOZ_TXT_471 . '\',\'' . OOZ_TXT_549 . '\',\'' . OOZ_TXT_550 . '\',\'' . OOZ_TXT_474 . '\',\'' . OOZ_TXT_609 . '\'],[true,true,true,true,true])"')), 'row',$styleShowUser,'createLogin');
		$tableRows .= Render::hiddenField('OOZ_CREATE_USER','TRUE');
		$tableRows .= Render::hiddenField('OOZ_CODE',base64_encode(UNIQUE_ID));
		$newUserTable = Render::table('300px', '0', '3', '0', '', $tableRows);

	}
	if (OOZ_ALLOW_USER_REG == "yes") {
		$tableRows = Render::tableData('', array('100%'), array('center'), '', '', array($loginTable), 'row');
		$tableRows .= Render::tableData('', array('100%'), array('center'), '', '', array('&nbsp;'), 'row');
		$tableRows .= Render::tableData('', array('100%'), array('center'), '', '', array($newUserTable), 'row');
		echo Render::table('300px', '0', '3', '0', '', $tableRows);
	}else{
		echo Render::table('300px', '0', '3', '0', '', $tableRows);
	}
}
function showError()
{
	if (defined('OOZ_LOGON_ERROR')) {
		echo OOZ_LOGON_ERROR;
	}
}
/**
 * Logic to load the appropriate template
 */

if ((isset($_GET['action']) AND $_GET['action'] == 'logoff') AND isset($_SESSION['access_user_id'])) {
	// Unset the access_user_id to trigger a logon
	unset($_SESSION['access_role_id'],$_SESSION['access_user_id'],$_SESSION['access_theme'], $_SESSION['access_language'], $_SESSION['access_home_controller_name'],$_SESSION['access_show_header'],$_SESSION['access_show_graphics'],$_SESSION['access_home_controller']);
	// Forward to base page
	$locationURL = (strpos($_SERVER['HTTP_REFERER'],'?')) ? substr($_SERVER['HTTP_REFERER'],0,strpos($_SERVER['HTTP_REFERER'],'?')) : $_SERVER['HTTP_REFERER'];
	setcookie('oozimsrememberme','',time()-3600,'',$_SERVER['HTTP_HOST'],false);
	header('Location: ' .$locationURL);
} elseif (isset($_POST['access_user_name'])) {
	login();
} else {
	if (isset($_COOKIE['oozimsrememberme'])) {
		$val = base64_decode(urldecode($_COOKIE['oozimsrememberme']));
		$val = substr(gzuncompress($val), 0, strlen($val) - strlen(OOZ_COOKIE_CODE));
		$val = unserialize($val);
		login(true,$val);
	} else {
		Render::renderPage('login', OOZ_SET_INSTALL_PATH, OOZ_SET_DEFAULT_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	}
}

?>
