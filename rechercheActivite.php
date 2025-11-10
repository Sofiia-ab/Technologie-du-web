<!DOCTYPE html>  
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Activités</title>
    <link rel="shortcut icon" href="logo.png">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            color: #333;
            background: #f4f4f4;
        }

        header {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px 0;
        }

        header h1 {
            margin: 0;
            font-size: 2.5em;
        }

        .rechercher {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        fieldset {
            border: none;
            padding: 0;
        }

        legend {
            font-size: 1.8em;
            color: #3498db;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }

        table td {
            padding: 10px;
            font-size: 1.1em;
        }

        table td:first-child {
            text-align: right;
            font-weight: bold;
            color: #555;
        }

        table input, table select {
            width: 90%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }

        table input[type="submit"], table input[type="reset"] {
            width: auto;
            padding: 10px 20px;
            background: #1abc9c;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        table input[type="submit"]:hover, table input[type="reset"]:hover {
            background: #16a085;
        }

        footer {
            text-align: center;
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            font-size: 0.9em;
            margin-top: 30px;
        }

        .btn-retour {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            transition: background 0.3s ease;
            text-align: center;
        }

        footer a {
            color: #1abc9c;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="JavaScriptCommune.js"></script>
</head>
<body>
    <header>
        <h1>Liste des Activités</h1>
    </header>

    <div class="rechercher">
        <?php
            $dsn = 'mysql:host=localhost;dbname=projetactivite;charset=UTF8';
            $username = 'root';
            $password = '';
            $dbh = new PDO($dsn, $username, $password) or die("Pb de connexion !");
            
            $query = "SELECT * FROM activite";
            $condition = []; // liste vide qui va contenir les conditions de recherche à ajouter à la requête
            $param = []; // tableau vide qui va contenir les valeurs à utiliser dans la requête pour remplacer les paramètres
            
            if (isset($_GET['rechercher'])) { 
                if (!empty($_GET['typeactivite'])) {
                    $condition[] = "typeactivite = :typeactivite";
                    $param[':typeactivite'] = $_GET['typeactivite'];
                }

                if (!empty($_GET['commune'])) {
                    $condition[] = "commune = :commune";
                    $param[':commune'] = $_GET['commune'];
                }

                if (!empty($_GET['datedebut'])) {
                    $condition[] = "date >= :datedebut";
                    $param[':datedebut'] = $_GET['datedebut'];
                }

                if (!empty($_GET['datefin'])) {
                    $condition[] = "date <= :datefin";
                    $param[':datefin'] = $_GET['datefin'];
                }

                if (!empty($condition)) {
                    $query .= " WHERE " . implode(" AND ", $condition);
                }

                echo $query;

                // Préparation et exécution de la requête
                $stmt = $dbh->prepare($query);
                $stmt->execute($param);
                $resultat = $stmt->fetchAll();
            } else {
                $resultat = $dbh->query("SELECT * FROM activite")->fetchAll();
            }
        ?>

        <form action="" method="get">
            <fieldset>
                <legend>Recherche d'Activités</legend>
                <table>
                  <tr>
                    <td>Type d'activité</td>
                    <td>
                      <select onchange="getcommune(this.value);" name="typeactivite" id="typeactivite">
                        <option value=""> Sélectionnez un type d'activité </option>
                        <?php
                         $requete1 = $dbh->query('SELECT DISTINCT typeactivite FROM activite');
                         while ($listCommune = $requete1->fetch()) { ?>
                        <option value="<?php echo $listCommune['typeactivite']; ?>"><?php echo $listCommune['typeactivite']; ?></option>
                         <?php } ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>Commune</td>
                    <td>
                      <select name="commune" id="commune">
                        <option value=""> Sélectionnez une commune </option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>Date début</td>
                    <td><input type="date" name="datedebut" id="datedebut"></td>
                  </tr>
                  <tr>
                    <td>Date fin</td>
                    <td><input type="date" name="datefin" id="datefin"></td>
                  </tr>
                  <tr>
                    <td><input type="reset" name="effacer" id="Effacer"></td>
                    <td><input type="submit" name="rechercher" id="rechercher"></td>
                  </tr>
                </table>
            </fieldset>
        </form>
        <div>
            <?php if (!empty($resultat)): ?>
                <ul>
                    <?php foreach ($resultat as $activite): ?>
                        <li><?= $activite['typeactivite'] ?> - <?= $activite['commune'] ?> - <?= $activite['date'] ?> - <?= $activite['descriptif'] ?> - <?= $activite['mail'] ?> - <?= $activite['idActivite'] ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucune activité trouvée.</p>
            <?php endif; ?>
        </div>
    </div>
    <a href="PageAccueil.php" class="btn-retour">Retour à l'accueil</a>
    <footer>
        <p>2024 Activités Entre Particuliers. Tous droits réservés.</p>
    </footer>
</body>
</html>
