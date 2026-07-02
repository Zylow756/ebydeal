<?php

include("../config.php");


$msg=0;

if (isset($_POST["submit"]))
{
	if (($_POST["fname"]<>"")&&($_POST["email"]<>""))
	{
	
							  
						$uid=0;		 
						$vid=0;
						$rem ="-";
						
						$oamt=0;
						if(isset($_COOKIE["totsal"])) $oamt=$_COOKIE["totsal"];
						
						if ($oamt>0)
						{	
						
						$ordno=substr(time(),2,10);
						
							$st="insert into order1 values (NULL ,$ordno, $uid,'".date("d-m-Y")."','".date("Y-m-d")."',$oamt,".$_POST["tcod"].",'".$_POST["fname"]." ".$_POST["lname"]."','".$_POST["mobile"]."','".$_POST["phone"]."','".$_POST["address"]."','-','".$_POST["city"]."','".$_POST["state"]."','".$_POST["pincode"]."','".$_POST["email"]."','-','-','-','".$_POST["paymod"]."','Due','-','0','0')";			
							mysql_query($st,$con);
							
							$st="Select * from order1 where cemail='".$_POST["email"]."' and odate='".date("d-m-Y")."' order by oid desc" ;
					   		$result=mysql_query($st,$con);
					   		//echo $st;
								if ($row=mysql_fetch_array($result))
								{
								$oid=$row["oid"];
								}
							//echo "Order Saved	";
							$msg=1;
						}
							
					$totno=0;
					if(isset($_COOKIE["totno"])) $totno=$_COOKIE["totno"];
				
					  $x=1;
					  
					while ($x<=	$totno)
					{
					
							
						$id = "prodid".$x ;
						$rat = "prodrat".$x; 
						$dis = "proddis".$x; 
						$vi = "prodvid".$x; 

						$re = "prodrem".$x; 
						$cd = "prodcd".$x;
				
						$nam = "prodnam".$x ; 
						
								if ($_COOKIE[$id]<>"-1")
								{
								 	
								 	$x1=0;  $x2=0;
							 
									if(isset($_COOKIE[$rat])) 	  $x1=$_COOKIE[$rat];
										  
									if(isset($_COOKIE[$dis])) 	  $x2= $_COOKIE[$dis];
										  
									if(isset($_COOKIE[$vi])) 	  $vid= $_COOKIE[$vi];  
										
									if(isset($_COOKIE[$re])) 	  $rem= $_COOKIE[$re]; 
									
									if(isset($_COOKIE[$cd])) 	  $cd= $_COOKIE[$cd]; 


										  
									$st="insert into orderdetail values (NULL ,$oid, $ordno, $vid, $_COOKIE[$id],'".$_COOKIE[$nam]."',$_COOKIE[$rat], $_COOKIE[$dis],1,$x1+$x2 ,'".$rem."','".$cd."', 'No','-','-','0','-','-','-')";			
									mysql_query($st,$con);
									
									
									//	echo $st;
										$msg=1;
								 
								 
								 }
					 
					 $x=$x+1;
					 }
					 
					 setcookie("totno", "0", time() - 3600);
					 setcookie("totsal", "0", time() - 3600);
					  setcookie("prodno", "0", time() - 3600);
				
	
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
     <script src="../akccart.js"></script>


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
				<li class="act">&nbsp;Guest Checkout</li>
			</ul>
		</div>
		<div class="coats">
			<h3 class="c-head">Checkout as Guest</h3>
			
			
			<?php 
			if ($msg==1) 
				{
				echo "<h3>Your order saved. </h3><br>";
				echo "<h3>Your order no is : $ordno </h3><br>";
				}
		 		?>


		</div>
		<div class="register">
		
		<?php 
		if ($msg==0) 
		{	
	 	?>
		
		<table width="90%" border="1" bordercolor="#DDDDDD" cellpadding="3" cellspacing="1" >
		  <tr>
			<th bgcolor="#CCCCCC" height="22" width="43%" >&nbsp;Item</th>
					
			<th bgcolor="#CCCCCC" height="22" width="15%">&nbsp;Prices</th>
			<th bgcolor="#CCCCCC" height="22" width="14%" >&nbsp;Delivery chrgs.</th>
			<th bgcolor="#CCCCCC" height="22" width="11%">&nbsp;Subtotal</th>
			<th bgcolor="#CCCCCC" height="22" width="10%">&nbsp;COD</th>
			<th bgcolor="#CCCCCC" height="22" width="15%">&nbsp;</th>
		  </tr>
	
	<?php
		  
			$totno=0;
			if(isset($_COOKIE["totno"])) $totno=$_COOKIE["totno"];

	  $x=1;
	  $tcod=0;
	  
	while ($x<=	$totno)
	{
	
			
		$id = "prodid".$x ;
		$rat = "prodrat".$x; 
		$dis = "proddis".$x; 
		
		$rem = "prodrem".$x ;

		$nam = "prodnam".$x ; 
		$cd = "prodcd".$x ;
		
	if ($_COOKIE[$id]<>"-1")
	{

	?>		 
		  <tr  id="tr<?php echo $x ; ?>" >

			<td width="43%"  >&nbsp;
			
				<a class="a2" href="single.php?pid=<?php echo $_COOKIE[$id]; ?>"><?php if(isset($_COOKIE[$nam])) echo $_COOKIE[$nam]; if (($_COOKIE[$rem]<>'-')&&($_COOKIE[$rem]<>'')) echo " [".$_COOKIE[$rem]."]";  ?>	
 			</a>
				
			
			
			</td>

			<td width="15%">&nbsp;Rs.<?php if(isset($_COOKIE[$rat])) echo $_COOKIE[$rat]; ?></td>
			<td width="14%">&nbsp;<?php if(isset($_COOKIE[$dis])) echo "Rs.".$_COOKIE[$dis]; ?></td>
			<td width="11%" >&nbsp;
			
			
			<?php 
			
			 $x1=0;  $x2=0;
			 
			if(isset($_COOKIE[$rat])) 
			  $x1=$_COOKIE[$rat];
			  
			if(isset($_COOKIE[$dis]))
			  $x2= $_COOKIE[$dis];  
			
			echo "Rs.".($x1+$x2)."/-"; ?>
			
			</td>
			
			<td width="10%" >&nbsp;
			<?php
			 if(isset($_COOKIE[$cd]))
			 { 
			 echo $_COOKIE[$cd];
			 if ($_COOKIE[$cd]=="Yes"){$tcod=$tcod+$x1+$x2;}
			 
			}		 ?></td>
			
			<td  align="center" width="15%"><?php if(isset($_COOKIE[$id])) //echo $_COOKIE[$id]; ?>
    	    <div class="close1" onclick="closetr(<?php echo $x ; ?>)" > </div></td>
			
		  </tr>
		 <?php
		 }
		 
		 $x=$x+1;
		 }
		 
		

		 ?>
		  		 

			</table>
			<p>
			<br></p>
	  	  <form action="guestcheckout.php" method="post"> 
			 <div class="register-top-grid">
			 <p>Please fill below information</p>
				<h3>CONTACT INFORMATION</h3>
				
				<div>
					<?php
					 
					 $tota=0;
					if(isset($_COOKIE["totsal"])) $tota=$_COOKIE["totsal"];

					?>
					<span>Order Amount (Rs.)</span>
					<input type="text" readonly  name="tota"  id="tota" value="<?php echo $tota; ?>" >
				
				 </div>
				
				<div>
				
					<span>COD Amount (Rs.)</span>
					<input type="text" readonly  name="tcod"  id="tcod" value="<?php echo $tcod; ?>" >
					
					<?php 
					if ($tcod==0) $paymod="NET";
					else if ($tota==$tcod) $paymod="COD";
					else if ($tota > $tcod) $paymod="COD+NET";

					
					 ?>
					<input type="hidden" name="paymod" value="<?php echo $paymod; ?>" >
				
				 </div>
				 
				 
			
				 
					
					
				
				  
				  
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
				 
			     
			
			<div class="clearfix"> </div>
			<div class="register-but">
			  
				   <input type="submit" value="Pay>>" name="submit" class="hvr-skew-backward">
				   <div class="clearfix"> </div>
			   </form>
			   
			   
		 <?php 
		
		}	
	 	?>
		  
			   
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