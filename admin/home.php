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
<title>SKC Infotech Admin</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/fullcalendar.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="css/jquery.gritter.css" />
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
    <li class="active"><a href="home.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
    
    <li> <a href="candidates.php"><i class="icon icon-envelope-alt"></i> <span>Apply Candidates</span></a> </li>
    
    <li><a href="contact.php"><i class="icon icon-th"></i> <span>Contact</span></a></li>
    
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
   
    <div id="breadcrumb"> <a href="home.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    
  </div>
  
  
  
     <div class="breadcrumb-holder skc">
         
          <center>Welcome To <span style="color:red; font-weight:bolder; text-decoration:underline;">SKC</span> <span style="color: #212f3d ; font-weight:bolder;">Infotech</span></center>
          
      </div>
  
  
  
 

</div>

<!-- ######### ************* // end-main-container-part // ************ ############ -->

<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"> 2018 &copy; SKC Infotech Admin. Brought to you by <a href="http://skcinfotech.in/">skcinfotech.in</a> </div>
</div>

<!--end-Footer-part-->

<script src="js/excanvas.min.js"></script> 
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.flot.min.js"></script> 
<script src="js/jquery.flot.resize.min.js"></script> 
<script src="js/jquery.peity.min.js"></script> 
<script src="js/fullcalendar.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.dashboard.js"></script> 
<script src="js/jquery.gritter.min.js"></script> 
<script src="js/matrix.interface.js"></script> 
<script src="js/matrix.chat.js"></script> 
<script src="js/jquery.validate.js"></script> 
<script src="js/matrix.form_validation.js"></script> 
<script src="js/jquery.wizard.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/matrix.popover.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.tables.js"></script> 

<script type="text/javascript">
  // This function is called from the pop-up menus to transfer to
  // a different page. Ignore if the value returned is a null string:
  function goPage (newURL) {

      // if url is empty, skip the menu dividers and reset the menu selection to default
      if (newURL != "") {
      
          // if url is "-", it is this page -- reset the menu:
          if (newURL == "-" ) {
              resetMenu();            
          } 
          // else, send page to designated URL            
          else {  
            document.location.href = newURL;
          }
      }
  }

// resets the menu selection upon entry to this page:
function resetMenu() {
   document.gomenu.selector.selectedIndex = 2;
}
</script>
</body>
</html>
