<?php 

include("../../config.php");

?>
	
	
<table class="table table-hover">
<thead>
<tr>
<th height="20"><a href="#"><span>Sno</span></a></th>
<th height="20"><a href="#">Value Name</a></th>
<th height="20"><a href="#">Lower</a></th>
<th height="20"><a href="#">Higher</a></th>
<th height="20">&nbsp;Delete</th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		

if (  (isset($_POST["sid"])) && ($_POST["sid"]<>"") )
{
	$st="Select * from featuresearch where fid=". $_POST["sid"] . " order by fdid";

		 $result1=mysql_query($st,$con);
		while ($row1=mysql_fetch_array($result1))
			{
			?>

			<tr>
			<td>
				<a href="#"><?php echo $i; ?></a>
			</td>
			
			<td>
			<?php echo $row1['fdata']; ?>
			</td>
		
			<td>
			<?php echo $row1['fvalue1']; ?>
			</td>
		
			<td>
			<?php echo $row1['fvalue2']; ?>
			</td>
		
		<td class="text-left" style="width: 15%;">
				<a href="SearchFeatures.php?id=<?php echo $row1['fdid']; ?>" class="table-link">
				<span class="fa-stack">
				<i class="fa fa-square fa-stack-2x"></i>
				<i class="fa fa-gear fa-stack-1x fa-inverse" ></i>
				
				</span>
				</a>
		</td>
		</tr>

	<?php
	$i=$i+1;
	}
}
	
	?>
	
</tbody>
</table>