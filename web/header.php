			<?php
				error_reporting(E_ALL);
				
				$totsal=0;
				
				if(isset($_COOKIE["totsal"]))
				{
					if($_COOKIE["totsal"]=="NaN")  $totsal=0;
  					else  $totsal=$_COOKIE["totsal"];
				}
				
				$prodno=0;
				if(isset($_COOKIE["prodno"])) $prodno=$_COOKIE["prodno"];
				
				$totno=0;
				if(isset($_COOKIE["totno"])) $totno=$_COOKIE["totno"];


				?>


<div class="top-header">
			<div class="wrap">
				<div class="header-left">
					<ul>
						<li><a href="#">24x7 Customer Care  </a></li> |
						<li><a href="<?php echo $path; ?>web/trackorder.php"> Track Order</a></li>
						<li>
							<i class="user"></i>
							<a href="<?php echo $path; ?>web/home.php">My Account</a>
						</li>
					</ul>
				</div>
				<div class="header-right">
					<ul>
						
						<li class="login">
							<i class="lock"></i>
							<a href="<?php echo $path; ?>web/account.php">Login | Sign Up</a>
						</li>
						<li>
							<i class="cart"></i>
							<a href="checkout.php">Shopping Cart</a> 
						</li>
						
						<li class="last" >
						
						<input class="txtread" type="text" name="prodno" id="prodno" value="<?php echo $prodno; ?>" readonly   >
						</li>
						
						
							
					<a href="#" onclick="emptycart()" >Empty Cart</a> 
					</ul>
					
					
					
					<input class="txtread" type="hidden" name="totsal" id="totsal" value="<?php echo $totsal; ?>" readonly  >
				<input class="txtread" type="hidden" name="totno" id="totno" value="<?php echo $totno; ?>" readonly size="5"   >
					
			
		

				</div>
				<div class="clearfix"></div>
			</div>
		</div>
		
		
		
		<div class="wrap">
			<div class="header-bottom">
				<div class="logo">
					<p style="margin-bottom: 15px; margin-top:10px">
					<a href="<?php echo $path; ?>web/index.php"><img src="<?php echo $path; ?>web/images/ebydeal.png" class="img-responsive" alt="" /></a>
				</div>
				<div class="search">
					<div class="search2">
					  <form>
						<input type="submit" value="">
						 <input type="text" value="Search for a product, category or brand" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Search for a product, category or brand';}"/>
					  </form>
					</div>
				</div>
				<div class="clearfix"></div>
			</div>
		</div>