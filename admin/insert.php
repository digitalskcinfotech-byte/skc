<?php

// database include 
require("db/db.php");

// ###### ******* // Insert Contact Form // ******* #######

if( isset($_REQUEST["submit"]) && $_REQUEST["submit"]=="Submit" )
{
    $name    = $_REQUEST["name"];
    $email   = $_REQUEST["email"];    
    $subject = $_REQUEST["subject"];
    $message = $_REQUEST["message"];
    
    $inst_query = "INSERT INTO `contact`(name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
   // die($inst_query);
    $inst_query_run = mysql_query($inst_query);
    
    if($inst_query_run)
    {
        header("location:../contact.php?action=Data Successfully Submitted");   
        exit(); 
    }   
    
}


// ###### ******* // Insert Career Form // ******* #######

if( isset($_REQUEST["send"]) && $_REQUEST["send"]=="Submit" )
{
    $name    = $_REQUEST["name"];
    $email   = $_REQUEST["email"];    
    $phone   = $_REQUEST["phone"];    
    $subject = $_REQUEST["subject"];
    $message = $_REQUEST["message"];
    
    // file 
    $cv_name           = $_FILES["cv"]["name"];
    $cv_tempName       = $_FILES["cv"]["tmp_name"];
    
    // move file    
    move_uploaded_file($cv_tempName, "CV/$cv_name");
    
    // insert query
    $query = "INSERT INTO `career`(name, email, phone, subject, message, cv) VALUES ('$name', '$email', '$phone', '$subject', '$message', 'CV/$cv_name')";
    
   // die($query);
    
    if( mysql_query($query) )
    {
       header("location:../career.php?action=Data Successfully Submitted");    
        exit(); 
    }
    
}

?>