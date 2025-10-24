# Aalia Radio - Site Web

Site web moderne pour Aalia Radio, développé avec Laravel et les couleurs spécifiées (#5a2b8a et #130138).

## 🎯 Objectif

Développer un site web moderne et performant pour Aalia Radio, permettant de diffuser le contenu en direct, valoriser les émissions, et engager la communauté autour des événements culturels et sportifs marocains, notamment la CAN 2025.

## 📋 Fonctionnalités

### 5 Pages Principales

1. **Accueil (Home Page)**
   - Hero section avec lecteur radio en direct (Play/Pause)
   - Catégories mises en avant (Culture / Sport / Musique / Lifestyle)
   - Sections dédiées : "Écouter en direct"

2. **Émissions**
   - Grille des programmes simplifiée
   - Page dédiée aux émissions principales (photo, description, horaire)
   - Mini-section "Les voix d'Aalia" avec photos des animateurs

3. **Vidéos / Podcasts**
   - Intégration du lecteur pour les replays et les podcasts
   - Section "Moments forts" (courts clips vidéo)

4. **À propos**
   - Présentation de la radio, sa mission et l'équipe (version simple)

5. **Contact**
   - Formulaire de contact (nom, email, message)
   - Affichage de l'adresse email et des liens vers les réseaux sociaux

## 🎨 Design

- **Couleurs principales** : #5a2b8a (violet) et #130138 (bleu foncé)
- **Design moderne** et responsive
- **Interface en français**
- **Animations** et transitions fluides

## 🛠️ Technologies Utilisées

- **Laravel 10** - Framework PHP
- **HTML5/CSS3** - Structure et style
- **JavaScript** - Interactivité
- **SQLite** - Base de données (par défaut)
- **Font Awesome** - Icônes
- **Google Fonts** - Typographie (Inter)

## 📁 Structure du Projet

```
aalia-radio/
├── app/
│   ├── Http/Controllers/     # Contrôleurs
│   ├── Models/              # Modèles
│   └── Http/Middleware/     # Middlewares
├── database/
│   ├── migrations/          # Migrations
│   └── seeders/            # Seeders
├── public/
│   ├── css/                # Styles CSS
│   ├── js/                 # JavaScript
│   └── images/             # Images
├── resources/views/
│   ├── layouts/            # Layouts
│   └── pages/              # Pages
└── routes/
    └── web.php             # Routes web
```

## 🚀 Installation et Démarrage

### Option 1 - Version HTML Statique (Recommandée)
1. **Aucun prérequis nécessaire !**
   - Pas besoin d'installer PHP ou un serveur
   - Fonctionne directement dans le navigateur

2. **Démarrage instantané**
   - Ouvrez le fichier `index.html` dans votre navigateur
   - Le site est immédiatement fonctionnel !

3. **Accès au site**
   - Double-cliquez sur `aalia-radio/index.html`
   - Ou faites un clic droit → "Ouvrir avec" → Votre navigateur
   - Le site s'ouvre instantanément !

### Option 2 - Version PHP (si PHP est installé)
1. **Prérequis**
   - PHP 7.4 ou supérieur
   - Serveur web (Apache/Nginx) ou PHP built-in server

2. **Démarrage rapide**
   ```bash
   # Option 1: Utiliser le script de démarrage
   php start.php
   
   # Option 2: Démarrer manuellement
   cd public
   php -S localhost:8000
   ```

3. **Accès au site**
   - Ouvrez votre navigateur
   - Allez sur http://localhost:8000
   - Le site est maintenant accessible !

## 📁 Structure du Projet

```
aalia-radio/
├── index.html              # Version HTML statique (ouvrir directement)
├── demo.html               # Version de démonstration alternative
├── public/
│   ├── css/app.css         # Styles avec couleurs #5a2b8a et #130138
│   └── js/app.js           # JavaScript interactif
├── resources/views/pages/  # Pages PHP (pour version serveur)
├── app/Http/Controllers/   # Contrôleurs PHP
└── README.md               # Documentation complète
```

## 📱 Fonctionnalités Techniques

### Lecteur Radio
- Lecteur audio intégré avec contrôles Play/Pause
- Gestion des erreurs de stream
- Interface utilisateur moderne

### Responsive Design
- Adaptation mobile et tablette
- Navigation hamburger sur mobile
- Grilles flexibles

### Animations
- Animations au scroll
- Transitions fluides
- Effets hover

### Formulaire de Contact
- Validation côté client et serveur
- Messages de confirmation
- Gestion des erreurs

## 🎵 Contenu d'Exemple

Le projet inclut des données d'exemple :
- 4 émissions avec animateurs
- 5 vidéos/podcasts de différents types
- Messages de contact d'exemple

## 🌐 Personnalisation

### Couleurs
Les couleurs peuvent être modifiées dans le fichier `public/css/app.css` :
```css
:root {
    --primary-color: #5a2b8a;
    --secondary-color: #130138;
    --accent-color: #8b5cf6;
}
```

### Contenu
- Modifiez les seeders pour ajouter vos propres données
- Personnalisez les textes dans les vues Blade
- Ajoutez vos propres images dans `public/images/`

## 📞 Support

Pour toute question ou support technique, contactez l'équipe de développement.

---

**Aalia Radio** - Votre radio marocaine de référence 🇲🇦
