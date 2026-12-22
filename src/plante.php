<?php
require_once __DIR__ . '/../config.php';
function getAllPlantes(PDO $pdo):array{
    $sql ="
    SELECT p.id as id ,p.nom as nom,p.prix_vente as prix_vente,p.stock as stock ,p.seuil as seuil ,c.name_ as category 
    FROM plante p
    INNER JOIN categories c 
    ON c.id =p.category_id
    ORDER by ;";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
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
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#EAF0EA] text-lg" role="img" aria-label="Photo de plante">🌿</span>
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
          <form method="post" action="supprimer-plante.php" onsubmit="return confirm('Supprimer cette plante ?')">
            <input type="hidden" name="id" value="$id">
            <button type="submit" aria-label="Supprimer" class="rounded-lg p-2 text-red-600 hover:bg-red-50">🗑️</button>
          </form>
        </div>
      </td>
    </tr>
    HTML;
}