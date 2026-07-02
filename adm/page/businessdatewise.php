<?php

include("../../config.php");
 
		$msg=0;		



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
 <link rel="stylesheet" href="../css/libs/datepicker.css" type="text/css"/>

<link type="image/x-icon" href="../OLD/favicon.png" rel="shortcut icon"/>
 
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600,700,300|Titillium+Web:200,300,400' rel='stylesheet' type='text/css'>



<script type="text/javascript" src="../scripts/jquery.min.js"></script>
<script type="text/javascript" src="../scripts/jquery.form.js"></script>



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
<h2>Business Date Wise</h2>
</header>
<div class="main-box-body clearfix">
<form role="form" action="businessdatewise.php" method="post">

<div class="form-group col-md-12">
<label for="datepickerDate">From Date</label>
<div class="input-group">
<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
<input style="width:250px" type="text" class="form-control"  value="<?php if (isset($_POST['ddate'])) echo $_POST['ddate']; else echo date('Y-m-d'); ?>"  id="datepickerDate" name="ddate">
</div>
<span class="help-block">format yyyy-mm-dd</span></div>

<div class="form-group col-md-12">
<label for="datepickerDate">To Date</label>
<div class="input-group">
<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
<input style="width:250px" type="text" class="form-control"  value="<?php if (isset($_POST['ddate1'])) echo $_POST['ddate1'];  else echo date('Y-m-d'); ?>"  id="datepickerDate1" name="ddate1">
</div>
<span class="help-block">format yyyy-mm-dd</span></div>
<input type="submit" class="btn btn-success" value="Show Record" name="submit1" >




</form>
</div>
</div>
</div>




<div class="col-lg-12">

<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">&nbsp;Business Records</h2>

</header>
<div class="main-box-body clearfix">



<div class="table-responsive">
<?php
 if (isset($_POST["ddate"]))
 {
		
	
		$st="Select * from order1 where odate1>= '".$_POST["ddate"]."' and odate1<= '".$_POST["ddate1"]."' order by oid  ";
		$result1=mysql_query($st,$con);
	//   $row1=mysql_fetch_array($result1);
	//echo $st;

?>

<br>
<table class="table">
<thead>
<tr>
<th height="40" ><span>SNO</span></th>
<th class="text-Left" height="40">Order No</th>
<th class="text-Left" height="40">Date</th>
<th class="text-left" height="40">Amt</th>
<th class="text-left" height="40">Customer</th>
<th class="text-left" height="40">City</th>
<th class="text-left" height="40">Mobile</th>
<th class="text-left" height="40">Payment</th>

</tr>
</thead>
<tbody>

<?php 
$i=1;	
$t=0;		
		while ($row1=mysql_fetch_array($result1))
			{
			?>


<tr>
<td style="width: 10%;">
<?php echo $i; ?>
</td>
<td style="width: 20%;">
<?php echo $row1['ordno']; ?>
</td>


<td style="width: 20%;">
<?php echo $row1['odate']; ?>
</td>
<td class="text-left" style="width: 15%;">

Rs.<?php echo $row1['oamt']; ?>/-

<?php  $t=$t+$row1['oamt']; ?>
</td>

<td class="text-left" style="width: 25%;">

<?php echo $row1['cname']; ?>

</td>

<td class="text-left" style="width: 20%;">

<?php echo $row1['ccity']; ?>
</td>
<td class="text-left" style="width: 20%;">

<?php echo $row1['cmobile']; ?>

</td>

<td class="text-left" style="width: 20%;">

<?php echo $row1['pay']; ?>

</td>

</tr>

	<?php
	$i=$i+1;
	}
	?>


</tbody>
</table>

<p><b>Total Business : Rs.<?php echo $t;?>/- </b> </p>

<?php
}
?>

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
 
<script src="../js/scripts.js"></script>
<script src="../js/pace.min.js"></script>

<script>
	$(function($) {
		//tooltip init
		$('#exampleTooltip').tooltip();

		//nice select boxes
		$('#sel2').select2();
		
		$('#sel2Multi').select2({
			placeholder: 'Select a Country',
			allowClear: true
		});
	
		//masked inputs
		$("#maskedDate").mask("99/99/9999");
		$("#maskedPhone").mask("(999) 999-9999");
		$("#maskedPhoneExt").mask("(999) 999-9999? x99999");
		$("#maskedTax").mask("99-9999999");
		$("#maskedSsn").mask("999-99-9999");
		
		$("#maskedProductKey").mask("a*-999-a999",{placeholder:" ",completed:function(){alert("You typed the following: "+this.val());}});
		
		$.mask.definitions['~']='[+-]';
		$("#maskedEye").mask("~9.99 ~9.99 999");
	
		//datepicker
		$('#datepickerDate').datepicker({
		  format: 'yyyy-mm-dd'
		  	});
		
		$('#datepickerDate1').datepicker({
		  format: 'yyyy-mm-dd'
		});

		$('#datepickerDateComponent').datepicker();
		
		//daterange picker
		$('#datepickerDateRange').daterangepicker();
		
		//timepicker
		$('#timepicker').timepicker({
			minuteStep: 5,
			showSeconds: true,
			showMeridian: false,
			disableFocus: false,
			showWidget: true
		}).focus(function() {
			$(this).next().trigger('click');
		});
		
		//autocomplete simple
		$('#exampleAutocompleteSimple').typeahead({                              
			prefetch: '/data/countries.json',
			limit: 10
		});
		
		//autocomplete with templating
		$('#exampleAutocomplete').typeahead({                              
			name: 'twitter-oss',                                                        
			prefetch: '/data/repos.json',                                             
			template: [                                                              
				'<p class="repo-language">{{language}}</p>',                              
				'<p class="repo-name">{{name}}</p>',                                      
				'<p class="repo-description">{{description}}</p>'                         
			].join(''),                                                                 
			engine: Hogan                                                               
		});
		
		//password strength meter
		$('#examplePwdMeter').pwstrength({
			label: '.pwdstrength-label'
		});
		
	});
	</script>








</body>

<!-- Mirrored from centaurus.adbee.technology/v5/index.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 05:53:45 GMT -->
</html>