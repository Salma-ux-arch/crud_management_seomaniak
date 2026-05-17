<?php 

include "config.php" ;

if(isset($_POST['btn_insert'])) {

    $nom = $_POST['n1'] ;
    $prenom = $_POST['n2'] ;
    $adresse = $_POST['n3'] ;

    if(empty($nom) AND empty($prenom) AND empty($adresse)) {
        echo "remplir tous les champs" ;
    }
    else {
        $tache_insert = "INSERT INTO `formule` (`nom`, `prenom`, `adresse`) VALUES ('$nom', '$prenom', '$adresse')" ;
        $result = mysqli_query($connection, $tache_insert) ;

        if($result) {
            header("location:../index.php") ;
        }
    }

}