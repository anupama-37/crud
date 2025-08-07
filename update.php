<?php
include "config.php";

$id = $_POST['id'];
$first_name=$_POST['first_name'];
$last_name=$_POST['last_name'];
$email=$_POST['email'];
$phone=$_POST['phonenumber'];

if (!empty($first_name) && !empty($last_name) &&!empty($email) &&!empty($phone) && !empty($id)) {
    $sql = "UPDATE crud_table SET FIRST_NAME='$first_name',LAST_NAME='$last_name', EMAIL='$email',PHONE='$phone' WHERE id='$id'";

    if ($con->query($sql)) {
        echo "true";
    } else {
        echo "Error updating record: " . $con->error;
    }
} else {
    echo "Missing parameters";
}
?>
