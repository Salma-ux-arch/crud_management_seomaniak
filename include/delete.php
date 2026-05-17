<?php 

include "config.php" ;

$id_user = $_GET['identite'] ;

$tache_delete = "DELETE FROM `formule` WHERE `id` = $id_user" ;
$result_delete = mysqli_query($connection, $tache_delete) ;

if($result_delete) {
    header("location:../index.php") ;
}