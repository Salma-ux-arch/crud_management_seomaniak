<?php
include "include/config.php";
$id_update =$_GET['id'];

$tache_select_modification = "SELECT * FROM `formule` WHERE `id` = $id_update";
$data = mysqli_query($connection,$tache_select_modification);

$row =mysqli_fetch_assoc($data);


?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
  </head>
  <body class="bd">
    <h1 class="btn btn-luxury py-2.5 text-uppercase tracking-wide font-semibold">Modification</h1>
          <form action="include/edit.php" method="POST" class="form-control text-dark w-100 p-4" style="max-width: 500px;" >
                          <div class="modal-body">
                        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
                        <div class="form-group">
                            <label for="" class="form-label">Nom :</label>
                            <input type="text" class="form-control" name = "n1" value="<?php echo $row['nom']?>">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Prenom :</label>
                            <input type="text" class="form-control" name = "n2" value="<?php echo $row['prenom']?>" >
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Addresse :</label>
                            <input type="text" class="form-control" name = "n3"value="<?php echo $row['adresse']?>" >
                        </div><br>
                        
                        <div class="modal-footer">
                            
                            <button type="submit" class="btn btn-luxury py-2.5 text-uppercase tracking-wide font-semibold" name="btn_modifier">modifier</button>
                        </div>

                    
                </div>

                    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>