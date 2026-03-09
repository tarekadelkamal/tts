<?php
/**
 * Controller page for OneOrZero Settings
 *
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.   
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_file.class.php";
/**
 * Controller specific constants
 */
define('OOZ_SET_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_settings');
/**
 * Shows secured settings options
 */
function showSettingsOptions ()
{
	// Security Options
	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=aims_settings', OOZ_TXT_42, 'URL');
	$tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 1);

	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=email_settings', OOZ_TXT_30, 'URL');
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 0);

	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=inbound_email_settings', OOZ_TXT_565, 'URL');
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 0);

	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=ldap_settings', OOZ_TXT_43, 'URL');
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 0);

	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=autologon_settings', OOZ_TXT_536, 'URL');
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 1);

	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=advanced_settings', OOZ_TXT_130, 'URL');
	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 0);
	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=data_sharing_settings', OOZ_TXT_415, 'URL');

	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 0);
	$securityOption = Render::url(OOZ_SET_BASE_URL . '&option=server_settings', OOZ_TXT_466, 'URL');

	$tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 0);
	$html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
	// Show page
	define('OOZ_HEADING', OOZ_TXT_55);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showAIMSSettings()
{
	// Get AIMS Settings from file
	$imsSettings = loadSettings();
	$html = Render::startForm(OOZ_SET_BASE_URL . '&option=update_aims_settings');
	// Setup form fields with values from settings file
	$fields[OOZ_TXT_199] = Render::menu('OOZ_SET_CUSTOM_FIELDS_IN_SEARCH', array(2, 5, 10, 15), array(2, 5, 10, 15), $imsSettings['OOZ_SET_CUSTOM_FIELDS_IN_SEARCH'], 'formField');
	$menuValue = (@$imsSettings['OOZ_SET_OWNER_MENU'] == '') ? 5 : $imsSettings['OOZ_SET_OWNER_MENU'];
	$fields[OOZ_TXT_613] = Render::menu('OOZ_SET_OWNER_MENU', array(5,4,3,2,1,0), array(OOZ_TXT_303,OOZ_TXT_194,OOZ_TXT_193,OOZ_TXT_192,OOZ_TXT_191,OOZ_TXT_190),$menuValue, 'formField');
	$fields[OOZ_TXT_515] = Render::textBox('OOZ_SET_ITEMS_PAGE' , $imsSettings['OOZ_SET_ITEMS_PAGE'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields[OOZ_TXT_227] = Render::textBox('OOZ_SET_FORM_FIELD_WIDTH' , $imsSettings['OOZ_SET_FORM_FIELD_WIDTH'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields[OOZ_TXT_228] = Render::textBox('OOZ_SET_FORM_FIELD_HEIGHT' , $imsSettings['OOZ_SET_FORM_FIELD_HEIGHT'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields[OOZ_TXT_599] = Render::multiRadio('OOZ_SET_SECURE_TYPE', array('yes', 'no'), array(OOZ_TXT_93, OOZ_TXT_94), $imsSettings['OOZ_SET_SECURE_TYPE'], 'no', 'formField');
	$fields[OOZ_TXT_145] = Render::multiRadio('OOZ_SET_LOG_ENTRY', array('yes', 'no'), array(OOZ_TXT_93, OOZ_TXT_94), $imsSettings['OOZ_SET_LOG_ENTRY'], 'no', 'formField');
	$fields[OOZ_TXT_390] = Render::multiRadio('OOZ_SET_ATTACHMENTS', array('yes', 'no'), array(OOZ_TXT_93, OOZ_TXT_94), $imsSettings['OOZ_SET_ATTACHMENTS'], 'no', 'formField');
	$fields[OOZ_TXT_593] = Render::multiRadio('OOZ_ADD_ATTACHMENTS', array('yes', 'no'), array(OOZ_TXT_93, OOZ_TXT_94), $imsSettings['OOZ_ADD_ATTACHMENTS'], 'no', 'formField');
	$fields[OOZ_TXT_391] = Render::textBox('OOZ_SET_MAX_ATTACHMENT' , $imsSettings['OOZ_SET_MAX_ATTACHMENT'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	// Setup Timezone
	$timeZoneArray = array('Africa/Abidjan', 'Africa/Accra', 'Africa/Addis_Ababa', 'Africa/Algiers', 'Africa/Asmera', 'Africa/Bamako', 'Africa/Bangui', 'Africa/Banjul', 'Africa/Bissau', 'Africa/Blantyre', 'Africa/Brazzaville', 'Africa/Bujumbura', 'Africa/Cairo', 'Africa/Casablanca', 'Africa/Ceuta', 'Africa/Conakry', 'Africa/Dakar', 'Africa/Dar_es_Salaam', 'Africa/Djibouti', 'Africa/Douala', 'Africa/El_Aaiun', 'Africa/Freetown', 'Africa/Gaborone', 'Africa/Hara', 'Africa/Johannesburg', 'Africa/Kampala', 'Africa/Khartoum', 'Africa/Kigali', 'Africa/Kinshasa', 'Africa/Lagos', 'Africa/Libreville', 'Africa/Lome', 'Africa/Luanda', 'Africa/Lubumbashi', 'Africa/Lusaka', 'Africa/Malabo', 'Africa/Maputo', 'Africa/Maseru', 'Africa/Mbabane', 'Africa/Mogadishu', 'Africa/Monrovia', 'Africa/Nairobi', 'Africa/Ndjamena', 'Africa/Niamey', 'Africa/Nouakchott', 'Africa/Ouagadougou', 'Africa/Porto-Novo', 'Africa/Sao_Tome', 'Africa/Timbuktu', 'Africa/Tripoli', 'Africa/Tunis', 'Africa/Windhoek', 'America/Adak', 'America/Anchorage', 'America/Anguilla', 'America/Antigua', 'America/Araguaina', 'America/Aruba', 'America/Asuncion', 'America/Barbados', 'America/Belem', 'America/Belize', 'America/Bogota', 'America/Boise', 'America/Buenos_Aires', 'America/Cancun', 'America/Caracas', 'America/Catamarca', 'America/Cayenne', 'America/Cayman', 'America/Chicago', 'America/Chihuahua', 'America/Cordoba', 'America/Costa_Rica', 'America/Cuiaba', 'America/Curacao', 'America/Dawson', 'America/Dawson_Creek', 'America/Denver', 'America/Detroit', 'America/Dominica', 'America/Edmonton', 'America/El_Salvador', 'America/Ensenada', 'America/Fortaleza', 'America/Glace_Bay', 'America/Godthab', 'America/Goose_Bay', 'America/Grand_Turk', 'America/Grenada', 'America/Guadeloupe', 'America/Guatemala', 'America/Guayaquil', 'America/Guyana', 'America/Halifax', 'America/Havana', 'America/Indiana/Knox', 'America/Indiana/Marengo', 'America/Indiana/Vevay', 'America/Indianapolis', 'America/Inuvik', 'America/Iqaluit', 'America/Jamaica', 'America/Jujuy', 'America/Juneau', 'America/La_Paz', 'America/Lima', 'America/Los_Angeles', 'America/Louisville', 'America/Maceio', 'America/Managua', 'America/Manaus', 'America/Martinique', 'America/Mazatlan', 'America/Mendoza', 'America/Menominee', 'America/Mexico_City', 'America/Miquelon', 'America/Montevideo', 'America/Montreal', 'America/Montserrat', 'America/Nassau', 'America/New_York', 'America/Nipigon', 'America/Nome', 'America/Noronha', 'America/Panama', 'America/Pangnirtung', 'America/Paramaribo', 'America/Phoenix', 'America/Port-au-Prince', 'America/Port_of_Spain', 'America/Porto_Acre', 'America/Porto_Velho', 'America/Puerto_Rico', 'America/Rainy_River', 'America/Rankin_Inlet', 'America/Regina', 'America/Rosario', 'America/Santiago', 'America/Santo_Domingo', 'America/Sao_Paulo', 'America/Scoresbysund', 'America/Shiprock', 'America/St_Johns', 'America/St_Kitts', 'America/St_Lucia', 'America/St_Thomas', 'America/St_Vincent', 'America/Swift_Current', 'America/Tegucigalpa', 'America/Thule', 'America/Thunder_Bay', 'America/Tijuana', 'America/Tortola', 'America/Vancouver', 'America/Whitehorse', 'America/Winnipeg', 'America/Yakutat', 'America/Yellowknife', 'Antarctica/Casey', 'Antarctica/Davis', 'Antarctica/DumontDUrville', 'Antarctica/Mawson', 'Antarctica/McMurdo', 'Antarctica/Palmer', 'Antarctica/South_Pole', 'Arctic/Longyearbyen', 'Asia/Aden', 'Asia/Almaty', 'Asia/Amman', 'Asia/Anadyr', 'Asia/Aqtau', 'Asia/Aqtobe', 'Asia/Ashkhabad', 'Asia/Baghdad', 'Asia/Bahrain', 'Asia/Baku', 'Asia/Bangkok', 'Asia/Beirut', 'Asia/Bishkek', 'Asia/Brunei', 'Asia/Calcutta', 'Asia/Chungking', 'Asia/Colombo', 'Asia/Dacca', 'Asia/Damascus', 'Asia/Dubai', 'Asia/Dushanbe', 'Asia/Gaza', 'Asia/Harbin', 'Asia/Hong_Kong', 'Asia/Irkutsk', 'Asia/Jakarta', 'Asia/Jayapura', 'Asia/Jerusalem', 'Asia/Kabul', 'Asia/Kamchatka', 'Asia/Karachi', 'Asia/Kashgar', 'Asia/Katmandu', 'Asia/Krasnoyarsk', 'Asia/Kuala_Lumpur', 'Asia/Kuching', 'Asia/Kuwait', 'Asia/Macao', 'Asia/Magadan', 'Asia/Manila', 'Asia/Muscat', 'Asia/Nicosia', 'Asia/Novosibirsk', 'Asia/Omsk', 'Asia/Phnom_Penh', 'Asia/Pyongyang', 'Asia/Qatar', 'Asia/Rangoon', 'Asia/Riyadh', 'Asia/Saigon', 'Asia/Samarkand', 'Asia/Seoul', 'Asia/Shanghai', 'Asia/Singapore', 'Asia/Taipei', 'Asia/Tashkent', 'Asia/Tbilisi', 'Asia/Tehran', 'Asia/Thimbu', 'Asia/Tokyo', 'Asia/Ujung_Pandang', 'Asia/Ulan_Bator', 'Asia/Urumqi', 'Asia/Vientiane', 'Asia/Vladivostok', 'Asia/Yakutsk', 'Asia/Yekaterinburg', 'Asia/Yerevan', 'Atlantic/Azores', 'Atlantic/Bermuda', 'Atlantic/Canary', 'Atlantic/Cape_Verde', 'Atlantic/Faeroe', 'Atlantic/Jan_Mayen', 'Atlantic/Madeira', 'Atlantic/Reykjavik', 'Atlantic/South_Georgia', 'Atlantic/St_Helena', 'Atlantic/Stanley', 'Australia/Adelaide', 'Australia/Brisbane', 'Australia/Broken_Hill', 'Australia/Darwin', 'Australia/Hobart', 'Australia/Lindeman', 'Australia/Lord_Howe', 'Australia/Melbourne', 'Australia/Perth', 'Australia/Sydney', 'Europe/Amsterdam', 'Europe/Andorra', 'Europe/Athens', 'Europe/Belfast', 'Europe/Belgrade', 'Europe/Berlin', 'Europe/Bratislava', 'Europe/Brussels', 'Europe/Bucharest', 'Europe/Budapest', 'Europe/Chisinau', 'Europe/Copenhagen', 'Europe/Dublin', 'Europe/Gibraltar', 'Europe/Helsinki', 'Europe/Istanbul', 'Europe/Kaliningrad', 'Europe/Kiev', 'Europe/Lisbon', 'Europe/Ljubljana', 'Europe/London', 'Europe/Luxembourg', 'Europe/Madrid', 'Europe/Malta', 'Europe/Minsk', 'Europe/Monaco', 'Europe/Moscow', 'Europe/Oslo', 'Europe/Paris', 'Europe/Prague', 'Europe/Riga', 'Europe/Rome', 'Europe/Samara', 'Europe/San_Marino', 'Europe/Sarajevo', 'Europe/Simferopol', 'Europe/Skopje', 'Europe/Sofia', 'Europe/Stockholm', 'Europe/Tallinn', 'Europe/Tirane', 'Europe/Vaduz', 'Europe/Vatican', 'Europe/Vienna', 'Europe/Vilnius', 'Europe/Warsaw', 'Europe/Zagreb', 'Europe/Zurich', 'Indian/Antananarivo', 'Indian/Chagos', 'Indian/Christmas', 'Indian/Cocos', 'Indian/Comoro', 'Indian/Kerguelen', 'Indian/Mahe', 'Indian/Maldives', 'Indian/Mauritius', 'Indian/Mayotte', 'Indian/Reunion', 'Pacific/Apia', 'Pacific/Auckland', 'Pacific/Chatham', 'Pacific/Easter', 'Pacific/Efate', 'Pacific/Enderbury', 'Pacific/Fakaofo', 'Pacific/Fiji', 'Pacific/Funafuti', 'Pacific/Galapagos', 'Pacific/Gambier', 'Pacific/Guadalcanal', 'Pacific/Guam', 'Pacific/Honolulu', 'Pacific/Johnston', 'Pacific/Kiritimati', 'Pacific/Kosrae', 'Pacific/Kwajalein', 'Pacific/Majuro', 'Pacific/Marquesas', 'Pacific/Midway', 'Pacific/Nauru', 'Pacific/Niue', 'Pacific/Norfolk', 'Pacific/Noumea', 'Pacific/Pago_Pago', 'Pacific/Palau', 'Pacific/Pitcairn', 'Pacific/Ponape', 'Pacific/Port_Moresby', 'Pacific/Rarotonga', 'Pacific/Saipan', 'Pacific/Tahiti', 'Pacific/Tarawa', 'Pacific/Tongatapu', 'Pacific/Truk', 'Pacific/Wake', 'Pacific/Wallis', 'Pacific/Yap');
	$fields[OOZ_TXT_386] = Render::menu('OOZ_SET_TIMEZONE', $timeZoneArray, $timeZoneArray, $imsSettings['OOZ_SET_TIMEZONE'], 'formField');
	$fields[OOZ_TXT_329] = Render::menu('OOZ_SET_DATE_FORMAT', array('d-m-Y, h:i A','m-d-Y, h:i A'), array(OOZ_TXT_330,OOZ_TXT_481), $imsSettings['OOZ_SET_DATE_FORMAT'], 'formField');
	// Create a theme directory array
	if ($directory = opendir(OOZ_SET_INSTALL_PATH . '/themes/')) {
		$i = 0;
		while (($themeName = readdir($directory)) !== false) {
			if ($themeName != '.' && $themeName != '..' && is_dir(OOZ_SET_INSTALL_PATH . '/themes/' . $themeName)) {
				$themeArray[$i++] = $themeName;
			}
		}
		closedir($directory);
	}
	$fields[OOZ_TXT_182] = Render::menu('OOZ_SET_DEFAULT_THEME', $themeArray, $themeArray, $imsSettings['OOZ_SET_DEFAULT_THEME'], 'formField');
	$directories = opendir(OOZ_SET_INSTALL_PATH . '/applications/');
	$i = 0;
	while ($a = readdir($directories)) {
		$appXMLFile = $a . '.xml';
		if (is_file(OOZ_SET_INSTALL_PATH . '/applications/' . $a . '/' . $appXMLFile)) {
			$applicationFileArray[$i++] = OOZ_SET_INSTALL_PATH . '/applications/' . $a . '/' . $appXMLFile;
		}
	}
	// If any applications are found read them and create the applications array to set a home page
	if (is_array($applicationFileArray)) {
		foreach($applicationFileArray as $filename) {
			$fp = fopen($filename, "r") or die("Cannot open " . $filename);
			$xmlparser = xml_parser_create('UTF-8') or die ("Cannot create parser");
			$xml = fread($fp, 4096);
			xml_parser_set_option($xmlparser, XML_OPTION_SKIP_WHITE, 1);
			xml_parse_into_struct($xmlparser, $xml, $values);
			xml_parser_free($xmlparser);
			// Get the required xml values for each of the tags and build an array for the menu
			foreach($values as $key => $value) {
				switch ($value['tag']) {
					// Name of appplication
					case 'NAME':
						$nameArray[] = $value['value'];
						// Use this when the base url is returned (next foreach)
						$name = $value['value'];
						break;
						// Base url of the application (controller file GET value)
					case 'BASE_URL':
						$baseURLArray[] = $value['value'] . '}-{' . $name;
						break;
					default: ;
				} // switch
			}
		}
	}
	$fields[OOZ_TXT_297] = Render::menu('OOZ_SET_DEFAULT_APPLICATION', $baseURLArray, $nameArray, @$imsSettings['OOZ_SET_DEFAULT_APPLICATION'], 'formField');
	$fields[OOZ_TXT_561] = Render::menu('OOZ_SET_DEFAULT_START_PAGE', array('launch','application'), array(OOZ_TXT_562,OOZ_TXT_297), @$imsSettings['OOZ_SET_DEFAULT_START_PAGE'], 'formField');
	// Get all item types
	$columnArray = array ('item_type_id', 'item_type_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	while ($row = DB::fetchArray($result)) {
		$valueArray[] = $row['item_type_id'];
		$displayArray[] = $row['item_type_name'];
	}
	$fields[OOZ_TXT_229] = Render::menu('OOZ_SET_DEFAULT_ITEM_TYPE', $valueArray, $displayArray, $imsSettings['OOZ_SET_DEFAULT_ITEM_TYPE'], 'formField');
	$directory = opendir(OOZ_SET_INSTALL_PATH . '/language/');
	$i = 0;
	while ($languageFile = readdir($directory)) {
		if (is_file(OOZ_SET_INSTALL_PATH . '/language/' . $languageFile) && ereg('\.lang\.php$', OOZ_SET_INSTALL_PATH . 'language/' . $languageFile)) {
			$languageFileArray[$i++] = str_replace('.lang.php', '', $languageFile);
		}
	}
	$fields[OOZ_TXT_325] = Render::menu('OOZ_SET_DEFAULT_LANGUAGE', $languageFileArray, $languageFileArray, $imsSettings['OOZ_SET_DEFAULT_LANGUAGE'], 'formField');
	$fields[OOZ_TXT_546] = Render::menu('OOZ_SET_DEFAULT_LOG', array('yes', 'no'), array(OOZ_TXT_373, OOZ_TXT_374), $imsSettings['OOZ_SET_DEFAULT_LOG'], 'formField');
	$fields[OOZ_TXT_608] = Render::multiRadio('OOZ_ALLOW_USER_REG', array('yes', 'no'), array(OOZ_TXT_93, OOZ_TXT_94), $imsSettings['OOZ_ALLOW_USER_REG'], 'no', 'formField');
//	$columnArray = array ('action_id', 'action_name');
//	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,' WHERE package_function = "sendemail" AND enabled = "yes" ');
//	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
//	while ($row = DB::fetchArray($result)) {
//		$listValuesArray[] = $row[0];
//		$listDisplayValuesArray[] = $row[1];
//	}
//	$fields[OOZ_TXT_603] = Render::menu('OOZ_USER_REG_ACTION', $listValuesArray, $listDisplayValuesArray, $imsSettings['OOZ_USER_REG_ACTION'], 'formField');
//	$listDisplayValuesArray = array();
//	$listValuesArray = array();
	$columnArray = array ('group_id', 'group_name');
	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$listValuesArray[] = "None";
	$listDisplayValuesArray[] = "None";
	while ($row = DB::fetchArray($result)) {
		$listValuesArray[] = $row[0];
		$listDisplayValuesArray[] = $row[1];
	}
	$fields[OOZ_TXT_604] = Render::menu('OOZ_USER_REG_ACTION', $listValuesArray, $listDisplayValuesArray, $imsSettings['OOZ_USER_REG_ACTION'], 'formField');
	$fields[OOZ_TXT_605] = Render::multiRadio('OOZ_SHOW_USER_REG', array('yes', 'no'), array(OOZ_TXT_93, OOZ_TXT_94), $imsSettings['OOZ_SHOW_USER_REG'], 'no', 'formField');	
	$tableRows = '';
	foreach ($fields as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
	}
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), 'btn-form-bg', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_42);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showServerSettings()
{
	// Get AIMS serverr ettings from file
	$serverSettings = loadSettings();
	$html = Render::startForm(OOZ_SET_BASE_URL . '&option=update_server_settings');
	$html .= Render::hiddenField('OOZ_SET_INIT_ID',$serverSettings['OOZ_SET_INIT_ID']);
	// Setup form fields with values from settings file
	$fields[OOZ_TXT_453] = Render::textBox('OOZ_SET_INSTALL_PATH' , $serverSettings['OOZ_SET_INSTALL_PATH'], '60', 'formField');
	$fields[OOZ_TXT_454] = Render::textBox('OOZ_SET_ATTACHMENTS_PATH' , $serverSettings['OOZ_SET_ATTACHMENTS_PATH'], '60', 'formField');
	$fields[OOZ_TXT_455] = $serverSettings['OOZ_SET_INSTALL_PATH'].'configuration';
	$fields[OOZ_TXT_456] = Render::textBox('OOZ_SET_WRITEABLE_DIRECTORY' , $serverSettings['OOZ_SET_WRITEABLE_DIRECTORY'], '60', 'formField');
	$fields[OOZ_TXT_457] = Render::menu('OOZ_SET_CACHED', array('On', 'Off'), array('On', 'Off'), $serverSettings['OOZ_SET_CACHED'], 'formField');
	$fields[OOZ_TXT_458] = Render::menu('OOZ_SET_DB_TYPE', array('mysql'), array('MySQL - Version 4 and 5'), $serverSettings['OOZ_SET_DB_TYPE'], 'formField');
	$fields[OOZ_TXT_459] = Render::textBox('OOZ_SET_DRIVER' , $serverSettings['OOZ_SET_DRIVER'], '40', 'formField');
	$fields[OOZ_TXT_460] = Render::textBox('OOZ_SET_DATABASE_HOST' , $serverSettings['OOZ_SET_DATABASE_HOST'], '40', 'formField');
	$fields[OOZ_TXT_461] = Render::textBox('OOZ_SET_DATABASE_PORT' , $serverSettings['OOZ_SET_DATABASE_PORT'], '40', 'formField');
	$fields[OOZ_TXT_462] = Render::textBox('OOZ_SET_DATABASE_NAME' , $serverSettings['OOZ_SET_DATABASE_NAME'], '40', 'formField');
	$fields[OOZ_TXT_463] = Render::textBox('OOZ_SET_TABLE_PREFIX' , $serverSettings['OOZ_SET_TABLE_PREFIX'], '40', 'formField');
	$fields[OOZ_TXT_464] = Render::textBox('OOZ_SET_DATABASE_USER' , $serverSettings['OOZ_SET_DATABASE_USER'], '40', 'formField');
	$fields[OOZ_TXT_465] = Render::passwordBox('OOZ_SET_DATABASE_PWD' , $serverSettings['OOZ_SET_DATABASE_PWD'], '40', 'formField');
	$tableRows = '';
	foreach ($fields as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdfortdformmIndent'), $cellData, 'row');
	}
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton','onClick="javascript:return confirm(\''.OOZ_TXT_467.'\')"');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$endFormButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($endFormButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_466);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showLDAPSettings()
{
	// Get Server Settings from file
	$LDAPSettings = loadSettings();
	$i=1;
	$tableRows = Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('<strong>'.OOZ_TXT_484.'</strong>',Render::menu('OOZ_SET_LDAP_ENABLED' , array('Yes','No'),array(OOZ_TXT_499,OOZ_TXT_500),@$LDAPSettings['OOZ_SET_LDAP_ENABLED'], 'formField')), 'row');
	$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('<strong>'.OOZ_TXT_483.'</strong>',Render::textBox('OOZ_SET_LDAP_SEARCH_COUNT' , @$LDAPSettings['OOZ_SET_LDAP_SEARCH_COUNT'], 5, 'formField').' * '.OOZ_TXT_503), 'row');
	while ($i <= @$LDAPSettings['OOZ_SET_LDAP_SEARCH_COUNT']) {
		$tableRows .= Render::tableData('2', array('100%'), array('left'), '', array('tdcHeadingBottomBorder'), array(OOZ_TXT_485.' '.$i), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_496,Render::menu('OOZ_SET_LDAP_ADLDAP_'.$i , array('AD','LDAP'),array(OOZ_TXT_494,OOZ_TXT_495),@$LDAPSettings['OOZ_SET_LDAP_ADLDAP_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_486,Render::textBox('OOZ_SET_LDAP_SERVER_NAME_'.$i , @$LDAPSettings['OOZ_SET_LDAP_SERVER_NAME_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_487,Render::menu('OOZ_SET_LDAP_SSL_'.$i , array('No','Yes'),array(OOZ_TXT_94,OOZ_TXT_93),@$LDAPSettings['OOZ_SET_LDAP_SSL_'.$i], 'formField')), 'row');
		//		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_490,Render::menu('OOZ_SET_LDAP_DNREQ_'.$i , array('No','Yes'),array(OOZ_TXT_94,OOZ_TXT_93),@$LDAPSettings['OOZ_SET_LDAP_DNREQ_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_491,Render::textBox('OOZ_SET_LDAP_DOMAIN_NAME_'.$i , @$LDAPSettings['OOZ_SET_LDAP_DOMAIN_NAME_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		//		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_492,Render::textBox('OOZ_SET_LDAP_SHORT_NAME_'.$i , @$LDAPSettings['OOZ_SET_LDAP_SHORT_NAME_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_493,Render::textBox('OOZ_SET_LDAP_BASE_DN_'.$i , @$LDAPSettings['OOZ_SET_LDAP_BASE_DN_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_488,Render::textBox('OOZ_SET_LDAP_USERNAME_'.$i , @$LDAPSettings['OOZ_SET_LDAP_USERNAME_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_489,Render::passwordBox('OOZ_SET_LDAP_PASSWORD_'.$i , @$LDAPSettings['OOZ_SET_LDAP_PASSWORD_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$i++;
	}
	// Create two column table with heading
	$html = Render::startForm(OOZ_SET_BASE_URL . '?controller=administration_main&subcontroller=administration_settings&option=update_ldap_settings');
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_56,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '', '', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_43);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

}
function showAdvancedSettings()
{
	// Get AIMS Settings from file
	$advancedSettings = loadSettings();
	// Setup form fields with values from settings file
	if (!isset($advancedSettings['OOZ_SET_PHP_LOG_PATH'])) {
	}
	$fields[OOZ_TXT_355] = Render::multiRadio('OOZ_SET_DEBUG_MODE', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), $advancedSettings['OOZ_SET_DEBUG_MODE'], 'No', 'formField');
	$fields[OOZ_TXT_305] = Render::textBox('OOZ_SET_ERROR_LOG_PATH' , $advancedSettings['OOZ_SET_ERROR_LOG_PATH'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields[OOZ_TXT_204] = Render::multiRadio('OOZ_SET_ENABLE_ERROR_LOG', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), $advancedSettings['OOZ_SET_ENABLE_ERROR_LOG'], 'No', 'formField');
	$fields[OOZ_TXT_351] = Render::multiRadio('OOZ_SET_SHOW_SQL', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), $advancedSettings['OOZ_SET_SHOW_SQL'], 'No', 'formField');
	$fields[OOZ_TXT_205] = Render::menu('OOZ_SET_ERROR_REPORTING_LEVEL', array('6135', '6143'), array(OOZ_TXT_504, OOZ_TXT_207), $advancedSettings['OOZ_SET_ERROR_REPORTING_LEVEL'], 'formField');
	// Create two column table with heading
	$html = Render::startForm(OOZ_SET_BASE_URL . '?controller=administration_main&subcontroller=administration_settings&option=update_advanced_settings');
	// echo Render::tableData('2', '', array('center'), 'tdcHeading', array(OOZ_TXT_42), 'row');
	$tableRows = '';
	foreach ($fields as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
	}
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_130);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showAutologonSettings()
{
	// Get AIMS Settings from file
	$autologonSettings = loadSettings();
	// Setup form fields with values from settings file
	if (!isset($autologonSettings['OOZ_SET_PHP_LOG_PATH'])) {
	}
	$fields[OOZ_TXT_537] = Render::multiRadio('OOZ_REMEMBERME_ACTIVE', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), $autologonSettings['OOZ_REMEMBERME_ACTIVE'], 'No', 'formField');
	$fields[OOZ_TXT_539] = Render::textBox('OOZ_COOKIE_LENGTH' , $autologonSettings['OOZ_COOKIE_LENGTH'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields[OOZ_TXT_540] = Render::textBox('OOZ_COOKIE_CODE' , $autologonSettings['OOZ_COOKIE_CODE'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	// Create two column table with heading
	$html = Render::startForm(OOZ_SET_BASE_URL . '?controller=administration_main&subcontroller=administration_settings&option=update_autologon_settings');
	$tableRows = '';
	foreach ($fields as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
	}
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_536);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showDataSharingSettings()
{
	// Get Server Settings from file
	$dataSharingSettings = loadSettings();
	$i=1;
	$tableRows = Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('<strong>'.OOZ_TXT_427.'</strong>',Render::textBox('DATA_LINK_COUNT' , $dataSharingSettings['DATA_LINK_COUNT'], 5, 'formField')), 'row');
	while ($i <= $dataSharingSettings['DATA_LINK_COUNT']) {
		$tableRows .= Render::tableData('2', array('100%'), array('left'), '', array('tdcHeadingBottomBorder'), array(OOZ_TXT_422.' '.$i), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_416,Render::textBox('TOKEN_'.$i , @$dataSharingSettings['TOKEN_'.$i], 30, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_425,Render::textBox('IP_ADDRESS_'.$i , @$dataSharingSettings['IP_ADDRESS_'.$i], 30, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_423,Render::textArea('SQL_QUERY_'.$i, @$dataSharingSettings['SQL_QUERY_'.$i], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('', 'tdformIndent'), array('',OOZ_TXT_424), 'row');
		$i++;
	}
	// Create two column table with heading
	$html = Render::startForm(OOZ_SET_BASE_URL . '?controller=administration_main&subcontroller=administration_settings&option=update_data_sharing_settings');
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_56,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '', '', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_415);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showInboundEmailSettings()
{
	// Get Server Settings from file
	$inboundEmailSettings = loadSettings();
	$i=1;
	$tableRows = Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('<strong>'.OOZ_TXT_566.'</strong>',Render::textBox('INBOUND_EMAIL_COUNT' , $inboundEmailSettings['INBOUND_EMAIL_COUNT'], 5, 'formField')), 'row');
	$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('<strong>'.OOZ_TXT_416.'</strong>',Render::textBox('TOKEN' , @$inboundEmailSettings['TOKEN'], 30, 'formField')), 'row');

	$protocol = (isset($_SERVER['HTTPS']) AND ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1)) ? 'https://' : 'http://';
	$port = ($_SERVER['SERVER_PORT']!='80') ? ':'.$_SERVER['SERVER_PORT'] : '';
	if (!empty($inboundEmailSettings['TOKEN'])){
	$url =str_replace('index.php', 'external_scripts/inbound_email.php' , $protocol . $_SERVER['SERVER_NAME'] .$port. $_SERVER['PHP_SELF']).'?token='.$inboundEmailSettings['TOKEN'];
	$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_589,$url), 'row');
	}
	$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_590,OOZ_TXT_591.' '.OOZ_SET_INSTALL_PATH.'external_scripts/inbound_email.php'), 'row');
	//$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('<strong>'.OOZ_TXT_425.'</strong>',Render::textBox('REMOTE_ADDRESS' , @$dataSharingSettings['REMOTE_ADDRESS'], 30, 'formField')), 'row');
	while ($i <= $inboundEmailSettings['INBOUND_EMAIL_COUNT']) {
		$tableRows .= Render::tableData('2', array('100%'), array('left'), '', array('tdcHeadingBottomBorder'), array(OOZ_TXT_567.' '.$i), 'row');

		// Get all item item definitions from database
		$columnArray = array ('item_type_id', 'item_type_name');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		unset($listValues);
		unset($listDisplayValues);
		while ($row = DB::fetchArray($result)) {
			$listValues[] = $row[0];
			$listDisplayValues[] = $row[1];
		}
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_568,Render::menu('ITEM_TYPE_ID_'.$i, $listValues, $listDisplayValues, @$inboundEmailSettings['ITEM_TYPE_ID_'.$i], 'formField')), 'row');
		$columnArray = array('custom_field_id','custom_field_name');
		$condition = "ORDER BY custom_field_name ASC";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields',$columnArray,$condition);
		$result = DB::query($sql, DSN);
		$customFieldIDArray[] = '';
		$customFieldNameArray[] = 'Field Mapping Must Be Set';
		unset($customFieldIDArray);
		unset($customFieldNameArray);
		while ($row = DB::fetchArray($result)) {
			$customFieldIDArray[] = $row['custom_field_id'];
			$customFieldNameArray[] = $row['custom_field_name'];
		}
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_597,Render::menu('EMAIL_BODY_CUSTOM_FIELD_ID_'.$i, $customFieldIDArray, $customFieldNameArray, @$inboundEmailSettings['EMAIL_BODY_CUSTOM_FIELD_ID_'.$i], 'formField')), 'row');
		//$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_572,Render::menu('SERVER_TYPE_'.$i, array('pop3','imap'), array(OOZ_TXT_569,OOZ_TXT_570), @$inboundEmailSettings['SERVER_TYPE_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_572,Render::menu('SERVER_TYPE_'.$i, array('pop3'), array(OOZ_TXT_569), @$inboundEmailSettings['SERVER_TYPE_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_487,Render::menu('SSL_TYPE_'.$i, array('none','SSL','TLS'), array(OOZ_TXT_596,OOZ_TXT_594,OOZ_TXT_595), @$inboundEmailSettings['SSL_TYPE_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_579,Render::textBox('MAIL_HOST_NAME_'.$i, @$inboundEmailSettings['MAIL_HOST_NAME_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_571,Render::textBox('MAIL_HOST_PORT_'.$i, @$inboundEmailSettings['MAIL_HOST_PORT_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_580,Render::textBox('MAIL_USER_'.$i, @$inboundEmailSettings['MAIL_USER_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_581,Render::passwordBox('MAIL_PASSWORD_'.$i, @$inboundEmailSettings['MAIL_PASSWORD_'.$i], OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_575,Render::menu('MATCH_METHOD_'.$i, array('domain','email'), array(OOZ_TXT_576,OOZ_TXT_577), @$inboundEmailSettings['MATCH_METHOD_'.$i], 'formField')), 'row');
		$columnArray = array ('user_id', 'user_name');
		$condition = "ORDER BY user_name ASC";
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray,$condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		unset($userIDArray);
		unset($userArray);
		while ($row = DB::fetchArray($result)) {
			$userIDArray[] = $row['user_id'];
			$userArray[] = $row['user_name'];
		}
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_578,Render::menu('USER_ID_'.$i, $userIDArray, $userArray, @$inboundEmailSettings['USER_ID_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_269,Render::menu('OWNER_'.$i, array_merge(array(''),$userIDArray), array_merge(array(OOZ_TXT_267), $userArray), @$inboundEmailSettings['OWNER_'.$i], 'formField')), 'row');
		//Show avaialable dynamic fields
		$sql = "SHOW COLUMNS FROM ".OOZ_SET_TABLE_PREFIX . "items";
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$excludeArray = array('log_entry', 'item_id', 'item_title', 'create_date','core_log_updated','item_type_id','creator_security','user_security','group_security');
		$a = 0;
		$dynamicValues = '';
		while ($row = DB::fetchArray($result)){
			if (!in_array($row[0],$excludeArray)){
				$dynamicValues .= ($a == 0) ? strtoupper($row[0]) : ', '.strtoupper($row[0]);
				$a++;
			}
		}
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_582,Render::textArea('CUSTOM_FIELD_POPULATION_'.$i, @$inboundEmailSettings['CUSTOM_FIELD_POPULATION_'.$i], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array('',OOZ_TXT_584.'* '.OOZ_TXT_585.'<strong>'.OOZ_TXT_583.'</strong>'), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array (' ', $dynamicValues), 'row');
		$optionArray = array('creator','owner','creator_owner','creator_groups','owner_groups','creator_owner_groups','groups');
		$displayNameArray = array(OOZ_TXT_587,OOZ_TXT_588,OOZ_TXT_589,OOZ_TXT_590,OOZ_TXT_591,OOZ_TXT_592,OOZ_TXT_593);
		// Get list of existing email notification actions defined
		$columnArray = array('action_id', 'action_name');
		$condition = "WHERE package_function = 'SendEmail' AND enabled = 'Yes'";//exclude these action types as they are this action package	$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'action_definitions', $columnArray,$condition);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		unset($actionIDArray);
		unset($actionNameArray);
		while ($row = DB::fetchArray($result)) {
			$actionIDArray[] = $row['action_id'];
			$actionNameArray[] = $row['action_name'];
		}

		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_573,Render::menu('ACTION_NAME_CREATE_'.$i, $actionIDArray, $actionNameArray, @$inboundEmailSettings['ACTION_NAME_CREATE_'.$i], 'formField')), 'row');
		$tableRows .= Render::tableData('', array('1%','99%'), array('left','left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_574,Render::menu('ACTION_NAME_UPDATE_'.$i, $actionIDArray, $actionNameArray, @$inboundEmailSettings['ACTION_NAME_UPDATE_'.$i], 'formField')), 'row');
		$i++;
	}
	// Create two column table with heading
	$html = Render::startForm(OOZ_SET_BASE_URL . '?controller=administration_main&subcontroller=administration_settings&option=update_inbound_email_settings');
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_56,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray);
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '', '', 'tableIndent', $tableRows);
	define('OOZ_HEADING', OOZ_TXT_565);
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function updateSettings($configurationFile)
{
	// remove so is not added to config file
	unset ($_POST['submit_button'], $_POST['reset']);
	// Write config file based on form created in showAIMSSettings
	$header = 'OneOrZero Settings File - this file is generated by the OneOrZero AIMS.  You can update manually if desired.';
	$configurationDirectory = ($configurationFile == 'server_settings.php') ? OOZ_SET_INSTALL_PATH . 'configuration/' : OOZ_SET_WRITEABLE_DIRECTORY . 'configuration/';
	if (!is_dir($configurationDirectory)) {
		if (!mkdir($configurationDirectory, 0644, 1)) {
			echo 'ERROR: Could not create directory: ' . $configurationDirectory;
		}
	}
	if (File::writeFileFromArray($configurationDirectory . $configurationFile, $header, $_POST)) {
		$message = OOZ_TXT_201;
	} else {
		$message = OOZ_TXT_203;
	}
	$html = Render::showResponse($message, Render::url(OOZ_SET_BASE_URL, OOZ_TXT_202, 'URL'));
	define('OOZ_BODY', $html);
	define('OOZ_HEADING', OOZ_TXT_139);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showEmailSettings()
{
	// Get Server Settings from file
	$emailSettings = loadSettings();
	// Setup form fields with values from settings file
	$fields['SMTP Host Name'] = Render::textBox('OOZ_SET_SMTP_HOST' , $emailSettings['OOZ_SET_SMTP_HOST'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields['SMTP Port'] = Render::textBox('OOZ_SET_SMTP_PORT' , $emailSettings['OOZ_SET_SMTP_PORT'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields['SMTP Default Reply Address'] = Render::textBox('OOZ_SET_SMTP_REPLY' , $emailSettings['OOZ_SET_SMTP_REPLY'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields['Enable SMTP Authentication'] = Render::multiRadio('OOZ_SET_SMTP_AUTHENTICATION', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), $emailSettings['OOZ_SET_SMTP_AUTHENTICATION'], 'No', 'formField');
	$fields['SMTP User Account'] = Render::textBox('OOZ_SET_SMTP_USER' , $emailSettings['OOZ_SET_SMTP_USER'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	$fields['SMTP User Password'] = Render::passwordBox('OOZ_SET_SMTP_PASSWORD' , $emailSettings['OOZ_SET_SMTP_PASSWORD'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
	// Create two column table with heading
	$html = Render::startForm(OOZ_SET_BASE_URL . '?controller=administration_main&subcontroller=administration_settings&option=update_email_settings');
	$tableRows = '';
	foreach ($fields as $name => $field) {
		// $a in this case represents the defined variables above
		$cellData = array ('<strong>' . $name . '</strong>', $field);
		$tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $cellData, 'row');
	}
	$buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
	$buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
	$formButtons = Render::endFormButtons($buttonArray, '1');
	$tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
	$html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);
	define('OOZ_HEADING', 'Email Settings');
	define('OOZ_BODY', $html);
	Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function loadSettings()
{
	// Get settings from GET option variable
	$settingFile = $_GET['option'] . '.php';
	$configurationDirectory = ($settingFile == 'server_settings.php') ? OOZ_SET_INSTALL_PATH . 'configuration/' : OOZ_SET_WRITEABLE_DIRECTORY . 'configuration/';
	$settings = @parse_ini_file($configurationDirectory . $settingFile);
	return $settings;
}
/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
switch (@$_GET['option']) {
	case 'server_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showServerSettings();
		break;
	case 'aims_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showAIMSSettings();
		break;
	case 'email_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showEmailSettings();
		break;
	case 'data_sharing_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showDataSharingSettings();
		break;
	case 'update_aims_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		updateSettings('aims_settings.php');
		break;
	case 'update_server_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings('server_settings.php');
		break;
	case 'ldap_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showLDAPSettings();
		break;
	case 'update_ldap_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings('ldap_settings.php');
		break;
	case 'autologon_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showAutologonSettings();
		break;
	case 'advanced_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showAdvancedSettings();
		break;
	case 'update_advanced_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings('advanced_settings.php');
		break;
	case 'update_email_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings('email_settings.php');
		break;
	case 'update_autologon_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		updateSettings('autologon_settings.php');
		break;
	case 'update_data_sharing_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings('data_sharing_settings.php');
		break;
	case 'inbound_email_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		showInboundEmailSettings();
		break;
	case 'update_inbound_email_settings' :
		Render::secureEnd($_SESSION['access_role_id'], 0);
		updateSettings('inbound_email_settings.php');
		break;
	default :
		Render::secureEnd($_SESSION['access_role_id'], 1);
		showSettingsOptions();
		break;
}
?>