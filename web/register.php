<?php

include("../config.php");


$msg=0;

if (isset($_POST["submit"]))
{
	if (($_POST["fname"]<>"")&&($_POST["email"]<>""))
	{
	
		$st="select * from user where uemail='".$_POST["email"]."'";
		$result2=mysql_query($st,$con);
		if ($row2=mysql_fetch_array($result2))
			{
			$msg=2;

			}
		else
		{
			$st="insert into user values (NULL ,'". $_POST["fname"]. "','". $_POST["lname"]. "','". $_POST["mobile"]. "','". $_POST["phone"]. "','". $_POST["email"]. "','".$_POST["pass"] ."','". $_POST["address"]. "','". $_POST["city"]. "','". $_POST["state"]. "','". $_POST["pincode"]. "','-','-','".date("d/M/Y")."')";			
			mysql_query($st,$con);
		//	echo $st;
			$msg=1;
		}	
	
	
	}	
} 	// end of if (submit)

?>




<!DOCTYPE html>
<html>
<head>
<title>E-Commerce online Shopping portal by ebydeal.com</title>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="js/jquery.min.js"></script>
<!-- Custom Theme files -->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<!-- Custom Theme files -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="BOX SHOP Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!--webfont-->
<link href='http://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
<!-- start menu -->
<link href="css/megamenu.css" rel="stylesheet" type="text/css" media="all" />
<script type="text/javascript" src="js/megamenu.js"></script>
<script>$(document).ready(function(){$(".megamenu").megamenu();});</script>
<!-- start slider -->
<script src="js/responsiveslides.min.js"></script>
 <script>
    $(function () {
      $("#slider").responsiveSlides({
      	auto: true,
      	speed: 500,
        namespace: "callbacks",
        pager: true,
      });
    });
  </script>
<!--end slider -->
<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
				<script type="text/javascript">
			$(window).load(function() {
				$("#flexiselDemo").flexisel({
					visibleItems: 5,
					animationSpeed: 1000,
					autoPlay: true,
					autoPlaySpeed: 3000,    		
					pauseOnHover: true,
					enableResponsiveBreakpoints: true,
			    	responsiveBreakpoints: { 
			    		portrait: { 
			    			changePoint:480,
			    			visibleItems: 1
			    		}, 
			    		landscape: { 
			    			changePoint:640,
			    			visibleItems: 2
			    		},
			    		tablet: { 
			    			changePoint:768,
			    			visibleItems: 3
			    		}
			    	}
			    });
			    
			});
		</script>
		<script type="text/javascript" src="js/jquery.flexisel.js"></script>
		
		 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="ddmenu/ddmenu.css" rel="stylesheet" type="text/css" />
    <script src="ddmenu/ddmenu.js" type="text/javascript"></script>


</head>
<body>
	<!-- header-section-starts -->
	<div class="header">
		<?php include("header.php"); ?>

	</div>
	
	<div class="wrap">
		<div >
			<?php include("ddmenu.php"); ?>
			
		<div class="clearfix"></div>
		</div>
		</div>
		
	<!-- header-section-ends -->
	
	<div class="wrap">
	
		<!-- start registration -->
		<section id="main">
	<div class="content">
		<div class="pag-nav">
			<ul class="p-list">
				<li><a href="old/index.html">Home</a></li> &nbsp;&nbsp;/&nbsp;
				<li class="act">&nbsp;Register</li>
			</ul>
		</div>
		<div class="coats">
			<h3 class="c-head">create an account</h3>
			<p>Please fill below information</p>
			
			<?php if ($msg==1) echo "<h3>Your account created successfully, click on LOGIN button.</h3><br>"; ?>
			<?php if ($msg==2) echo "<h3>User/email ID already exist, <a class='forgot' href='#'>Forgot Your Password? click here</a> </h3><br>"; ?>



		</div>
		<div class="register">
	  	  <form action="register.php" method="post"> 
			 <div class="register-top-grid">
				<h3>PERSONAL INFORMATION</h3>
				 <div>
					<span>First Name</span>
					<input type="text" name="fname"  id="fname"> 
				 </div>
				 <div>
					<span>Last Name</span>
					<input type="text" name="lname" id="lname"> 
				 </div>
				 
				  <div>
					<span>Mobile Number</span>
					<input type="text" name="mobile" id="mobile"> 
				 </div>
				 <div>
					<span>Alternate Number</span>
					<input type="text" name="phone" id="phone"> 
				 </div>
				 
				  <div>
					<span>Address</span>
					<input type="text" name="address" id="address"> 
				 </div>
				 <div>
					<span>City</span>
					<input type="text" name="city" id="city"> 
				 </div>
				 
				  <div>
					<span>State</span>
					<input type="text" name="state" id="state"> 
				 </div>
				 <div>
					<span>Pincode</span>
					<input type="text" name="pincode" id="pincode"> 
				 </div>
				 
				 
				 <div>
					 <span>Email Address</span>
					 <input type="text" name="email" id="email"> 
				 </div>
				  <div class="clearfix"></div>
				  </div>
				  
				   <div class="clearfix"></div>
				 
			     <div class="register-bottom-grid">
					    <h3>LOGIN INFORMATION</h3>
						 <div>
							<span>Password</span>
							<input type="password" name="pass" id="pass">
						 </div>
						 <div>
							<span>Confirm Password</span>
							<input type="password" name="pass1" id="pass1">
						 </div>
				 </div>
			
			<div class="clearfix"> </div>
			<div class="register-but">
			  
				   <input type="submit" value="submit" name="submit" >
				   <div class="clearfix"> </div>
			   </form>
			   
			   
			   
			   
			</div>
				  
				  
				 </div>
				 
				 
	   </div>
	</div>
	</div>
	</div>
	 <div class="footer">
			<?php include ("footer.php"); ?>

	 </div>
</body>
</html>