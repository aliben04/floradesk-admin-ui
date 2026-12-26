<?php
                require_once __DIR__ . '/config.php';
                require_once __DIR__ . '/src/plante.php';
              ?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion des plantes · FloraDesk Admin</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Figtree:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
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
            FloraDesk / Plantes
          </nav>
          <h1 class="text-2xl text-stone-900">Gestion des plantes</h1>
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
        <div class="flex flex-wrap items-center justify-between gap-3">
          <p class="text-sm text-stone-500"><?=count(getAllPlantes($pdo))?> plantes référencées</p>
          <a
            href="formulaire-plante.php"
            class="inline-flex items-center gap-2 rounded-xl bg-[#245C45] px-4 py-2.5 text-sm font-medium text-white"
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
              <path d="M12 5v14M5 12h14" /></svg
            >Ajouter une plante</a
          >
        </div>
        <section class="rounded-2xl border border-stone-200 bg-white shadow-sm">
        
          <form method="get" class="flex flex-wrap gap-3 border-b border-stone-200 p-4">
            <input
              type="search"
              name="search"
              value="<?=$_GET['search'] ?? ""?>"
              placeholder="Rechercher une plante…"
              aria-label="Rechercher une plante"
              class="min-w-0 flex-1 rounded-xl border border-stone-200 px-3 py-2.5 text-sm"
            />
            <select
              aria-label="Cat"
              name="cat"
              class="rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm"
            >
              <option value="0">Toutes les catégories</option>
              <?php foreach ([1 => "Plantes d'intérieur", 2 => 'Succulentes', 3 => 'Aromatiques',
                              4 => 'Plante ornementale', 5 => 'Arbre fruitier'] as $key => $val): ?>
                <option value="<?= $key ?>" <?= (int) ($_GET['cat'] ?? 0) === $key ? 'selected' : '' ?>>
                  <?= htmlspecialchars($val) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </form>
          <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-sm">
              <thead class="border-b border-stone-200 bg-stone-50/60">
                <tr>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Photo
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Nom
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Catégorie
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Prix de vente
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Stock
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Seuil
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Statut
                  </th>
                  <th
                    scope="col"
                    class="px-4 py-3 text-left text-xs font-medium text-stone-500"
                  >
                    Actions
                  </th>
                </tr>
              
              </thead>
              <tbody class="divide-y divide-stone-100">

                <?php
                $_plantes=getAllPlantes($pdo,$_GET['search']??"",$_GET['cat']??0);
                if(count($_plantes)>0){
                  foreach ($_plantes as $p) afficherLignePlante($p);
                  }else{
                     echo '<tr><td colspan="7" class="p-6 text-center text-sm text-stone-500">Aucune plante trouvée 🌱</td></tr>';
                }
                ?>

              </tbody>
            </table>
          </div><!--
          <nav
            aria-label="Pagination"
            class="flex items-center justify-between border-t border-stone-200 p-4 text-sm"
          >
            <p class="text-stone-500">1–6 sur 128</p>
            <div class="flex items-center gap-1">
              <a
                href="#"
                class="rounded-lg border border-stone-200 p-2"
                aria-label="Précédent"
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
                  <path d="m15 18-6-6 6-6" /></svg></a
              ><a
                href="#"
                aria-current="page"
                class="rounded-lg bg-[#245C45] px-3 py-1.5 text-white"
                >1</a
              ><a href="#" class="rounded-lg px-3 py-1.5 hover:bg-stone-100"
                >2</a
              ><a href="#" class="rounded-lg px-3 py-1.5 hover:bg-stone-100"
                >3</a
              ><a
                href="#"
                class="rounded-lg border border-stone-200 p-2"
                aria-label="Suivant"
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
                  <path d="m9 18 6-6-6-6" /></svg
              ></a>
            </div>
          </nav>-->
        </section>
      </main>
    </div>
  </body>
</html>
