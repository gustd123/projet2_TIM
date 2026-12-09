<?php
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

?>
