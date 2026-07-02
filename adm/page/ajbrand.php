<?php 

include("../../config.php");

$st="Select * from brands where ecate=" . $_POST["sid"] . " order by bname";
$result=mysql_query($st,$con);
?>

<option value='0'>None</option>


<?php 
	while ($row=mysql_fetch_array($result))
	{
	?>
		<option value='<?php echo $row["bid"]; ?>' > <?php echo $row["bname"]; ?></option>
				
	<?php
	}
	?>
	