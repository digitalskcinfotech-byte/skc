<?php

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

?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>SKC Infotech Message</title>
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
   
    <div id="breadcrumb"> <a href="home.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a><a href="#" class="current" style="font-family:georgia;">Message</a></div>
      <h1 style="font-family:georgia;">Message field for static message!</h1>
  </div>
  
  <div class="container-fluid">
  
<form >
<H4>MESSAGE FIELD</H4>
<DIV>MESSAGE-1 </DIV>
<TEXTAREA NAME="MESSAGE1" ID="MESSAGE1" required></TEXTAREA>
<DIV>MESSAGE-2</DIV>
<TEXTAREA NAME="MESSAGE2" ID="MESSAGE2" required></TEXTAREA>
<DIV>MESSAGE-3</DIV>
<TEXTAREA NAME="MESSAGE3" ID="MESSAGE3"required></TEXTAREA>
<BR><BR><BR>
<H4>MOVING MESSAGE FIELD</H4>
<DIV>MOVING MESSAGE-1 </DIV>
<INPUT TYPE="TEXT" NAME="MOVING1" ID="MOVING1" VALUE=""required>
<DIV>MOVING MESSAGE-2</DIV>
<INPUT TYPE="TEXT" NAME="MOVING2" ID="MOVING2" VALUE=""required>
<DIV>MOVING MESSAGE-3</DIV>
<INPUT TYPE="TEXT" NAME="MOVING3" ID="MOVING3" VALUE="" required>
<DIV>MOVING MESSAGE-4</DIV>
<INPUT TYPE="TEXT" NAME="MOVING4" ID="MOVING4" VALUE="" required>

<BR>
<BUTTON TYPE="SUBMIT" NAME="SUBMIT1" VALUE="SUBMIT1">SEND</BUTTON>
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
