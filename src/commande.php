<?php
require_once __DIR__ .'/../config.php';
function getAllCommandes($pdo,?int $limit = null):array{
    $sql="SELECT * FROM commande
    ORDER BY date_commande DESC;";
    $sql="SELECT 
            c.id_commande,
            c.date_commande,
            c.statut,
            cl.nom AS client,
            SUM(lc.quantite) AS articles,
            SUM(lc.quantite * lc.prix_unitaire) AS total
        FROM commande c
        INNER JOIN client cl ON cl.id = c.client_id
        INNER JOIN ligne_commande lc ON lc.id_commande = c.id_commande
        GROUP BY c.id_commande, c.date_commande, c.statut, cl.nom
        ORDER BY c.date_commande DESC, c.id_commande DESC";

    if ($limit !== null) {
        $sql .= " LIMIT " . $limit;
    }
    $stmt=$pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>