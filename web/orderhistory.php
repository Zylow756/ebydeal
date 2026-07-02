<?php


	if(!isset($_SESSION))
	{
	session_start();
	}
	
	
include("../config.php");


$msg=0;

// end of if (submit)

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
			<h3 class="c-head">Order history</h3>
			<p>&nbsp;</p>
			
			
			


		</div>
		<div class="register">
		
		<table class="table">
<thead>
<tr>
<th ><span>SNO</span></th>
<th class="text-Left"><span>Order Date</span></th>
<th class="text-Left"><span>Order No</span></th>
<th class="text-left"><span>Order Amt.</span></th>
<th class="text-left"><span>Payment</span></th>

<th class="text-center"><span>View</span></th>

</tr>
</thead>
<tbody>

<?php 
$i=1;		
 $st="Select * from order1 where uid=".$_SESSION['uid']." order by oid desc limit 10";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>


<tr>
<td style="width: 10%;">
<?php echo $i; ?>
</td>
<td style="width: 15%;">
<?php echo $row['odate']; ?>
</td>
<td style="width: 15%;">
<?php echo $row['ordno']; ?>
</td>

<td class="text-left" style="width: 15%;">

Rs.<?php echo $row['oamt']; ?>/-


</td>

<td class="text-left" style="width: 15%;">

<?php echo $row['pay']; ?>

</td>

<td class="text-center" style="width: 10%;">
<a href="orderdetail.php?id=<?php echo $row['oid']; ?>" class="a1">
View
</a>
</td>

</tr>

	<?php
	$i=$i+1;
	}
	?>


</tbody>
</table>
		
			   
			   
			</div>
				  
				  
				 </div>
				 
				 


	 <div class="footer">
			<?php include ("footer.php"); ?>

	 </div>	   </div>
</body>
</html>