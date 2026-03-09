<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
class Shared {
	/**
	 * Creates a distinct ID
	 *
	 * @return integer 14 digit distict id
	 */
	public static function DistinctID()
	{
		// Combine current epoch time and 2 random numbers to create a
		// 12 digit distinct id
		return (time() . rand(10, 20) . rand(30, 40));
	}

	/**
	 * Check to see if email address is valid
	 *
	 * @param mixed $address Email Address
	 * @return boolean
	 */
	public static function validEmailAddress($address)
	{
		if (ereg('^[-!#$%&\'*+\\./0-9=?A-Z^_`a-z{|}~]+' . '@' . '[-!#$%&\'*+\\/0-9=?A-Z^_`a-z{|}~]+\.' . '[-!#$%&\'*+\\./0-9=?A-Z^_`a-z{|}~]+$', $address))
		return true;
		else
		return false;
	}
	/**
	 * @param string $text Text for conversion
	 * @return htmlentity converted text
	 */
	public static function stripScripts($text)
	{
		if(is_array($text)){
			return $text;
		}else
		$text = htmlentities($text, ENT_COMPAT, "UTF-8");
		return $text;
	}

	/**
	 * Shared::stripScriptsRecursive()
	 *
	 * @param array $array Array
	 * @return Array stripped of html scripts
	 */
	public static function stripScriptsRecursive($array)
	{
		$newArray = '';
		foreach ($array as $key => $value) {
			$value = Shared::stripScripts($value);
			$newArray[$key] = $value;
		}
		return $newArray;
	}
	/**
	 * Shared::addslashesRecursive()
	 *
	 * @param array $arr Array
	 * @param string $databaseType Database type
	 * @return Array with slashes added (database escaping)
	 */
	public static function addslashesRecursive($arr, $databaseType)
	{
		if (is_array($arr)) {
			foreach ($arr as $index => $val) {
				$arr[$index] = Shared::addslashesRecursive($val, $databaseType);
			}
			return $arr;
		} else {
			return Shared::customAddSlashes($arr, $databaseType);
		}
	}
	/**
	 * Shared::stripMagicQuotes()
	 *
	 * @param array $arr Array
	 * @return Array with escaping remove where magic quotes is enabled
	 */
	public static function stripMagicQuotes($arr)
	{
	
		foreach ($arr as $k => $v) {
			if (is_array($v)) {
				$arr[$k] = Shared::stripMagicQuotes($v);
			} else {
				$arr[$k] = stripslashes($v);
			}
		}
     
		return $arr;
	}
	/**
	 * Shared::customAddSlashes()
	 *
	 * @param string $text Text for parsing
	 * @param string $databaseType Database type
	 * @return Text with slashes (database escaping) handled specifically for the database type
	 */
	public static function customAddSlashes($text, $databaseType)
	{
		// mysql specific addslashes
		if ($databaseType == "mysql") {
			$text = addslashes($text);
		}

		return $text;
	}
	/**
	 * Unset session array
	 *
	 * @param array $sessionArray SESSION array
	 */
	public static function unsetSession($sessionArray)
	{
		foreach($sessionArray as $a) {
			$_SESSION[$a] = '';
			unset($_SESSION[$a]);
		}
	}
	/**
	 * Converts minutes to hours and minutes
	 * 
	 * @param $minutes Minutes
	 * @return Formatted time
	 */
	public static function minutesToHours($minutes)
	{
		if ($minutes < 0){
			$min = Abs($minutes);
		}else{
			$min = $minutes;
		}
		$iHours = floor($min / 60);
		$minutes = ($min - ($iHours * 60)) / 100;
		$tHours = $iHours + $minutes;
		if ($minutes < 0){
			$tHours = $tHours * (-1);
		}
		$aHours = explode(".", $tHours);
		$iHours = $aHours[0];
		if (empty($aHours[1])){
			$aHours[1] = "00";
		}
		$minutes = $aHours[1];
		if (strlen($minutes) < 2){
			$minutes = $minutes ."0";
		}
		$tHours = round($iHours,-2) .":". $minutes;
		return $tHours;
	}
}
?>