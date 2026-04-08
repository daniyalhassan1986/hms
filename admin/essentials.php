<?php
if(defined('SITE_URL')) return; // Guard: prevent re-inclusion

// Dynamically detect the base URL and paths so the project works
// regardless of where it is deployed on the server.
$_ess_admin_dir = str_replace('\\', '/', __DIR__);
$_ess_base_dir  = dirname($_ess_admin_dir);
$_ess_doc_root  = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
$_ess_base_path = str_replace($_ess_doc_root, '', $_ess_base_dir);
$_ess_base_path = rtrim($_ess_base_path, '/') . '/';
$_ess_protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_ess_host      = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

define('SITE_URL', $_ess_protocol . '://' . $_ess_host . $_ess_base_path);
define('ABOUT_IMG_PATH', SITE_URL.'images/about/');
define('FACILITIES_IMG_PATH', SITE_URL.'images/facilities/');
define('CAROUSEL_IMG_PATH', SITE_URL.'images/carousel/');
define('ROOMS_IMG_PATH', SITE_URL.'images/rooms/');
define('USER_IMG_PATH', SITE_URL.'images/user/');
define('UPLOAD_IMAGE_PATH', $_ess_base_dir . '/images/');
define('ABOUT_FOLDER', 'about/');
define('FACILITIES_FOLDER', 'facilities/');
define('CAROUSEL_FOLDER', 'carousel/');
define('ROOMS_FOLDER', 'rooms/');
define('USER_FOLDER', 'user/');
require_once(dirname(__DIR__) . '/config/secret-keys.php');
define('EMAIL_FROM', 'championarenaofficial@gmail.com');
define('EMAIL_SUBJECT', 'HBS SUPPORT TEAM');

require_once(__DIR__ . '/filter.php');

function alert($msg, $type){
    echo $alert = <<< alert
                        <div class="alert alert-$type alert-dismissible fade show" role="alert" id="alert_custom">
                            <strong>$msg!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    alert;    
}

function remove_alert(){
    
}

function redirect($url){
    echo "<script>
            window.location.href = '$url';
        </script>";
}

function login(){
    if(session_status() === PHP_SESSION_NONE) { session_start(); }
    if(!(isset($_SESSION['admin']) && $_SESSION['admin'] == true)){
        echo "<script>
            window.location.href = 'index.php';
        </script>";
    }
}

function uploadImage($image, $folder){
    $valid_mime = ['image/jpg', 'image/png', 'image/jpeg'];
    $img_mime   = $image['type'];
    
    // EXTENSIONS
    if(!in_array($img_mime, $valid_mime)){
        return "inv_type"; 
    }
    // IMAGE SIZE
    elseif($image['size']/(1024*1024) > 2){
        return "inv_size";
    }else{
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $image_name = 'img-'.time().'.'.$ext;
        $img_path   = UPLOAD_IMAGE_PATH.$folder.$image_name;
        if(move_uploaded_file($image['tmp_name'], $img_path)){
            return $image_name;
        }else{
            return "inv_upload";
        }
    }

}

function uploadSVGImage($image, $folder){
    $valid_mime = ['image/svg+xml'];
    $img_mime   = $image['type'];
    
    // EXTENSIONS
    if(!in_array($img_mime, $valid_mime)){
        return "inv_type"; 
    }
    // IMAGE SIZE
    elseif($image['size']/(1024*1024) > 2){
        return "inv_size";
    }else{
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $image_name = 'img-'.time().'.'.$ext;
        $img_path   = UPLOAD_IMAGE_PATH.$folder.$image_name;
        if(move_uploaded_file($image['tmp_name'], $img_path)){
            return $image_name;
        }else{
            return "inv_upload";
        }
    }

}

function delete_image($image, $folder){
    
    $img = $folder.$image;
    if(unlink($img)){
        return true;
    }
    else{
        return false;
    }
}


function uploadUserImage($image, $folder){
    $valid_mime = ['image/jpg', 'image/png', 'image/jpeg'];
    $img_mime   = $image['type'];
    
    // EXTENSIONS
    if(!in_array($img_mime, $valid_mime)){
        return "inv_type"; 
    }
    // IMAGE SIZE
    elseif($image['size']/(1024*1024) > 5){
        return "inv_size";
    }
    else{
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $image_name = 'img-'.time().'.jpg';
        $img_path   = UPLOAD_IMAGE_PATH.$folder.$image_name;
        if(move_uploaded_file($image['tmp_name'], $img_path)){
            return $image_name;
        }else{
            return "inv_upload";
        }
    }

}


?>

