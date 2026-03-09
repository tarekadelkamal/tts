<?php

/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
class File {
	/**
	 * File::writeFileFromArray()
	 *
	 * @param mixed $path Full path to file
	 * @param mixed $fileHeader Header information to put in file
	 * @param mixed $associativeArray Associative array containing keys and values
	 * @return boolean
	 */
	public static function writeFileFromArray($path, $fileHeader, $associativeArray)
	{
		// Add PHP wrappers and an exit incase someone tries to view this in
		// a browser from the web server (extra security)
		$content = "; <?php exit; ?>\n\n" . $fileHeader . "\n\n";
		foreach ($associativeArray as $key => $item) {
			if (is_array($item)) {
				$content .= "\n[{$key}]\n";
				foreach ($item as $key2 => $item2) {
					$item2 = (stristr($item2,"\\\\") OR stristr($item2,"'")) ? stripslashes($item2) : $item2;
					if (is_numeric($item2)) {
						$content .= "{$key2} = {$item2}\n";
					} else {
						$content .= "{$key2} = \"".html_entity_decode($item2,ENT_COMPAT, 'UTF-8')."\"\n";
					}
				}
			} else {
				$item = (stristr($item,"\\\\") OR stristr($item,"'")) ? stripslashes($item) : $item;
				if (is_numeric($item)) {
					$content .= "{$key} = {$item}\n";
				} else {
					$content .= "{$key} = \"".html_entity_decode($item,ENT_COMPAT, 'UTF-8')."\"\n";
				}
			}
		}
		if (!$handle = fopen($path, 'w')) {
			return false;
		}
		// write the file and close the php tag
		if (!fwrite($handle, trim($content))) {
			return false;
		}

		fclose($handle);
		return true;
	}

	public static function getList($dir, $name)
	{
		$d = opendir('$dir');
		while (($f = readdir($d)) !== false) {
			if (is_file($f) and (preg_match("/$name/", $f))) {
				$List[] = $f;
				list ($t, $n) = explode("-", $f);
				$rnames[] = $n;
			}
		}
		sort($List);
		return $List;
	}

	/**
	 * File::parseFile()
	 *
	 * @param mixed $fileName Full path to file to parse
	 * @return Array created from file
	 */
	public static function parseFile($fileName)
	{
		// Get AIMS Settings from file
		if (file_exists($fileName)) {
			$array = parse_ini_file($fileName);
		}
		return $array;
	}

	public static function splitFileName($file)
	{
		return $splitName;
	}
	public static function uploadItemAttachment($maximumSize, $formFieldName, $time, $uploadDirectory)
	{
		/// CR# 12201, check file type.
		 $fileType = $_FILES[$formFieldName]['type'];
		 $settings = parse_ini_file('configuration/server_settings.php');
         $allowedFiles=explode(',',$settings['OOZ_AllOWED_FILES']);
		 if(!in_array($fileType,$allowedFiles))
         {
		  echo Render::showResponse('Attachment ' . $_FILES[$formFieldName]['name'] . ' file type is not allowed, allowed files are only jpg,png,gif');
		  die;
		  break;
		 } 
		/// End of CR# 12201
		// Lets fix up whitespace re linux and browser incompatibilities
		$fixedName = preg_replace('/[^a-zA-Z0-9\.\$\%\'\`\-\@\{\}\~\!\#\(\)\&\_\^]/', '', str_replace(array (' ', '%20', '\'', '"'), array ('_', '_', '_', '_'), $_FILES[$formFieldName]['name']));
		$uploadfile = $uploadDirectory . $time . '_' . $fixedName;
		$fileName = $_FILES[$formFieldName]['name'];
		$fileSize = $_FILES[$formFieldName]['size'];
		$fileType = $_FILES[$formFieldName]['type'];
		$tmpName = $_FILES[$formFieldName]['tmp_name'];
		$error = $_FILES[$formFieldName]['error'];
		$fileExtension = strrchr($_FILES[$formFieldName]['name'], '.');
		// If no error exists lets go (0 means OK)
		if ($_FILES[$formFieldName]['error'] == 0) {
			$result = move_uploaded_file($_FILES[$formFieldName]['tmp_name'], $uploadfile);
			if (!$result) {
				echo Render::showResponse('There is a problem moving the uploaded file to ' . $uploadDirectory . '.  Please check the directory exists and permissions are set as per the install documentation.');
				die;
			}
		} else {
			// Delete temp file if any, and display errors.
			if ($_FILES[$formFieldName]['tmp_name'] != '') {
				unlink($_FILES[$formFieldName]['tmp_name']);
			}
			switch ($_FILES[$formFieldName]['error']) {
				case '1' :
					echo Render::showResponse('Attachment ' . $_FILES[$formFieldName]['name'] . ' exceeds the maximum allowed file size (200K).');
					die;
					break;
				case '2' :
					echo Render::showResponse('Attachment ' . $_FILES[$formFieldName]['name'] . ' exceeds the maximum allowed file size (200K).');
					die;
					break;
				case '3' :
					echo Render::showResponse('The file was only partially uploaded. This could be the result of your connection being dropped in the middle of the upload.');
					die;
				case '4' :
					echo Render::showResponse('You did not upload anything... Please go back and select a file to upload.');
					die;
					break;
				case '5' :
					echo Render::showResponse('The file is 0 kilobytes in length. Is it an empty file?');
					break;
					die;
			}
		}
		// return file array with new file name included
		$_FILES[$formFieldName]['time_name'] = $time . '_' . $fixedName;
		// all normal $_FILES fields available in array plus the time_name key we set
		return $_FILES[$formFieldName];
	}
}
?>