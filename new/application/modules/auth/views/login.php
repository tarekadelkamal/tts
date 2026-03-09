<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>OneOrZero Action & Information Management System</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="<?php echo $this->config->item('tts_url')  ?>/themes/oneorzero/images/favicon.png" type="image/png" />
<link href="<?php echo $this->config->item('tts_url')  ?>/themes/oneorzero/css/oneorzero.css" rel="stylesheet" type="text/css" />
<script language="JavaScript" type="text/javascript" src="<?php echo $this->config->item('tts_url')  ?>/themes/oneorzero/javascript/common.js"></script>
<style type="text/css">
<!--
body {
	background-color: #FFFFFF;
}
.style1 {
	color: #999999;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 11px;
}
.style4 {
	font-size: 11px
}
-->
</style>
</head>
<body>
<div class="login gradient">
	<div class="row">
        <div class="logo">
             <img class="logo-img" src="<?php echo $this->config->item('tts_url')  ?>/themes/oneorzero/images/logo.png">
             <div class="app-name">
                 <h1>TTS</h1>
                 <h3>Version: 2.0</h3>
             </div>
             </div>
</div>
        <div class="login-cont">
            <div class="login-box">
                <div class="login-gray-border corner-all">
                    <div class="login-white-border  corner-top">
                        <div class="login-name"></div>
                   <?php    if ($this->session->flashdata('message')) : ?>
      	<div class="alert alert-danger">
			<?php echo $this->session->flashdata('message'); ?>
		</div>
		<?php endif; ?>	
                       
                      
                       
<form name="logon" id="logon" method="POST" action='auth/login'>                       
       <table width="300px" border="0" cellpadding="3"cellspacing="0" class=""><tr class=""  id=""><td  width="" align="left">Username:</td><td  width="" align="left"><input type="text" name="access_user_name" size="20" value="" class="user corner-all"></td></tr><tr class=""  id=""><td  width="" align="left">Password:</td><td  width="" align="left"><input type="password" name="access_password" size="20" value="" class="pass corner-all"></td></tr><tr class=""  id=""><td  class="btn-row" width="" colspan="2" align="left"><a href="#" class="login-btn shadow corner-all">
                                <input name="Login" type="submit" value="Login" class="" >
                                </a>
                                <div class="remember">
                                <input name="rememberme" type="checkbox" value="true"  class="formField">
                                <span>Remember Me</span>
                                </div></td></tr></table> 
        
        
       <!-- <p class="requiredField">&nbsp;</p>-->
       <!--  <p align="center" class="oneOrZeroFooter">Powered by OneOrZero AIMS v2.3.1<a href="http://www.oneorzero.com" target="_blank"><br />
          &copy;2009 OneOrZero</a></p> -->
    
  

</form>
 </div>
                     <div class="login-white-border  corner-bottom">
                        <h4>Technical Ticketing System - version: <span>2.0</span> - Released on: <span><?=VersionDate?></span></h4>
                        <h4>Copyright © 2012 <span>TEData</span>. All rights reserved.</h4>
                     </div>
    
                </div>
   			</div>
    	</div>
    
</div>
</body>
</html>