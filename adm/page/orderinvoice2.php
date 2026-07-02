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
<div id="theme-wrapper">






<div id="page-wrapper" class="container">

<div class="row">

<div class="col-lg-12">

</div>


<?php
 if (isset($_GET["oid"]))
 {
		
		
		$st="Select * from vendor where master=0";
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
?>

<div class="col-lg-12">
<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">Seller <br>Invoice No. <?php echo $row['ordno']; ?></h2>

</header>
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
<?php echo $row0['vphone']; ?>, <?php echo $row0['vmobile']; ?>
 <br/>

Vat No. : <?php echo $row0['vtan']; ?> &nbsp;&nbsp;
 <br/>
 CST No. : <?php echo $row0['vpan']; ?>
</p>
</div>
</div>



<div class="col-sm-6 invoice-box invoice-box-dates">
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
<strong>Payment Method :</strong>
<span > <?php // echo $row['paymode']; ?></span>
</div>
</div>
</div>
</div>
<div class="table-responsive">

<?php

	$st="Select * from orderdetail where oid=".$_GET["oid"];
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


</div>DECLARATION <BR>

We declare that this invoice shows actual price of the goods decribed inclusive of taxes and that all particulars are true and correct. <BR>


</div>

<div class="clearfix">

</div>
</div>
</div>
</div>

==================================================================================================================

<div class="col-lg-12">
<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">Buyer & Shipping Address <br>Invoice No. <?php echo $row['ordno']; ?></h2>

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
<?php echo $row['ccity']; ?>, <?php echo $row['cstate']; ?><br/>
<?php echo $row['cpin']; ?><br/>
Mobile No.: <?php echo $row['cmobile']; ?> <br/>
Phone No.: <?php echo $row['cphone']; ?>
</p>
</div>
</div>
<div class="col-sm-6 invoice-box invoice-box-dates">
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
<span >&#8377;<?php echo $row['oamt']; ?>/-</span>
</div>
</div>
</div>
</div>
<div class="table-responsive">

<?php

	$st="Select * from orderdetail where oid=".$_GET["oid"];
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
<p align="center">Thank you for your business ! <BR></p>

<b>Seller</b><br/>
<?php echo $row0['vname']; ?><br/>
<?php echo $row0['vaddress']; ?>,<br/>
<?php echo $row0['vcity']; ?>, <?php echo $row0['vstate']; ?> <br/>
<?php echo $row0['vphone']; ?>, <?php echo $row0['vmobile']; ?>
 <br/>

Vat No. : <?php echo $row0['vtan']; ?> &nbsp;&nbsp;
 <br/>
 CST No. : <?php echo $row0['vpan']; ?>

 <br/><br/>
 Ordered via www.ebydeal.com
</div>

<div class="clearfix">
<div class="filter-block pull-right">


<a href="#" class="btn btn-primary pull-right" onclick="printpage()"  >
<i class="fa fa-pencil fa-lg"></i> Print invoice
</a>


</div>
</div>
</div>
</div>
</div>

<?php
}
?>

&nbsp;</div>

</div>
</div>

 
<script src="../js/demo-skin-changer.js"></script>  
<script src="../js/jquery.js"></script>
<script src="../js/bootstrap.js"></script>
<script src="../js/jquery.nanoscroller.min.js"></script>
<script src="../js/demo.js"></script>  
 
<script src="../js/jquery-ui.custom.min.js"></script>
<script src="../js/fullcalendar.min.js"></script>
<script src="../js/jquery.slimscroll.min.js"></script>
<script src="../js/raphael-min.js"></script>
<script src="../js/morris.min.js"></script>
<script src="../js/moment.min.js"></script>
<script src="../js/daterangepicker.js"></script>
<script src="../js/jquery-jvectormap-1.2.2.min.js"></script>
<script src="../js/jquery-jvectormap-world-merc-en.js"></script>
<script src="../js/gdp-data.js"></script>
<script src="../js/flot/jquery.flot.js"></script>
<script src="../js/flot/jquery.flot.min.js"></script>
<script src="../js/flot/jquery.flot.pie.min.js"></script>
<script src="../js/flot/jquery.flot.stack.min.js"></script>
<script src="../js/flot/jquery.flot.resize.min.js"></script>
<script src="../js/flot/jquery.flot.time.min.js"></script>
<script src="../js/flot/jquery.flot.threshold.js"></script>
<script src="../js/jquery.countTo.js"></script>
 
<script src="../js/scripts.js"></script>
<script src="../js/pace.min.js"></script>
 
<script>
	$(document).ready(function() {
		
		/* initialize the external events
		-----------------------------------------------------------------*/
	
		$('#external-events div.external-event').each(function() {
		
			// create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
			// it doesn't need to have a start or end
			var eventObject = {
				title: $.trim($(this).text()) // use the element's text as the event title
			};
			
			// store the Event Object in the DOM element so we can get to it later
			$(this).data('eventObject', eventObject);
			
			// make the event draggable using jQuery UI
			$(this).draggable({
				zIndex: 999,
				revert: true,      // will cause the event to go back to its
				revertDuration: 0  //  original position after the drag
			});
			
		});
	
	
		/* initialize the calendar
		-----------------------------------------------------------------*/
		
		var date = new Date();
		var d = date.getDate();
		var m = date.getMonth();
		var y = date.getFullYear();

		var calendar = $('#calendar').fullCalendar({
			header: {
				left: '',
				center: 'title',
				right: 'prev,next'
			},
			isRTL: $('body').hasClass('rtl'), //rtl support for calendar
			selectable: true,
			selectHelper: true,
			select: function(start, end, allDay) {
				var title = prompt('Event Title:');
				if (title) {
					calendar.fullCalendar('renderEvent',
						{
							title: title,
							start: start,
							end: end,
							allDay: allDay
						},
						true // make the event "stick"
					);
				}
				calendar.fullCalendar('unselect');
			},
			editable: true,
			droppable: true, // this allows things to be dropped onto the calendar !!!
			drop: function(date, allDay) { // this function is called when something is dropped
			
				// retrieve the dropped element's stored Event Object
				var originalEventObject = $(this).data('eventObject');
				
				// we need to copy it, so that multiple events don't have a reference to the same object
				var copiedEventObject = $.extend({}, originalEventObject);
				
				// assign it the date that was reported
				copiedEventObject.start = date;
				copiedEventObject.allDay = allDay;
				
				// copy label class from the event object
				var labelClass = $(this).data('eventclass');
				
				if (labelClass) {
					copiedEventObject.className = labelClass;
				}
				
				// render the event on the calendar
				// the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
				$('#calendar').fullCalendar('renderEvent', copiedEventObject, true);
				
				// is the "remove after drop" checkbox checked?
				if ($('#drop-remove').is(':checked')) {
					// if so, remove the element from the "Draggable Events" list
					$(this).remove();
				}
				
			},
			buttonText: {
				prev: '<i class="fa fa-chevron-left"></i>',
				next: '<i class="fa fa-chevron-right"></i>'
			},
			events: [
				{
					title: 'All Day Event',
					start: new Date(y, m, 1),
					className: 'label-success'
				},
				{
					title: 'Long Event',
					start: new Date(y, m, d-5),
					end: new Date(y, m, d-2)
				},
				{
					id: 999,
					title: 'Repeating Event',
					start: new Date(y, m, d-3, 16, 0),
					allDay: false,
					className: 'label-danger'
				},
				{
					id: 999,
					title: 'Repeating Event',
					start: new Date(y, m, d+4, 16, 0),
					allDay: false
				},
				{
					title: 'Meeting',
					start: new Date(y, m, d, 10, 30),
					allDay: false,
					className: 'label-info'
				},
				{
					title: 'Lunch',
					start: new Date(y, m, d, 12, 0),
					end: new Date(y, m, d, 14, 0),
					allDay: false,
					className: 'label-success'
				},
				{
					title: 'Birthday Party',
					start: new Date(y, m, d+1, 19, 0),
					end: new Date(y, m, d+1, 22, 30),
					allDay: false,
					className: 'label-info'
				},
				{
					title: 'Click for Google',
					start: new Date(y, m, 28),
					end: new Date(y, m, 29),
					url: 'http://google.com/',
					className: 'label-danger'
				}
			]
		});
		
	    $('.conversation-inner').slimScroll({
	        height: '332px',
	        alwaysVisible: false,
	        railVisible: true,
	        wheelStep: 5,
	        allowPageScroll: false
	    });
		
	    //CHARTS
		graphLine = Morris.Line({
			element: 'graph-line',
			data: [
				{period: '2014-01-01', iphone: 2666, ipad: null, itouch: 2647},
				{period: '2014-01-02', iphone: 9778, ipad: 2294, itouch: 2441},
				{period: '2014-01-03', iphone: 4912, ipad: 1969, itouch: 2501},
				{period: '2014-01-04', iphone: 3767, ipad: 3597, itouch: 5689},
				{period: '2014-01-05', iphone: 6810, ipad: 1914, itouch: 2293},
				{period: '2014-01-06', iphone: 5670, ipad: 4293, itouch: 1881},
				{period: '2014-01-07', iphone: 4820, ipad: 3795, itouch: 1588},
				{period: '2014-01-08', iphone: 15073, ipad: 5967, itouch: 5175},
				{period: '2014-01-09', iphone: 10687, ipad: 4460, itouch: 2028},
				{period: '2014-01-10', iphone: 8432, ipad: 5713, itouch: 1791}
			],
			lineColors: ['#ffffff'],
			xkey: 'period',
			ykeys: ['iphone'],
			labels: ['iPhone'],
			pointSize: 3,
			hideHover: 'auto',
			gridTextColor: '#ffffff',
			gridLineColor: 'rgba(255, 255, 255, 0.3)',
			resize: true
		});
	    
		//WORLD MAP
		$('#world-map').vectorMap({
			map: 'world_merc_en',
			backgroundColor: '#ffffff',
			zoomOnScroll: false,
			regionStyle: {
				initial: {
					fill: '#e1e1e1',
					stroke: 'none',
					"stroke-width": 0,
					"stroke-opacity": 1
				},
				hover: {
					"fill-opacity": 0.8
				},
				selected: {
					fill: '#8dc859'
				},
				selectedHover: {
				}
			},
			series: {
				regions: [{
					values: gdpData,
					scale: ['#6fc4fe', '#2980b9'],
					normalizeFunction: 'polynomial'
				}]
			},
			onRegionLabelShow: function(e, el, code){
				el.html(el.html()+' ('+gdpData[code]+')');
			}
		});
		
		$('.infographic-box .value .timer').countTo({});
		
	});
	</script>
</body>

<!-- Mirrored from centaurus.adbee.technology/v5/index.html by HTTrack Website Copier/3.x [XR&CO'2013], Wed, 12 Aug 2015 05:53:45 GMT -->
</html>