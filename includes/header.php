<html>
    <header class="app-header">
    
    <!-- Zone de recherche d'itinéraire (Gauche) -->
    <div class="search-route-container">
      
      <!-- Départ -->
      <div class="search-box">
        <div class="search-icon icon-blue">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="search-details">
          <span class="search-label">Départ</span>
          <input id = "search-destination" type="text" value="Ma position (UPN)" >
        </div>
      </div>

      <!-- Bouton d'interversion (Swap) -->
      <button class="swap-button" title="Inverser les adresses">
        <i class="fa-solid fa-right-left"></i>
      </button>

      <!-- Destination -->
      <div class="search-box">
        <div class="search-icon icon-red">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="search-details">
          <span class="search-label">Destination</span>
          <input id = "search-destination" type="text" value="Gare Centrale" >
          
        </div>
      </div>

    </div>

    <!-- Zone Informations & Utilisateur (Droite) -->
    <div class="header-right">
      
      <!-- Heure -->
      <div class="info-tile">
        <div class="info-circle-icon">
          <i class="fa-regular fa-clock"></i>
        </div>
        <div class="info-details">
          <span class="info-value">17:00</span>
          <span class="info-label">Heure actuelle</span>
        </div>
      </div>

      <!-- Météo -->
      <div class="info-tile">
        <div class="info-circle-icon">
          <i class="fa-solid fa-cloud-showers-heavy"></i>
        </div>
        <div class="info-details">
          <span class="info-value">28°C</span>
          <span class="info-label">Averses légères</span>
        </div>
      </div>

      <!-- Séparateur -->
      <div class="vertical-divider"></div>

      <!-- Notifications & Profil -->
      <div class="actions-container">
        
        <!-- Notification Cloche -->
        <button class="notification-btn">
          <span class="notif-badge"></span>
          <i class="fa-regular fa-bell"></i>
        </button>

        <!-- Profil -->
        <div class="profile-widget">
          <!-- Image d'avatar d'exemple (Unsplash) -->
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&h=100&q=80" alt="Avatar Utilisateur" class="profile-avatar">
          <div class="profile-arrow">
            <i class="fa-solid fa-chevron-down"></i>
          </div>
        </div>

      </div>

    </div>

  </header>
</html>