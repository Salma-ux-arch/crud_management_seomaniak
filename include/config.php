<?php

$host = "localhost";
$user = "root" ;
$password = "";
$db = "crud_v1";

$connection = mysqli_connect($host,$user,$password,$db);

if(!$connection){
    echo "mochkil f base de donnees";
}