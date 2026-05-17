<?php
include "config.php" ;

if(isset($_POST['btn_modifier'])){
     $id = $_POST['id'];
     $nom = $_POST ['n1'];
     $prenom= $_POST ['n2'];
     $adresse = $_POST ['n3'];
      
      $tache_edit = "UPDATE `formule` SET `nom` = '$nom', `prenom` = '$prenom', `adresse` = '$adresse' WHERE `formule`.`id` = $id";

      $resultat_up = mysqli_query($connection,$tache_edit);

      if($resultat_up){
        header("location:../index.php");
      }
}