<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription aux Activités</title>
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

        .inscription {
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
    <script src="JavaScriptActGen.js"></script>
</head>
<body>
    <header>
        <h1>Inscription aux Activités</h1>
    </header>

    <div class="inscription">
        <?php
            $dsn = 'mysql:host=localhost;dbname=projetactivite;charset=UTF8';
            $username = 'root';
            $password = '';
            $dbh = new PDO($dsn, $username, $password) or die("Pb de connexion !");

            if (isset($_POST['enregistrer'])) {
                $activitegenerique = $_POST['activitegenerique'];
                $typeactivite = $_POST['typeactivite'];
                $mail = $_POST['email'];
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];
                $telephone = $_POST['telephone'];

                if (!empty($activitegenerique) && !empty($typeactivite) &&
                    !empty($mail) && !empty($nom) && !empty($prenom) && !empty($telephone)) {

                    $requete = $dbh->prepare('INSERT INTO inscription(activitegenerique, typeact, email, nom, prenom, telephone) VALUES(:activitegenerique, :typeactivite, :email, :nom, :prenom, :telephone)');
                    $requete->bindValue(':activitegenerique', $activitegenerique);
                    $requete->bindValue(':typeactivite', $typeactivite);
                    $requete->bindValue(':email', $mail);
                    $requete->bindValue(':nom', $nom);
                    $requete->bindValue(':prenom', $prenom);
                    $requete->bindValue(':telephone', $telephone);
                    $result = $requete->execute();

                    if ($result) {
                        echo "<script type='text/javascript'>alert('L\'inscription a été effectuée avec succès.');</script>";
                    } else {
                        echo "<p style='color:red; text-align:center;'>Erreur lors de l'inscription.</p>";
                    }
                } else {
                    echo "<p style='color:red; text-align:center;'>Tous les champs sont requis.</p>";
                }
            }
        ?>

        <form action="" method="post">
            <fieldset>
                <legend>Formulaire d'inscription</legend>
                <table>
                    <tr>
                        <td>Activité Générique</td>
                        <td>
                            <select onchange="gettypeact(this.value);" name="activitegenerique" id="activitegenerique" required>
                                <option value=""> Sélectionnez une activité générique </option>
                                <?php
                                $requete1 = $dbh->query('SELECT DISTINCT activitegenerique FROM typeactivite');
                                while ($listActGen = $requete1->fetch()) { ?>
                                    <option value="<?php echo $listActGen['activitegenerique']; ?>"><?php echo $listActGen['activitegenerique']; ?></option>
                                <?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Type d'activité</td>
                        <td>
                            <select name="typeactivite" id="typeactivite" required>
                                <option value=""> Sélectionnez un type d'activité </option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>E-mail</td>
                        <td><input type="email" name="email" id="email" required></td>
                    </tr>
                    <tr>
                        <td>Nom</td>
                        <td><input type="text" name="nom" id="nom" required></td>
                    </tr>
                    <tr>
                        <td>Prénom</td>
                        <td><input type="text" name="prenom" id="prenom" required></td>
                    </tr>
                    <tr>
                        <td>Téléphone</td>
                        <td><input type="text" name="telephone" id="telephone" required></td>
                    </tr>
                    <tr>
                        <td><input type="reset" name="effacer" id="Effacer"></td>
                        <td><input type="submit" name="enregistrer" id="Enregistrer"></td>
                    </tr>
                </table>
            </fieldset>
        </form>
    </div>
    <a href="PageAccueil.php" class="btn-retour">Retour à l'accueil</a>
    <footer>
        <p> 2024 - Activités Entre Particuliers. </p>
    </footer>
</body>
</html>
