<?php

$role = "admin";

switch($role){

    case "admin":
        echo "Admin Dashboard";
        break;

    case "user":
        echo "User Dashboard";
        break;

    case "developer":
        echo "Developer Dashboard";
        break;

    default:
        echo "Access Denied";
}

?>