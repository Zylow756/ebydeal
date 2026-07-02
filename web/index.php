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
					visibleItems: 8,
					animationSpeed: 5000,
					autoPlay: true,
					autoPlaySpeed: 10,    		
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
			  //  alert ('hi');
			    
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
		<div class="main-top">
			<div class="col-md-8 banner">
				<!-- start slider -->
				<!----->
				<div class="slider">	  
					  <div class="callbacks_container">
						  <ul class="rslides" id="slider">
						  
					 <?php 
					$i=1;		
					
					
						$st="Select * from homegallery order by sno";
						
						 $result1=mysql_query($st,$con);
							while ($row1=mysql_fetch_array($result1))
								{
								?>

							 <li>
							 <a href="<?php if($row1['wlink']<>"-") echo $row1['wlink']; else echo '#'; ?>" >

								 <img src="<?php echo $path; ?>adm/doc/<?php echo $row1['img']; ?>" alt=""/>
							</a>
								 
							 </li>
							<?php
							$i=$i+1;
							}
						
						
							?>
						  </ul>	      
					  </div>
				</div>
				<!----->
				<!-- end  slider -->
		   </div>
		   <div class="col-md-4 right-grid">
				<div class="right-grid-top">
		<?php		
		
		 $st="Select * from homediscount where id=1";
		$result=mysql_query($st,$con);
		$row0=mysql_fetch_array($result);
		
		?>

					<div class="r-sale text-center">
						<h6><?php  echo $row0['line1']; ?></h6>
						<h2><?php  echo $row0['line2']; ?></h2>
					</div>
					<div class="r-discount">
						<span>upto</span>
						<h2><?php  echo $row0['dis']; ?>%</h2>
						<p>OFF</p>
						<a href="<?php  echo $row0['wlink']; ?>">shop now<i class="go"></i></a>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="right-grid-bottom">
					<div class="right-grid-bottom-left">
					
		<?php		
		
		 $st="Select * from homediscount where id=2";
		$result=mysql_query($st,$con);
		$row0=mysql_fetch_array($result);
		
		$st="Select * from productimg where pid=".$row0['wlink'];
		$result1=mysql_query($st,$con);
		$row1=mysql_fetch_array($result1);
		
		
		?>

						<h3>Deal of the Day</h3>
						<p><?php  echo $row0['line1']; ?></p>
						<h5><?php  echo $row0['line2']; ?></h5>
						<h2>Extra <?php  echo $row0['dis']; ?>% OFF</h2>
						<a href="<?php echo $path; ?>web/single.php?pid=<?php  echo $row0['wlink']; ?>">shop now<i class="go"></i></a>
					</div>
					<div class="right-grid-bottom-right">
					
					<img src="../adm/doc/<?php echo $row1['img']; ?>" alt="" />
						
						
					</div>
					<div class="clearfix"></div>
				</div>
		   </div>
		   <div class="clearfix"></div>
		</div>
		<div class="new-arrivals text-center">
			<div class="col-md-3 new-arrival-head">
				<h3>New Arrivals</h3>
				<a class="btn btn-1 btn-1d" href="#">Shop now</a>
			</div>
			
			<?php
		
			 $st="Select * from category where newex>0 order by newex ";
					 		 $result=mysql_query($st,$con);
					while ($row=mysql_fetch_array($result))
			{
			?>
			
			<div class="col-md-3 product-item"  >
			
			<div style="height:150px;"  >
			
				<a href="products1.php?id=<?php echo $row['cateid']; ?>">
				
				<img src="../adm/doc/<?php echo $row['cateimg']; ?>"  alt=""  /></a>
				
			</div>	
				
				<h3> <?php echo $row['cname']; ?></h3>
				<a href="products1.php?id=<?php echo $row['cateid']; ?>">Shop Now<i class="go"></i></a>
			</div>
			
				<?php
		
				}
			
				?>
			
			
			
			<div class="clearfix"></div>
		</div>
		
		<div class="clients">
		<div class="course_demo1">
		          <ul id="flexiselDemo1">	
		          
		          
			<?php
		
			 $st="select distinct (bname),brimg,bid from brands where brimg<>'-' order by rand() limit 24";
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
    <div class="content">
			    	<div class="content_top">
			    		<div class="heading">
			    		<h3>Feature Products</h3>
			    		</div>
			    		
			    		
			    		
			    		<div class="clearfix"></div>
			    	</div>
			    	
			    	
	      <div class="section group">
	      
	      
	 <?php  
          
	   $st="Select distinct(product.pid) as pid from product,productrate,productimg where product.pid=productrate.pid and product.pid=productimg.pid and pstatus=1 order by RAND() limit 240";
			$result0=mysql_query($st,$con);
			//echo $st;
			while ($row0=mysql_fetch_array($result0))
				{
				
					
					$st="Select * from product,productrate,productimg,catedetail  where  product.pid=productrate.pid and product.pid=productimg.pid and product.catedid=catedetail.catedid and product.pid=". $row0["pid"] ;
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
				
	 
					 <a href="products.php?id=<?php echo $row1['catedid']; ?>"> <h2><?php echo $row1['cdname']; ?> </h2></a>

					 <p class="p2"><?php echo substr($row1['pname'],0,30); ?></p>
					 <p><span class="strike"><?php if(( $row1['vrate']<>$row1['mrp'])&&($row1['mrp']<>0)) {echo "&#x20B9;".$row1['mrp'];} ?></span><span class="price">&#8377; <?php echo $row1['vrate']; ?></span></p>
					  <div class="button"><span><img src="images/cart.jpg" alt="" class="addcart"   />
					  <?php 
					   $t=$row1['vrate']+$row1['vdis'];
						$x= $row1['pid'].",".$row1['vrate'].",".$row1['vdis'].",".$t.",'".$row1['pname']."',".$row1['vid'].",'".$row1['vcod']."'" ;
					?>
					
					  <a class="cart-button" onclick="showhint1(<?php echo $x; ?>)" >Add to Cart</a></span> </div>
				     <div class="button"><span><a href="single.php?pid=<?php echo $row1['pid']; ?>" class="details">Details</a></span></div>
				</div>
				<?php
				}
				
				}
				?>
				
				<div class="clearfix"></div>
			</div>
			
			<div class="page-no" >
			    			<p><ul>
			    			
			    				<li>[ <a href="index.php"> Next>>></a > ]</li>
			    				</ul></p>
			    		</div>
			 <div class="content">
			<div class="content_bottom">
			
			
						<div class="content_top">
			    		<div class="heading">
			    		<h3>Exclusive For You</h3>
			    		</div>
			    		
			    		
			    		
			    		<div class="clearfix"></div>
			    	</div>
			    	
		    	
    
    	
    	
			<div class="section group">
			
			<?php 
			$i=1;		
		
			$st="Select * from productforu,product where product.pid=productforu.pid "  ;
			 $result=mysql_query($st,$con);
			 while($row0=mysql_fetch_array($result))
			
			{
			
				$st="Select * from product,productrate,productimg,catedetail  where  product.pid=productrate.pid and product.pid=productimg.pid and product.catedid=catedetail.catedid and product.pid=". $row0["pid"] ;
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
				
						
						 <?php 
						 if ($row1['mrp']<>0)
						 {
						 ?>
							  <div class="discount">
							 <span class="percentage">
							  <?php 
	
							 	$x=100-round(($row1['vrate']/$row1['mrp'])*100);
								 echo $x."%";
								 ?>
							 </span>
							</div> 
						<?php 
						 }
						 ?>
						
						 <a href="products.php?id=<?php echo $row1['catedid']; ?>"> <h2><?php echo $row1['cdname']; ?> </h2></a>
					 	 <p class="p2"><?php echo substr($row1['pname'],0,30); ?></p>

					 
					 	<p><span class="strike"><?php if (( $row1['vrate']<>$row1['mrp'])&&($row1['mrp']<>0)) {echo "&#x20B9;".$row1['mrp'];} ?></span><span class="price">&#8377; <?php echo $row1['vrate']; ?></span></p>
					 
				   
 						<div class="button"><span><img src="images/cart.jpg" alt="" class="addcart"   />
							  <?php 
							   $t=$row1['vrate']+$row1['vdis'];
								$x= $row1['pid'].",".$row1['vrate'].",".$row1['vdis'].",".$t.",'".$row1['pname']."',".$row1['vid'].",'".$row1['vcod']."'" ;
							?>
							
					 		 <a class="cart-button" onclick="showhint1(<?php echo $x; ?>)" >Add to Cart</a></span> 
					 	 </div>
					  
				     	<div class="button"><span><a href="single.php?pid=<?php echo $row1['pid']; ?>" class="details">Details</a></span></div>
		
				</div>
				
				
				
				
			<?php
			
			}
	
			}
			?>
				
				<div class="clearfix"></div>
				
			</div>
			
			
			
			
			
		</div>
	</div>
		
		
		
	  
		<div class="transport-grid">
			<div class="col-md-4 shipping">
				<h3><i class="shipping-icon"></i>Free Shipping</h3>
				<p>Syphogrants called into the council chamber, and these are changed every day. It is a fundamental rule of their government,</p>
			</div>
			<div class="col-md-4 shipping1">
				<h3><i class="correct-icon"></i>100 % Original</h3>
				<p>Syphogrants called into the council chamber, and these are changed every day. It is a fundamental rule of their government,</p>
			</div>
			<div class="col-md-4 return">
				<h3><i class="return-icon"></i>Free Return</h3>
				<p>Syphogrants called into the council chamber, and these are changed every day. It is a fundamental rule of their government,</p>
			</div>
			<div class="clearfix"></div>
		</div>
	  </div>
	 <div class="footer">
		<?php include ("footer.php"); ?>
	 </div>
	 </div>
</body>
</html>