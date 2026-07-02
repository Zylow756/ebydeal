<?php


$msg=0;
$fp="-";

   	$pat = "../doc/";
      	
//."_".rand(10,1000)
echo time();
echo "<br>";
echo substr(time(),2,10);

?>




<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>




<title>Admin panel</title>



</head>




</head>




<body>
<div id="theme-wrapper">



<div id="page-wrapper" class="container">
<div class="row">
<div id="content-wrapper">
<div class="row">
<div class="col-lg-6">
<div class="main-box">
<header class="main-box-header clearfix">
<h2>Upload Category Images</h2>
</header>
<div class="main-box-body clearfix">

			<?php 
			
			if ($msg==1) echo "<h2>Category Image Upload</h2><br>"; 
			elseif ($msg==4) echo "<h2>Image NOT Upload</h2><br>"; 
			elseif ($msg==2) echo "<h2>Image Size is larger, Upload Failed</h2><br>"; 
			elseif ($msg==3) echo "<h2>Invalid Image Format, Upload Failed</h2><br>";
			elseif ($msg==5) echo "<h2>Plz Select Valid Image, Upload Failed</h2><br>"; 
			elseif ($msg==-1) echo "<h2>Image DELETED Successfully</h2><br>"; 

			
			?>
						
			<form role="form" action="rnd.php" method="post" enctype="multipart/form-data"  >
			
			
			<div class="form-group form-group-select2">
			&nbsp;</div>
		
			<div class="form-group">
			<label for="exampleTextarea">Category Image</label>
			<input type="file" name="file1" id="file1"  size="50" >
			</div>
			
			<input type="submit" class="btn btn-success" value="Upload" name="submit" >			
			
			</form>
			
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</body>

</html>