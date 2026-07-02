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





<title>Order Invoice</title>

 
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
 
 
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600,700,300|Titillium+Web:200,300,400' rel='stylesheet' type='text/css'>

<script>
function printpage()
  {
  window.print()
  }
</script>

</head>
<body>




<?php
 if (isset($_GET["oid"]))
 {
		
		
		$st="Select * from vendor where vid=".$_GET["vid"];
		$result0=mysql_query($st,$con);
		$row0=mysql_fetch_array($result0);
	
	
 		$st="Select * from order1 where oid=".$_GET["oid"];
		$result=mysql_query($st,$con);
		if($row=mysql_fetch_array($result))
		{$msg=1;}
		
	
	//	$row1=mysql_fetch_array($result1);

}

if ($msg==1)
{
		$st="Select sum(tot) from orderdetail  where vid=".$_GET["vid"]." and oid=".$_GET["oid"];
		$result11=mysql_query($st,$con);
		$row11=mysql_fetch_array($result11);
		
		$codamt=0;
		$st="Select sum(tot) from orderdetail  where vid=".$_GET["vid"]." and cd='Yes' and  oid=".$_GET["oid"];
		$result22=mysql_query($st,$con);
		if($row22=mysql_fetch_array($result22))
		{
		 if ($row22[0]>0) $codamt=$row22[0];
		}


?>


<div class="main-box">
<header class="main-box-header clearfix">
<h2 class="pull-left">Buyer & Shipping Address </h2>

</header>
<div class="main-box-body clearfix">
<div id="invoice-companies" class="row">

<div class="col-sm-6 invoice-box">
<div class="invoice-icon hidden-sm">
<i class="fa fa-truck"></i> To
</div>
<div class="invoice-company">
<h4><?php echo $row['cname']; ?></h4>
<p>
<?php echo $row['caddress1']; ?><br/>
<?php echo $row['ccity']; ?>, <?php echo $row['cstate']; ?> &nbsp; <?php echo $row['cpin']; ?><br/>
Contact No.: <?php echo $row['cmobile']; ?> &nbsp; <?php echo $row['cphone']; ?>
</p>
</div>
</div>

<div class="col-sm-6 invoice-box">
<div class="invoice-dates">
<div class="invoice-date clearfix">
<strong>Order No. : </strong>
<span ><?php echo $row['ordno']; ?></span>
</div>
<div class="invoice-date clearfix">
<strong>Order Placed on Date :</strong>
<span > <?php echo $row['odate']; ?></span>
</div>

<div class="invoice-date invoice-due-date clearfix">
<strong>Order Amount :</strong>
<span >&#8377;<?php  echo $row11[0]; ?>/-</span>
</div>

<div class="invoice-date invoice-due-date clearfix">
<strong><font size="5">COD Amount :</font></strong><font size="5">
<span >&#8377;<?php  echo $codamt; ?>/-</span>
</font>
</div>

</div>
</div>
</div>
<div class="table-responsive">

<?php

	$st="Select * from orderdetail where vid=".$_GET["vid"]. " and  oid=".$_GET["oid"];
		$result1=mysql_query($st,$con);
		
		?>
		

<table class="table">
<thead>
<tr>
<th class="text-center"><span>Order No#</span></th>
<th><span>Item Code</span></th>
<th><span>Item Name</span></th>
<th class="text-center"><span>Quantity</span></th>
<th class="text-center"><span>Unit price</span></th>
<th class="text-center"><span>DelivryChrg</span></th>

<th class="text-center"><span>Total</span></th>

<th class="text-center">&nbsp;COD</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$j=0;
while ($row1=mysql_fetch_array($result1))
			{
			?>
<tr>
<td class="text-center">
<?php echo $row1['ordno']."-".$row1['odid']; ?>
</td>
<td>
<?php echo " #0".$row1['pid']; ?></td>
</td>
<td>
<?php echo substr($row1['pname'],0,30) ; ?></td>
<td class="text-center">
<?php echo $row1['qty']; ?>
</td>
<td class="text-center">
Rs.<?php echo $row1['prate']; ?>/-
</td>
<td class="text-center">

Rs.<?php echo $row1['pdel']; ?>/-

</td>

<td class="text-center">
Rs.<?php echo $row1['tot']; ?>/-
</td>

<td class="text-center">
&nbsp;<?php echo $row1['cd']; ?></td>
</tr>


	<?php
	$i=$i+$row1['prate'];
	$j=$j+$row1['pdel'];
	}
	?>



</tbody>
</table>
</div>
<div class="invoice-box-total clearfix">
<div class="row">
<div class="col-sm-9 col-md-10 col-xs-6 text-right invoice-box-total-label">
Subtotal
</div>
<div class="col-sm-3 col-md-2 col-xs-6 text-right invoice-box-total-value">
Rs.<?php echo $i; ?>/-

</div>
</div>
<div class="row">
<div class="col-sm-9 col-md-10 col-xs-6 text-right invoice-box-total-label">
Delivery Charges
</div>
<div class="col-sm-3 col-md-2 col-xs-6 text-right invoice-box-total-value">
Rs.<?php echo $j; ?>/-

</div>
</div>
<div class="row grand-total">
<div class="col-sm-9 col-md-10 col-xs-6 text-right invoice-box-total-label">
Grand total
</div>
<div class="col-sm-3 col-md-2 col-xs-6 text-right invoice-box-total-value">
Rs.<?php echo $i+$j; ?>/-

</div>
</div>

<div class="col-sm-9 col-md-10 col-xs-6">

	<p align="center">Thank you for your business ! <BR></p>
	
	<b>Seller</b><br/>
	<?php echo $row0['vname']; ?><br/>
	<?php echo $row0['vaddress']; ?>, <?php echo $row0['vcity']; ?>, <?php echo $row0['vstate']; ?>
	 <br/>
	Vat No. : <?php echo $row0['vtan']; ?> &nbsp;&nbsp;CST No. : <?php echo $row0['vpan']; ?>
	
	 <br/>
	 <b>Ordered via www.ebydeal.com </b>  
 </div>
 
	 <div class="col-sm-3 col-md-2 col-xs-6 ">
	     <br> <br>
			 <a href="#" class="btn btn-primary pull-right" onclick="printpage()"  >
			<i class="fa fa-pencil fa-lg"></i> Print invoice
			</a>
	 </div>
	 
	 
</div>


</div>
</div>





<div class="main-box">
<div class="main-box-body clearfix">
<div id="invoice-companies" class="row">


<div class="col-sm-6 invoice-box">
<div class="invoice-icon hidden-sm">
<i class="fa fa-home"></i> From
</div>

<div class="invoice-company">
<h4><?php echo $row0['vname']; ?></h4>
<p>
<?php echo $row0['vaddress']; ?>,<br/>
<?php echo $row0['vcity']; ?>, <?php echo $row0['vstate']; ?> <br/>


Vat No. : <?php echo $row0['vtan']; ?>&nbsp;CST No. : <?php echo $row0['vpan']; ?>

</p>
</div>
</div>



<div class="col-sm-6 invoice-box">
<div class="invoice-dates">
<div class="invoice-date clearfix">
<strong>Invoice No. : </strong>
<span > <?php echo $row['ordno']; ?></span>
</div>
<div class="invoice-date clearfix">
<strong>Invoice Date :</strong>
<span > <?php echo $row['odate']; ?></span>
</div>

<div class="invoice-date invoice-due-date clearfix">
<strong>Order Amount :</strong>
<span >&#8377;<?php  echo $row11[0]; ?>/-</span>
</div>

<div class="invoice-date invoice-due-date clearfix">
<strong>COD Amount :</strong>
<span >&#8377;<?php  echo $codamt; ?>/-</span>
</div>


</div>
</div>
</div>
<div class="table-responsive">

<?php

	$st="Select * from orderdetail where vid=".$_GET["vid"]." and oid=".$_GET["oid"];
		$result1=mysql_query($st,$con);
		
		?>
		

<table class="table">
<thead>
<tr>
<th class="text-center"><span>Order No#</span></th>
<th><span>Item Code</span></th>
<th><span>Item Name</span></th>
<th class="text-center"><span>Quantity</span></th>
<th class="text-center"><span>Unit price</span></th>
<th class="text-center"><span>DelivryChrg</span></th>

<th class="text-center"><span>Total</span></th>

<th class="text-center">&nbsp;COD</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$j=0;
while ($row1=mysql_fetch_array($result1))
			{
			?>
<tr>
<td class="text-center">
<?php echo $row1['ordno']."-".$row1['odid']; ?>
</td>
<td>
<?php echo " #0".$row1['pid']; ?></td>
</td>
<td>
<?php echo substr($row1['pname'],0,30); ?></td>
<td class="text-center">
<?php echo $row1['qty']; ?>
</td>
<td class="text-center">
Rs.<?php echo $row1['prate']; ?>/-
</td>
<td class="text-center">

Rs.<?php echo $row1['pdel']; ?>/-

</td>

<td class="text-center">
Rs.<?php echo $row1['tot']; ?>/-
</td>

<td class="text-center">
&nbsp;<?php echo $row1['cd']; ?></td>
</tr>


	<?php
	$i=$i+$row1['prate'];
	$j=$j+$row1['pdel'];
	}
	?>



</tbody>
</table>
</div>
<div class="invoice-box-total clearfix">
<div class="row">
<div class="col-sm-9 col-md-10 col-xs-6 text-right invoice-box-total-label">
Subtotal
</div>
<div class="col-sm-3 col-md-2 col-xs-6 text-right invoice-box-total-value">
Rs.<?php echo $i; ?>/-

</div>
</div>
<div class="row">
<div class="col-sm-9 col-md-10 col-xs-6 text-right invoice-box-total-label">
Delivery Charges
</div>
<div class="col-sm-3 col-md-2 col-xs-6 text-right invoice-box-total-value">
Rs.<?php echo $j; ?>/-

</div>
</div>
<div class="row grand-total">
<div class="col-sm-9 col-md-10 col-xs-6 text-right invoice-box-total-label">
Grand total
</div>
<div class="col-sm-3 col-md-2 col-xs-6 text-right invoice-box-total-value">
Rs.<?php echo $i+$j; ?>/-

</div>


</div>DECLARATION : 

We declare that this invoice shows actual price of the goods decribed inclusive of taxes and that all particulars are true and correct. <BR>


</div>

<div class="clearfix">

</div>
</div>
</div>





<?php
}
?>



</body>

<!-- Mirrored from centaurus.adbee.technology/v5/index.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 05:53:45 GMT -->
</html>