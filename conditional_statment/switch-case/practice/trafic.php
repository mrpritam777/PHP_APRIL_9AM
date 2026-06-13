<?php

$light = "red";

switch($light){

    case "red":
        echo "Stop";
        break;

    case "yellow":
        echo "Ready";
        break;

    case "green":
        echo "Go";
        break;

    default:
        echo "Invalid Signal";
}

?>