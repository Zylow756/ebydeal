  
<nav id="ddmenu">
    <div class="menu-icon"></div>

    <ul>
     <li class="no-sub"><a class="top-heading" href="<?php echo $path; ?>web/index.php">Home</a></li>
     
     
      <?php 
		$i=1;		
		 $st="Select * from ecate order by ecateid";
		 $result=mysql_query($st,$con);
			while ($row=mysql_fetch_array($result))
			{
			?>

     
        <li class="full-width">
            <span class="top-heading"><?php echo $row['catename']; ?></span>
            <i class="caret"></i>
            <div class="dropdown">
                <div class="dd-inner">
                
                <?php  
                     $st="Select * from category where ecate=".$row['ecateid']." and cstatus='Enable' order by cateindex,cname";
					$result1=mysql_query($st,$con);
					while ($row1=mysql_fetch_array($result1))
						{
						?>

                
                    <ul class="column">
                        <li><h3><?php echo $row1['cname']; ?></h3></li>
                        
                         <?php  
				                     $st="Select * from catedetail where cateid=".$row1['cateid']." order by cdname";
									$result2=mysql_query($st,$con);
									while ($row2=mysql_fetch_array($result2))
										{
										?>	

                      					  <li><a href="products.php?id=<?php echo $row2['catedid']; ?>"><?php echo $row2['cdname']; ?></a></li>
                    					 <?php
											}
											?>	
                        
                        
                    </ul>
                    
                   		 <?php
							}
							?>
							
                    
                
                    <ul class="column mayHide">
                        <li><br /><img  class="imgr" width="0"  src="<?php echo $path; ?>adm/doc/<?php echo $row['cateimg']; ?>" /></li>
                    </ul>
                </div>
            </div>
        </li>
       
        	
		<?php
		}
		?>
			
		
        
       
        
        
        
        
        
        
         <li class="no-sub">
            <a class="top-heading" href="<?php echo $path; ?>web/contact.php">Contact</a>
        </li>
        
    </ul>
</nav>

