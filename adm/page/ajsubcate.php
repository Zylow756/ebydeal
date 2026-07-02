<?php 

include("../../config.php");

$st="Select * from catedetail where cateid=" . $_POST["sid"] . " order by cdname";
$result=mysql_query($st,$con);

	while ($row=mysql_fetch_array($result))
	{
	?>
		<option value='<?php echo $row["catedid"]; ?>' > <?php echo $row["cdname"]; ?></option>
				
	<?php
	}
	?>
	