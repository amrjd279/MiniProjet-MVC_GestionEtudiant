# 🎓 Gestion des étudiants – PHP MVC

Application web de gestion des étudiants développée avec PHP et l'architecture MVC (Model – View – Controller).

## 📌 Description du projet

Ce projet a pour objectif de développer une application web permettant de gérer les informations des étudiants à l'aide d'une architecture MVC.

L'application est organisée en plusieurs dossiers afin de séparer les responsabilités du code.

## 🛠️ Technologies utilisées

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- WAMP
- Visual Studio Code
- Git et GitHub

## 📁 Structure du projet

```text
Gestion-Etudiants/
│
├── assets/
│   └── style.css
│
├── config/
│   └── database.php
│
├── controllers/
│   └── EtudiantController.php
│
├── models/
│   └── Etudiant.php
│
├── views/
│   └── EtudiantView.php
├── Guide_revision_PHP_MVC_Amr.docx
├── README.md
├── gestion_etudiants.sql
└── README.md
```

## 🏗️ Architecture MVC

L'application utilise le modèle MVC :

- **Model :** gère les données et les interactions avec la base de données.
- **View :** affiche les informations à l'utilisateur.
- **Controller :** traite les demandes et coordonne le Model et la View.

## 🗄️ Base de données

Nom de la base de données : `gestion_etudiants`

Le fichier `gestion_etudiants.sql` permet de créer la base de données et la table `etudiants`.

## ⚙️ Installation

1. Installer WAMP.
2. Démarrer les services Apache et MySQL.
3. Placer le projet dans le dossier `www` de WAMP.
4. Ouvrir phpMyAdmin.
5. Importer le fichier `gestion_etudiants.sql`.
6. Configurer la connexion à la base de données dans `config/database.php`.
7. Ouvrir le navigateur à l'adresse :

```text
[http://localhost/MiniProjet-MVC_GestionEtudiant/](http://localhost/amrjd279/MiniProjet-MVC_GestionEtudiant/)
```

## 🚀 Objectifs pédagogiques

- Comprendre l'architecture MVC.
- Apprendre à organiser un projet PHP.
- Utiliser PHP avec MySQL.
- Séparer les modèles, les vues et les contrôleurs.
- Utiliser Git et GitHub pour suivre les modifications.

## 👨‍💻 Auteur

Projet académique réalisé dans le cadre de la formation en informatique – Développement.

---

**Project status:** In development.
