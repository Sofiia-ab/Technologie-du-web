<?php
$dsn = 'mysql:host=localhost;dbname=projetactivite;charset=UTF8';
$username = 'root';
$password = '';

$dbh = new PDO($dsn, $username, $password);

if (!empty($_POST["activitegenerique"])) {
    $requete1 = $dbh->prepare("SELECT typeactivite FROM typeactivite WHERE activitegenerique = ?");
    $requete1->execute([$_POST["activitegenerique"]]);

    echo '<option value="">Choisir type d\'activité</option>';
    while ($listActGen = $requete1->fetch()) {
        echo '<option value="' . $listActGen['typeactivite'] . '">' . $listActGen['typeactivite'] . '</option>';
    }
}
?>
