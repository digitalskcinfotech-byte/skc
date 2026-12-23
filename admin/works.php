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
<html>
<form method="post" enctype="multipart/form-data">
<DIV>Works Image </DIV>
<input type="file" name="image" >
<DIV>Site Link</DIV>
<input type="text" name="link" >

<BR>
<input type="submit" name="submit" value="submit">
</form>
</html>