// Ce fichier gère l'ouverture et la fermeture du panneau latéral ainsi que le chargement du contenu associé à chaque module.
const panel = document.getElementById("rightPanel");
const sidebar = document.querySelector(".sidebar");
const burgerBtn = document.querySelector(".burger-btn");

// Ouvre le panneau latéral pour afficher le contenu du module sélectionné.
function openPanel() {
    panel.classList.remove("closed");
}

// Ferme le panneau latéral lorsque l'utilisateur souhaite le masquer.
function closePanel() {
    panel.classList.add("closed");
}

// Associe le bouton de fermeture du panneau à la fonction de fermeture.
document.getElementById("closePanel").onclick = closePanel;

// Permet de réduire ou d'agrandir la barre latérale principale avec le bouton burger.
if (burgerBtn && sidebar) {
    burgerBtn.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
    });
}

// Définition du mapping entre chaque élément du menu et la vue à charger dans le panneau.
const menuConfig = {
    dashboard: {
        title: "Tableau de bord",
        page: "dashboard.php"
    },
    carte: {
        title: "Carte",
        page: "carte.php"
    },
    navigation: {
        title: "Navigation",
        page: "navigation.php"
    },
    gps: {
        title: "Traçage GPS",
        page: "gps.php"
    },
    transport: {
        title: "Arrêts & Transports",
        page: "transport.php"
    },
    routes: {
        title: "État des routes",
        page: "routes.php"
    },
    signalements: {
        title: "Signalements",
        page: "signalements.php"
    },
    favoris: {
        title: "Favoris",
        page: "favoris.php"
    },
    historique: {
        title: "Historique",
        page: "historique.php"
    },
    parametres: {
        title: "Paramètres",
        page: "parametres.php"
    }
};

// Charge dynamiquement le contenu HTML du module sélectionné dans le panneau.
async function loadPanel(title, page) {
    document.getElementById("panelTitle").innerText = title;

    const response = await fetch("views/" + page);
    const html = await response.text();

    document.getElementById("panelContent").innerHTML = html;
    openPanel();
}

// Ajoute un écouteur sur chaque élément du menu pour charger la vue correspondante.
const menus = document.querySelectorAll(".nav-item");
menus.forEach(menu => {
    menu.addEventListener("click", (event) => {
        event.preventDefault();

        menus.forEach(item => item.classList.remove("active"));
        menu.classList.add("active");

        const module = menu.dataset.module;
        const config = menuConfig[module];

        if (config) {
            loadPanel(config.title, config.page);
        }
    });
});