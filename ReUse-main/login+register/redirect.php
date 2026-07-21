<?php
session_start();
require_once 'dbconn.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 0;

switch ($role){
    case 1: 
        header("Location: ../basicUser/user.php");
        break;
    case 2:
        header("Location: ../UpcyclingExpert/upcycleExpert.php");
        break;
    case 3:
        header("Location: ../utilityManager_role/utilitymanager_dashboard.php");
        break;
    case 4:
        header("Location: ../donation-coordinator/dono_coor_homepage.php");
        break;
    case 5:
        header("Location: ../community-manager/home.html");
        break;
    
    default:
        header("Location: login.php");
        break;
}

exit();
?>