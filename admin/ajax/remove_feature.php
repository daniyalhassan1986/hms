<?php
require_once('../../inc/connect.php');
require_once('../essentials.php');

$id     = $_POST['id'];


$sql = "DELETE FROM `features` WHERE `id` = $id";
if(mysqli_query($conn, $sql)){
    echo alert('deleted successfully', 'danger');
}else{
    echo alert('not deleted', 'danger');
}



?>