<?php
require_once __DIR__ .'/plante.php';
require_once __DIR__ .'/../config.php';
$id= filter_input(INPUT_POST,"id",FILTER_VALIDATE_INT);
if($_SERVER['REQUEST_METHOD']!=='POST' && !$id){
    header('Location: plantes.php');
    exit;
}
supprimerPlante($pdo,$id);
header('Location: /../plantes.php');
exit;
?>