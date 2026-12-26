<?php
  require_once  __DIR__. '/config.php';
  require_once __DIR__. '/src/plante.php';;
  $erreurs=[];
  $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
  $plante=null;
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];
    foreach (['nom', 'prix', 'stock', 'seuil', 'cat', 'image'] as $champ) {
        $data[$champ] = trim($_POST[$champ] ?? '');
    } 
    
    $data['prix_vente']  = $data['prix'];
    $data['category_id'] = $data['cat'];

    $erreurs = validatePlante($pdo, $data);
    try {
      if (empty($erreurs)) {
      if($id){
        modifierPlante($pdo,$id, $data['nom'], (float) $data['prix_vente'], (int) $data['stock'],
                        (int) $data['seuil'], (int) $data['category_id'], $data['image']);
                        $success = 'Modifier';
      }else{
        ajouterPlante($pdo, $data['nom'], (float) $data['prix_vente'], (int) $data['stock'],
                      (int) $data['seuil'], (int) $data['category_id'], $data['image']);
                      $success = 'Ajouter';
      }
        header("Location: plantes.php?success=".$success);
        exit;
    }
    } catch (PDOException $e) {
      $erreurs[] = "Erreur lors de l'enregistrement. Veuillez réessayer.";
    }
    
}
if($id===false){
  http_response_code(400);
  exit('Identifiant invalide');
}
if($id !== null){
  $sql ="SELECT * FROM plante WHERE id= ?;";
  $stmt=$pdo->prepare($sql);
  $stmt ->execute([$id]);
  $plante=$stmt->fetchAll(PDO::FETCH_ASSOC);
  if(!$plante){
    http_response_code(400);
    exit('Plante introuvable');
  }
}
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ajouter une plante · FloraDesk Admin</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Figtree:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
      body {
        font-family: Figtree, system-ui, sans-serif;
      }
      h1,
      h2,
      .brand {
        font-family: Fraunces, Georgia, serif;
      }
    </style>
  </head>
  <body class="bg-[#F8FAF7] text-stone-800 antialiased">
    <aside
      class="fixed inset-y-0 left-0 z-20 flex w-16 flex-col border-r border-stone-200 bg-white p-2 lg:w-64 lg:p-4"
    >
      <a href="index.html" class="mb-6 flex items-center gap-2.5 px-1 py-2"
        ><span
          class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#245C45] text-white"
          ><svg
            class="w-5 h-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path
              d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z"
            />
            <path d="M2 21c0-3 1.9-5.4 5.1-6" /></svg></span
        ><span class="brand hidden text-xl text-[#245C45] lg:inline"
          >FloraDesk</span
        ></a
      >
      <nav
        class="flex flex-1 flex-col gap-1"
        aria-label="Navigation principale"
      >
        <a
          href="index.php"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-[#EAF0EA]"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <rect x="3" y="3" width="7" height="9" rx="1" />
            <rect x="14" y="3" width="7" height="5" rx="1" />
            <rect x="14" y="12" width="7" height="9" rx="1" />
            <rect x="3" y="16" width="7" height="5" rx="1" /></svg
          ><span class="hidden lg:inline">Dashboard</span></a
        ><a
          href="plantes.php"
          aria-current="page"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium bg-[#245C45] text-white shadow-sm"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path
              d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z"
            />
            <path d="M2 21c0-3 1.9-5.4 5.1-6" /></svg
          ><span class="hidden lg:inline">Plantes</span></a
        ><a
          href="commandes.php"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-[#EAF0EA]"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <circle cx="8" cy="21" r="1" />
            <circle cx="19" cy="21" r="1" />
            <path
              d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h9.6a2 2 0 0 0 2-1.6L23 7H6"
            /></svg
          ><span class="hidden lg:inline">Commandes</span></a
        ><a
          href="#"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-[#EAF0EA]"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path
              d="M12 2H2v10l9.3 9.3a1 1 0 0 0 1.4 0l8.6-8.6a1 1 0 0 0 0-1.4Z"
            />
            <circle cx="7" cy="7" r="1" /></svg
          ><span class="hidden lg:inline">Catégories</span></a
        ><a
          href="#"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-[#EAF0EA]"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="M1 3h15v13H1zM16 8h4l3 3v5h-7" />
            <circle cx="5.5" cy="18.5" r="2" />
            <circle cx="18.5" cy="18.5" r="2" /></svg
          ><span class="hidden lg:inline">Fournisseurs</span></a
        ><a
          href="#"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-[#EAF0EA]"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" /></svg
          ><span class="hidden lg:inline">Clients</span></a
        ><a
          href="#"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-[#EAF0EA]"
          ><svg
            class="w-[18px] h-[18px] shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <circle cx="12" cy="12" r="3" />
            <path
              d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"
            /></svg
          ><span class="hidden lg:inline">Settings</span></a
        >
      </nav>
      <div
        class="flex items-center gap-3 rounded-xl border border-stone-200 p-2"
      >
        <span
          class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#A3BFA8] text-sm font-semibold text-[#1b4434]"
          >AD</span
        >
        <div class="hidden leading-tight lg:block">
          <p class="text-sm font-semibold">Admin</p>
          <p class="text-xs text-stone-500">Gérante</p>
        </div>
      </div>
    </aside>
    <div class="pl-16 lg:pl-64">
      <header
        class="sticky top-0 z-10 flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 bg-[#F8FAF7]/95 px-4 py-3 backdrop-blur sm:px-8"
      >
        <div>
          <nav aria-label="Fil d'Ariane" class="text-xs text-stone-500">
            FloraDesk / Plantes / Ajouter
          </nav>
          <h1 class="text-2xl text-stone-900">Ajouter une plante</h1>
        </div>
        <div class="flex items-center gap-3">
          <label class="relative hidden sm:block"
            ><span class="sr-only">Rechercher</span
            ><span
              class="pointer-events-none absolute left-3 top-2.5 text-stone-400"
              ><svg
                class="w-4 h-4"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" /></svg></span
            ><input
              type="search"
              placeholder="Rechercher…"
              class="w-56 rounded-xl border border-stone-200 bg-white py-2 pl-9 pr-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#245C45]"
          /></label>
          <button
            class="relative rounded-xl border border-stone-200 bg-white p-2.5 text-stone-600"
            aria-label="Notifications"
          >
            <svg
              class="w-[18px] h-[18px]"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
              aria-hidden="true"
            >
              <path
                d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"
              /></svg
            ><span
              class="absolute right-2 top-2 h-2 w-2 rounded-full bg-amber-500"
            ></span>
          </button>
          <span
            class="grid h-10 w-10 place-items-center rounded-full bg-[#A3BFA8] text-sm font-semibold text-[#1b4434]"
            >AD</span
          >
        </div>
      </header>
      <main class="space-y-6 p-4 sm:p-8">
        <form
          class="rounded-2xl border border-stone-200 bg-white shadow-sm max-w-3xl p-6"
          action=""
          method="post"
        >
          <h2 class="text-lg">Informations de la plante</h2>
          <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
              <div>
                <label for="nom" class="text-sm font-medium"
                  >Nom de la plante</label
                ><input
                  id="nom"
                  value="<?= htmlspecialchars($plante[0]['nom']?? $_POST['nom'] ?? '') ?>"
                  name="nom"
                  type="text"
                  placeholder="Ex. Monstera Deliciosa"
                  class="mt-1.5 w-full rounded-xl border border-stone-300 px-3 py-2.5 text-sm"
                />
              </div>
            </div>
            <div>
              <label for="prix" class="text-sm font-medium"
                >Prix de vente (MAD)</label
              ><input
                id="prix"
                name="prix" 
                 value="<?= htmlspecialchars($plante[0]['prix_vente'] ?? $_POST['prix'] ?? '') ?>"
                type="number"
                placeholder="Ex. 180"
                class="mt-1.5 w-full rounded-xl border border-stone-300 px-3 py-2.5 text-sm"
              />
            </div>
            <div>
              <label for="stock" class="text-sm font-medium"
                >Quantité en stock</label
              ><input
                id="stock"
                name="stock"
                value="<?= htmlspecialchars($plante[0]['stock']?? $_POST['stock'] ?? '') ?>"
                type="number"
                placeholder="Ex. 3"
                class="mt-1.5 w-full rounded-xl border border-stone-300 px-3 py-2.5 text-sm"
                aria-invalid="true"
              />
              
                
            </div>
            <div>
              <label for="seuil" class="text-sm font-medium"
                >Seuil d'alerte</label
              ><input
                id="seuil"
                name="seuil"
                value="<?= htmlspecialchars($plante[0]['seuil'] ?? $_POST['seuil'] ?? '') ?>"
                type="number"
                placeholder="Ex. 5"
                class="mt-1.5 w-full rounded-xl border border-stone-300 px-3 py-2.5 text-sm"
              />
            </div>
            <div>
              <label for="cat" class="text-sm font-medium">Catégorie</label
              >
              <?php
              $categories = $pdo->query('SELECT id, name_ FROM categories')
                                ->fetchAll(PDO::FETCH_ASSOC);
              ?>
              <select
                id="cat"
                name="cat"
                class="mt-1.5 w-full rounded-xl border border-stone-300 px-3 py-2.5 text-sm bg-white"
              >
                <option>Choisir une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= htmlspecialchars((string) $category['id']) ?>"
                        <?= ($plante[0]['category_id']??$_POST['cat'] ?? null) == $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name_']) ?>
                    </option>
                <?php endforeach; ?>
              </select>
            </div>
              <div>
                <label for="nom" class="text-sm font-medium"
                  >Lien de image</label
                ><input
                  id="image"
                  name="image"
                  value="<?= htmlspecialchars($plante[0]['image_']??$_POST['image'] ?? '') ?>"
                  type="text"
                  placeholder="Ex. https://.."
                  class="mt-1.5 w-full rounded-xl border border-stone-300 px-3 py-2.5 text-sm"
                />
              </div>
          </div>
          <div>
            <?php foreach ($erreurs as $err):?>
            <p class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
                <i class="fa-solid fa-triangle-exclamation"></i><?=$err?>
              </p>
            <?php endforeach; ?>
          </div>
          <div
            class="mt-6 flex justify-end gap-3 border-t border-stone-200 pt-5"
          >
            <a
              href="plantes.php"
              class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-medium"
              >Annuler</a>
              <button
              type="submit"
              class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium bg-[#245C45] text-white hover:bg-[#1d4a38]"
            >
              Enregistrer
            </button>
            
          </div>
        </form>
      </main>
    </div>
    <script type="module" src="/js/main.js"></script>
  </body>
</html>
