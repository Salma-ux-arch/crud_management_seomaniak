# 🏛️ Luxury CRM Lite - Système de Gestion de Leads (CRUD)

## 📌 Description du Projet

*Luxury CRM Lite* est une application web moderne et complète de gestion de leads, développée en *PHP Natif* et *MySQL. Réalisé dans le cadre du test technique de l'agence **Seomaniak*, ce projet a pour objectif de démontrer la maîtrise des opérations CRUD, l'organisation du code et la mise en place d'une interface utilisateur moderne et intuitive.

Le projet adopte une structure claire permettant une séparation des traitements, une maintenance simplifiée et une expérience utilisateur inspirée d'une identité visuelle premium basée sur un thème *Luxury Dark & Gold*.

---

## 🛠️ Stack Technique & Spécifications

* *Backend :* PHP 8 (Logique procédurale, gestion des traitements et contrôle des flux)

* *Base de Données :* MySQL avec MySQLi pour la gestion des opérations CRUD

* *Frontend & UI :*
   - HTML5
   - CSS3 personnalisé
   - Bootstrap 5
   - Vanilla JavaScript

---

## 📂 Architecture & Structure du Code

Le projet utilise une organisation claire des fichiers afin de séparer la connexion à la base de données, les traitements des données et l'interface utilisateur.

text
LuxuryCRM-Lite/
│
├── include/
│   ├── config.php      # Connexion centrale à la base de données (MySQLi)
│   ├── insert.php      # Traitement sécurisé des requêtes d'ajout
│   ├── edit.php        # Gestion des données à modifier
│   └── delete.php      # Traitement des requêtes de suppression
│
├── index.php           # Dashboard principal et affichage dynamique des leads
├── update.php          # Interface et traitement de mise à jour des leads
├── style.css           # Feuille de style personnalisée (Luxury Theme)
└── README.md           # Documentation technique du projet


---

## ✨ Fonctionnalités

✔️ Ajouter un lead (Create)

✔️ Afficher tous les leads (Read)

✔️ Modifier un lead (Update)

✔️ Supprimer un lead (Delete)

✔️ Validation des formulaires

✔️ Interface responsive (Desktop / Tablette / Mobile)

✔️ Gestion des messages utilisateur (succès / erreur)

✔️ Design moderne inspiré d'une identité premium

---

## 🎯 Objectif Technique

Ce projet a été développé afin de mettre en pratique :

- Les opérations CRUD complètes
- L'organisation propre du code
- L'intégration d'une interface moderne
- La gestion dynamique des données avec PHP et MySQL
- Les bonnes pratiques de développement web

---