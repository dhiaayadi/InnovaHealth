# InnovaHealth
# 🌐 InnovaHealth – Application Web (Symfony)

> Partie **Symfony 6.4** du projet académique **PIDEV 3A**  
> Réalisé à [Esprit School of Engineering](https://esprit.tn)  
> Année universitaire : **2024–2025**

---

## 🧾 Présentation

InnovaHealth est une application web développée avec **Symfony** qui offre une solution complète pour la gestion de la santé. Elle permet l’accès sécurisé aux fonctionnalités essentielles pour les patients, les médecins et les administrateurs, et intègre des services avancés comme la reconnaissance faciale, la confirmation par SMS, les statistiques dynamiques, et l'intelligence artificielle.

---

## 🚀 Fonctionnalités Symfony

### 🔐 Authentification & Gestion des Utilisateurs
- Accès sécurisé basé sur les rôles (`PATIENT`, `MEDECIN`, `ADMIN`)
- Connexion avec **CAPTCHA** pour éviter les bots
- Connexion par **reconnaissance faciale** (OpenCV/Dlib)
- Vérification d’email à l'inscription et **réinitialisation du mot de passe**
- **Statistiques avancées** :
  - Nombre total d’utilisateurs
  - Inscriptions mensuelles
  - Pourcentage par rôle (patients / médecins / admins)
  - Tentatives de connexion avec reconnaissance faciale
- Outils admin :
  - Blocage / déblocage d’utilisateurs suspects

---

### 📅 Gestion des Rendez-vous
- Confirmation automatique par **SMS** via **API Twilio**
- 📅 **Calendrier interactif** avec **glisser-déposer** (FullCalendar.js + AJAX)
- 🔁 Mise à jour en temps réel sans rechargement de page
- 📊 Statistiques :
  - Jours/heures de forte affluence
  - Services les plus sollicités
  - Optimisation des ressources médicales
- ⏱️ Affichage du **temps restant** avant chaque rendez-vous grâce à **KnpTimeBundle**

---

### 🩺 Gestion du Suivi Médical
- 🗂️ Dossier médical unique avec formulaire structuré
- 🗂️ Dans chaque dossier médical un rapport medicale avec formulaire structuré
- 🔍 Recherche rapide par **groupe sanguin**
- 📈 Statistiques médicales : répartition des groupes sanguins
- 📲 **QR Code** généré automatiquement pour chaque dossier patient
- 🖨️ Export PDF des rapports médicaux (via DomPDF)

---

### 📩 Gestion des Réclamations
- 📱 Formulaire dynamique selon le type de service
- 📧 Envoi automatique d’e-mail aux administrateurs (stmp)
- ➕ Traitement de rèclamation (résolus ou en attente)
- 📋 Tableau de bord : tri, 
- 🔍 Recherche (Ajax) des rèclamtions par le non  
- 📝 Réponses aux réclamations 

---

### 🎓 Gestion des Formations
- ➕ Ajout de formations par l’administrateur
- 🔔 **Notification instantanée** au personnel médical
- 📲 Confirmation d'inscription par **SMS (Twilio)**
- 💳 Paiement sécurisé via **API Stripe**
- 📊 Statistiques : nombre d'inscrits par formation
- 🧾 **Export PDF** de la liste complète des formations
- 🔍 Recherche dynamique et **filtrage intelligent**
- ❌ **API Bad Words** pour contrôler le contenu soumis

---

### 🛍️ Gestion des Offres
- 🔍 Recherche dynamique en temps réel
- 🗂️ Tri intelligent : par prix, popularité, date
- 📜 Consultation, commande et suivi des offres
- 📦 Historique des commandes
- 📊 Statistiques :
  - Sponsors : contribution financière/visibilité
  - Offres : les plus vues, les plus commandées, les moins performantes
  - Revenus mensuels/annuels
- 🗺️ **API MapsTree** pour géolocalisation du client
- 📧 Confirmation par e-mail après commande contenant :
  - 🎟️ QR Code unique
  - 🔗 Lien sécurisé pour paiement (Stripe)
  - 📝 PDF détaillé (offre, prix, lieu, date)
- 🤖 **Intelligence Artificielle** :
  - Recommandations personnalisées
  - Prédictions d’intérêt selon l’historique
  - Optimisation des suggestions selon le profil et les tendances

---

## 🛠️ Technologies Utilisées

### Backend
- **Symfony 6.4**
- **PHP 8.2**
- Doctrine ORM
- KnpTimeBundle
- DomPDF / SwiftMailer
- Symfony Security / OAuth / CAPTCHA

### Frontend
- HTML5 / CSS3 / JavaScript
- Twig
- AJAX / FullCalendar.js
- Chart.js (statistiques visuelles)

### Base de Données
- MySQL

### APIs externes
- Twilio API (envoi de SMS)
- Stripe API (paiement en ligne)
- Email stmp 
- ZXing (QR Code)
- MapsTree API (géolocalisation)
- OpenCV / Dlib (reconnaissance faciale)
- API Bad Words (modération automatique)

---

## 📁 Structure du projet
/src -> Contrôleurs, Entités, Formulaires
/templates -> Vues Twig
/public -> Fichiers publics (JS/CSS/Images)
/config -> Fichiers de configuration Symfony
/migrations -> Scripts de migration Doctrine

----Remerciment----
Ce projet a été développé dans le cadre du module PIDEV 3A à Esprit School of Engineering.
Merci à tous les encadrants pédagogiques et à l’équipe projet pour leur investissement et leur travail collaboratif.


