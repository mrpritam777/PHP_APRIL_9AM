<?php

$category = "shop";

switch($category){

    case "home":
        echo "Home Bill";
        break;

    case "shop":
        echo "Shop Bill";
        break;

    case "company":
        echo "Company Bill";
        break;

    default:
        echo "Invalid Category";
}

?>