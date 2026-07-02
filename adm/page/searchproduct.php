<?php
include("../../config.php");
?>

<!DOCTYPE html>
<html>

<!-- Mirrored from centaurus.adbee.technology/v5/index.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 05:51:51 GMT -->
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>




<title>ESTORE : Admin panel</title>

 
<script type="text/javascript">
//<![CDATA[
try{if (!window.CloudFlare) {var CloudFlare=[{verbose:0,p:0,byc:0,owlid:"cf",bag2:1,mirage2:0,oracle:0,paths:{cloudflare:"/cdn-cgi/nexp/dok3v=1613a3a185/"},atok:"8e38ef9c140601b7c98caf7fa3cb240f",petok:"833a826f02ff0d16b02755b52d89daa109dd9027-1439358843-1800",betok:"b9faf1fb15dd6b28f991e96e16da98f1a0fbb323-1439358843-120",zone:"adbee.technology",rocket:"0",apps:{"ga_key":{"ua":"UA-49262924-2","ga_bs":"2"}}}];!function(a,b){a=document.createElement("script"),b=document.getElementsByTagName("script")[0],a.async=!0,a.src="../../ajax.cloudflare.com/cdn-cgi/nexp/dok3v%3de9627cd26a/cloudflare.min.js",b.parentNode.insertBefore(a,b)}()}}catch(e){};
//]]>
</script>
<link rel="stylesheet" type="text/css" href="../css/bootstrap/bootstrap.min.css"/>
 
<script src="../js/demo-rtl.js"></script>
 
 
<link rel="stylesheet" type="text/css" href="../css/libs/font-awesome.css"/>
<link rel="stylesheet" type="text/css" href="../css/libs/nanoscroller.css"/>
 
<link rel="stylesheet" type="text/css" href="../css/compiled/theme_styles.css"/>
 
<link rel="stylesheet" href="../css/libs/fullcalendar.css" type="text/css"/>
<link rel="stylesheet" href="../css/libs/fullcalendar.print.css" type="text/css" media="print"/>
<link rel="stylesheet" href="../css/compiled/calendar.css" type="text/css" media="screen"/>
<link rel="stylesheet" href="../css/libs/morris.css" type="text/css"/>
<link rel="stylesheet" href="../css/libs/daterangepicker.css" type="text/css"/>
<link rel="stylesheet" href="../css/libs/jquery-jvectormap-1.2.2.css" type="text/css"/>
 
<link type="image/x-icon" href="../OLD/favicon.png" rel="shortcut icon"/>
 
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600,700,300|Titillium+Web:200,300,400' rel='stylesheet' type='text/css'>




</head>








<body>
<div id="theme-wrapper">



<?php

include("../header.php");

?>


<div id="page-wrapper" class="container">
<div class="row">

<?php
include("../sidemenu.php");
?>


<div id="content-wrapper">
<div class="row">

<div class="col-lg-12">
<div class="main-box">
<header class="main-box-header clearfix">
<h2>Search Products</h2>
</header>
<div class="main-box-body clearfix">
<form role="form" action="searchproduct.php" method="post">

<div class="form-group">
By ID <input type ="radio" name="r1" value="0" checked >    &nbsp;  
By Name <input type ="radio" name="r1" value="1"  <?php if (isset($_POST['r1'])) if($_POST['r1']=='1') echo 'checked';  ?> > 

<input class="text1" type="text" name="pid" id="pid" value="<?php if(isset($_POST['pid'])) echo $_POST['pid'];  ?>" > 

<input type="submit" class="btn btn-success" value="Search Products" name="submit" >

</div>







</form>
</div>
</div>





<div class="col-lg-12">

<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">Products</h2>

</header>
<div class="main-box-body clearfix">
<div class="table-responsive">
<table  id="table-example-fixed" class="table table-hover">
<thead>
<tr>
<th height="20"><a href="#"><span>Sno</span></a></th>
<th height="20"><a href="#" class="asc"><span>Products</span></a></th>
<th height="20"><a href="#" class="asc"><span>Code ID</span></a></th>
<th class="text-left" height="20">Category</th>
<th class="text-center" height="20">Rate</th>
<th class="text-center" height="20">Picture</th>
<th class="text-center" height="20">Speci.</th>
<th class="text-center" height="20"><span>Status</span></th>
<th height="20">&nbsp;Edit/Delete</th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		

	if (isset($_POST["pid"]))
	{
	
	if ( $_POST["r1"]=="1")
	 	$st="Select * from product,catedetail where product.catedid=catedetail.catedid and  (pname like '%" . $_POST["pid"] . "%' or ptitle like '%" . $_POST["pid"] . "%') order by pid desc";
	else
		$st="Select * from product,catedetail where product.catedid=catedetail.catedid and  pid=".$_POST["pid"]."  order by pname";
		
		$result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

			<tr>
			<td>
				<?php echo $i; ?>
			</td>
			
			<td>
					<a href="../../web/single.php?pid=<?php echo $row['pid']; ?>" target="_blank"><?php echo substr($row['pname'],0,30) ?></a>
			</td>
			
			<td>
					<?php echo $row['pcode'] ; ?>
			</td>


		<td class="text-left">
			<?php echo  substr($row['cdname'],0,30); ?>
		</td>
		
			<td class="text-center">&nbsp;
			
		<a href="productrate.php?pid=<?php echo $row['pid'];?>">	
			<?php 
 	$st="Select * from productrate where pid=". $row['pid'] ;
		 $result1=mysql_query($st,$con);
		if ($row1=mysql_fetch_array($result1))
			echo $row1['vrate'];
		else 
		  echo "-";	
			?> 
			</a>
		
							</td>
		
			<td class="text-center">
			
			<a href="addprodcuimage.php?pid=<?php echo $row['pid'];?>">	
		
	<?php 
 	$st="Select * from productimg where pid=". $row['pid'] ;
		 $result1=mysql_query($st,$con);
		if ($row1=mysql_fetch_array($result1))
			echo "Yes";
		else 
		  echo "-";	
			?>
			</a>
			
			</td>
		
			<td class="text-center">
		
		<a href="productfeatures.php?pid=<?php echo $row['pid'];?>">	
							<?php 
 	$st="Select * from productdetail where pid=". $row['pid'] ;
		 $result1=mysql_query($st,$con);
		if ($row1=mysql_fetch_array($result1))
			echo "Yes";
		else 
		  echo "-";	
			?>
			
		</a>	
			</td>
		
			<td class="text-center">
		
							<?php 
							if ($row['pstatus']=="1") 
							{
							?>
								<span class="label label-success">Enable</span>
							<?php 
							}
							else
							{
							?>
								<span class="label label-danger">Disable</span>
							<?php
							}
							?>
		</td>
		
		<td class="text-center" style="width: 15%;">
				<a href="editproduct.php?id=<?php echo $row['pid']; ?>" class="table-link">
				<span class="fa-stack">
				<i class="fa fa-square fa-stack-2x"></i>
				<i class="fa fa-search-plus fa-stack-1x fa-inverse"></i>
				</span>
				</a>
		</td>
		</tr>


	<?php
	$i=$i+1;
	}
	}
	?>
	
</tbody>
</table>
</div>

</div>
</div>


</div>


&nbsp;</div>
<footer id="footer-bar" class="row">
<p id="footer-copyright" class="col-xs-12">
&copy; 2016 &nbsp;&nbsp;&nbsp;&nbsp; Powered by <a href="http://websoftsolutions.org" target="_blank">Websoft Solutions.</a>
</p>
</footer>


</div>
</div>
</div>
</div>

 
 
<script src="../js/demo-skin-changer.js"></script>  
<script src="../js/jquery.js"></script>
<script src="../js/bootstrap.js"></script>
<script src="../js/jquery.nanoscroller.min.js"></script>
<script src="../js/demo.js"></script>  
 
<script src="../js/jquery.maskedinput.min.js"></script>
<script src="../js/bootstrap-datepicker.js"></script>
<script src="../js/moment.min.js"></script>
<script src="../js/daterangepicker.js"></script>
<script src="../js/bootstrap-timepicker.min.js"></script>
<script src="../js/select2.min.js"></script>
<script src="../js/hogan.js"></script>
<script src="../js/typeahead.min.js"></script>
<script src="../js/jquery.pwstrength.js"></script>

<script src="../js/jquery.dataTables.js"></script>
<script src="../js/dataTables.fixedHeader.js"></script>
<script src="../js/dataTables.tableTools.js"></script>
<script src="../js/jquery.dataTables.bootstrap.js"></script>

 
<script src="../js/scripts.js"></script>
<script src="../js/pace.min.js"></script>



 
 <script>

	
	
		$(document).ready(function() {
	
		
	    //var tt = new $.fn.dataTable.TableTools( table );
		//$( tt.fnContainer() ).insertBefore('div.dataTables_wrapper');
		
		var tableFixed = $('#table-example-fixed').dataTable({
			'info': false,
			'pageLength': 10
		});
		
		new $.fn.dataTable.FixedHeader( tableFixed );
	});
	
	
	</script>


</body>

<!-- Mirrored from centaurus.adbee.technology/v5/index.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 05:53:45 GMT -->
</html>