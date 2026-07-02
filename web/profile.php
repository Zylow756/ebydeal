<?php


	if(!isset($_SESSION))
	{
	session_start();
	}
	
	
include("../config.php");


$msg=0;

if (isset($_POST["submit"]))
{
	if (($_POST["fname"]<>"")&&($_POST["email"]<>""))
	{
	
		
			$st="update user set uname='". $_POST["fname"]. "',lname='". $_POST["lname"]. "',umobile='". $_POST["mobile"]. "',uphone='". $_POST["phone"]. "',uaddress='". $_POST["address"]. "',ucity='". $_POST["city"]. "',ustate='". $_POST["state"]. "',upin='". $_POST["pincode"]. "' where uid=". $_POST["uid"]; 	
			//echo $st;
			mysql_query($st,$con);

			$msg=1;
		
	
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
		
		<div class="col-md-12 text-right">
    	  
    	   <a href="home.php">Home</a> ||
    	   
    	   <a href="profile.php">Account Information</a> ||

 			<a href="orderhistory.php">Order history</a> ||

    	
    	 <a href="logout.php">Logout</a> 
		</div>
		
	<div class="content">
		
		<div class="coats">
			<h3 class="c-head">YOUR account INFORMATION</h3>
			<p>&nbsp;</p>
			
			<?php if ($msg==1) echo "<h3>Information update successfully.</h3><br>"; ?>
			


		</div>
		<div class="register">
		
		
		<?php
		
		if (! isset($_POST["submit"]))
		{
		
		$st="select * from user where uid=".$_SESSION['uid'] ;
		$result2=mysql_query($st,$con);
		if ($row2=mysql_fetch_array($result2))
		{
 		
 		
 		?>
	  	  <form action="profile.php" method="post"> 
			 <div class="register-top-grid">
				<h3>PERSONAL INFORMATION</h3>
				 <div>
					<span>First Name</span>
					<input type="hidden" name="uid"  id="fname" value="<?php echo $row2['uid'] ; ?>" >
					<input type="text" name="fname"  id="fname" value="<?php echo $row2['uname'] ; ?>" > 
				 </div>
				 <div>
					<span>Last Name</span>
					<input type="text" name="lname" id="lname" value="<?php echo $row2['lname'] ; ?>" > 
				 </div>
				 
				  <div>
					<span>Mobile Number</span>
					<input type="text" name="mobile" id="mobile"  value="<?php echo $row2['umobile'] ; ?>" > 
				 </div>
				 <div>
					<span>Alternate Number</span>
					<input type="text" name="phone" id="phone"  value="<?php echo $row2['uphone'] ; ?>" > 
				 </div>
				 
				  <div>
					<span>Address</span>
					<input type="text" name="address" id="address"  value="<?php echo $row2['uaddress'] ; ?>" > 
				 </div>
				 <div>
					<span>City</span>
					<input type="text" name="city" id="city"  value="<?php echo $row2['ucity'] ; ?>" > 
				 </div>
				 
				  <div>
					<span>State</span>
					<input type="text" name="state" id="state"  value="<?php echo $row2['ustate'] ; ?>" > 
				 </div>
				 <div>
					<span>Pincode</span>
					<input type="text" name="pincode" id="pincode"  value="<?php echo $row2['upin'] ; ?>" > 
				 </div>
				 
				 
				 <div>
					 <span>Email Address </span> [Readonly]
					 <input type="text" name="email" id="email"  value="<?php echo $row2['uemail'] ; ?>" readonly  > 
				 </div>
				  <div class="clearfix"></div>
				  </div>
				  
				   <div class="clearfix"></div>
				 
			     
			
			<div class="clearfix"> </div>
			<div class="register-but">
			  
				   <input type="submit" value="UPDATE" name="submit" >
				   <div class="clearfix"> </div>
			   </form>
			   
			  <?php
			  }
			  
			  }
			  ?> 
			   
			   
			</div>
				  
				  
				 </div>
				 
				 
	 
	
	 <div class="footer">
			<?php include ("footer.php"); ?>

	 </div>  </div>
</body>
</html>