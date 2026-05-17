<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Lead Dashboard - Luxury</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="dashboard-container container-fluid py-5 px-3 px-md-5">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-5 gap-4">
            <div class="header-title">
                <h1 class="display-6 d-flex align-items-center gap-2">
                    <span class="luxury-star">✦</span> Admin Lead Dashboard
                </h1>
                <p class="text-uppercase tracking-wider subtitle-text">Édition des enregistrements</p>
            </div>
            
            <button class="btn btn-luxury d-flex align-items-center gap-2 px-4 py-2" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                <span class="plus-icon">+</span> AJOUTER ENREGISTREMENT
            </button>
            <!-- Modal -->
        <div class="modal fade" id="addLeadModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> Ajouter Enregistrement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="include/insert.php" method="POST" >
                        <div class="form-group">
                            <label for="" class="form-label">Nom :</label>
                            <input type="text" class="form-control" name = "n1">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Prenom :</label>
                            <input type="text" class="form-control" name = "n2">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Addresse :</label>
                            <input type="text" class="form-control" name = "n3">
                        </div>
                        
                        <div class="modal-footer">
                            
                            <button type="submit" class="btn btn-luxury py-2.5 text-uppercase tracking-wide font-semibold" name="btn_insert">Inserer</button>
                        </div>

                    </form>
                </div>
                </div>
            </div>
        </div>
        </div>

      

        <div class="registry-container">
            <div class="registry-header px-4 py-3">
                <h2 class="text-uppercase m-0">Registre des Leads</h2>
            </div>
            <div class="table-responsive">
                <table class="table luxury-table m-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">NOM</th>
                            <th scope="col">PRÉNOM</th>
                            <th scope="col">ADRESSE</th>
                            <th scope="col" class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>

                    <!--  selection -->
            <?php 
                include "include/config.php" ;

                $tache_select = "SELECT * FROM `formule`" ;
                $result = mysqli_query($connection, $tache_select) ;

                while($row = mysqli_fetch_assoc($result)) {

            ?>
                        <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['nom'] ?></td>
                    <td><?php echo $row['prenom'] ?></td>
                    <td><?php echo $row['adresse'] ?></td>
                    <td scope="col" class="text-end">
                        <a href="include/delete.php?identite=<?= $row['id']?>"  class="btn btn-luxury py-2.5 text-uppercase tracking-wide font-semibold"> Supprimer </a>
                        <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-luxury py-2.5 text-uppercase tracking-wide font-semibold"> Modifier </a>

                    </td>
                </tr>
                <?php } ?>
            </tbody>
                </table>
                
            </div>
        </div>
    </div>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation simple 3la l-formulaire liy l-hifd
        document.getElementById('leadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Lead enregistré avec succès ! (Backend ready)');
            bootstrap.Modal.getInstance(document.getElementById('addLeadModal')).hide();
            this.reset();
        });
    </script>
</body>
</html>