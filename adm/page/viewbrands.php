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
 <link rel="stylesheet" href="../css/libs/select2.css" type="text/css"/>
 
 <link rel="stylesheet" type="text/css" href="../css/libs/dataTables.fixedHeader.css">
<link rel="stylesheet" type="text/css" href="../css/libs/dataTables.tableTools.css">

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
<h2>View all Category</h2>
</header>
<div class="main-box-body clearfix">

<form role="form" action="viewbrands.php" method="post">

<div class="form-group form-group-select2">
<label>Select Group Category </label>&nbsp;
<select style="width:300px" id="sel2"  name="ecate" >
<?php
 $st="Select * from ecate order by catename";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['ecateid']; ?>"  <?php if(isset($_POST["ecate"]))   if ($_POST["ecate"]==$row["ecateid"]) echo "selected";  ?>  > <?php echo $row['catename']; ?></option>
												
	<?php

	}
	?>
	
	
</select>

</div>



<button type="submit" class="btn btn-success">Show</button>





</form>
</div>
</div>
</div>




<div class="col-lg-12">

<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">Created Brands</h2>

</header>
<div class="main-box-body clearfix">

<div class="table-responsive"> 
<table id="table-example-fixed" class="table table-hover">

<thead>
<tr>
<th height="20"><a href="#"><span>Sno</span></a></th>
<th height="20"><a href="#" class="asc"><span>Brand Name</span></a></th>
<th class="text-center" height="20"><span>Status</span></th>
<th class="text-left" height="20"><span>Group Category</span></th>
<th height="20">&nbsp;Edit/Delete</th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		

if (isset($_POST["ecate"]))
 $st="Select * from brands,ecate where brands.ecate=ecate.ecateid  and ecate=" . $_POST["ecate"] . " order by bname";
else
 $st="Select * from brands,ecate where brands.ecate=ecate.ecateid order by bname";
		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<tr>
<td>
<a href="#"><?php echo $i; ?></a>
</td>
<td>
<a href="#"><?php echo $row['bname']; ?></a>
</td>
<td class="text-center">
		<?php 
		if ($row['bstatus']=="Enable") 
		{
		?>
			<span class="label label-success"><?php echo $row['bstatus']; ?></span>
		<?php 
		}
		else
		{
		?>
			<span class="label label-danger"><?php echo $row['bstatus']; ?></span>
		<?php
		}
		?>
</td>
<td class="text-left">
<?php echo $row['catename']; ?>
</td>
<td class="text-center" style="width: 15%;">
<a href="editbrand.php?id=<?php echo $row['bid']; ?>" class="table-link">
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
	$(function($) {
		//tooltip init
		
		//nice select boxes
		
		$('#sel2').select2();
		
		
	});
	
	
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