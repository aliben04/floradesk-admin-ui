<?php
function getCommande($pdo,int $id){
    $stmt = $pdo->prepare(
        "SELECT c.*, cl.* 
         FROM commande c
         INNER JOIN client cl ON cl.id = c.client_id
         WHERE c.id_commande = ?"
    );
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function getLignes(PDO $pdo, int $id) {
    $stmt = $pdo->prepare(
        "SELECT p.nom,p.image_ ,lc.quantite, lc.prix_unitaire,
                lc.quantite * lc.prix_unitaire AS sous_total
         FROM ligne_commande lc
         INNER JOIN plante p ON p.id = lc.id_plante
         WHERE lc.id_commande = ?"
    );
    $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>