<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head>
<title>OneOrZero Action & Information Management System</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="themes/oneorzero/images/favicon.png" type="image/png" />

<!---------------CR#25543 start--------------->
<link rel="stylesheet" href="themes/oneorzero/javascript/jquery-datetimepicker/jquery.datetimepicker.css">
<!---------------CR#25543 end--------------->

<link type="text/css" rel="stylesheet" href="themes/oneorzero/css/oneorzero.css" />

<!---------------CR#25543 start--------------->
<script type="text/javascript" src="themes/oneorzero/javascript/jquery-3.2.1.min.js" ></script>
<script src="themes/oneorzero/javascript/jquery-datetimepicker/jquery.datetimepicker.full.min.js"></script>
<script> $321 = jQuery.noConflict();</script>
<!---------------CR#25543 end--------------->

<script type="text/javascript" src="themes/oneorzero/javascript/jquery-1.3.2.min.js" ></script>
<script language="JavaScript" type="text/javascript" src="themes/oneorzero/javascript/common.js"></script>
<script language="JavaScript" type="text/javascript" src="themes/oneorzero/javascript/sorttable.js"></script>

</head>
<body class="internal">
<table width="100%" height="100%" id="Main" border="0" cellpadding="0"
	cellspacing="0">
	<tr><!--<?php echo showHeader(); ?> -->
		<td class="header gradient">
            <?php echo showHeader(); ?> 
        </td>
	</tr>
	<tr>
		<td align="left" valign="top" class="tdContentBackground">
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
			<!--<tr>
				<td align="left" nowrap="nowrap"><?php echo showHeaderMenu(); ?> </td>
				<td align="right" nowrap="nowrap" class="parentSecurity"><?php echo showSecurity(); ?> </td>
			</tr>-->
			<tr>
				<td colspan="2" valign="top"><?php echo controller(); ?> </td>
			</tr>
		</table>
		</td>
	</tr>
	<tr>
		<td align="center">
		<p class="oneOrZeroFooter">&nbsp;</p>
		<!-- <p class="oneOrZeroFooter">Powered by OneOrZero AIMS v<?php echo AIMS_VERSION; ?><?php echo showTime(); ?> <a href="http://www.oneorzero.com" target="_blank"><br />
	  ©2009 OneOrZero</a></span></p> --></td>
	</tr>
</table>
</body>
</html>