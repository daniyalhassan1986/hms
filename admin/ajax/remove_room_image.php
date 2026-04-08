<?php
require_once('../../inc/connect.php');
require_once('../essentials.php');

$id     = $_POST['id'];


if(isset($_POST['remove_single'])){
    $img = $_POST['img'];
    $id  = intval($id);

    if(delete_image($img, UPLOAD_IMAGE_PATH.ROOMS_FOLDER)){
        $sql = "DELETE FROM `room_images` WHERE `id` = $id";
        if(mysqli_query($conn, $sql)){
            echo alert('Image deleted successfully', 'success');
        }else{
            echo alert('Could not delete image record', 'danger');
        }
    }
    else{
        echo alert('Could not delete image file', 'danger');
    }
}

else{

    $id = intval($id);

    $sql = "SELECT * FROM `room_images` WHERE `room_id` = $id";
    $result = mysqli_query($conn, $sql);
    $flag = true;

    // DELETING THE IMAGES
    if(mysqli_num_rows($result) > 0){
        while($img_row = mysqli_fetch_assoc($result)){
            if(!delete_image($img_row['image'], UPLOAD_IMAGE_PATH.ROOMS_FOLDER)){
                $flag = false;
            }
        }
    }

    // DELETING THE OTHER DATA (ROOMS, FACILITIES, FEATURES)
    if($flag){

        mysqli_query($conn, "DELETE FROM `room_images` WHERE `room_id` = $id");
        mysqli_query($conn, "DELETE FROM `room_features` WHERE `room_id` = $id");
        mysqli_query($conn, "DELETE FROM `room_facilities` WHERE `room_id` = $id");

        $sql = "DELETE FROM `rooms` WHERE `id` = $id";
        if(mysqli_query($conn, $sql)){
            echo alert('Room deleted successfully', 'success');
        }
        else{
            echo alert('Room could not be deleted', 'danger');
        }
    }
    else{
        echo alert('Some images could not be removed', 'danger');
    }
}

?>