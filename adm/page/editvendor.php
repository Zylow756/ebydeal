<?php

include("../../config.php");


$msg=0;
$fp="-";

if (isset($_POST["submit"]))
{
if ($_POST["vname"]<>"")
{

$st="update vendor  set vname='". $_POST["vname"]. "',ftype='". $_POST["ftype"]. "',personname='". $_POST["pname"]. "',vaddress='". $_POST["address"]. "',vcity='". $_POST["city"]. "',vstate='". $_POST["state"]. "',vphone='". $_POST["phone"]. "',vmobile='". $_POST["mobile"]. "',vpan='". $_POST["pan"]. "',vtan='". $_POST["tan"]. "',vstatus='". $_POST["vstatus"]. "',bank='". $_POST["bank"]. "',acno='". $_POST["acno"]. "',ifsc='". $_POST["ifsc"]. "',bbranch='". $_POST["bbranch"]. "',vemail='". $_POST["email"]. "',pass='". $_POST["pass"]. "' where vid=".$_POST['id'] ;
mysql_query($st,$con);
//echo $st;
$msg=1;
}	
} 	// end of if (submit)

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

<div class="col-lg-6">
<div class="main-box">
<header class="main-box-header clearfix">
<h2>Edit Vendor</h2>
</header>
<div class="main-box-body clearfix">

<?php if ($msg==1) echo "<h2>Vendor Update</h2><br>"; ?>


<?php 

if (isset( $_GET["id"]))
{
$i=1;		

 $st="Select * from vendor where vid=" . $_GET["id"] ;
		 $result=mysql_query($st,$con);
		if ($row=mysql_fetch_array($result))
			{
			?>


<form role="form" action="editvendor.php" method="post">


<div class="form-group">
<label for="exampleInputEmail1">Vendor Name</label>
<input type="hidden" name="id" value="<?php echo $row['vid']; ?>">

<input type="text" name="vname" class="form-control" id="vname" placeholder="Enter name" value="<?php echo $row['vname']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Firm Type</label>
<select class="form-control" name="ftype">
<option <?php if ($row['ftype']=='Proprietor') echo "selected"; ?> >Proprietor</option>
<option <?php if ($row['ftype']=='Partnership') echo "selected"; ?> >Partnership</option>
<option <?php if ($row['ftype']=='PVT.LTD') echo "selected"; ?> >PVT.LTD</option>
<option <?php if ($row['ftype']=='LTD') echo "selected"; ?> >LTD</option>
<option <?php if ($row['ftype']=='Other') echo "selected"; ?> >Other</option>


</select>
</div>


<div class="form-group">
<label for="exampleInputEmail1">Contact Person (Proprietor/Partner/Director&nbsp; )</label>
<input type="text" class="form-control" name="pname" value="<?php echo $row['personname']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Address</label>
<input type="text" class="form-control" name="address" value="<?php echo $row['vaddress']; ?>" >
</div>



<div class="form-group">
<label for="exampleInputEmail1">City</label>
<input type="text" class="form-control" name="city" value="<?php echo $row['vcity']; ?>">
</div>

<div class="form-group">
<label for="exampleTextarea">State</label>
<input type="text" class="form-control" name="state" value="<?php echo $row['vstate']; ?>" >
</div>


<div class="form-group">
<label for="exampleInputEmail1">Phone</label>
<input type="text" class="form-control" name="phone"  value="<?php echo $row['vphone']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Mobile</label>
<input type="text" class="form-control" name="mobile"  value="<?php echo $row['vmobile']; ?>" >
</div>


<div class="form-group">
<label for="exampleInputEmail1">PAN No.</label>
<input type="text" class="form-control" name="pan" value="<?php echo $row['vpan']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">TAN No. </label>
<input type="text" class="form-control" name="tan"  value="<?php echo $row['vtan']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Bank Name</label>
<input type="text" class="form-control" name="bank" value="<?php echo $row['bank']; ?>">
</div>


<div class="form-group">
<label for="exampleInputEmail1">A/C Number</label>
<input type="text" class="form-control" name="acno"  value="<?php echo $row['acno']; ?>">
</div>


<div class="form-group">
<label for="exampleInputEmail1">IFSC Code </label>
<input type="text" class="form-control" name="ifsc"  value="<?php echo $row['ifsc']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Bank Branch/City</label>
<input type="text" class="form-control" name="bbranch"  value="<?php echo $row['bbranch']; ?>" >
</div>




<div class="form-group">
<label>Status</label>
<select class="form-control" name="vstatus">
<option <?php if ($row['vstatus']=='1') echo "selected"; ?> value="1">Enable</option>
<option <?php if ($row['vstatus']=='0') echo "selected"; ?> value="0">Disable</option>
</select>
</div>




<div class="form-group">
<label for="exampleInputEmail1">Email</label>
<input type="text" class="form-control" name="email" placeholder="Email ID" value="<?php echo $row['vemail']; ?>" >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Password</label>
<input type="text" class="form-control" name="pass" placeholder="Password" value="<?php echo $row['pass']; ?>">
</div>



<input type="submit" class="btn btn-success" value="Update" name="submit" >



</form>


<?php
}
}

?>

</div>
</div>
</div>




<div class="col-lg-12">

<div class="main-box clearfix">
<header class="main-box-header clearfix">
<h2 class="pull-left">View All Vendor</h2>

</header>
<div class="main-box-body clearfix">
<div class="table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th height="20"><a href="#"><span>Sno</span></a></th>
<th height="20"><a href="#" class="asc"><span>Vendor Name</span></a></th>
<th height="20"><a href="#" class="asc"><span>Mobile</span></a></th>
<th class="text-left" height="20"><span>City</span></th>
<th class="text-left" height="20"><span>Type</span></th>

<th class="text-center" height="20"><span>Status</span></th>
<th height="20">&nbsp;Edit/Delete</th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		

 $st="Select * from vendor where master=1 order by vname";
		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<tr>
<td>
<a href="#"><?php echo $i; ?></a>
</td>
<td>
<a href="#"><?php echo $row['vname']; ?></a>
</td>

<td>
<?php echo $row['vmobile']; ?>
</td>
<td class="text-left">

<?php echo $row['vcity']; ?>		
</td>
<td class="text-left">
<?php if ($row['master']==0)echo "Company"; else echo "Vendor"; ?>
</td>
<td class="text-center" style="width: 15%;">

<?php 
		if ($row['vstatus']=="1") 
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

<td>
<a href="editvendor.php?id=<?php echo $row['vid']; ?>" class="table-link">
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
<ul class="pagination pull-right">
<li><a href="#"><i class="fa fa-chevron-left"></i></a></li>
<li><a href="#">1</a></li>
<li><a href="#">2</a></li>
<li><a href="#">3</a></li>
<li><a href="#">4</a></li>
<li><a href="#">5</a></li>
<li><a href="#"><i class="fa fa-chevron-right"></i></a></li>
</ul>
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