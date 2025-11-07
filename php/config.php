<?php

$connection = mysqli_connect("localhost","root","","solar_system");

if(!$connection){
    die("Failed to connect with database");
    exit();
}