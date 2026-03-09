<?php

session_start();
$user_id = $_SESSION['access_user_id'];
if ($user_id) {
    $user_valid = array('32105','658', '25623');
    if (in_array($user_id, $user_valid)) {
        phpinfo();
    }
    else {
        
    }
}
else {
    echo"Page Not Allowed";
}
?>
