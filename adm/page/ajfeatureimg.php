<?php 

include("../../config.php");

?>
	
	
<table class="table table-hover">
<thead>
<tr>
<th height="20"><a href="#"><span>Sno</span></a></th>
<th height="20"><a href="#">Image</a></th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		


 	$st="Select * from feature where fid=". $_POST["sid"] ;
		 $result1=mysql_query($st,$con);
		if ($row1=mysql_fetch_array($result1))
			{
			
			
			?>

			<tr>
			<td>
				<a href="#"><?php echo $i; ?></a>
			</td>
			
			<td>
				<a href="../doc/<?php echo $row1['fimg']; ?>"> <img src="../doc/<?php echo $row1['fimg']; ?>" height="100" width="100"  > </a>

			</td>
		
		</tr>


	<?php
	$i=$i+1;
	}
	?>
	
</tbody>
</table>