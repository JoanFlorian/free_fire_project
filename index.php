<?php
// Conexión a la base de datos
$host = "localhost";
$dbname = "free_fire_db";
$user = "root";
$pass = "";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Error de conexión: " . $e->getMessage());
}

// Consultar personajes
$query = $pdo->query("SELECT name, description, location_img_lobby FROM characters");
$personajes = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Free Fire Fan Site</title>

  <!-- Fuentes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#1717cf",
            "background-light": "#f6f6f8",
            "background-dark": "#111121",
          },
          fontFamily: {
            display: ["Space Grotesk", "sans-serif"]
          },
        },
      },
    }
  </script>

  <!-- SwiperJS (para el carrusel) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- Iconos -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200 flex flex-col min-h-screen">

  <!-- HEADER -->
  <header class="sticky top-0 z-10 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm shadow">
    <div class="container mx-auto flex items-center justify-between px-6 py-4">
      <div class="flex items-center gap-2">
        <img src="controller/img/logo.png" alt="Free Fire Logo" class="h-9 w-11">
        <span class="text-xl font-bold text-slate-900 dark:text-white">Free Fire</span>
      </div>

      <button id="menu-toggle" class="lg:hidden text-slate-900 dark:text-white focus:outline-none">
        <span class="material-symbols-outlined text-3xl">menu</span>
      </button>

      <nav id="menu" class="hidden lg:flex flex-col lg:flex-row lg:items-center gap-4 absolute lg:static top-full left-0 w-full lg:w-auto bg-background-light dark:bg-background-dark lg:bg-transparent p-6 lg:p-0 shadow-lg lg:shadow-none">
        <a href="#inicio" class="px-3 py-2 rounded-lg font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition">Inicio</a>
        <a href="#personajes" class="px-3 py-2 rounded-lg font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition">Personajes</a>
        <a href="#juego" class="px-3 py-2 rounded-lg font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition">El Juego</a>
        <a href="#mapas" class="px-3 py-2 rounded-lg font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition">Mapas</a>

        <div class="flex flex-col lg:flex-row lg:ml-4 gap-3 mt-4 lg:mt-0">
          <a href="login.html" class="px-3 py-2 rounded-lg font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition">Iniciar Sesión</a>
          <a href="registerview.php" class="px-3 py-2 rounded-lg font-medium hover:bg-primary/20 dark:hover:bg-primary/30 transition">Registrarse</a>
        </div>
      </nav>
    </div>
  </header>

  <!-- MAIN -->
  <main class="flex-1">

    <!-- HERO -->
    <section id="inicio" 
      class="bg-cover bg-center flex items-end min-h-[calc(100vh-72px)]" 
      style="background-image: linear-gradient(to top, rgba(17, 17, 33, 0.85), rgba(17, 17, 33, 0.2)), url('controller/img/login-img.jpg');">
      <div class="container mx-auto px-6 py-16">
        <h1 class="text-5xl md:text-6xl font-bold text-white tracking-tight">Bienvenido a Free Fire</h1>
        <p class="mt-4 text-lg text-slate-200 max-w-xl">
          Explora personajes, modos de juego y mapas icónicos en el battle royale más jugado del mundo.
        </p>
      </div>
    </section>

    <!-- PERSONAJES (CARRUSEL) -->
    <section id="personajes" class="py-16 bg-cover bg-center" 
      style="background-image: linear-gradient(rgba(17,17,33,0.8), rgba(17,17,33,0.8)), url('personajes-de-garena-free-fire-8262.jpg');">
      <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold mb-10 text-center text-white">Personajes</h2>

        <div class="swiper mySwiper">
          <div class="swiper-wrapper">

            <?php if (!empty($personajes)): ?>
              <?php foreach ($personajes as $p): ?>
                <?php
                  $nombre = htmlspecialchars($p['name']);
                  $descripcion = htmlspecialchars($p['description']);
                  $imagen = htmlspecialchars($p['location_img_lobby']);
                  $imgPath = "model/admin/" . $imagen;
                ?>
                <div class="swiper-slide flex justify-center">
                  <div class="max-w-sm bg-white/90 dark:bg-slate-800/90 rounded-xl shadow text-center p-6 hover:scale-105 transition-transform duration-300">
                    <img src="<?= $imgPath ?>" alt="<?= $nombre ?>" class="mx-auto h-64 w-auto object-contain rounded-xl mb-4">
                    <h3 class="text-2xl font-semibold text-slate-900 dark:text-white"><?= $nombre ?></h3>
                    <p class="text-slate-700 dark:text-slate-300 mt-2"><?= $descripcion ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="text-white text-center">No se encontraron personajes en la base de datos.</p>
            <?php endif; ?>

          </div>
          <div class="swiper-pagination"></div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>
        </div>
      </div>
    </section>

    <!-- SOBRE EL JUEGO -->
    <section id="juego" class="py-16 bg-cover bg-center" style="background-image: linear-gradient(rgba(17,17,33,0.8), rgba(17,17,33,0.8)), url('controller/img/login-img.jpg');">
      <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-6 text-white">Modo de Juego</h2>
        <p class="max-w-3xl mx-auto text-lg text-slate-200 leading-relaxed">
          Free Fire es un battle royale en tercera persona donde 50 jugadores son lanzados a una isla para luchar por ser el último en pie.
        </p>
        <p class="max-w-3xl mx-auto text-lg text-slate-200 leading-relaxed mt-4">
          Este es un juego web de acción y disparos inspirado en Free Fire. En cada sala participan 5 jugadores que compiten entre sí para ver quién elimina más rápido a los demás. 
          El juego cuenta con diferentes armas, niveles y personajes, cada uno con habilidades únicas que te ayudarán a dominar el campo de batalla. 
          ¡Demuestra tu puntería, estrategia y reflejos para ser el último en pie!
        </p>
      </div>
    </section>

    <!-- MAPAS -->
    <section id="mapas" class="py-16 bg-cover bg-center" 
      style="background-image: linear-gradient(rgba(17,17,33,0.8), rgba(17,17,33,0.8)), url('Mapas.webp');">
      <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-8 text-center text-white">Mapas</h2>
        <div class="flex flex-wrap justify-center gap-8">

          <?php
          $mapasQuery = $pdo->query("SELECT name_world, description, location_img FROM world");
          $mapas = $mapasQuery->fetchAll(PDO::FETCH_ASSOC);

          if (!empty($mapas)):
            foreach ($mapas as $m):
              $nombreMapa = htmlspecialchars($m['name_world']);
              $descripcionMapa = htmlspecialchars($m['description']);
              $imagenMapa = htmlspecialchars($m['location_img']);
              $imgMapaPath = "model/admin/" . $imagenMapa;
          ?>
              <div class="w-full md:w-1/3 max-w-sm p-6 bg-white/90 dark:bg-slate-800/90 rounded-xl shadow text-center hover:scale-105 transition-transform duration-300">
                <img src="<?= $imgMapaPath ?>" alt="<?= $nombreMapa ?>" class="mx-auto h-40 w-full object-cover rounded-lg mb-4">
                <h3 class="text-xl font-semibold text-slate-900 dark:text-white"><?= $nombreMapa ?></h3>
                <p class="text-slate-700 dark:text-slate-300 mt-2"><?= $descripcionMapa ?></p>
              </div>
          <?php
            endforeach;
          else:
          ?>
              <p class="text-white text-center col-span-3">No se encontraron mapas en la base de datos.</p>
          <?php endif; ?>

        </div>
      </div>
    </section>

  </main>

  <footer class="bg-background-light dark:bg-background-dark py-6 text-center text-sm text-slate-600 dark:text-slate-400">
    © 2025 Free Fire Fan Site — Creado con ❤ por la comunidad
  </footer>

  <script>
    const btn = document.getElementById("menu-toggle");
    const menu = document.getElementById("menu");
    btn.addEventListener("click", () => menu.classList.toggle("hidden"));

    // Swiper Configuración
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 1,
      spaceBetween: 30,
      loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 }
      }
    });
  </script>

</body>
</html>
