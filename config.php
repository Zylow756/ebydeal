<?php

	if(!isset($_SESSION))
	{
	session_start();
	}


$path="http://ebydeal.com/" ;

$con = mysql_connect("localhost","biagklvj_websofts_ebydeal","@Akc12345#") or die ("error Q akc");
mysql_select_db("biagklvj_websofts_ebydeal", $con) or die ("error in select : akc");

	
/*


$path="http://localhost/eLook8us/" ;

$con = mysql_connect("localhost","root","") or die ("error akc");
mysql_select_db("eloo8us", $con) or die ("error in select : akc");

*/

//$con = mysql_connect("localhost","elook8us_user","*Akc12345") or die ("error akc");
//mysql_select_db("elook8us_cart", $con) or die ("error in select : akc");



?>
