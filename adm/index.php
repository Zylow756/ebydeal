<?php
include("../config.php");

	if(!isset($_SESSION))
	{
	session_start();
	}$msg=0;

if (isset($_POST["submit"]))
{

	 $st="Select * from admin where uname='".$_POST["uname"]."' and pass='".$_POST["pass"]."'" ;
    $result=mysql_query($st,$con);
	if ($row=mysql_fetch_array($result))
		{
				if (($row["uname"]==$_POST["uname"])&&($row["pass"]==$_POST["pass"]))
				{
					$_SESSION['uname']=$row["uname"]; 
	   				$_SESSION['utyp']=$row["utyp"]; 
				    header("location:home.php");
				  echo "ses=".$_SESSION['uname'];
	
				}
				else
				{	$msg=1; 
					$_SESSION['uname']="";
					$_SESSION['utyp']="";
				}

		}
		else
		{	$msg=1; 
			$_SESSION['uname']="";
			$_SESSION['utyp']="";
		}


}		


?>




<!DOCTYPE html>
<html>

<!-- Mirrored from centaurus.adbee.technology/v5/login.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 06:00:12 GMT -->
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>




<title>ESTORE : Admin panel</title>

 
<script type="text/javascript">
//<![CDATA[
try{if (!window.CloudFlare) {var CloudFlare=[{verbose:0,p:0,byc:0,owlid:"cf",bag2:1,mirage2:0,oracle:0,paths:{cloudflare:"/cdn-cgi/nexp/dok3v=1613a3a185/"},atok:"273626f3322182a87628b03fca774362",petok:"4004b1c8abee9936069c7bf718f9c4372dabeed7-1439358926-1800",betok:"7829b41d6724afbc32e5f9ae274b474af121438e-1439358926-120",zone:"adbee.technology",rocket:"0",apps:{"ga_key":{"ua":"UA-49262924-2","ga_bs":"2"}}}];!function(a,b){a=document.createElement("script"),b=document.getElementsByTagName("script")[0],a.async=!0,a.src="../../ajax.cloudflare.com/cdn-cgi/nexp/dok3v%3de9627cd26a/cloudflare.min.js",b.parentNode.insertBefore(a,b)}()}}catch(e){};
//]]>
</script>
<link rel="stylesheet" type="text/css" href="css/bootstrap/bootstrap.min.css"/>
 
<script src="js/demo-rtl.js"></script>
 
 
<link rel="stylesheet" type="text/css" href="css/libs/font-awesome.css"/>
<link rel="stylesheet" type="text/css" href="css/libs/nanoscroller.css"/>
 
<link rel="stylesheet" type="text/css" href="css/compiled/theme_styles.css"/>
 
 
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600,700,300|Titillium+Web:200,300,400' rel='stylesheet' type='text/css'>
 
<link type="image/x-icon" href="OLD/favicon.png" rel="shortcut icon"/>
<!--[if lt IE 9]>
		<script src="js/html5shiv.js"></script>
		<script src="js/respond.min.js"></script>
	<![endif]-->
<script type="text/javascript">
/* <![CDATA[ */
var _gaq = _gaq || [];
_gaq.push(['_setAccount', 'UA-49262924-2']);
_gaq.push(['_trackPageview']);

(function() {
var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
})();

(function(b){(function(a){"__CF"in b&&"DJS"in b.__CF?b.__CF.DJS.push(a):"addEventListener"in b?b.addEventListener("load",a,!1):b.attachEvent("onload",a)})(function(){"FB"in b&&"Event"in FB&&"subscribe"in FB.Event&&(FB.Event.subscribe("edge.create",function(a){_gaq.push(["_trackSocial","facebook","like",a])}),FB.Event.subscribe("edge.remove",function(a){_gaq.push(["_trackSocial","facebook","unlike",a])}),FB.Event.subscribe("message.send",function(a){_gaq.push(["_trackSocial","facebook","send",a])}));"twttr"in b&&"events"in twttr&&"bind"in twttr.events&&twttr.events.bind("tweet",function(a){if(a){var b;if(a.target&&a.target.nodeName=="IFRAME")a:{if(a=a.target.src){a=a.split("#")[0].match(/[^?=&]+=([^&]*)?/g);b=0;for(var c;c=a[b];++b)if(c.indexOf("url")===0){b=unescape(c.split("=")[1]);break a}}b=void 0}_gaq.push(["_trackSocial","twitter","tweet",b])}})})})(window);
/* ]]> */
</script>
</head>
<body id="login-page">
<div class="container">
<div class="row">
<div class="col-xs-12">
<div id="login-box">
<div id="login-box-holder">
<div class="row">
<div class="col-xs-12">
<header id="login-header">
<div id="login-logo">
<img src="img/logo2015.jpg" alt=""/>Admin Panel
</div>
</header>
<div id="login-box-inner">
<form role="form" action="index.php" method="post" >
<div class="input-group">
<span class="input-group-addon"><i class="fa fa-user"></i></span>
<input class="form-control" type="text" placeholder="User Name" name="uname" >
</div>
<div class="input-group">
<span class="input-group-addon"><i class="fa fa-key"></i></span>
<input type="password" class="form-control" placeholder="Password" name="pass">
</div>

<div class="row">
<div class="col-xs-12">
<input type="submit" class="btn btn-success" value="Login" name="submit" ></div>
</div>

<div class="row">
&nbsp;<?php if ($msg==1) echo "<h3>Invalid User Name or Password </h3>"; ?></div>
</form>
</div>
</div>
</div>
</div>
<div id="login-box-footer">
<div class="row">
<div class="col-xs-12">

</div>
</div>
</div>
</div>
</div>
</div>
</div>

 
<script src="js/demo-skin-changer.js"></script>  
<script src="js/jquery.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/jquery.nanoscroller.min.js"></script>
<script src="js/demo.js"></script>  
 
 
<script src="js/scripts.js"></script>
 
</body>

<!-- Mirrored from centaurus.adbee.technology/v5/login.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 06:00:12 GMT -->
</html>