<?php
require_once('MailTemplete/class.phpmailer.php');
$mail   = new PHPMailer(); // defaults to using php "mail()"
$mail->CharSet    = 'UTF-8';
$mail->ContentType= 'text/html';       
$mail->AddReplyTo("TEData@TEData.net","TEData");
$mail->SetFrom('support@TEData.net','TEData');
$mail->AddAddress($to,$to);
$mail->Subject    = "Line Up";
$body ='<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Data Down</title>
<style type="text/css">
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
</style>
<style type="text/css">
p.MsoPlainText {
margin:0in;
margin-bottom:.0001pt;
font-size:14pt;
font-family:Arial;
}
p.MsoNormal {
margin:0in;
margin-bottom:.0001pt;
font-size:11pt;
font-family:Arial;
}
.FooterTxt{
font-family:Arial;
font-size:12pt;
text-decoration:none;
}
.FooterTxt a{
font-family:Arial;
font-size:11pt;
text-decoration:none;
}
</style>
</head>
<body>
<table width="1000" border="0" align="center" cellpadding="50" cellspacing="0">
  <tr>
    <td width="1000" valign="top"></p>
      <table width="244" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td><a href="http://www.tedata.net/web/eg/ar/"><img src="'.IMGSOURCE.'TEData_Top_logo.gif" alt="TEData Home" width="244" height="56" border="0" /></a></td>
        </tr>
      </table>
      <p class="MsoPlainText">&nbsp;</p>
<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td width="1000" valign="top"><p class="MsoNormal"><span style="font-family:Arial; color:#0D0D0D;"><strong>Dear TE Data Customer </strong></span></p>
      <p class="MsoNormal" align="center" style="text-align:center;"><span style="font-family:Arial; color:#0D0D0D; font-size:5pt">&nbsp;</span></p>
      <p class="MsoNormal"><span style="font-family:Arial; color:#0D0D0D; ">Thank you for contacting TE Data Customer Care team.</span></strong></p>
<p class="MsoNormal" align="center" style="text-align:center;"><span style="font-family:Arial; color:#0D0D0D; ">&nbsp;</span></p>
      <p class="MsoNormal"><span style="font-family:Arial; color:#0D0D0D; ">Regarding your request on DSL number '.$phoneNumber.' exchange '.$popName.' we would like to inform you that we called you on the numbers you provided us but unfortunately there was no answer.</span></p>
<p class="MsoNormal" align="center" style="text-align:center;"></p>
      <p class="MsoNormal" align="center" style="text-align:center;"><span style="font-family:Arial; color:#0D0D0D; ">&nbsp;</span></p>
      <p class="MsoNormal"><span style="font-family:Arial; color:#0D0D0D; ">Looking forward to always providing you with the best  service.</span><br /><br />
     </p>
      <p class="MsoNormal" align="center" style="text-align:center;"><span style="font-family:Arial; color:#0D0D0D; font-size:5pt">&nbsp;</span></p>
     <p class="MsoNormal" style="text-align:left;"><span style="font-family:Arial;  color:#0D0D0D">For any problems or inquiries, please do not hesitate to contact us.</span></p>
	 <br/>
	 <p class="MsoNormal"><span style="font-family:Tahoma;  color:#0D0D0D; ">&nbsp;</span></p>
      <p class="MsoNormal" style="text-align:right;direction:rtl; padding-bottom:10pt; font-size:12pt" dir="rtl"><strong><span style="font-family:Tahoma; color:#0D0D0D; ">عميلنــا العـزيـز</span></strong><span style="font-family:Tahoma; color:#0D0D0D; font-size:12pt "> </span> </p>
      <p class="MsoPlainText"></p>
      <p class="MsoNormal" align="center" dir="rtl" style="text-align:right;direction:rtl;">
      <span style="font-family:Tahoma; color:#0D0D0D; ">شكرا لإتصالك بالدعم الفنى</span><span style="font-family:Tahoma; color:#0D0D0D; ">  للشر</span><span style="font-family:Tahoma; color:#0D0D0D; ">كة  المصرية لنقل البيانات</span><span style="font-family:Tahoma; color:#0D0D0D; ">.</span></p>
      <p class="MsoNormal" dir="rtl" style="text-align:right;direction:rtl;"><span style="font-family:Tahoma;  color:#0D0D0D; ">&nbsp;</span></p>
      <p class="MsoNormal" align="right" dir="rtl" style="direction:rtl"><span style="font-family:Tahoma; color:#0D0D0D; ">بالإشارة إلى الشكوى المقدمة من قبل  سيادتكم</span> <span style="font-family:Tahoma;  color:#0D0D0D; "> </span><span style="font-family:Tahoma;  color:#0D0D0D; ">والمتعلقة  بتليفون رقم</span> <span style="font-family:Tahoma; color:#0D0D0D; "> '.$phoneNumber.' </span><span style="font-family:Tahoma;  color:#0D0D0D; ">المشترك فى  خدمة الإنترنت على <span class="MsoNormal" style="direction:rtl"></span> </span><span style="font-family:Tahoma; color:#0D0D0D; font-size:5pt">&nbsp;</span>
      <span style="font-family:Tahoma; color:#0D0D0D; ">سنترال<span style="display:none; font-size:0.1pt;"> </span><span dir="LTR" style="font-family:Tahoma; color:#0D0D0D; direction:ltr;">&nbsp;'.$popName.' </span><span style="font-family:Tahoma;  color:#0D0D0D; ">، نود أن نحيطكم علماً باننا حاولنا الإتصال بكم على الأرقام المسجلة لدينا و لم نتمكن من الحصول على رد</span><span style="font-family:Tahoma; color:#0D0D0D; ">.</span>      
      <p class="MsoNormal" align="right" dir="rtl" style="direction:rtl">&nbsp;</p>
      <p class="MsoNormal" align="right" dir="rtl" style="direction:rtl"><span style="font-family:Tahoma; color:#0D0D0D; direction:rtl;">آملين أن نقدم لكم دائماً أعلى مستوى من الخدمة</span><span style="font-family:Tahoma; color:#0D0D0D; ">.</span><span style="font-family:Tahoma;  color:#0D0D0D;"><br/>
        <br/>
      برجاء الإتصال بنا فى حالة وجود أية إستفسارات أخرى</strong></span><span style="font-family:Tahoma; color:#0D0D0D; ">.</span></p>
      <p class="MsoNormal" align="right" dir="rtl" style="direction:rtl"><br/>
      </p>
	     
    </td>
  </tr>
</table>
<p class="MsoNormal" align="right" dir="rtl" style="direction:rtl"><br/>
      </p>
     <br/>

   <table width="900" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td><span class="MsoNormal" style="direction:ltr; text-align:left; font-family:Arial; color:#f20606; font-size:13px; font-weight:bold">Call Us: </span><img src="'.IMGSOURCE.'trans.gif" width="60" height="1" /><span class="MsoNormal" style="direction:ltr; text-align:left; font-family: Tahoma; color:#f20606; font-size:12px; font-weight:bold">:<strong><span dir="rtl">إتصل بنا على</span></strong><span dir="rtl"></span></span><br /></td>
        <td align="center"><span class="MsoNormal" style="text-align:center;direction:ltr; font-family: Arial; color:#f20606; font-size:12px; font-weight:bold"><span class="MsoNormal" style="text-align:center;direction:ltr; font-family: Arial; color:#f20606; font-size:12px; font-weight:bold">FOLLOW US ON</span><img src="'.IMGSOURCE.'trans.gif" width="60" height="1" /><span class="MsoNormal" style="text-align:center;direction:ltr; font-family: Tahoma; color:#f20606; font-size:13px; font-weight:bold">تابعـــونا على</span></span></td>
        <td align="right"><span style="text-align:right; font-family: Tahoma; color:#f20606; font-size:12px; font-weight:bold">For Technical Support, please download:</span><br />
          <span class="MsoNormal" style="text-align:right; font-family: Arial; color:#f20606; font-size:13px; font-weight:bold">:للدعم الفني يرجى <span class="MsoNormal" style="text-align:right; font-family: Arial; color:#f20606; font-size:13px; font-weight:bold">تحميل</span> <img src="'.IMGSOURCE.'trans.gif" width="50" height="1" /></span></td>
      </tr>
      <tr>
        <td height="40" align="left" valign="middle"><img src="'.IMGSOURCE.'trans.gif" width="30" height="1" border="0"/><img src="'.IMGSOURCE.'19777.gif" alt="Call Center number " width="80" height="21" border="0" /></td>
        <td width="230" height="40" align="center" valign="bottom"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="3">
            <tr>
              <td width="23%" align="center" valign="bottom" class="FooterTxt"><a href="http://facebook.com/TEData.Egypt"><img src="'.IMGSOURCE.'Facebook.gif" alt="Facebook" width="34" height="33" border="0" /></a></a></td>
              <td align="center" valign="bottom"  ><img src="'.IMGSOURCE.'Sprtr_img.gif" width="2" height="27" /></td>
              <td width="23%" align="center" valign="bottom" class="FooterTxt"><a href="http://twitter.com/TEDataEgypt"><img src="'.IMGSOURCE.'Twitter.gif" alt="Twitter" width="33" height="33" border="0" /></a></td>
              <td align="center" valign="bottom"><img src="'.IMGSOURCE.'Sprtr_img.gif" width="2" height="27" /></td>
              <td align="right" valign="middle" class="FooterTxt" style="font-family:Arial, Arial, Helvetica, tahoma; color:"#36559c"><a href="http://www.TEData.net"><img src="'.IMGSOURCE.'tedata_logo.gif" alt="TEData Home" width="100" height="24" border="0" /></a></td>
              </tr>
        </table></td>
        <td width="340" height="40" align="right" valign="middle"><a href="http://www.tedata.net/web/eg/ar/default.aspx?sec=49&amp;pr=2"><img src="'.IMGSOURCE.'T_support.gif" alt="Super Support Tool" width="84" height="33" border="0"/><img src="'.IMGSOURCE.'trans.gif" width="50" height="1" border="0"/></a></td>
      </tr>
    </table>
</body>
</html>';
$mail->MsgHTML($body);
$mail->Send();
?>