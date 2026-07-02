<?php 

include("../../config.php");

$st="Select * from orderdetail where oid=" . $_POST["sid"] . " order by pname";
$result=mysql_query($st,$con);

	while ($row=mysql_fetch_array($result))
	{
	?>
	
		<option value='<?php echo $row["odid"]; ?>' > <?php echo $row['pname']; ?> [ <?php echo $row['qty']; ?> ]  [ <?php echo $row['disp']; ?> ] </option>
				
	<?php
	}
	?>
	