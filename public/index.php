<?php

$niveau = '';

ini_set('display_errors',1); //Permet de voir les erreurs PHP et le no de ligne concerné

// Verifier si l'exécution se fait sur le serveur de développement (local) ou celui de la production:
if (stristr($_SERVER['HTTP_HOST'], 'local') || (substr($_SERVER['HTTP_HOST'], 0, 7) == '192.168')) {
    $blnLocal = TRUE;
} else {
    $blnLocal = FALSE;
}

// Selon l'environnement d'exécution (développement ou production)
if ($blnLocal) {
    $strHost = 'localhost;port=8889';
    $strBD='26_rpni1_P2_gustavo';
    $strUser = 'root';
    $strPassword= 'root';

} else {
    $strHost = 'timunix3.cegep-ste-foy.qc.ca';
    $strBD='26_pwem2_OFF';
    $strUser = '26_pwem2_OFF';
    $strPassword = '26_pwem2_OFF_mdp+!2';
}

//Data Source Name pour l'objet PDO
$strDsn = 'mysql:dbname='.$strBD.';host='.$strHost;

//Tentative de connexion
$pdoConnexion = new PDO($strDsn, $strUser, $strPassword);
//Changement d'encodage de l'ensemble des caractères pour UTF-8
$pdoConnexion->exec("SET CHARACTER SET utf8");
$pdoConnexion->exec("SET lc_time_names = 'fr_CA'");
//Pour obtenir des rapports d'erreurs et d'exception avec errorInfo()
$pdoConnexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//$pdoConnexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);

$strRequete = "SELECT t_liste.nom_liste, t_couleur.nom_couleur_fr,t_couleur.hexadecimale ,t_liste.id_liste, t_liste.id_couleur, t_utilisateur.id_utilisateur 
FROM t_liste
INNER JOIN t_couleur
ON t_liste.id_couleur = t_couleur.id_couleur
INNER JOIN t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur
ORDER BY t_liste.id_liste";

$pdosResultat = $pdoConnexion->query($strRequete);

$arrListes = array();
for ($cpt = 0; $ligne = $pdosResultat->fetch(); $cpt++) {
	$arrListes[$cpt]['nom_liste'] = $ligne['nom_liste'];
    $arrListes[$cpt]['id_liste'] = $ligne['id_liste'];
    $arrListes[$cpt]['id_couleur'] = $ligne['id_couleur'];
    $arrListes[$cpt]['id_utilisateur'] = $ligne['id_utilisateur'];
    $arrListes[$cpt]['nom_couleur_fr'] = $ligne['nom_couleur_fr'];
    $arrListes[$cpt]['hexadecimale'] = $ligne['hexadecimale'];
}
$pdosResultat->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Liste</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Accueil</h1>
    <form action="index.php" method="GET">
        <input type="submit" value="Ajouter une tâche">
    </form>
    <ul class="liste">
        <? for ($cpt = 0; $cpt < count($arrListes); $cpt++) {
           echo '<li style="border-left: 10px solid #' . $arrListes[$cpt]['hexadecimale'] .';"><a href="#">' . $arrListes[$cpt]['nom_liste'] . '</a> <br> <input type="submit" value="Modifier"> <br> <input type="submit" value="Supprimer"> </li><br>';
        } ?>
    </ul>
    <form action="index.php" method="GET">
        <input type="submit" value="Supprimer une tâche">
    </form>
    </main>
</body>
</html>