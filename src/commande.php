<?php
require_once __DIR__ .'/../config.php';
function getAllCommandes($pdo):array{
    $sql="SELECT * FROM commande
    ORDER BY date_commande DESC;";
    $sql="SELECT c.id_commande,c.date_commande,c.statut, SUM(lc.quantite) AS articles,SUM(lc.quantite * lc.prix_unitaire) AS total,cl.nom as client from plante p
          inner join ligne_commande lc 
          on lc.id_plante=p.id 
          inner join commande c 
          on lc.id_commande=c.id_commande 
          inner join client cl 
          on cl.id=c.client_id
          GROUP BY c.id_commande, c.date_commande, c.statut, cl.nom
          ORDER BY c.date_commande DESC;";
    $stmt=$pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>