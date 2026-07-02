<?php
	if(!isset($_SESSION))
	{
	session_start();
	}
	
	
	if (isset($_SESSION['uemail']))
	 {
	   if(($_SESSION['uemail']=="") or ($_SESSION['uid']==""))
	    {
	      header("location:account.php");
	    }
     }
     else
     	{
	      header("location:account.php");
	    }
	
include("../config.php");
 $msg=0;


	  	$uid=0;		 
		$uid=$_SESSION['uid'];
			
		$vid=0;
		$oamt=0;
		$oid=0;
		$rem ="-";
		
		if(isset($_COOKIE["totsal"])) $oamt=$_COOKIE["totsal"];
		
		if ($oamt>0)
		{	
		
			$ordno=substr(time(),2,10);
	
		//	$st="Select * from user where uemail='".$_SESSION['uemail']."' and uid=".$uid ;
	   	//	$result1=mysql_query($st,$con);
	   	//	$row1=mysql_fetch_array($result1);
			
		
		//	$st="insert into order1 values (NULL ,$ordno, $uid,'".date("d-m-Y")."','".date("Y-m-d")."',$oamt,'".$_SESSION['uname']."','".$row1["umobile"]."','".$row1["uphone"]."','".$row1["uaddress"]."','-','".$row1["ucity"]."','".$row1["ustate"]."','".$row1["upin"]."','".$_SESSION['uemail']. "','-','-','-','COD','Due','-','0','0')";			
		
			$st="insert into order1 values (NULL ,$ordno, $uid,'".date("d-m-Y")."','".date("Y-m-d")."',$oamt,".$_POST["tcod"].",'".$_POST['fname']." ".$_POST['lname']."','".$_POST["mobile"]."','".$_POST["phone"]."','".$_POST["address"]."','-','".$_POST["city"]."','".$_POST["state"]."','".$_POST["pincode"]."','".$_SESSION['uemail']. "','-','-','-','".$_POST["paymod"]."','Due','-','0','0')";			
			mysql_query($st,$con);
			
			
			$st="Select * from order1 where cemail='".$_SESSION['uemail']."' and odate='".date("d-m-Y")."' order by oid desc" ;
	   		$result=mysql_query($st,$con);
	   		//echo $st;
				if ($row=mysql_fetch_array($result))
				{
				$oid=$row["oid"];
				}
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

		$nam = "prodnam".$x ; 
		$cd = "prodcd".$x;
		
				if ($_COOKIE[$id]<>"-1")
				{
				 		$x1=0;  $x2=0;
			 
						if(isset($_COOKIE[$rat])) 	  $x1=$_COOKIE[$rat];
						  
						if(isset($_COOKIE[$dis])) 	  $x2= $_COOKIE[$dis];  
						
						if(isset($_COOKIE[$vi])) 	  $vid= $_COOKIE[$vi];  
						
						if(isset($_COOKIE[$re])) 	  $rem= $_COOKIE[$re]; 
						
						if(isset($_COOKIE[$cd])) 	  $cd= $_COOKIE[$cd]; 


						  
					$st="insert into orderdetail values (NULL ,$oid,$ordno,$vid, $_COOKIE[$id],'".$_COOKIE[$nam]."',$_COOKIE[$rat], $_COOKIE[$dis],1,$x1+$x2 ,'".$rem."','".$cd."','No','-','-','0','-','-','-')";			
					mysql_query($st,$con);
					
					
					//	echo $st;
						$msg=1;
				 
				 
				 }
	 
	 $x=$x+1;
	 }
	 
	 setcookie("totno", "0", time() - 3600);
	 setcookie("totsal", "0", time() - 3600);
	 setcookie("prodno", "0", time() - 3600);



		  	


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
	<!-- header-section-ends -->
	<div class="wrap">
		<div >
			<?php include("ddmenu.php"); ?>
			
		<div class="clearfix"></div>
		</div>
		</div>
		<!-- start order -->
		<div class="wrap">
		
		
			
			<div class="main">
			
    
    	 <div class="col-md-12 text-right">
    	    <a href="home.php">Home</a> ||
    	   <a href="profile.php">Account Information</a> ||

 			<a href="orderhistory.php">Order history</a> ||

    	
    	 <a href="logout.php">Logout</a> 
		</div>	   
		
	   
		<div class="col-md-12">
				<h4>Hi <?php echo  $_SESSION['uname']." (".$_SESSION['uid'].")" ; ?> </h4>
				<p><h3> New Order </h3></p>
				
				
				<div class="clearfix">&nbsp;</div>

					<div class="clearfix">
					
	
		<?php if ($msg==1) 
		{
		echo "<h3>Your order saved. </h3><br>";
		echo "<h3>Your order no is : $ordno </h3><br>";
		}
	 ?>

		
			
			<br>
			

			</div>


			</div>
			
				
			<div class="clearfix"></div>

		
			
				</div>		
		
		<!-- ends order -->
	 <div class="footer">
		<?php include ("footer.php"); ?>

	 </div></div>
</body>
</html>