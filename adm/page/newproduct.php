<?php
include("../../config.php");


$msg=0;
$fp="-";

if (isset($_POST["submit"]))
{
if ($_POST["pname"]<>"")
{

	$id=0;
	$pcode="-";
	$x="";
	$y="";
	$z="";
	
	
	$st="Select * from product order by pid desc";
	$result=mysql_query($st,$con);
	if ($row=mysql_fetch_array($result))
		$id=$row["pid"]+1;
		
	$st="Select * from category where cateid=".$_POST["cname"];
	$result=mysql_query($st,$con);
	if ($row=mysql_fetch_array($result))
		$x=substr($row["cname"],0,1);
		
	$st="Select * from catedetail where catedid=".$_POST["subcate"];
	$result=mysql_query($st,$con);
	if ($row=mysql_fetch_array($result))
		$y=substr($row["cdname"],0,1);	
		
	$z=substr($_POST["pname"],0,1);
	
	$pcode=$x.$y.$z."#".$id;

$st="insert into product values (NULL ,'".$pcode."',". $_POST["ecate"]. ",". $_POST["cname"]. ",". $_POST["subcate"]. ",". $_POST["brand"]. ",'". $_POST["pname"]. "','". $_POST["ptitle"]. "','". $_POST["pdetail"]. "','". $_POST["pdiscr"]. "',". $_POST["mrp"]. ",". $_POST["rate"]. ",". $_POST["offrate"]. ",". $_POST["discount"]. ",". $_POST["starrate"]. ",". $_POST["pstatus"]. ",0,0,". $_POST["qty"].",'".$_POST["cod"]."','".$_POST["refnd"]."','".$_POST["emi"]."','".$_POST["reflink"]."','-')" ;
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


<script type="text/javascript" src="../scripts/jquery.min.js"></script>
<script type="text/javascript" src="../scripts/jquery.form.js"></script>



<script type="text/javascript" >
 $(document).ready(function()
  { 
	
      
 $("#ecate").click('change',function()
  {
     // alert("Dat");
      
   //  $("#preview1").html('<img src="../img/loader.gif" alt="Uploading...."/>');

  		 $.post("ajcate.php",
  			  {
  		    sid: $("#ecate").val()
  			  },
  			  function(data,status){
  			  // alert("Data: " + data + "\nStatus: " + status);
  			   $("#cname").html(data);

  			  });
  			  
  			  $.post("ajbrand.php",
  			  {
  		    sid: $("#ecate").val()
  			  },
  			  function(data,status){
  			  // alert("Data: " + data + "\nStatus: " + status);
  			   $("#brand").html(data);

  			  }); 


 });


 $("#cname").click('change',function()
  {
     // alert("Dat");
      
   //  $("#preview1").html('<img src="../img/loader.gif" alt="Uploading...."/>');

  		 $.post("ajsubcate.php",
  			  {
  		    sid: $("#cname").val()
  			  },
  			  function(data,status){
  			  // alert("Data: " + data + "\nStatus: " + status);
  			   $("#subcate").html(data);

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

<div class="col-lg-6">
<div class="main-box">
<header class="main-box-header clearfix">
<h2>Create New Products</h2>
</header>
<div class="main-box-body clearfix">

<?php if ($msg==1) echo "<h2>New Product Create</h2><br>"; ?>

<form role="form" action="newproduct.php" method="post" >

<div class="form-group form-group-select2">
<label>Group Category </label>
<select style="width:300px" class="form-control" id="ecate"  name="ecate" size="1">
<?php
 $st="Select * from ecate order by catename";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['ecateid']; ?>"  <?php if(isset($_POST["ecate"]))   if ($_POST["ecate"]==$row["ecateid"]) echo "selected";  ?>     ><?php echo $row['catename']; ?></option>

	<?php

	}
	?>
	
	
</select>
</div>


<div class="form-group form-group-select2">
<label>Select Category </label>
<select style="width:300px" class="form-control" id="cname" name="cname">

<?php

if (isset($_POST["ecate"]))
	{		
 $st="Select * from category where ecate=" . $_POST["ecate"] . " order by cname";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['cateid']; ?>"  <?php if(isset($_POST["cname"]))   if ($_POST["cname"]==$row["cateid"]) echo "selected";  ?>    ><?php echo $row['cname']; ?>
</option>

	<?php
		$i=$i+1;
		}
	}

	?>

</select>
</div>




<div class="form-group form-group-select2">
<label>Select Sub Category </label>
<select style="width:300px" class="form-control" id="subcate" name="subcate">

<?php

if (isset($_POST["cname"]))
	{		
 $st="Select * from catedetail where cateid=" . $_POST["cname"] . "  order by cdname";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['catedid']; ?>"  <?php if(isset($_POST["subcate"]))   if ($_POST["subcate"]==$row["catedid"]) echo "selected";  ?>   ><?php echo $row['cdname']; ?>
</option>

	<?php
		$i=$i+1;
		}
	}

	?>

</select>
</div>



<div class="form-group form-group-select2">
<label>Select Brand </label>
<select style="width:300px" id="brand" name="brand" class="form-control">
<option value="0">None</option>

<?php

if (isset($_POST["ecate"]))
	{		
 $st="Select * from brand where ecate=" . $_POST["ecate"] . " order by bname";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['bid']; ?>"  <?php if(isset($_POST["bname"]))   if ($_POST["bname"]==$row["bid"]) echo "selected";  ?>    ><?php echo $row['cname']; ?>
</option>

	<?php
		$i=$i+1;
		}
	}

	?>

</select>
</div>


<div class="form-group">
<label for="exampleInputEmail1">Product Name</label>
<input type="text" class="form-control" name="pname" placeholder="Enter name">
</div>


<div class="form-group">
<label for="exampleInputEmail1">Title-Tag Line-Unit</label>
<input type="text" class="form-control" name="ptitle" placeholder="">
</div>



<div class="form-group">
<label for="exampleInputEmail1">Detail- Features</label>
<input type="text" class="form-control" name="pdetail" placeholder="">
</div>

<div class="form-group">
<label for="exampleTextarea">Description-Remark</label>
<textarea class="form-control" name="pdiscr" rows="3"></textarea>
</div>


<div class="form-group">
<label for="exampleInputEmail1">MRP (Rs.)</label>
<input type="text" class="form-control" name="mrp" placeholder="Product MRP (Rs.)" required >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Price/Rate</label>
<input type="text" class="form-control" name="rate" value="0" placeholder="" readonly >
</div>


<div class="form-group">
<label for="exampleInputEmail1">Offer Price</label>
<input type="text" class="form-control" name="offrate" value="0" placeholder="" readonly >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Discount </label>
<input type="text" class="form-control" name="discount" value="0" placeholder="" readonly >
</div>

<div class="form-group">
<label for="exampleInputEmail1">Star Rating</label>
<select class="form-control" name="starrate">
<option>5</option>
<option>4</option>
<option>3</option>
<option>2</option>
<option>1</option>
</select>
</div>


<div class="form-group">
<label>Status</label>
<select class="form-control" name="pstatus">
<option value="1">Enable</option>
<option value="0">Disable</option>
</select>
</div>

<div class="form-group">
<label for="exampleInputEmail1">Default QTY </label>
<input type="text" class="form-control" name="qty" value="10" placeholder="" >
</div>


<div class="form-group">
<label>COD Available</label>
<select class="form-control" name="cod" readonly >
<option value="Yes">Yes</option>
<option value="No">No</option>
</select>
</div>


<div class="form-group">
<label>Refundable</label>
<select class="form-control" name="refnd" readonly >
<option value="Yes">Yes</option>
<option value="No">No</option>
</select>
</div>


<div class="form-group">
<label>EMI Available</label>
<select class="form-control" name="emi" readonly >
<option value="No">No</option>
<option value="Yes">Yes</option>
</select>
</div>



<div class="form-group">
<label for="exampleInputEmail1">Product Reference Link</label>
<input type="text" class="form-control" name="reflink" value="-" placeholder="" >
</div>


<input type="submit" class="btn btn-success" value="Create" name="submit" >



<input type="reset" class="btn btn-success" value="reset" name="submit0" ></form>


</form>
</div>
</div>
</div>




<div class="col-lg-6">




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