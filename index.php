<?php
/**
 * Haal de inloggegevens op uit het bestand config.php
 */
include('config/config.php');

/**
 * We gaan een data-sourcenamestring maken waarin alle benodigde gegevens 
 * staan die nodig zijn om een verbinding te maken met de database
 */
$dsn = "mysql:host=$dbHost;
        dbname=$dbName;
        charset=UTF8";

        /**
         * Maak een nieuw PDO-Object zodat we een verbinding kunnen maken
         * Met de mysql-server en database
         */
        $pdo = new PDO($dsn, $dbUser, $dpPass);

        /**
         * Maak een select-query die alle gegevens uit de tabel
         * HoogsteAchtbaanVanEuropa haalt. Sorteer op hoogte aflopend
         */
        $sql = "SELECT HAVE.Id
                        ,HAVE .Achtbaan
                        ,HAVE .Pretpark
                        ,HAVE .Land
                        ,HAVE .Topsnelheid
                        ,HAVE .Hoogte
                        ,DATE_FORMAT(HAVE.Bouwjaar, '%d-%m-%Y')   AS Bouwjaar
                        FROM    HoogsteAchtbaanVanEuropa    AS  HAVE
                        ORDER BY HAVE.Hoogte DESC";
        

                 /**
                     * Met de method prepare van het PDO-Object maak je de sql query
                     * klaar voor het PDO-Object om uitgevoerd te worden. De geprepareerde
                     * sql query stoppen we in een variebele $statement
                    */   
                 $statement = $pdo->prepare($sql);

            /**
             * We voeren nu de geprepareerde sql query op de database
             */
            $statement->execute();

            /**
             * Haal de geselecteerde records binnen als een array van objecten
             * en stop deze in de variabele $result
             */
            $result = $statement->fetchAll(PDO::FETCH_OBJ);

            // Toon de geselecteerde data uit de database
           // var_dump($result);
        ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crud-Basics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
     </head>
     <body>
        <div class="container mtr-3">

            <div class="row justify-content-center">
                <div class="col-10">
                    <h3>Hoogste achtbanen van Europa</h3>
                </div>
             </div>    
    
             <div class="row justify-content-center my 3">
                <div class="col-10"><h6>Nieuwe achtbaan <a href="./create.php"><i class="bi bi-plus-square text-danger"></i></i></a></h5></div>
                </div>
                <table class="table table-striped table-hover">
                          <thead>
                        <th>Naam Achtbaan</th>
                        <th>Naam Pretpark</th>
                        <th>Land</th>
                        <th>Topsnelheid (km/u)</th>
                        <th>Hoogte (m)</th>
                        <th>Bouwjaar</th>
                        <th>Wijzig</th>
                        <th>Verwijder</th>
                        </thead>
                        <tbody> 
                         <?php foreach ($result as $rollercoaster):?> 
                        <tr>
                                    <td><?= $rollercoaster->Achtbaan; ?></td>
                                    <td><?= $rollercoaster->Pretpark; ?></td>
                                    <td><?= $rollercoaster->Land; ?></td>
                                    <td>    class="text-center"><?= $rollercoaster->Topsnelheid; ?></td>
                                    <td>    class="text-center"><?= $rollercoaster->Hoogte; ?></td>
                                    <td><?= $rollercoaster->Bouwjaar; ?></td>
                                    <td class='text-center'>
                                        <a href="update.php?id-<?= $rollercoaster->Id; ?>">
                                            <i class="bi bi-x-square text-danger"></i>
                         </a>
                         </td>
                                   
                                  <td class='text-center'>
                                        <a href="delete.php?id-<?= $rollercoaster->Id; ?>">
                                            <i class="bi bi-x-square text-danger"></i>
                         </a>
                         </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                     </table>
                  </div>
              </div>
            </div>
        
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
                 </script>
              </body>
          </html>
    
