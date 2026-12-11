<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (stristr($_SERVER['HTTP_HOST'], 'local') ||
    (substr($_SERVER['HTTP_HOST'], 0, 7) == '192.168')) {$blnLocal = TRUE;} else {$blnLocal = FALSE;}
if ($blnLocal) {
    $strHost = 'localhost';
    $strPort = '8889';
    $strBD = '26_rpni1_P2_gustavo';
    $strUser = 'root';
    $strPassword = 'root';
} else {
    $strHost = 'timunix3.csfoy.ca';
    $strPort = '3306';
    $strBD = '26_rpni1_P2_gustavo';
    $strUser = '26_pwem_gustavo';
    $strPassword = '2544328*T1m';
}
// Data Source Name
$strDsn = 'mysql:dbname=' . $strBD .';host=' . $strHost .';port=' . $strPort .';charset=utf8mb4';

$pdoConnexion = new PDO($strDsn, $strUser, $strPassword);
$pdoConnexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdoConnexion->exec("SET lc_time_names = 'fr_CA'");
?>