<?php 

include("../../config.php");

?>
	
	
<table class="table table-hover">
<thead>
<tr>
<th height="20"><a href="#">Image</a></th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		


 	$st="Select * from category where cateid=". $_POST["sid"] ;
		 $result1=mysql_query($st,$con);
		while ($row1=mysql_fetch_array($result1))
			{
			?>

			<tr>
			
			
			<td>
				<a href="../doc/<?php echo $row1['cateimg']; ?>"> <img src="../doc/<?php echo $row1['cateimg']; ?>" height="100" width="100"  > </a>

			</td>
		
		</tr>


	<?php
	$i=$i+1;
	}
	?>
	
</tbody>
</table>