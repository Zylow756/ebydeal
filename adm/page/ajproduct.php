<?php 

include("../../config.php");

$st="Select * from product where catedid=" . $_POST["sid"] . " order by pname";
$result=mysql_query($st,$con);

	while ($row=mysql_fetch_array($result))
	{
	?>
		<option value='<?php echo $row["pid"]; ?>' > <?php echo $row["pname"]; ?></option>
				
	<?php
	}
	?>
	