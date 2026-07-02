<?php 

include("../../config.php");

$st="Select * from vendor where vid in (select vid from orderdetail where oid='" . $_POST["sid"] . "' )";
$result=mysql_query($st,$con);

	while ($row=mysql_fetch_array($result))
	{
	?>
		<option value='<?php echo $row["vid"]; ?>' > <?php echo $row["vname"]; ?></option>
				
	<?php
	}
	

?>