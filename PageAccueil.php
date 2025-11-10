<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités Entre Particuliers</title>
    <link rel="shortcut icon" href="logo.png">
    <style> /*CSS*/
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            color: #333;
            background: #f4f4f4;
        }

        /* Section de la bannière */
        .banner {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('rando.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .banner h1 {
            font-size: 3.5em;
            margin: 0;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
        }

        .banner p {
            font-size: 1.5em;
            margin: 20px 0;
            max-width: 800px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
        }

        .banner .btn-container {
            margin-top: 30px;
        }

        .banner a {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px;
            background: #1abc9c;
            color: white;
            text-decoration: none;
            font-size: 1.2em;
            border-radius: 30px;
            transition: background 0.3s ease;
        }

        .banner a:hover {
            background: #16a085;
        }

        /* Section principale */
        .main-section {
            padding: 50px 20px;
            background: white;
            text-align: center;
        }

        .main-section h2 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .main-section p {
            font-size: 1.2em;
            margin-bottom: 40px;
            color: #555;
            max-width: 800px;
            margin: 0 auto;
        }

        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .feature {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .feature h3 {
            font-size: 1.8em;
            margin-bottom: 15px;
            color: #3498db;
        }

        .feature p {
            font-size: 1em;
            color: #777;
            line-height: 1.6;
        }

        .feature a {
            display: inline-block;
            margin-top: 15px;
            color: #1abc9c;
            text-decoration: none;
            font-weight: bold;
        }

        .feature a:hover {
            text-decoration: underline;
        }

        /* Pied de page */
        footer {
            text-align: center;
            padding: 20px;
            background: #2c3e50;
            color: white;
            font-size: 0.9em;
        }

        footer a {
            color: #1abc9c;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Section de la bannière -->
    <div class="banner">
        <h1>Activités Entre Particuliers</h1>
        <p>
            Découvrez des activités passionnantes, rencontrez des personnes partageant vos centres d'intérêt 
            et vivez des expériences uniques. Rejoignez-nous dès maintenant !
        </p>
        <div class="btn-container">
            <a href="inscriptionact.php">Inscription</a>
            <a href="rechercheActivite.php">Recherche</a>
            <a href="ajoutAct">Création</a>
        </div>
    </div>

    <!-- Section principale -->
    <div class="main-section">
        <h2>Pourquoi rejoindre notre plateforme ?</h2>
        <p>
            Notre plateforme connecte des personnes autour d'activités enrichissantes. Que vous souhaitiez découvrir 
            une nouvelle passion, organiser un événement ou simplement rencontrer des gens, nous avons tout ce qu'il faut.
        </p>
        <div class="features">
            <div class="feature">
                <h3>Participer</h3>
                <p>
                Rejoignez une communauté dynamique et rencontrez des personnes partageant les mêmes centres d'intérêt.
                
                </p>
                <a href="inscriptionact.php">Commencer</a>
            </div>
            <div class="feature">
                <h3>Organiser</h3>
                <p>
                    Parcourez les activités proposées par d'autres utilisateurs et trouvez celles qui vous intéressent.
                </p>
                <a href="rechercheActivite.php">Explorer</a>
            </div>
            <div class="feature">
                <h3>Créer</h3>
                <p>
                    Créez vos propres événements et invitez des participants. 
                    Découvrez un moyen simple et amusant d'organiser des activités.
                </p>
                <a href="ajoutAct.php">Voir les membres</a>
            </div>
        </div>
    </div>

    <!-- Pied de page -->
    <footer>
        &copy; 2024 - Activités Entre Particuliers.
    </footer>
</body>
</html>
