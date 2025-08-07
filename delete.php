<?php
include "config.php";
$id=$_POST['id'];
$sql="delete from crud_table where ID=$id;";
if($con ->query($sql))
{
    echo "true";
}
else{
    echo "false";
}
?>