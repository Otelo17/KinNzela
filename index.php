<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS de Leaflet : utilisé pour l'affichage de la carte interactive -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- JS de Leaflet : chargé avant la configuration de la carte -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>
    <!-- Structure principale de la page d'accueil -->
    <main>
        <!-- Inclusion de la barre latérale de navigation -->
        <?php
            include 'includes/sidebar.php';
        ?>

        <!-- Zone centrale contenant l'en-tête et la carte -->
        <div class="main-content">
            <!-- Inclusion de l'en-tête avec la recherche d'itinéraire et les informations utilisateur -->
            <?php
                include 'includes/header.php';
            ?>

            <!-- Zone de rendu de la carte Leaflet -->
            <div id="map" class="map-container">
                <!-- La carte Leaflet s'affiche automatiquement dans cette zone -->
            </div>
        </div>

        <!-- Panneau latéral dynamique affichant le contenu du module actif -->
        <aside class="right-panel" id="rightPanel">
            <div class="panel-header">
                <h3 id="panelTitle">Itinéraires recommandés</h3>
                <button id="closePanel">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div class="panel-content" id="panelContent">
                <!-- Le contenu du panneau est injecté dynamiquement ici -->
            </div>
        </aside>
    </main>

    <script>
    // Initialisation de la carte Leaflet centrée sur Kinshasa.
    const map = L.map('map').setView([-4.4419, 15.2663], 13);

    // Chargement du fond de carte Carto avec un rendu visuel adapté à l'application.
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
      subdomains: 'abcd',
      maxZoom: 20,
      detectRetina: true
    }).addTo(map);

    // Application d'un style visuel léger aux tuiles pour améliorer la lisibilité.
    const applyMapStyle = () => {
      const tilePane = document.querySelector('.leaflet-tile-pane');
      if (tilePane) {
        tilePane.style.filter = 'saturate(0.85) contrast(0.95) brightness(1.03)';
        tilePane.style.webkitFilter = 'saturate(0.85) contrast(0.95) brightness(1.03)';
      }
    };

    map.whenReady(applyMapStyle);
    map.on('load zoomend moveend', applyMapStyle);

    // Références aux champs de saisie et aux boutons de l'en-tête.
    const startInput = document.getElementById('start-address');
    const destinationInput = document.getElementById('destination-address');
    const searchBtn = document.getElementById('search-route-btn');
    const swapBtn = document.getElementById('swap-route-btn');

    // Variables de suivi pour la géolocalisation et le rendu des itinéraires.
    let userPosition = null;
    let routeLayer = null;
    let startMarker = null;
    let destinationMarker = null;

    const defaultCenter = { lat: -4.4419, lng: 15.2663 };

    // Supprime les marqueurs et la ligne de route déjà affichés sur la carte.
    function clearRoute() {
      if (routeLayer) {
        map.removeLayer(routeLayer);
        routeLayer = null;
      }
      if (startMarker) {
        map.removeLayer(startMarker);
        startMarker = null;
      }
      if (destinationMarker) {
        map.removeLayer(destinationMarker);
        destinationMarker = null;
      }
    }

    // Retourne la valeur de départ à utiliser pour le calcul de l'itinéraire.
    function getStartValue() {
      const value = (startInput?.value || '').trim();
      if (!value || value.toLowerCase().includes('ma position')) {
        return userPosition || defaultCenter;
      }
      return value;
    }

    // Transforme une adresse ou un texte en coordonnées géographiques.
    async function geocode(query) {
      const normalized = (query || '').trim();
      if (!normalized) {
        return null;
      }

      if (normalized.toLowerCase().includes('ma position') && userPosition) {
        return userPosition;
      }

      const response = await fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&addressdetails=1&q=${encodeURIComponent(normalized)}&countrycodes=cd`);
      const data = await response.json();

      if (data && data[0]) {
        return { lat: Number(data[0].lat), lng: Number(data[0].lon) };
      }

      return null;
    }

    // Trace un itinéraire entre le départ et la destination sur la carte.
    async function drawRoute() {
      const destinationValue = (destinationInput?.value || '').trim();
      if (!destinationValue) {
        return;
      }

      clearRoute();

      const startCoords = await geocode(getStartValue());
      const destinationCoords = await geocode(destinationValue);

      if (!startCoords || !destinationCoords) {
        return;
      }

      const startLatLng = L.latLng(startCoords.lat, startCoords.lng);
      const destinationLatLng = L.latLng(destinationCoords.lat, destinationCoords.lng);

      startMarker = L.marker(startLatLng, {
        icon: L.divIcon({
          className: 'custom-marker start-marker',
          html: '<div style="background:#2563eb;width:12px;height:12px;border-radius:50%;border:2px solid white;"></div>',
          iconSize: [12, 12]
        })
      }).addTo(map).bindPopup('Départ');

      destinationMarker = L.marker(destinationLatLng, {
        icon: L.divIcon({
          className: 'custom-marker destination-marker',
          html: '<div style="background:#ef4444;width:12px;height:12px;border-radius:50%;border:2px solid white;"></div>',
          iconSize: [12, 12]
        })
      }).addTo(map).bindPopup('Destination');

      try {
        const response = await fetch(`https://router.project-osrm.org/route/v1/driving/${startCoords.lng},${startCoords.lat};${destinationCoords.lng},${destinationCoords.lat}?overview=full&geometries=geojson`);
        const data = await response.json();

        if (data.routes && data.routes[0] && data.routes[0].geometry) {
          const coords = data.routes[0].geometry.coordinates.map(coord => [coord[1], coord[0]]);
          routeLayer = L.polyline(coords, { color: '#2563eb', weight: 6, opacity: 0.85 }).addTo(map);
          map.fitBounds(L.latLngBounds([startLatLng, destinationLatLng]).pad(0.2));
        }
      } catch (error) {
        console.error('Erreur de routage :', error);
      }
    }

    // Active la géolocalisation pour permettre l'usage de la position actuelle.
    function setupLocationTracking() {
      if (!navigator.geolocation) {
        return;
      }

      navigator.geolocation.getCurrentPosition((position) => {
        userPosition = { lat: position.coords.latitude, lng: position.coords.longitude };
        if (!startInput?.value || startInput.value.toLowerCase().includes('ma position')) {
          startInput.value = 'Ma position';
        }
        drawRoute();
      }, () => {
        userPosition = defaultCenter;
        if (!startInput?.value) {
          startInput.value = 'Ma position';
        }
      });

      navigator.geolocation.watchPosition((position) => {
        userPosition = { lat: position.coords.latitude, lng: position.coords.longitude };
        if (startInput?.value && startInput.value.toLowerCase().includes('ma position')) {
          drawRoute();
        }
      }, () => {}, { enableHighAccuracy: true });
    }

    // Lie les actions des boutons aux fonctions de calcul d'itinéraire.
    searchBtn?.addEventListener('click', drawRoute);
    swapBtn?.addEventListener('click', () => {
      const temp = startInput.value;
      startInput.value = destinationInput.value;
      destinationInput.value = temp;
      drawRoute();
    });

    // Permet de valider la recherche avec la touche Entrée.
    [startInput, destinationInput].forEach(input => {
      input?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
          event.preventDefault();
        drawRoute();
      }
    });
  });

  setupLocationTracking();
</script>
  <script src="assets/js/panel.js"></script>
</body>
</html>
