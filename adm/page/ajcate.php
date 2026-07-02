<?php 

include("../../config.php");

$st="Select * from category where ecate=" . $_POST["sid"] . " order by cname";
$result=mysql_query($st,$con);

	while ($row=mysql_fetch_array($result))
	{
	?>
		<option value='<?php echo $row["cateid"]; ?>' > <?php echo $row["cname"]; ?></option>
				
	<?php
	}
	?>
	