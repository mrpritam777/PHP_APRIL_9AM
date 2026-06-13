<?php

$group = "adult";

switch($group){

    case "child":
        echo "Age below 13";
        break;

    case "teen":
        echo "Age 13 to 19";
        break;

    case "adult":
        echo "Age 20+";
        break;

    default:
        echo "Invalid Group";
}

?>