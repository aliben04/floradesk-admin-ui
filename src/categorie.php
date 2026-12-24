<?php
require './../config.php';
function getAllCAtegory (PDO $pdo):array{
    $sql="
    SELECT name_
    FROM categories
    ORDER BY name_ ASC;";
    $stmt= $pdo->query($sql);
    return $stmt->fetchAll();
}