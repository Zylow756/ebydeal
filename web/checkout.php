<?php
	if(!isset($_SESSION))
	{
	session_start();
	}
include("../config.php");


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
    
    <script src="../akccart.js"></script>

 
 <script>$(document).ready(function(c) {
					$('.close2').on('click', function(c){
						$('.cart-header1').fadeOut('slow', function(c){
							$('.cart-header1').remove();
						});
						});	  
					});
			   </script>
			   <script>$(document).ready(function(c) {
					$('.close3').on('click', function(c){
						$('.cart-header2').fadeOut('slow', function(c){
							$('.cart-header2').remove();
						});
						});	  
					});
					
					
			   </script>
			   
 
</head>
<body>
	<!-- header-section-starts -->
	<div class="header">
		<?php include("header.php"); ?>

		
	</div>
	<!-- header-section-ends -->
	<div class="wrap">
		<div >
			<?php include("ddmenu.php"); ?>
			
		<div class="clearfix"></div>
		</div>
		</div>
		<!-- start order -->
		
		
	
			   
			   
		<div class="wrap">
		
		<div class="pag-nav">
			<ul class="p-list">
				<li><a href="../index.php">Home</a></li> &nbsp;&nbsp;/&nbsp;
				Checkout 
			</ul>
		</div>
		
			
				<div class="main">
    <div class="content">
   	   <div class="col-md-12">
   	   
   	   
   	
    <div > <?php //echo print_r ($_COOKIE); ?>
    	    <div align="center">
    	    <table width="90%" border="1" bordercolor="#DDDDDD" cellpadding="3" cellspacing="1" >
		  <tr>
			<th bgcolor="#CCCCCC" height="22" width="47%" >&nbsp;Item</th>
					
			<th bgcolor="#CCCCCC" height="22" width="12%">&nbsp;Prices</th>
			<th bgcolor="#CCCCCC" height="22" width="13%" >&nbsp;Delivery chrgs.</th>
			<th bgcolor="#CCCCCC" height="22" width="9%">&nbsp;Subtotal </th>
			<th bgcolor="#CCCCCC" height="22" width="10%">&nbsp;COD</th>
			<th bgcolor="#CCCCCC" height="22" width="7%">&nbsp;</th>
		  </tr>
	
	<?php
		  
			$totno=0;
			if(isset($_COOKIE["totno"])) $totno=$_COOKIE["totno"];

	  $x=1;
	  
	while ($x<=	$totno)
	{
	
			
		$id = "prodid".$x ;
		$rat = "prodrat".$x; 
		$dis = "proddis".$x; 

		$nam = "prodnam".$x ; 
		
		$rem = "prodrem".$x ;
		$cd = "prodcd".$x ;
		
	if ($_COOKIE[$id]<>"-1")
	{

	?>		 
		  <tr  id="tr<?php echo $x ; ?>" >

			<td width="47%"  >&nbsp;
			
				<a class="a2" href="single.php?pid=<?php echo $_COOKIE[$id]; ?>"><?php if(isset($_COOKIE[$nam])) echo $_COOKIE[$nam]; if (($_COOKIE[$rem]<>'-')&&($_COOKIE[$rem]<>'')) echo " [".$_COOKIE[$rem]."]"; ?>	
 			</a>
				
			
			
			</td>

			<td width="12%">&nbsp;Rs.<?php if(isset($_COOKIE[$rat])) echo $_COOKIE[$rat]; ?></td>
			<td width="13%">&nbsp;<?php if(isset($_COOKIE[$dis])) echo "Rs.".$_COOKIE[$dis]; ?></td>
			<td width="9%" >&nbsp;
			
			
			<?php 
			
			 $x1=0;  $x2=0;
			 
			if(isset($_COOKIE[$rat])) 
			  $x1=$_COOKIE[$rat];
			  
			if(isset($_COOKIE[$dis]))
			  $x2= $_COOKIE[$dis];  
			
			echo "Rs.".($x1+$x2)."/-"; ?>
			
			</td>
			
			<td width="10%" >&nbsp;<?php if(isset($_COOKIE[$cd])) echo $_COOKIE[$cd]; ?></td>
			
			<td  align="center" width="7%"><?php if(isset($_COOKIE[$id])) //echo $_COOKIE[$id]; ?>
    	    <div class="close1" onclick="closetr(<?php echo $x ; ?>)" > </div></td>
			
		  </tr>
		 <?php
		 }
		 
		 $x=$x+1;
		 }
		 ?>
		  		 

			</table>
			 <?php

			$tota=0;
			if(isset($_COOKIE["totsal"])) $tota=$_COOKIE["totsal"];


				?>
			<b><font size="3">Total Amount : Rs.<input class="txtread1" type="text" name="tota" id="tota" value="<?php echo $tota; ?>" readonly   >


			
			</font></b>
			
		</div>
	</div>
	</div>
	
	
	<div class="produced">&nbsp;
 <br>
	<a href="index.php" class="hvr-skew-backward">Continuing To Buy</a>
	<a href="home.php" class="hvr-skew-backward">Produced To Checkout</a>

	
   	   
   	   </div>
   	   </div>
   	   </div>
	

		
		
		<!-- ends order -->
	 <div class="footer">
		<?php include ("footer.php"); ?>

	 </div>	</div>
</body>
</html>