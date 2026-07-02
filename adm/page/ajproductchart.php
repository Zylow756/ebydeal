<?php 

include("../../config.php");

?>
	
	
<table class="table table-hover">
<thead>
<tr>
<th height="20"><a href="#"><span>Sno</span></a></th>
<th height="20"><a href="#">Image</a></th>
<th height="20">&nbsp;Delete</th>
</tr>
</thead>
<tbody>
<?php 
$i=1;		


 	$st="Select * from product where pid=". $_POST["sid"] ;
		 $result1=mysql_query($st,$con);
		if ($row1=mysql_fetch_array($result1))
			{
			if ($row1['pchart']<>"-")
			{

			?>

			<tr>
			<td>
				<a href="#"><?php echo $i; ?></a>
			</td>
			
			<td>
				<a href="../doc/<?php echo $row1['pchart']; ?>"> <img src="../doc/<?php echo $row1['pchart']; ?>" height="100" width="100"  > </a>

			</td>
		
		<td class="text-center" style="width: 15%;">
				<a href="addprodcuimage.php?id=<?php echo $row1['imgid']; ?>" class="table-link danger">
				<span class="fa-stack">
				<i class="fa fa-square fa-stack-2x"></i>
				<i class="fa fa-trash-o fa-stack-1x fa-inverse"></i>

				
				</span>
				</a>
				
		</td>
		</tr>


	<?php
	}
	}
	?>
	
</tbody>
</table>