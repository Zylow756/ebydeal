<?php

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
			<div class="order text-center">
			
			
			<form action="trackorder.php" method="post"> 
			 <div class="register-top-grid">
				<h3>ENTER INFORMATION</h3>
				 <div>
					<span>Order Number</span>
					<input type="text" name="oid"   value="<?php if (isset($_POST['oid'])) echo $_POST['oid'] ; ?>" >
					

				</div>
				
				<div>
					<span>Mobile Number</span>
				
					<input type="text" name="mobile"  value="<?php if (isset($_POST['mobile'])) echo  $_POST['mobile'] ; ?>" > 

				</div>
				
				<input type="submit" value="SHOW ORDER" name="submit" >
				
				</div>
				
				</form>	

				<div class="content">
		
		<div class="coats">
		
			
			
	<?php 		
	$msg=0;
	
	if (isset($_POST["oid"]))
	{
 		$st="Select * from order1 where ordno='".$_POST["oid"]."' and cmobile='".$_POST["mobile"]."'";
		$result=mysql_query($st,$con);
		if($row=mysql_fetch_array($result))
		{$msg=1;}
		
		$st="Select * from orderdetail where ordno='".$_POST["oid"]."'";
		$result1=mysql_query($st,$con);
	//	$row1=mysql_fetch_array($result1);
	
	
	 if ($msg==1)
	 {
	

?>

	<h3 class="c-head">Order detail</h3>
			<p>&nbsp;</p>
  <div class="col-md-12 text-left">
<div >
<b>Order Date :</b> <?php echo $row['odate']; ?>
<br><b>Order No :</b> <?php echo $row['ordno']; ?>
<br><b>Order Amount :</b> Rs.<?php echo $row['oamt']; ?>/-
<br><b>COD Amount :</b> Rs.<?php echo $row['camt']; ?>/-

<br><b>Customer Name :</b> <?php echo $row['cname']; ?>
<br><b>Mobile No :</b> <?php echo $row['cmobile']; ?>
<br><b>Phone No :</b> <?php echo $row['cphone']; ?>
<br><b>Address :</b> <?php echo $row['caddress1']; ?>
<br><b>City :</b> <?php echo $row['ccity']; ?>
<br><b>State :</b> <?php echo $row['cstate']; ?>
<br><b>Pincode :</b> <?php echo $row['cpin']; ?>
<br><b>Email Id :</b> <?php echo $row['cemail']; ?>

<br>
<br>
</div></div>



		</div>
		<div class="register" align="center">
		<b>Item Detail
		</b>
		<table class="table" style="width: 94%">
<thead>
<tr>
<th ><span>SNO</span></th>
<th class="text-Left">Item Name</th>
<th class="text-left">Rate</th>
<th class="text-left">Delivery Charge</th>
<th class="text-left">Total</th>
<th class="text-left">&nbsp;COD</th>
<th class="text-left">Dispatch</th>
<th class="text-left">DispDate</th>

</tr>
</thead>
<tbody>

<?php 
$i=1;		
		while ($row1=mysql_fetch_array($result1))
			{
			?>


<tr>
<td style="width: 10%;" align="left">
<?php echo $i; ?>
</td>
<td style="width: 20%;" align="left">
<?php echo $row1['pname']; ?>
</td>
<td class="text-left" style="width: 15%;">

Rs.<?php echo $row1['prate']; ?>/-


</td>

<td class="text-left" style="width: 25%;">

<?php echo $row1['pdel']; ?>

</td>

<td class="text-left" style="width: 20%;">

Rs.<?php echo $row1['tot']; ?>/-


</td>

<td class="text-left" style="width: 20%;">

&nbsp;<?php echo $row1['cd']; ?></td>
<td class="text-left" style="width: 20%;">

<?php echo $row1['disp']; ?>

</td>

<td class="text-left" style="width: 20%;">

<?php echo $row1['ddate']; ?>

</td>

</tr>

	<?php
	$i=$i+1;
	}
	?>


</tbody>
</table>
		
			   
			   
			</div>
			
			
			
	<?php
	  }
	  else
		{
		echo "<h3 class='c-head'>Order detail Not Found</h3>";
		}
		
	}
	?>
				  
				  
				 </div>			</div>
		</div>
		<!-- ends order -->
	 <div class="footer">
		<?php include ("footer.php"); ?>

	 </div>
</body>
</html>