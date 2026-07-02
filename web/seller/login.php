<?php

include("../../config.php");


?>
<!DOCTYPE html>
<html>
<head>
<title>E-Commerce online Shopping portal by ebydeal.com</title>
<link href="../css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="../js/jquery.min.js"></script>
<!-- Custom Theme files -->
<link href="../css/style.css" rel="stylesheet" type="text/css" media="all" />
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
<link href="../css/megamenu.css" rel="stylesheet" type="text/css" media="all" />
<script type="text/javascript" src="../js/megamenu.js"></script>
<script>$(document).ready(function(){$(".megamenu").megamenu();});</script>
<!-- start slider -->
<script src="../js/responsiveslides.min.js"></script>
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
<link rel="stylesheet" href="../css/flexslider.css" type="text/css" media="screen" />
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
		<script type="text/javascript" src="../js/jquery.flexisel.js"></script>
		
	
		
	 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../ddmenu/ddmenu.css" rel="stylesheet" type="text/css" />
    <script src="../ddmenu/ddmenu.js" type="text/javascript"></script>


</head>
<body>
	<!-- header-section-starts -->
	<div class="header">
			<?php include("../header.php"); ?>

</div>
			<div class="wrap">
		<div >
			<?php include("../ddmenu.php"); ?>
			
		<div class="clearfix"></div>
		</div>
		</div>
	<!-- header-section-ends -->
	<div class="wrap">
			
		<div class="pag-nav">
			<ul class="p-list">
				<li><a href="../index.php">Home</a></li> &nbsp;&nbsp;/&nbsp;
				Seller / <li class="act">&nbsp;account</li>
			</ul>
		</div>

		<!-- start account -->
		<div class="login-page">
			    <div class="dreamcrub">
			   <div class="account_grid">
			   <div class="col-md-6 login-left">
			  	 <h3>NEW SELLER</h3>
				 <p>By creating an account with our store, you will be able to 
					sales your products, manage your account and many more..</p>
				 <a class="acount-btn" href="../register.php">Create an Account</a>
			   </div>
			   <div class="col-md-6 login-right">
			  	<h3>REGISTERED SELLER</h3>
				<p>If you have an account with us, please log in.</p>
				<form>
				  <div>
					<span>Email Address*</span>
					<input type="text"> 
				  </div>
				  <div>
					<span>Password*</span>
					<input type="text"> 
				  </div>
				  <p class="required">* Required Fields</p>
				  <a class="forgot" href="#">Forgot Your Password?</a>
				  <input type="submit" value="Login">
			    </form>
			   </div>	
			   <div class="clearfix"> </div>
			 </div>
		   </div>
</div>
	
	 <div class="footer">
		<?php include ("../footer.php"); ?>

	 </div></div>
</body>
</html>