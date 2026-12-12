<?php 
$niveau = '../';

include($niveau . 'assets/inc/config.inc.php');

if (isset($_GET['id_liste'])) {
    $intIdListe = (int)$_GET['id_liste'];
}

$strRequete = "SELECT id_item, item, echeance, est_complete
FROM t_item
INNER JOIN t_liste ON t_item.id_liste = t_liste.id_liste
WHERE t_item.id_liste = " . $intIdListe . "
ORDER BY id_item";

$pdosResultat = $pdoConnexion->query($strRequete);

$arrItems = array();

for ($cpt = 0; $ligne = $pdosResultat->fetch(); $cpt++) {
    $arrItems[$cpt]['id_item'] = $ligne['id_item'];
    $arrItems[$cpt]['item'] = $ligne['item'];
    $arrItems[$cpt]['echeance'] = $ligne['echeance'];
    $arrItems[$cpt]['est_complete'] = $ligne['est_complete'];
}
$pdosResultat->closeCursor();

/////////////////////////////////////////////////
$strRequeteH1 = "SELECT nom_liste, hexadecimale
FROM t_liste
INNER JOIN t_couleur
ON t_liste.id_couleur = t_couleur.id_couleur
WHERE t_liste.id_liste = " . $intIdListe;

$pdosResultatListe = $pdoConnexion->query($strRequeteH1);

$arrListeH1 = array();

for ($cpt = 0; $ligne = $pdosResultatListe->fetch(); $cpt++) {
    $arrListeH1[$cpt]['nom_liste'] = $ligne['nom_liste'];
    $arrListeH1[$cpt]['hexadecimale'] = $ligne['hexadecimale'];
}

$pdosResultatListe->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo '<link rel="stylesheet" href=" ' . $niveau . 'assets/css/styles.css' .' ">'; ?>
    <title>Liste</title>
</head>
<body>
    <header>
        <nav>
            <ul class="nav_principale">
                <?php echo '<li class="item__nav-principale"><a class="logo" href="' . $niveau . 'index.php">GET IT DONE</a></li>';?>
                <?php echo '<li class="item__nav-principale"><a class="lien_nav" href="' . $niveau . 'index.php">Accueil</a></li>';?>
                <li class="icon_nav"><img style="display: block; width: 1.5rem;" src="../assets/images/bell.png"></li>
                <li class="icon_nav"><img style="display: block; width: 1.5rem;" src="../assets/images/user.png"></li>
            </ul>
        </nav>
    </header>
    <main>
    <?php echo '<h1 style="border-left: 10px solid #' . $arrListeH1[0]['hexadecimale'] . '; padding: 1rem;">' . $arrListeH1[0]['nom_liste'] . '</h1>'; ?>
    <ul>
    <?php for ($cpt = 0; $cpt < count($arrItems); $cpt++) { echo '<li>';
    echo '<input type="checkbox" id="item_' . $arrItems[$cpt]['id_item'] . '"';
    if ($arrItems[$cpt]['est_complete'] == 1) {echo 'checked';}
    echo '><label for="item_' . $arrItems[$cpt]['id_item'] . '">'. $arrItems[$cpt]['item'] .'</label></li>';
    }
    ?>
</ul>
    </main>
    <footer>
        <ul>
            <?php echo '<li class="item__nav-principale"><a class="logo" href="' . $niveau . 'index.php">GET IT DONE</a></li>';?>
            <small>Droits d'auteur © 2026 par Gustavo Daniel Zeve.</small>
        </ul>
    </footer>
</body>
</html>