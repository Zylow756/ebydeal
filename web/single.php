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
		<link rel="stylesheet" href="css/etalage.css">
<script src="js/jquery.etalage.min.js"></script>
<script>
			jQuery(document).ready(function($){

				$('#etalage').etalage({
					thumb_image_width: 300,
					thumb_image_height: 400,
					source_image_width: 800,
					source_image_height: 1000,
					show_hint: true,
					click_callback: function(image_anchor, instance_id){
					alert('Callback example:\nYou clicked on an image with the anchor: "'+image_anchor+'"\n(in Etalage instance: "'+instance_id+'")');
					}
				});

			});
		</script>
	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
				<script type="text/javascript">
			$(window).load(function() {
				$("#flexiselDemo").flexisel({
					visibleItems: 4,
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
		 <meta name="viewport" content="width=device-width, initial-scale=1.0">

	<script type="text/javascript" src="js/jquery.flexisel.js"></script>
		<link href="ddmenu/ddmenu.css" rel="stylesheet" type="text/css" />
    <script src="ddmenu/ddmenu.js" type="text/javascript"></script>
    
<script src="../akccart.js"></script>
<script type="text/javascript" src="../adm/js/jquery.min.js"></script>





<script type="text/javascript" >





 $(document).ready(function()
  { 
	
      
     
		 $("#Arat").click('change',function()
		  {
		      alert($(".rat").val());
		      
		 
		/*
		  		 $.post("ajcate.php",
		  			  {
		  		    sid: $("#ecate").val()
		  			  },
		  			  function(data,status){
		  			  // alert("Data: " + data + "\nStatus: " + status);
		  			   $("#cname").html(data);
		
		  			  });
		  			  
		  */					
		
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
		<?php include("ddmenu.php"); ?>

		<!-- start main -->
<div class="main_bg">
	<div class="main">	   		           	         
		<!-- start span1_of_1 -->
		
		

			<div class="left_content">
			
			
			  <?php  
            
            $st="Select * from product,productrate where product.pid=productrate.pid and product.pid=". $_GET["pid"]." order by vrate" ;
			$result1=mysql_query($st,$con);
			//echo $st;
			if($row1=mysql_fetch_array($result1))
			{
				
				
				    $st="Select * from brands where bid=". $row1["brandid"] ;
					$result11=mysql_query($st,$con);
				   
		
		    	
				?>
			<div class="span_1_of_left">
				<div class="grid images_3_of_2">
				
					<ul id="etalage">
					
					  <?php 
					  	$st="Select * from productimg where pid=". $row1["pid"] ;
						$result2=mysql_query($st,$con);
				 		if ($row2=mysql_fetch_array($result2))
						{
						?>
							<li>
								
									<img class="etalage_thumb_image"  src="../adm/doc/<?php echo $row2['img']; ?>" class="img-responsive"  />
									<img class="etalage_source_image" src="../adm/doc/<?php echo $row2['img']; ?>" class="img-responsive" title="" />
								
							</li>
						<?php 
						}
						
		
						while ($row2=mysql_fetch_array($result2))
							{
						?>
	
							<li>
								<img class="etalage_thumb_image" src="../adm/doc/<?php echo $row2['img']; ?>" class="img-responsive" />
								<img class="etalage_source_image" src="../adm/doc/<?php echo $row2['img']; ?>" class="img-responsive" title="" />
							</li>
							
						<?php 
						}
						?>
						
				</ul>
				 <div class="clearfix"></div>		
		  </div>

			<!-- start span1_of_1 -->
			<div class="span1_of_1_des">
				  <div class="desc1">
				  
				 	 <div class="col-sm-9">
							<h3><?php echo $row1['pname']; ?> </h3>
							<?php //echo $row1['ptitle']; ?>
					 </div>
					
					<div class="col-sm-3 align_right" >
					 	<?php
					 	
					 	if($row11=mysql_fetch_array($result11))
					 	{
					 	if ($row11['brimg']<>"-")
					 	{
					 	?>
					 	<a href="productsbrands.php?id=<?php echo $row11['bid']; ?>">
							<b><?php // echo $row11['bname']; ?></b>
					 		
							<img src="../adm/doc/<?php echo $row11['brimg']; ?>" class="brand_img"  >
						</a>
						<?php
						}
						}
						?>
						
							
						
					 </div>
					
					<div class="col-sm-6">
					
					
						
					 	<p><font size="4">MRP : &#8377;<?php echo $row1['mrp']; ?>/-</font></p>
					 </div>
					 
					 	
					 
					 <div class="clearfix"></div>
					 
					<?php 
					$i=1;
					$coda="No";
					$refnda="No";
					$freea="No";
					
					  $st="Select * from product,productrate,vendor where product.pid=productrate.pid and vendor.vid=productrate.vid and  product.pid=". $_GET["pid"]." order by vrate" ;
					$result3=mysql_query($st,$con);
		
					while ($row3=mysql_fetch_array($result3))
						{
							$a=$row3['vid'].",".$row3['vrate'].",".$row3['vdis'].",'".$row3['vcod']."'" ;
						?>
						
					<div class="col-sm-12 bbot"></div>	
                   	<div class="col-sm-6">
					<h5><input type="radio" name="rat" class="rat"  onclick="hint(<?php echo $a ; ?>)"  id="rat<?php echo $i; ?>" value="<?php echo $i; ?>" <?php if ($i==1) echo 'checked'; ?>  > &#8377; <?php echo $row3['vrate']; ?><a><strike><?php //echo $row1['mrp']; ?></strike></a><a><?php $discount=0; if ($row1['mrp']<>0) { $discount= round( (($row1['mrp']- $row3['vrate'])/$row1['mrp'])*100) ; } if ($discount<>0)  echo "Save ".$discount."%" ;  ?></a> </h5><a href="productsvendor.php?id=<?php echo $row3['vid']; ?>">[by <?php echo $row3['vname']; ?>  ] </a>
					<br>
					<?php if ($row3['vdis']>0) { ?>

					Delivery charge : &#8377; <?php echo $row3['vdis']; ?>
					 <?php } ?>
					</div>

					

					<div class="col-sm-6"> <br>
						 
						<?php if ($row3['vcod']=="Yes")
						 {$coda="Yes" ;
						 ?>
						 <img src="img/cod1.jpeg" class="brand_img"  >
						 <?php } ?>
						&nbsp;
						<?php if ($row3['vdis']==0) 
						{ $freea="Yes" ;    ?>
						 <img src="img/codfree.jpg" class="brand_img"  >
						 <?php } ?>
						 
						 
						 <?php if ($row3['vrefnd']=="Yes")  {$refnda="Yes" ;  }	 ?>
						 
					</div>
					
					
					
					 <div class="clearfix"></div>
					
					<?php
					$i=$i+1;
					}
					?>
					 <div class="clearfix"></div>
					<div class="available">
						<h4>Product detail :</h4>
						<?php echo $row1['pdetail']; ?>
						<br><br>
						<div class="btn_form">
							<form>
			 <?php
			 
			 $t=$row1['vrate']+$row1['vdis'];
			 
				$x= $row1['pid'].",'".$row1['pname']."'";
			
	 ?>
								 <input type="hidden" name="avid" id="avid"  value="<?php echo $row1['vid'] ; ?>"  >
								<input type="hidden" name="arate" id="arate"  value="<?php echo $row1['vrate'] ; ?>"  >
								<input type="hidden" name="adisp" id="adisp"  value="<?php echo $row1['vdis'] ; ?>"  >
								<input type="hidden" name="acod" id="acod"  value="<?php echo $row1['vcod'] ; ?>"  >
								<input type="hidden" name="atot" id="atot"  value="<?php echo $t ; ?>"  >
								
								Your requirement <input type="text" name="premark" id="premark"  value=""  > Size etc.. <br> <br>	
								
								<input id="buy"  onclick="showhint(<?php echo $x; ?>)" type="button" value="Add to Cart" title="" />
								
								<a href="checkout.php">
								
								<input id="chk"   type="button" value="Checkout >>" title="" /></a>
								
							</form>
						</div>
						<span class="span_right"></span>
						<div class="clearfix"></div>
					</div>
					<div class="filter-by-color">
				
<?php 
 if ($row1['pchart']<>"-")
{
?>
<b>Product chart :</b> 

<a href="../adm/doc/<?php echo $row1['pchart']; ?>" target="_blank">click for enlarge <br><br>
<img src="../adm/doc/<?php echo $row1['pchart']; ?>"  class="chart_img"  >
</a>
<?php
}
?>

			</div>
			
			   	 </div>
			   	</div>
					<div class="clearfix"></div>
				</div>
				
				
				
	<div class="tab-head">
			 <nav class="nav-sidebar">
		<ul class="nav tabs">
		 <li class="active"><a href="#tab2" data-toggle="tab">Specifications</a></li> 
          <li class=""><a href="#tab1" data-toggle="tab">Payment Option</a></li>
         
          <li class=""><a href="#tab3" data-toggle="tab">Refund Policy </a></li>  
		</ul>
	</nav>
	<div class="tab-content one">
	
			<div class="tab-pane active text-style" id="tab2">
			
											<div class="facts">									
												<h4 >Specification </h4>
												
												<br>
										<table width="100%" >
											
		<?php
		
		$i=1;
		 $st="Select * from productdetail,feature where feature.fid=productdetail.fid and pdata<>'-' and  pid=".$row1["pid"]." order by findex,pindex";
								 $result3=mysql_query($st,$con);
								 while ($row3=mysql_fetch_array($result3))
								 {
								 ?>


				<tr> 
					<td width="22%" <?php if($i%2==1) echo 'bgcolor=#DFDFDF'; ?> style="border-left-width: 1px; border-right-width: 1px; border-top-width: 1px; border-bottom-style: dotted; border-bottom-width: 1px" height="28" bordercolor="#EBEBEB">&nbsp;
					<?php
					 echo $row3['fname']; 
					 
					 if ( $row3['fimg']<>"-")
					 {
					 ?>
						&nbsp;<a href="../adm/doc/<?php echo  $row3['fimg']; ?>" target="_blank"><img src="../adm/doc/<?php echo  $row3['fimg']; ?>"  class="chart_img1"  >
						</a>
					<?php
					 }
					 ?>  
					 
					
					</td>
					<td <?php if($i%2==1) echo 'bgcolor=#DFDFDF'; ?> style="border-left-width: 1px; border-right-width: 1px; border-top-width: 1px; border-bottom-style: dotted; border-bottom-width: 1px" height="28" bordercolor="#EBEBEB">:&nbsp; <?php echo $row3['pdata']; ?>  <?php echo $row3['funit']; ?></td> </tr>
				
				<?php
				$i=$i+1;
				}
				?>
				
											
				
											</table>
									        </div>	
		
		</div>


<div class="tab-pane text-style" id="tab1">
 <div class="facts">
 <h4 >Payment Option</h4>
 <br>
  <p class="p3"  align="justify" >
							  
						
							  
<a class="a1" href="#"  >COD Available : <?php echo $coda; ?></a>
| &nbsp;&nbsp;&nbsp;&nbsp;
<a class="a1" href="#"  >Net Banking</a>

|
<a class="a1" href="#"  >Debit/Credit Card	</a>

 <?php //echo $row1['pdiscr']; ?> 
 <br>
 
 <a class="a1" href="#"  >Free Delivery Available : <?php echo $freea; ?></a>

  
 </p>
 
 
 
							        </div>

</div>

<div class="tab-pane text-style" id="tab3">

									 <div class="facts">
									 
									 <h4 >Refund Policy </h4>
									 <br>

									<p class="p3"  align="justify" >
							  

Refund Available : 	
 <?php echo $refnda; ?>

 <?php if ($refnda=="Yes") { ?>[ <a class="a1"  href="refund.php">click here for detail</a> ]<?php } ?>
 

 </p>


							     </div>	

 </div>
  
  </div>
  <div class="clearfix"></div>
  </div>	




<?php
				}
				?>
		
			   	</div>
			   	
			   	

	<div class="sub-cate single-subcate">
				<div class="top-nav rsidebar span_1_of_left">
					<h3 class="cate">CATEGORIES</h3>
		 <ul class="menu">
		 
		    <?php  
                    $st="Select * from category where ecate=".$row1['ecate']." and cstatus='Enable' order by cateid";
					$result3=mysql_query($st,$con);
					
					while ($row3=mysql_fetch_array($result3))
						{
						?>
		<li class="item1"><a href="#"><?php echo $row3['cname']; ?><img class="arrow-img" src="images/arrow1.png" alt=""/> </a>
			<ul class="cute">
			
					<?php 
						$st="Select * from catedetail where cateid=".$row3['cateid']." order by cdname";
						$result4=mysql_query($st,$con);
						while ($row4=mysql_fetch_array($result4))
					{
					?>	
			
				<li class="subitem1"><a href="products.php?id=<?php echo $row4['catedid']; ?>"><?php echo $row4['cdname']; ?></a></li>
				
				<?php
			}
			?>	
			
			</ul>
		</li>
		
			<?php
			}
			?>	
				
				
				
		
	</ul>
					</div>
				<!--initiate accordion-->
		<script type="text/javascript">
			$(function() {
			    var menu_ul = $('.menu > li > ul'),
			           menu_a  = $('.menu > li > a');
			    menu_ul.hide();
			    menu_a.click(function(e) {
			        e.preventDefault();
			        if(!$(this).hasClass('active')) {
			            menu_a.removeClass('active');
			            menu_ul.filter(':visible').slideUp('normal');
			            $(this).addClass('active').next().stop(true,true).slideDown('normal');
			        } else {
			            $(this).removeClass('active');
			            $(this).next().stop(true,true).slideUp('normal');
			        }
			    });
			
			});
		</script>
					<div class="chain-grid menu-chain text-center">
			<br>
	<?php
		
			$st="Select * from product,productrate where product.pid=productrate.pid and catedid=". $row1['catedid']." and product.pid<> ".$row1['pid']."  order by rand(),vrate" ;
			$result11=mysql_query($st,$con);
			//echo $st;
			if($row11=mysql_fetch_array($result11))
			{
				
				  	$st="Select * from productimg where pid=". $row11["pid"] ;
					$result21=mysql_query($st,$con);
			 		if ($row21=mysql_fetch_array($result21))
					{
					?>
					
					
					<div align="center">
					
	   		     		<a href="single.php?pid=<?php echo $row11['pid']; ?>">
	   		     		<img class="img-responsive chart_img" src="../adm/doc/<?php echo $row21['img']; ?>" alt=" " />
	   		     		</a>	   		     		
	   		     	</div>
	   		     		
	   		     		<div class="grid-chain-bottom chain-watch">
		   		     		<span class="actual dolor-left-grid">&#8377;<?php echo $row11['vrate']; ?>/-</span>
		   		     		<span class="reducedfrom">&#8377;<?php echo $row11['mrp']; ?>/-</span>  
		   		     		<h6><?php echo $row11['pname']; ?></h6>  		     			   		     										
	   		     		</div>
	   		     		
	   		     		
	   	<?php
			}
		}
		?>		     		
	   		     		
	   		     	</div>
	   		     	  	
					  <div class="clearfix"> </div>
			</div>
	 <div class="clearfix"> </div>
</div>
</div>
	 <script src="js/bootstrap.min.js"></script>
	 <div class="footer">
		<?php include ("footer.php"); ?>

	 </div>
	 
</div>	

</body>
</html>