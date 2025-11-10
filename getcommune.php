<?php
$dsn = 'mysql:host=localhost;dbname=projetactivite;charset=UTF8';
$username = 'root';
$password = '';

$dbh = new PDO($dsn, $username, $password);

if (!empty($_POST["typeactivite"])) {
    $requete1 = $dbh->prepare("SELECT commune FROM activite WHERE typeactivite = ?");
    $requete1->execute([$_POST["typeactivite"]]);

    echo '<option value="">Choisir une commune</option>';
    while ($listCommune = $requete1->fetch()) {
        echo '<option value="' . $listCommune['commune'] . '">' . $listCommune['commune'] . '</option>';
    }
}
?>