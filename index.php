<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
    <link rel ="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- CSS de Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- JS de Leaflet (à mettre avant ton script de configuration) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>
    
    <main>
           <?php
            include 'includes/sidebar.php';
            ?>
           <div class="main-content">
                <?php
                include'includes/header.php';
                ?>
             <!-- Zone de la Carte (En bas) -->
                <div id="map" class="map-container">
                <!-- La carte Leaflet s'affichera ici automatiquement -->
                </div>

           </div>
                <!-- Panneau dynamique -->
            <aside class="right-panel" id="rightPanel">

                <div class="panel-header">

                    <h3 id="panelTitle">
                        Itinéraires recommandés
                    </h3>

                    <button id="closePanel">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                </div>

                <div class="panel-content" id="panelContent">

                    <!-- Le contenu sera injecté ici -->

                </div>

            </aside>

    
    </main>
    <script>
  // 1. Initialiser la carte et la centrer sur Kinshasa (Coordonnées : -4.4419, 15.2663)
  // Le niveau de zoom 13 est idéal pour voir les grands axes (Victoire, Gombe, UPN...)
  const map = L.map('map').setView([-4.4419, 15.2663], 13);

  // 2. Ajouter un fond de carte (Tile Layer) épuré et clair
  L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
    subdomains: 'abcd',
    maxZoom: 20
  }).addTo(map);

  // 3. Exemple : Ajouter un marqueur personnalisé pour un point clé (ex: Gare Centrale)
  const gareCentraleMarker = L.marker([-4.3134, 15.3142]).addTo(map);
  gareCentraleMarker.bindPopup("<b>Gare Centrale</b><br>Destination finale.").openPopup();

  // 4. Exemple : Ajouter un deuxième marqueur (ex: UPN)
  const upnMarker = L.marker([-4.3882, 15.2427]).addTo(map);
  upnMarker.bindPopup("<b>Université Pédagogique Nationale (UPN)</b><br>Votre position de départ.");
</script>
  <script src="assets/js/panel.js"></script>
</body>
</html>
