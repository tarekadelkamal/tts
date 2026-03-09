<?
session_start();
ob_clean();
header('Cache-control: private');
header('Content-type: text/csv');
header('Content-disposition:  attachment; filename="'.$_GET["fileName"].'.csv"');
if(file_exists('ReportsData/'.$_GET["fileName"].'.csv'))
{
 readfile('ReportsData/'.$_GET["fileName"].'.csv');
} 
?>