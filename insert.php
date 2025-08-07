<?php
include "config.php";
$first_name=$_POST['first_name'];
$last_name=$_POST['last_name'];
$email=$_POST['email'];
$phone=$_POST['phonenumber'];
if($first_name!="" && $last_name!="" && $email!="" && $phone!="")
{
$sql="insert into crud_table (FIRST_NAME,LAST_NAME,EMAIL,PHONE) values('$first_name','$last_name','$email','$phone');";

if($con->query($sql))
{
    echo "true";
}
else{
    echo "false";
}
}
?>