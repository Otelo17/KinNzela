<html>
    <!-- En-tête principal de l'application avec la recherche d'itinéraire et les indicateurs utilisateur -->
    <header class="app-header">
    
    <!-- Zone de recherche d'itinéraire située à gauche de l'en-tête -->
    <div class="search-route-container">
      
      <!-- Champ de saisie du point de départ -->
      <div class="search-box">
        <div class="search-icon icon-blue">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="search-details">
          <span class="search-label">Départ</span>
          <input id="start-address" type="text" value="Ma position" placeholder="Votre départ ou position actuelle">
        </div>
      </div>

      <!-- Bouton permettant d'inverser le départ et la destination -->
      <button class="swap-button" id="swap-route-btn" title="Inverser les adresses">
        <i class="fa-solid fa-right-left"></i>
      </button>

      <!-- Champ de saisie de la destination -->
      <div class="search-box">
        <div class="search-icon icon-red">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="search-details">
          <span class="search-label">Destination</span>
          <input id="destination-address" type="text" value="Gare Centrale" placeholder="Où voulez-vous aller ?">
        </div>
      </div>

      <!-- Bouton de validation pour lancer la recherche d'itinéraire -->
      <button class="swap-button" id="search-route-btn" title="Tracer l’itinéraire">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>

    </div>

    <!-- Zone des informations secondaires à droite de l'en-tête -->
    <div class="header-right">
      
      <!-- Bloc d'affichage de l'heure actuelle -->
      <div class="info-tile">
        <div class="info-circle-icon">
          <i class="fa-regular fa-clock"></i>
        </div>
        <div class="info-details">
          <span class="info-value" id="live-time">--:--</span>
          <span class="info-label">Heure actuelle</span>
        </div>
      </div>

      <!-- Bloc d'affichage de la météo en temps réel -->
      <div class="info-tile">
        <div class="info-circle-icon">
          <i class="fa-solid fa-cloud-sun" id="weather-icon"></i>
        </div>
        <div class="info-details">
          <span class="info-value" id="weather-temp">--°C</span>
          <span class="info-label" id="weather-desc">Chargement...</span>
        </div>
      </div>

      <!-- Séparateur visuel entre les infos météo et les actions utilisateur -->
      <div class="vertical-divider"></div>

      <!-- Zone regroupant les notifications et le profil utilisateur -->
      <div class="actions-container">
        
        <!-- Bouton de notification avec badge de nouvelle activité -->
        <button class="notification-btn">
          <span class="notif-badge"></span>
          <i class="fa-regular fa-bell"></i>
        </button>

        <!-- Widget de profil affiché dans l'en-tête -->
        <div class="profile-widget">
          <!-- Image d'avatar d'exemple utilisée temporairement -->
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&h=100&q=80" alt="Avatar Utilisateur" class="profile-avatar">
          <div class="profile-arrow">
            <i class="fa-solid fa-chevron-down"></i>
          </div>
        </div>

      </div>

    </div>

  </header>

  <script>
    // Met à jour l'affichage de l'heure dans l'en-tête.
    function updateLiveTime() {
      const now = new Date();
      const timeEl = document.getElementById('live-time');
      if (timeEl) {
        timeEl.textContent = now.toLocaleTimeString('fr-CD', {
          hour: '2-digit',
          minute: '2-digit'
        });
      }
    }

    // Récupère la météo actuelle depuis l'API Open-Meteo et met à jour l'interface.
    async function updateWeather() {
      const tempEl = document.getElementById('weather-temp');
      const descEl = document.getElementById('weather-desc');
      const iconEl = document.getElementById('weather-icon');

      if (!tempEl || !descEl || !iconEl) return;

      try {
        const response = await fetch('https://api.open-meteo.com/v1/forecast?latitude=-4.4419&longitude=15.2663&current=temperature_2m,weather_code&timezone=Africa%2FKinshasa');
        const data = await response.json();

        const temp = Math.round(data.current?.temperature_2m ?? 0);
        const code = data.current?.weather_code ?? 0;
        const description = getWeatherDescription(code);

        tempEl.textContent = temp + '°C';
        descEl.textContent = description;
        iconEl.className = 'fa-solid ' + getWeatherIcon(code);
      } catch (error) {
        tempEl.textContent = '--°C';
        descEl.textContent = 'Météo indisponible';
        iconEl.className = 'fa-solid fa-cloud';
      }
    }

    // Convertit le code météo en texte lisible en français.
    function getWeatherDescription(code) {
      const descriptions = {
        0: 'Ciel dégagé',
        1: 'Partiellement nuageux',
        2: 'Nuageux',
        3: 'Couvert',
        45: 'Brouillard',
        48: 'Brouillard givré',
        51: 'Bruine légère',
        53: 'Bruine',
        55: 'Bruine forte',
        61: 'Pluie légère',
        63: 'Pluie',
        65: 'Pluie forte',
        71: 'Neige légère',
        73: 'Neige',
        75: 'Neige forte',
        95: 'Orage',
        96: 'Orage avec grêle',
        99: 'Orage violent'
      };
      return descriptions[code] || 'Météo variable';
    }

    // Associe un code météo à l'icône Font Awesome correspondante.
    function getWeatherIcon(code) {
      if ([0, 1].includes(code)) return 'fa-sun';
      if ([2, 3].includes(code)) return 'fa-cloud';
      if ([45, 48].includes(code)) return 'fa-smog';
      if ([51, 53, 55, 61, 63, 65].includes(code)) return 'fa-cloud-rain';
      if ([71, 73, 75].includes(code)) return 'fa-snowflake';
      return 'fa-bolt';
    }

    // Lance les mises à jour initiales et répète l'exécution périodique.
    updateLiveTime();
    updateWeather();
    setInterval(updateLiveTime, 1000);
    setInterval(updateWeather, 600000);
  </script>
</html>