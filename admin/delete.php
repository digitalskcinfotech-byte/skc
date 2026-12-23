<?php

// database include 
require("db/db.php");

if( isset($_REQUEST["action"]) && $_REQUEST["action"]=="delete" )
{
    $contact_id    = $_REQUEST["id"]; 
    $del_query = "DELETE FROM `contact` WHERE id='$contact_id'";
  //  die($del_query);
    $run = mysql_query($del_query);
    if(isset($run))
    {
        header("location:contact.php?action=Data Successfully Deleted");   
        exit(); 
    }
}
      
?>