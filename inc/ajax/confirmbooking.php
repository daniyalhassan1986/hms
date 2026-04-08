<?php 

require_once('../connect.php');
require_once('../../admin/essentials.php');

date_default_timezone_set('Asia/Karachi');

// echo "Time is ".date('Y-M-d');

if(isset($_POST['check_in'])){
    $status = "";
    $result = "";

    $today_date = new DateTime(date('Y-m-d'));
    $check_in   = new DateTime($_POST['check_in']);
    $check_out  = new DateTime($_POST['check_out']);

    if($check_in == $check_out){
        $result = json_encode(['alert'=> 'Check in and Check out cannot be same', 'status'=>'']);
        echo $result;
        exit;
    }
    elseif($check_in > $check_out){
        $result = json_encode(['alert'=> 'Check in cannot be next days', 'status'=>'']);
        echo $result;

        exit;
    }
    elseif($today_date > $check_out){
        $result = json_encode(['alert'=> 'You cannot check out today', 'status'=>'']);
        echo $result;
        exit;
    }

    else{
        if(session_status() === PHP_SESSION_NONE) { session_start(); }

        $count_days = date_diff($check_in, $check_out)->days;
        $payment    = $count_days * $_SESSION['room_data']['price'];

        // Real availability check: quantity minus overlapping active bookings
        $room_id       = intval($_SESSION['room_data']['id']);
        $check_in_str  = mysqli_real_escape_string($conn, $_POST['check_in']);
        $check_out_str = mysqli_real_escape_string($conn, $_POST['check_out']);

        $room_query = mysqli_query($conn, "SELECT quantity FROM `rooms` WHERE `id` = $room_id AND `status` = 1");
        $room_info  = mysqli_fetch_assoc($room_query);
        $quantity   = $room_info ? intval($room_info['quantity']) : 0;

        $booked_query = mysqli_query($conn, "SELECT COUNT(*) AS booked FROM `booking_order`
            WHERE `room_id` = $room_id
            AND `booking_status` = 'active'
            AND `check_in`  < '$check_out_str'
            AND `check_out` > '$check_in_str'");
        $booked_info  = mysqli_fetch_assoc($booked_query);
        $booked_count = $booked_info ? intval($booked_info['booked']) : 0;

        $avaiable = $quantity - $booked_count;

        $_SESSION['room_data']['total']     = $payment;
        $_SESSION['room_data']['available'] = $avaiable;

        $result = json_encode(['status'=>$avaiable, 'count_days'=>$count_days, 'payment'=>$payment]);

        echo $result;

    }
    
}


if(isset($_POST['del'])){
    $booking_id = intval($_POST['id']);
    $sql = mysqli_query($conn, "UPDATE `booking_order` SET `booking_status` = 'cancelled', `refund` = 0 WHERE `booking_id` = $booking_id");

    if($sql){
        echo alert('Booking cancelled successfully', 'success');
    }
    else{
        echo alert('Could not cancel booking, please try again', 'danger');
    }
}