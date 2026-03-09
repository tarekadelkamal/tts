<?php
/**
 *
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
class Communications {
	public static function SMTP($smtpHost, $port, $authentication, $username, $password, $fromName, $from, $to, $subject, $bodyText, $htmlBody = false, $secure = false)
	{
		require_once 'Zend/Loader/Autoloader.php';
		$autoloader = Zend_Loader_Autoloader::getInstance();
		$autoloader->setFallbackAutoloader(true);
		$mail = new Zend_Mail('UTF-8');
		$mail->setBodyText($bodyText);
		$mail->setFrom($from, $fromName);
		if (stristr($to,',')){
			$toArray = explode(',', $to);
			foreach($toArray as $recipient) {
				$mail->addTo(trim($recipient));
			}
		}else{
			$mail->addTo(trim($to));
		}
		$mail->setSubject($subject);
		$config['port'] = $port;
		if ($authentication == 'Yes') {
			$config['auth'] = 'login';
			$config['username'] = $username;
			$config['password'] = $password;
		}
		if (OOZ_SET_DEBUG_MODE == 'Yes') {
			echo '<pre>';
			print_r($mail);
			echo '</pre>';
		}
		$transport = new Zend_Mail_Transport_Smtp($smtpHost, $config);
		$mail->send($transport);
	}
}

?>