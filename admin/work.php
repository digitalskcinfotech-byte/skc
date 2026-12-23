<?php
//Database connection 
include('db/db.php');

// session start    
session_start();

if( isset($_SESSION["pass"]) )
{
    // if login is set then do nothing
}
else
{
    header("location:index.php");
    die();
	
}

if(isset($_POST["submit"]) && $_POST["submit"]!=''){
	$image = $_FILES['image']['name'];
	$link = $_POST['link'];
	
	$uploaddir = "img/work/";
	$uploadfile = $uploaddir. $image;
	
	move_uploaded_file($_FILES['image']['tmp_name'],$uploadfile);
	
	$insert = "insert into work (image,url) values ('$image','$link')";
	if(mysql_query($insert)){
		
		echo "<script>alert('Works Details Inserted Successfully');</script>)";
	}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>SKC Infotech Work</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/uniform.css" />
<link rel="stylesheet" href="css/select2.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!-- ########### *********** // Header-part // ************* ############## -->

<div id="header">
  <h1><a href="home.php">SKC Infotech Admin</a></h1>
</div>


<!-- ########### *********** // top-Header-menu // ************* ############## -->

<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    
    <li class=""><a title="" href="logout.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
    
  </ul>
</div>


<!-- sidebar-menu -->

<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li><a href="home.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
    
    <li> <a href="candidates.php"><i class="icon icon-envelope-alt"></i> <span>Apply Candidates</span></a> </li>
    
    <li class="active"><a href="contact.php"><i class="icon icon-th"></i> <span>Contact</span></a></li>
	<li><a href="message.php"><i class="icon icon-th"></i><span>Message</span></li>
	<li><a href="work.php"><i class="icon icon-th"></i><span>Work</span></li>
	
<!--
    <li class="submenu"> <a href="#"><i class="icon icon-cogs"></i> <span>Settings</span> <span class="label label-important">5</span></a>
      <ul>
        <li><a href="add_process_results.php">Add New Process Results</a></li>
        <li><a href="add_works.php">Add New Works</a></li>
        <li><a href="add_festival.php">Add Upcoming Festival</a></li>
        <li><a href="add_clients.php">Add New Clients</a></li>
        <li><a href="add_team.php">Add New Team</a></li>
      </ul>
    </li>
-->
    
    <li><a href="logout.php"><i class="icon icon-key"></i> <span>Logout</span></a></li>
   
   
  </ul>
</div>


<!-- ########## ************* // main-container-part // ************** ############# -->

<div id="content">


  <div id="content-header">
   
    <div id="breadcrumb"> <a href="home.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a><a href="#" class="current" style="font-family:georgia;">Works</a></div>
      <h1 style="font-family:georgia;">Works!</h1>
  </div>
  
  <div class="container-fluid">
  
<form method="post" enctype="multipart/form-data">
<DIV>Works Image </DIV>
<input type="file" name="image" required>
<DIV>Site Link</DIV>
<input type="text" name="link" required>

<BR>
<input type="submit" name="submit" value="submit">
</form>
  
  
</div><!-- End container-fluid -->
</div>
<!-- ######### ************* // end-main-container-part // ************ ############ -->


<!--Footer-part-->

<div class="row-fluid">
 
  <div id="footer" class="span12"> 2018 &copy; SKC Infotech Admin. Brought to you by <a href="http://skcinfotech.in/">skcinfotech.in</a> </div>
  
</div>


<!--end-Footer-part-->
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.tables.js"></script>

</body>
</html>
