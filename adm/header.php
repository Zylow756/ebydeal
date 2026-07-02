<?php 

$st="Select * from store  where storeid=1";
		 $result=mysql_query($st,$con);
		$rowh=mysql_fetch_array($result);
		
?>		



<header class="navbar" id="header-navbar">
<div class="container">
<a href="<?php echo $path; ?>adm/home.php" id="logo" class="navbar-brand"><?php echo $rowh['storename']; ?>
<img src="<?php echo $path; ?>adm/img/logo-black.png" alt="" class="normal-logo logo-black"/>
<img src="<?php echo $path; ?>adm/img/logo-small.png" alt="" class="small-logo hidden-xs hidden-sm hidden"/>
</a>
<div class="clearfix">
<button class="navbar-toggle" data-target=".navbar-ex1-collapse" data-toggle="collapse" type="button">
<span class="sr-only">Toggle navigation</span>
<span class="fa fa-bars"></span>
</button>
<div class="nav-no-collapse navbar-left pull-left hidden-sm hidden-xs">
<ul class="nav navbar-nav pull-left">
<li>
<a class="btn" id="make-small-nav">
<i class="fa fa-bars"></i>
</a>
</li>
</ul>
</div>
<div class="nav-no-collapse pull-right" id="header-nav">
<ul class="nav navbar-nav pull-right">
<li class="mobile-search">
<a class="btn">
<i class="fa fa-search"></i>
</a>
<div class="drowdown-search">
<form role="search">
<div class="form-group">
<input type="text" class="form-control" placeholder="Search...">
<i class="fa fa-search nav-search-icon"></i>
</div>
</form>
</div>
</li>


<li class="hidden-xs">
<a class="btn">
<i class="fa fa-cog"></i>
</a>
</li>
<li class="dropdown profile-dropdown">
<a href="#" class="dropdown-toggle" data-toggle="dropdown">
<img src="../img/samples/User.png" alt=""/>
<span class="hidden-xs">ADMIN</span> <b class="caret"></b>
</a>
<ul class="dropdown-menu">
<li><a href="<?php echo $path; ?>adm/page/StoreSetting.php"><i class="fa fa-user"></i>Store Profile</a></li>
<li><a href="<?php echo $path; ?>adm/page/MasterVendore.php"><i class="fa fa-cog"></i>Master Vendor</a></li>
<li><a href="#"><i class="fa fa-envelope-o"></i>Messages</a></li>
<li><a href="<?php echo $path; ?>adm/logout.php"><i class="fa fa-power-off"></i>Logout</a></li>
</ul>
</li>
<li class="hidden-xxs">
<a class="btn" href="<?php echo $path; ?>adm/logout.php">
<i class="fa fa-power-off"></i>
</a>
</li>
</ul>
</div>
</div>
</div>
</header>