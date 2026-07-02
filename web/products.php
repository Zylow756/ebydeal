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
		
		
			<div class="clients">
		<div class="course_demo1">
		          <ul id="flexiselDemo1">	
		          
		          
			<?php
		
			 $st="select distinct (bname),brimg,bid from brands,catedetail where catedetail.ecate=brands.ecate and brimg<>'-' and catedid=".$_GET["id"]." order by rand() limit 10 ";
					  $result=mysql_query($st,$con);
					while ($row=mysql_fetch_array($result))
			{
			?>
			

					<li>
						<div class="client">
							<a href="productsbrands.php?id=<?php echo $row['bid']; ?>" ><img src="../adm/doc/<?php echo $row['brimg']; ?>" alt="" /></a>
						</div>
					</li>
				<?php
		
				}
			
				?>
			
	
				</ul>
			</div>
			<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
				<script type="text/javascript">
			$(window).load(function() {
				$("#flexiselDemo1").flexisel({
					visibleItems: 7,
					animationSpeed: 1000,
					autoPlay: false,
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
		</div>
		
		
		<div class="main">
		
		<?php echo $st;?>
			
    <div class="content">
    	<div class="content_top">
    		<div class="heading">
    			<?php	
    		$st="select * from category,catedetail where category.cateid=catedetail.cateid and catedid=".$_GET["id"];                        
					$result=mysql_query($st,$con);
					//echo $st;
					if ($row=mysql_fetch_array($result))
					{
						 echo "<h3> ".$row['cname']." -> ".$row['cdname']." </h3>";
						 
						
						}
					 ?>
					 
					 
    		</div>
    		
    		
    		
    		<div class="clearfix"></div>
    	</div>
	      
	      
	      <div class="section group">
	      
	      
	            <?php  
                     $st="Select distinct(product.pid) as pid from product,productrate,productimg,catedetail where  product.pid=productrate.pid and product.pid=productimg.pid and product.catedid=catedetail.catedid  and pstatus=1 and  catedetail.catedid=".$_GET["id"]." order by RAND() limit 160";
					$result0=mysql_query($st,$con);
				//	echo $st;
					while ($row0=mysql_fetch_array($result0))
						{
						
						
							$st="Select * from product,productrate,productimg,catedetail where  product.pid=productrate.pid and product.pid=productimg.pid  and product.catedid=catedetail.catedid and product.pid=". $row0["pid"] ;
							$result1=mysql_query($st,$con);
							//echo $st;
						    if ($row1=mysql_fetch_array($result1))
						    {
					
					
				?>
				<div class="grid_1_of_4 images_1_of_4">
				
				<div style="height:150px;"  >
					 <a href="single.php?pid=<?php echo $row1['pid']; ?>">
					 <img src="../adm/doc/<?php echo $row1['img']; ?>" alt="" />
					 </a>
					 
					 </div>
					 
					 <h2><?php echo $row1['cdname']; ?> </h2>
					 <p><?php echo substr($row1['pname'],0,30); ?></p>
					 <p><span class="strike"><?php if ( $row1['vrate']<>$row1['mrp']) {echo "&#x20B9;".$row1['mrp'];} ?></span><span class="price">&#8377; <?php echo $row1['vrate']; ?></span></p>
					  <div class="button"><span><img src="images/cart.jpg" alt="" class="addcart"   />
					
					 <?php 
					   $t=$row1['vrate']+$row1['vdis'];
						$x= $row1['pid'].",".$row1['vrate'].",".$row1['vdis'].",".$t.",'".$row1['pname']."',".$row1['vid'].",'".$row1['vcod']."'" ;
					?>
  
					  <a href="#" class="cart-button" onclick="showhint1(<?php echo $x; ?>)" >Add to Cart</a></span> </div>
				     <div class="button"><span>
						<a href="single.php?pid=<?php echo $row1['pid']; ?>" class="details">Details</a></span></div>
				</div>
				<?php
				}
				
				}
				?>
				
				<div class="clearfix"></div>
			</div>
	      
	      
	      		
			<div class="page-no">
    			<p><ul>
    				
    				<li>[<a href="products.php?id=<?php echo $_GET['id']; ?>"> Next>>></a >]</li>
    				</ul></p>
    		</div>
		</div>
	</div>
		

	 <div class="footer">
			<?php include ("footer.php"); ?>

	 </div>
	 
</div> 
</body>
</html>