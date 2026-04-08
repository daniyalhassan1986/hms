<?php 

require_once('../connect.php');
require_once('../../admin/essentials.php');

date_default_timezone_set('Asia/Karachi');

if(session_status() === PHP_SESSION_NONE) { session_start(); }

$room_id = intval($_SESSION['room_data']['id']);
if(isset($_POST['pay_now'])){
    $user_id   = intval($_SESSION['u_id']);
    $order_id  = 'ORD-'.mt_rand(1111, 9999);
    $check_in  = mysqli_real_escape_string($conn, $_POST['checkin']);
    $check_out = mysqli_real_escape_string($conn, $_POST['checkout']);

    // Final availability check at booking time to prevent race conditions
    $qty_query = mysqli_query($conn, "SELECT quantity FROM `rooms` WHERE `id` = $room_id AND `status` = 1");
    $qty_info  = mysqli_fetch_assoc($qty_query);
    $quantity  = $qty_info ? intval($qty_info['quantity']) : 0;

    $booked_query = mysqli_query($conn, "SELECT COUNT(*) AS booked FROM `booking_order`
        WHERE `room_id` = $room_id
        AND `booking_status` = 'active'
        AND `check_in`  < '$check_out'
        AND `check_out` > '$check_in'");
    $booked_info  = mysqli_fetch_assoc($booked_query);
    $booked_count = $booked_info ? intval($booked_info['booked']) : 0;

    if(($quantity - $booked_count) <= 0){
        alert('Sorry, this room was just booked by someone else. Please choose different dates or another room.', 'danger');
        exit;
    }

    $sql = mysqli_query($conn, "INSERT INTO `booking_order`(`user_id`, `room_id`, `check_in`, `check_out`, `order_id`)
            VALUES ($user_id, $room_id, '$check_in', '$check_out', '$order_id')");

    if($sql){
        $booking_id = mysqli_insert_id($conn);
        $_SESSION['booking_id'] = $booking_id;
        $room_name  = mysqli_real_escape_string($conn, $_SESSION['room_data']['name']);
        $room_price = floatval($_SESSION['room_data']['price']);
        $room_total = floatval($_SESSION['room_data']['total']);
        $user_name  = mysqli_real_escape_string($conn, $_POST['confirm_name']);
        $contact    = mysqli_real_escape_string($conn, isset($_POST['confirm_contact']) && $_POST['confirm_contact'] != '' ? $_POST['confirm_contact'] : $_SESSION['u_contact']);
        $address    = mysqli_real_escape_string($conn, $_POST['confirm_address']);

        $sql2 = "INSERT INTO `booking_details`(`booking_id`, `room_name`, `price`, `total`, `user_name`, `contact`, `address`)
                 VALUES ('$booking_id', '$room_name', '$room_price', '$room_total', '$user_name', '$contact', '$address')";

        if (mysqli_query($conn, $sql2)) {
            alert('Your Room has been booked successfully!', 'success');
        } else {
            alert('SERVER DOWN', 'danger');
        }

    }else{
        alert("Please try again in a while", 'danger');
    }


}

?>
