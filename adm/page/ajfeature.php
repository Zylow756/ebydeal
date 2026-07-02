<?php 

include("../../config.php");

$st="Select * from feature where catedid=" . $_POST["sid"] . " order by fname";
$result=mysql_query($st,$con);

	while ($row=mysql_fetch_array($result))
	{
	?>
		<option value='<?php echo $row["fid"]; ?>' > <?php echo $row["fname"]; ?></option>
				
	<?php
	}
	?>
	