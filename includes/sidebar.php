<html>
<!-- Barre latérale principale de l'application. Elle contient le logo, la navigation et les modules secondaires. -->
<aside class="sidebar">
    
    <!-- En-tête du menu latéral avec le logo et le bouton de réduction -->
    <div class="brand-section">
      <button class="burger-btn" title="Réduire/agrandir le menu">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="brand-logo">
        <span class="brand-name">Kin-Nzela</span>
        <span class="brand-tagline">Kota nzel'a malamu</span>
      </div>
    </div>

    <!-- Menu principal de navigation de l'application -->
    <nav>
      <ul class="nav-menu">
        <li class="nav-item" data-module="dashboard">
          <a href="#">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Tableau de bord </span>
          </a>
        </li>
        <li class="nav-item active" data-module="carte">
          <a href="#">
            <i class="fa-regular fa-map"></i>
            <span>Carte</span>
          </a>
        </li>
        <li class="nav-item" data-module="navigation">
          <a href="#">
            <i class="fa-solid fa-route"></i>
            <span>Itinéraires</span>
          </a>
        </li>
        <li class="nav-item" data-module="gps">
          <a href="#">
            <i class="fa-solid fa-location-crosshairs"></i>
            <span>Traçage GPS</span>
          </a>
        </li>
        <li class="nav-item" data-module="transport">
          <a href="#">
            <i class="fa-solid fa-bus"></i>
            <span>Arrêts & Transports</span>
          </a>
        </li>
        <li class="nav-item" data-module="routes">
          <a href="#">
            <i class="fa-solid fa-road"></i>
            <span>Etat des routes</span>
          </a>
        </li>
    
        <li class="nav-item" data-module="signalements">
          <a href="#">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>Signalements</span>
          </a>
        </li>
        <li class="nav-item" data-module="favoris">
          <a href="#">
            <i class="fa-regular fa-heart"></i>
            <span>Favoris</span>
          </a>
        </li>
        <li class="nav-item" data-module="historique">
          <a href="#">
            <i class="fa-regular fa-clock"></i>
            <span>Historique</span>
          </a>
        </li>
        
        <li class="nav-item" data-module="parametres">
          <a href="#">
            <i class="fa-solid fa-gear"></i>
            <span>Paramètres</span>
          </a>
        </li>

      </ul>
    </nav>

    <!-- Carte promotionnelle affichée en bas du menu pour l'image de marque -->
    <div class="promo-card">
      <div class="promo-title">Kin-Nzela</div>
      <p class="promo-text">Votre guide temps réel dans les artères de la capitale.</p>
      <!-- Illustration visuelle de substitution pour le bloc promotionnel -->
      <div class="promo-illustration"></div>
    </div>

    <!-- Bloc de configuration du mode hors ligne et des cartes téléchargées -->
    <div class="offline-box">
      <!-- Ligne du commutateur pour activer ou désactiver le mode hors ligne -->
      <div class="switch-row">
        <span class="switch-label">Mode hors ligne</span>
        <label class="switch">
          <input type="checkbox" checked>
          <span class="slider"></span>
        </label>
      </div>
      <!-- Ligne de gestion des cartes téléchargées pour une utilisation hors ligne -->
      <div class="download-row">
        <div class="download-text-group">
          <span class="download-title">Cartes téléchargées</span>
          <span class="download-desc">Kinshasa Centre</span>
        </div>
        <button class="download-btn" title="Gérer les cartes">
          <i class="fa-solid fa-cloud-arrow-down"></i>
        </button>
      </div>
    </div>

  </aside>

</html>