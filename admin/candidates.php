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
<title>SKC Infotech Candidates</title>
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
    <li class=""><a href="home.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
    
    <li class="active"> <a href="candidates.php"><i class="icon icon-envelope-alt"></i> <span>Apply Candidates</span></a> </li>
    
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
   
    <div id="breadcrumb"> <a href="home.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a><a href="#" class="current" style="font-family:georgia;">Candidates</a></div>
      <h1 style="font-family:georgia;">Apply Candidates!</h1>
      
  </div>
  
  <center>
      <?php
      
      if(isset($_REQUEST["action"]))    
      {
          $data = $_REQUEST["action"];
          echo "<span style='color:  #fa041e ; font-family:georgia; font-weight:bold; font-size:18px;'>$data</span>";
      }
      
      
      ?>
  </center>
  
    <div class="container-fluid">
        <hr>
        <div class="row-fluid">
              <div class="span12">  

                <div class="widget-box">

                      <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                        <h5 style="font-family:georgia;">Candidates Table</h5>
                      </div>

                      <div class="widget-content nopadding">

                            <table class="table table-bordered data-table">

                                  <thead>

                                        <tr>
                                          <th>Candidates Name</th>
                                          <th>Email</th>
                                          <th>Phone</th>
                                          <th>Subject</th>
                                          <th>CV</th>
                                          <th>Message</th>
                                          <th>Action</th>
                                        </tr>

                                  </thead>

                                  <tbody>
                                     
                                     <?php
                                      
                                      // database include   
                                      require("db/db.php");
                                      
                                      $sel_query = "SELECT * FROM `career`";
                                      $run       = mysql_query($sel_query);
                                      
                                      if(isset($run))
                                      {
                                          while($row = mysql_fetch_assoc($run))
                                          {
                                      
                                      ?>
                                      
                                      <tr>

                                          <td>
                                              <?php echo $row["name"]; ?>    
                                          </td>
                                          
                                          <td>
                                              <?php echo $row["email"]; ?>
                                          </td>
                                          
                                          <td>
                                              <?php echo $row["phone"]; ?>
                                          </td>
                                          
                                          <td>
                                              <?php echo $row["subject"]; ?>
                                          </td>
                                          
                                          <td>
                                               <a href="download.php?file=<?php echo urlencode ($row['cv']); ?>">Download file</a>
                                          </td>
                                          
                                          <td>
                                              <?php echo $row["message"]; ?>
                                          </td>
                                          
                                          <td style="text-align:center"><a onclick="return confirm('Are you sure to delete it ?')" href="delete.php?candidate=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a></td>
                                      </tr>
                                      
                                      <?php
                                          }
                                      };
                                      ?>
        

                                  </tbody>
                            </table>

                      </div><!-- End widget-content -->

                </div><!-- End widget-box -->

              </div>
        </div><!-- End row-fluid -->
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
