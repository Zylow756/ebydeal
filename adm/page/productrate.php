<?php
include("../../config.php");


$msg=0;
$fp="-";

if (isset($_POST["submit"]))
	{
		if ( (isset($_POST["vendor"]))&&(isset($_POST["prid"]))  )
				{
				
						if ( $_POST["pvid"]=="0" )
								{
									$st="insert into productrate values (NULL ,". $_POST["prid"]. ",". $_POST["vendor"]. ",". $_POST["mrp"]. ",". $_POST["rate"]. ",". $_POST["offer"]. ",'". $_POST["offerdate"]. "',".$_POST["dis"]. ",'".$_POST["cod"]. "','".$_POST["refnd"]. "','".$_POST["emi"]. "','".$_POST["remark1"]. "','". $_POST["remark2"]. "','". $_POST["stock"]. "')" ;
									mysql_query($st,$con);
								
								}
						else
						  {
						  
						  			$st="update productrate set vmrp=". $_POST["mrp"]. ",vrate=". $_POST["rate"]. ",voffer=". $_POST["offer"]. ",offerdate='". $_POST["offerdate"]. "',vdis=".$_POST["dis"].",vcod='".$_POST["cod"]."',vrefnd='".$_POST["refnd"]."',vemi='".$_POST["emi"]."',vremark1='".$_POST["remark1"]. "',vremark2='". $_POST["remark2"]. "',stock='". $_POST["stock"]. "' where pvid=". $_POST["pvid"];
									mysql_query($st,$con);

						  
						  }
						
				
				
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




 $("#subcate").click('change',function()
  {
     // alert("Dat");
      
   //  $("#preview1").html('<img src="../img/loader.gif" alt="Uploading...."/>');

  		 $.post("ajproduct.php",
  			  {
  		    sid: $("#subcate").val()
  			  },
  			  function(data,status){
  			  // alert("Data: " + data + "\nStatus: " + status);
  			   $("#pname").html(data);

  			  });


 });
 
 
  $("#pname").click('change',function()
  {
    // alert("Dat");
    $("#pid").val ($("#pname").val());
      
   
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
<h2>Set Product Rate</h2>
</header>
<div class="main-box-body clearfix">

<?php if ($msg==1) echo "<h2>Product's Features Update </h2><br>"; ?>

<form role="form" action="productrate.php" method="post" >



<div class="form-group form-group-select2">
<label><b>Company/Vendor </b></label>
<select style="width:300px" class="form-control" id="vendor"  name="vendor" size="1">
<?php
 $st="Select * from vendor order by vname";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['vid']; ?>"  <?php if(isset($_POST["vendor"]))   if ($_POST["vendor"]==$row["vid"]) echo "selected";  ?>     ><?php echo $row['vname']; ?></option>

	<?php

	}
	?>
	
	
</select>
<p>&nbsp;</div>


<div class="form-group">
<label for="exampleInputEmail1"><b>Product ID</b> &nbsp;</label>

<input type="text" class="text1" name="pid" id="pid" value="<?php if(isset($_POST['pid'])) echo $_POST['pid']; else if(isset($_GET['pid'])) echo $_GET['pid']; ?>" > 
<input type="submit" class="btn btn-success" value="Show" name="submit3" >

</div>

<?php

$product="-";
if (isset($_POST["pid"]))
	{		
 $st="Select * from product where pid=".$_POST["pid"] ;
 $result4=mysql_query($st,$con);
 if($row4=mysql_fetch_array($result4))
  $product=$row4['pname']."[".$row4['pname']."]";

}
else if (isset($_POST["pname"]))
	{		
 $st="Select * from product where pid=" . $_POST["pname"] ;
 $result4=mysql_query($st,$con);
 if($row4=mysql_fetch_array($result4))
  $product=$row4['pname']."[".$row4['pname']."]";

}
?>


<div class="form-group form-group-select2">
<label>Group Category </label>
<select style="width:300px" class="form-control" id="ecate"  name="ecate" size="1">
<?php
 $st="Select * from ecate order by catename";
		 		 $result=mysql_query($st,$con);
		while ($row=mysql_fetch_array($result))
			{
			?>

<option value="<?php echo $row['ecateid']; ?>"  <?php if(isset($_POST["ecate"])){ if ($_POST["ecate"]==$row["ecateid"]) echo "selected"; } ?>     ><?php echo $row['catename']; ?></option>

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

<option value="<?php echo $row['cateid']; ?>"  <?php  if(isset($_POST["cname"]))   if ($_POST["cname"]==$row["cateid"]) echo "selected";  ?>    ><?php echo $row['cname']; ?>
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

<option value="<?php echo $row['catedid']; ?>"  <?php  if(isset($_POST["subcate"]))   if ($_POST["subcate"]==$row["catedid"]) echo "selected";  ?>   ><?php echo $row['cdname']; ?>
</option>

	<?php
		$i=$i+1;
		}
	}

	?>

</select>
</div>



<div class="form-group form-group-select2">
		<label><b>Select Product </b></label>
		<select style="width:300px" id="pname" name="pname" class="form-control">
		<?php
		
		
		if (isset($_POST["subcate"]))
			{
		
		$st="Select * from product where catedid=". $_POST["subcate"] . " order by pname";
		
		$result1=mysql_query($st,$con);
		
			while ($row1=mysql_fetch_array($result1))
			{
			?>
				<option value='<?php echo $row1["pid"]; ?>' <?php  if(isset($_POST["pname"])){ if ($_POST["pname"]==$row1["pid"]) echo "selected"; } ?> >       <?php echo $row1["pname"]; ?></option>
						
			<?php
			}
		}
			?>
			
		
		</select>
		</div>

<input type="submit" class="btn btn-success" value="Show Rate" name="submit1" >

<br>&nbsp;<br>



<h2>Product MRP/Price/Offer Price</h2>
--<br>
<?php 
$i=1;		

if (isset($_POST["vendor"]))
if ( (isset($_POST["pname"])) or (isset($_POST["pid"])) )
  {
  $x=0;
  $prid=0;

	if (isset($_POST["pname"]))
	{  $prid=$_POST["pname"];
	 	$st="select *  from productrate where pid=".$_POST["pname"]." and vid=".$_POST["vendor"] ;
	}
	else if (isset($_POST["pid"]))
	{  
	  $prid=$_POST["pid"];
    	$st="select *  from productrate where pid=".$_POST["pid"]." and vid=".$_POST["vendor"] ;
     }
 	

      $result1=mysql_query($st,$con);
		if ($row1=mysql_fetch_array($result1))
			{ $x=1; }
			?>

<b><font color="#FF0000">
<?php echo $product; ?></b></font> <br>&nbsp;<br>


<div class="form-group">
<label for="exampleInputEmail1"><b>MRP (Rs.)</b> &nbsp;</label>

<input type="hidden" class="form-control" name="prid" value="<?php echo $prid ; ?>" >


<input type="hidden" class="form-control" name="pvid" value="<?php if ($x==1) echo $row1['pvid']; else echo '0' ; ?>" >

<input type="text" class="form-control" name="mrp" value="<?php  echo $row4['mrp']; ?>" readonly  >
</div>



<div class="form-group">
<label for="exampleInputEmail1"><b>Sales Rate (Rs.)</b> &nbsp;</label>
<input type="text" class="form-control" name="rate" value="<?php if ($x==1) echo $row1['vrate']; ?>" >
</div>




<div class="form-group">
<label for="exampleInputEmail1"><b>Delivery&nbsp; Charges (Rs.)</b> &nbsp;</label>
<input type="text" class="form-control" name="dis" value="<?php if ($x==1) echo $row1['vdis']; ?>" >
</div>



			<div class="form-group">
			<label>COD Available</label>
			<select class="form-control" name="cod">
			<option <?php if ($x==1) if ($row1['vcod']=='Yes') echo "selected"; ?> value="Yes">Yes</option>
			<option <?php if ($x==1) if ($row1['vcod']=='No') echo "selected"; ?> value="No">No</option>
			</select>
			</div>
			
			
			<div class="form-group">
			<label>Refundable</label>
			<select class="form-control" name="refnd">
			<option <?php if ($x==1) if ($row1['vrefnd']=='Yes') echo "selected"; ?> value="Yes">Yes</option>
			<option <?php if ($x==1) if ($row1['vrefnd']=='No') echo "selected"; ?> value="No">No</option>
			</select>
			</div>
			
			
			<div class="form-group">
			<label>EMI Available</label>
			<select class="form-control" name="emi">
			<option <?php if ($x==1) if ($row1['vemi']=='No') echo "selected"; ?> value="No">No</option>
			<option <?php if ($x==1) if ($row1['vemi']=='Yes') echo "selected"; ?> value="Yes">Yes</option>
			</select>
			</div>



<div class="form-group">
<label for="exampleInputEmail1"><b>Offer Rate (Rs.)</b> &nbsp;</label>
<input type="text" class="form-control" name="offer" value="<?php if ($x==1) echo $row1['voffer']; else echo "0"; ?>" readonly >
</div>



<div class="form-group">
<label for="exampleInputEmail1"><b>Offer Date (Upto)</b> &nbsp;</label>
<input type="text" class="form-control" name="offerdate" value="<?php if ($x==1) echo $row1['offerDate']; else echo "-";  ?>" readonly >
</div>


<div class="form-group">
<input type="hidden" class="form-control" name="remark1" value="<?php if ($x==1) echo $row1['vremark1'];  else echo "-"; ?>" >
</div>

<div class="form-group">
<input type="hidden" class="form-control" name="remark2" value="<?php if ($x==1) echo $row1['vremark2'];  else echo "-"; ?>" >
</div>



<div class="form-group">
<label><b>In Stock</b></label> 
<select class="form-control" name="stock">
<option <?php if ($row1['stock']=='Yes') echo "selected"; ?> >Yes</option>
<option <?php if ($row1['stock']=='No') echo "selected"; ?> >No</option>
</select>
</div>


	<?php	
	
	}
	?>
<br>


<input type="submit" class="btn btn-success" value="Update Rate" name="submit" > </form>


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