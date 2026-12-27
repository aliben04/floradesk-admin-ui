<?php
require_once __DIR__ . '/../config.php';
function getAllPlantes(PDO $pdo ,string $namePlante="",int $category=0):array{
    $sql ="
    SELECT p.id as id ,p.nom as nom,p.prix_vente as prix_vente,p.stock as stock ,p.seuil as seuil,p.image_ as image_ ,c.name_ as category 
    FROM plante p
    INNER JOIN categories c 
    ON c.id =p.category_id
    WHERE p.nom LIKE :nom
    ";

   $params = [':nom' => "%$namePlante%"];
   if ($category) {
        $sql .= ' AND p.category_id = :category';
        $params[':category'] = $category;
    }
     $sql .= ' ORDER BY p.nom';
  $stmt=$pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
    
}

function afficherLignePlante(array $p): void
{


    $bas    = $p['stock'] <= 5;
    $ligne  = $bas ? 'bg-red-50/40' : '';
    $texte  = $bas ? 'text-red-600' : '';
    $badge  = $bas ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700';
    $statut = $bas ? 'Stock bas' : 'En stock';
    $id     = (int) $p['id'];

    echo <<<HTML
    <tr class="$ligne">
      <td class="px-4 py-3">
       <img src="{$p['image_']}" alt="" class="h-12 w-12 min-w-12 rounded-xl object-cover">
      </td>
      <td class="px-4 py-3 font-medium">{$p['nom']}</td>
      <td class="px-4 py-3 text-stone-600">{$p['category']}</td>
      <td class="px-4 py-3">{$p['prix_vente']} MAD</td>
      <td class="px-4 py-3 font-semibold $texte">{$p['stock']}</td>
      <td class="px-4 py-3">{$p['seuil']}</td>
      <td class="px-4 py-3">
        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium $badge">$statut</span>
      </td>
      <td class="px-4 py-3">
        <div class="flex gap-1 text-stone-500">
          <a href="formulaire-plante.php?id=$id" aria-label="Modifier" class="rounded-lg p-2 hover:bg-stone-100">✏️</a>
          <form method="post" action="src/supprimer-plante.php" onsubmit="return confirm('Supprimer cette plante ?')">
            <input type="hidden" name="id" value="$id">
            <button type="submit" aria-label="Supprimer" class="rounded-lg p-2 text-red-600 hover:bg-red-50">🗑️</button>
          </form>
        </div>
      </td>
    </tr>
    HTML;
}
function getPlanteById(PDO $pdo,int $id):array{
  $sql="SELECT * FROM plante WHERE id=$id;";
  $stmt= $pdo->query($sql);
  return $stmt->fetch();
}
function ajouterPlante(PDO $pdo,string $nom,$prix_vente,$stock,$seuil,$category_id,$image_):bool{
  $sql = "INSERT INTO plante (nom, prix_vente, stock,seuil, category_id, image_)
  VALUES (:nom, :prix_vente, :stock,:seuil, :category_id, :image_);";
  $stmt = $pdo->prepare($sql);
  return $stmt->execute([
    ':nom' => $nom,
    ':prix_vente' => $prix_vente,
    ':stock' => $stock,
    ':seuil' => $seuil,
    ':category_id' => $category_id,
    ':image_' => $image_,
    ]);
}
function modifierPlante(PDO $pdo,int $id,string $nom,float $prix_vente,int $stock,int $seuil,int $category_id,string $image_):bool{
  $sql = "UPDATE plante 
          set nom = :nom,
              prix_vente = :prix_vente,
              stock = :stock,
              seuil = :seuil,
              category_id = :category_id,
              image_ = :image_
          WHERE id = :id
              ";
  $stmt = $pdo->prepare($sql);
  return $stmt->execute([
    ':nom' => $nom,
    ':prix_vente' => $prix_vente,
    ':stock' => $stock,
    ':seuil' => $seuil,
    ':category_id' => $category_id,
    ':image_' => $image_,
    ':id'=> $id
    ]);
}

function validatePlante(PDO $pdo, array $data): array {
    $erreurs = [];

    if (trim($data['nom'] ?? '') === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }

    $prix = filter_var($data['prix_vente'] ?? '', FILTER_VALIDATE_FLOAT);
    if ($prix === false || $prix <= 0) {
        $erreurs[] = "Le prix doit être un nombre supérieur à 0.";
    }

    $stock = filter_var($data['stock'] ?? '', FILTER_VALIDATE_INT);
    if ($stock === false || $stock < 0) {
        $erreurs[] = "Le stock doit être un entier positif ou nul.";
    }

    $seuil = filter_var($data['seuil'] ?? '', FILTER_VALIDATE_INT);
    if ($seuil === false || $seuil < 0) {
        $erreurs[] = "Le seuil doit être un entier positif ou nul.";
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = :id");
    $stmt->execute([':id' => (int) ($data['category_id'] ?? 0)]);
    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = "La catégorie choisie n'existe pas.";
    }
    $checkExist=$pdo->prepare("SELECT COUNT(*) FROM plante WHERE nom = :nom");

    $checkExist->execute([":nom"=>$data["nom"]]);
    if($checkExist->fetchColumn()!==0){
      $erreurs[]="le nom est deja exist !";
    }

    return $erreurs;
}

function supprimerPlante($pdo,$id):bool{
  $sql="DELETE FROM plante WHERE id=?;";
  $stmt=$pdo->prepare($sql);
  return $stmt->execute([$id]);
}
