<?php
$servername = "localhost";
$root = "root";
$username = "";
$conn = mysqli_connect($servername, $root,$username, "herald_db");
if(!$conn){
    die("Connection failed" .mysqli_connect_error());
}