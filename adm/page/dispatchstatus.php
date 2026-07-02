<?php

include("../../config.php");
 
		$msg=0;		


if (isset($_GET["submit2"]))
	{	
		$st="update orderdetail set docno='".$_GET["docno"]."',dcomp='".$_GET["dcomp"]."',ddate='".$_GET["ddate"]."',disp='".$_GET["disp"]."'  where odid=".$_GET["odetail"];
		mysql_query($st,$con);
		//echo $st;
	$msg=1;	
	}
	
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



<script type="text/javascript" >
 $(document).ready(function()
  { 
	
      
 $("#oid").click('change',function()
  {
     // alert("Dat");
      
   //  $("#preview1").html('<img src="../img/loader.gif" alt="Uploading...."/>');

  		 $.post("ajorder.php",
  			  {
  		    sid: $("#oid").val()
  			  },
  			  function(data,status){
  			  // alert("Data: " + data + "\nStatus: " + status);
  			   $("#odetail").html(data);

  			  });


 });







  }); 
  
</script>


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
<h2>Enter Order Dispatch Status</h2>
</header>
<div class="main-box-body clearfix">
<form role="form" action="dispatchstatus.php" method="get">

<div class="form-group form-group-select2">

Select Order No&nbsp;[ Order Date]

<select style="width:300px" class="form-control"   name="oid" id="oid" >
<?php
 $st="Select * from order1 order by oid desc";
		 		 $result2=mysql_query($st,$con);
		while ($row2=mysql_fetch_array($result2))
			{
			?>

<option value="<?php echo $row2['oid']; ?>"  <?php if(isset($_GET["oid"]))   if ($_GET["oid"]==$row2["oid"]) echo "selected";  ?>  > <?php echo $row2['ordno']; ?> [<?php echo $row2['odate']; ?>] </option>
												
	<?php

	}
	?>
	
	
</select>

</div>



<div class="form-group form-group-select2">
<label>Select Item [Dispatch Status ]</label>
<select style="width:300px" class="form-control" id="odetail" name="odetail">

<?php

if (isset($_GET["oid"]))
	{		
		$st="Select * from orderdetail where oid=".$_GET["oid"];
		  $result3=mysql_query($st,$con);
		while ($row3=mysql_fetch_array($result3))
			{
			?>

<option value="<?php echo $row3['odid']; ?>"   <?php if(isset($_GET["odetail"]))   if ($_GET["odetail"]==$row3["odid"]) echo "selected";  ?>  ><?php echo $row3['pname']; ?>  [ <?php echo $row3['disp']; ?> ]</option>

	<?php
		$i=$i+1;
		}
	}

	?>

</select>
</div>

<input type="submit" class="btn btn-success" value="Show Status" name="submit1" ><br>&nbsp; <br>


<?php

if (isset($_GET["submit1"]))
	{	
$st="Select * from orderdetail where odid=".$_GET["odetail"];
	 
	 $result1=mysql_query($st,$con);
	if ($row1=mysql_fetch_array($result1))
			{
			?>

<div class="form-group">
<label for="exampleInputEmail1">Item Dispatched </label>
&nbsp;<select style="width:300px" class="form-control" id="disp" name="disp">
<option value="Yes"  <?php if ($row1["disp"]=='Yes' ) echo "selected";  ?> >Yes</option>
<option value="No"  <?php if ($row1["disp"]=='No' ) echo "selected";  ?> >No</option>
	
</select>
</div>

<div class="form-group col-md-12">
<label for="datepickerDate">Date</label>
<div class="input-group">
<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
<input style="width:250px" type="text" class="form-control" value="<?php echo $row1['ddate']; ?>" id="datepickerDate" name="ddate">
</div>
<span class="help-block">format dd-mm-yyyy</span>
</div>

<div class="form-group">
<label for="exampleInputEmail1">Docket No</label>
<input type="text" style="width:300px" value="<?php echo $row1['docno']; ?>" class="form-control"   name="docno">
</div>

<div class="form-group">
<label for="exampleInputEmail1">Courier Company</label>


<select style="width:300px" class="form-control"   name="dcomp" id="dcomp" >

<option   > Plz Select </option>


<?php
 $st="Select * from courier order by coname ";
		 		 $result22=mysql_query($st,$con);
		while ($row22=mysql_fetch_array($result22))
			{
			?>

<option   <?php  if ($row1['dcomp']==$row22["coname"]) echo "selected";  ?>  > <?php echo $row22['coname']; ?> </option>
												
	<?php

	}
	?>
	
	
</select>


</div>

<input type="submit" class="btn btn-success" value="Update Status"  name="submit2">

<?php
}

}
?>


</form>
</div>
</div>
</div>




<div class="col-lg-12">

<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">&nbsp;Order Detail</h2>

</header>
<div class="main-box-body clearfix">



<div class="table-responsive">
<?php
 if (isset($_GET["oid"]))
 {
		
 		$st="Select * from order1 where oid=".$_GET["oid"];
		$result=mysql_query($st,$con);
		if($row=mysql_fetch_array($result))
		{$msg=1;}
		
		$st="Select * from orderdetail where oid=".$_GET["oid"];
		$result1=mysql_query($st,$con);
	//	$row1=mysql_fetch_array($result1);

}

if ($msg==1)
{
?>

<b>Order Date :</b> <?php echo $row['odate']; ?>
<br><b>Order No :</b> <?php echo $row['ordno']; ?>
<br><b>Order Amount :</b> Rs.<?php echo $row['oamt']; ?>/-
<br><b>Customer Name :</b> <?php echo $row['cname']; ?>
<br><b>Mobile No :</b> <?php echo $row['cmobile']; ?>
<br><b>Phone No :</b> <?php echo $row['cphone']; ?>
<br><b>Address :</b> <?php echo $row['caddress1']; ?>
<br><b>City :</b> <?php echo $row['ccity']; ?>
<br><b>State :</b> <?php echo $row['cstate']; ?>
<br><b>Pincode :</b> <?php echo $row['cpin']; ?>
<br><b>Email Id :</b> <?php echo $row['cemail']; ?>

<br><font color="#FF0000"><b>Payment :</b> <?php echo $row['pay']; ?>
<br><b>Pay Date :</b> <?php echo $row['pdate']; ?>



<br></font><br><br>
<table class="table">
<thead>
<tr>
<th ><span>SNO</span></th>
<th class="text-Left">Item Name</th>
<th class="text-left">Rate</th>
<th class="text-left">Delivery Charge</th>
<th class="text-left">Total</th>
<th class="text-left">Dispatch</th>
<th class="text-left">DispDate</th>

<th class="text-left">Doc.No</th>
<th class="text-left">Company</th>

</tr>
</thead>
<tbody>

<?php 
$i=1;		
		while ($row1=mysql_fetch_array($result1))
			{
			?>


<tr>
<td style="width: 10%;">
<?php echo $i; ?>
</td>
<td style="width: 20%;">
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

<?php echo $row1['disp']; ?>

</td>

<td class="text-left" style="width: 20%;">

<?php echo $row1['ddate']; ?>

</td>

<td class="text-left" style="width: 20%;">

<?php echo $row1['docno']; ?>
				  

</td>
<td class="text-left" style="width: 20%;">

<?php echo $row1['dcomp']; ?>

</td>

</tr>

	<?php
	$i=$i+1;
	}
	?>


</tbody>
</table>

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
		  format: 'dd-mm-yyyy'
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