<?php
require('admin/essentials.php');
require('inc/connect.php');


if(session_status() === PHP_SESSION_NONE) { session_start(); }
session_destroy();

redirect('index.php');
