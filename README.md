# CRUD Étudiants - CodeIgniter 3

Une application web simple de gestion des étudiants développée avec le framework PHP CodeIgniter 3.

## 📋 Description

Ce projet est un système CRUD (Create, Read, Update, Delete) permettant de gérer les informations des étudiants. L'application permet d'ajouter, consulter, modifier et supprimer des étudiants avec les fonctionnalités suivantes :

- **Gestion complète des étudiants** avec matricule unique
- **Interface utilisateur simple et épurée**
- **Validation des données** côté serveur
- **Messages de confirmation** pour les actions
- **Design responsive** et minimaliste

## 🚀 Fonctionnalités

### ✨ Caractéristiques principales

- **Création** : Ajouter de nouveaux étudiants avec leurs informations
- **Lecture** : Afficher la liste complète des étudiants
- **Modification** : Mettre à jour les informations d'un étudiant existant
- **Suppression** : Supprimer un étudiant avec confirmation
- **Validation** : Vérification automatique du matricule unique
- **Sécurité** : Protection XSS avec htmlspecialchars()

### 📊 Champs des étudiants

- **Matricule** (unique, obligatoire)
- **Nom** (obligatoire)
- **Prénom** (obligatoire)
- **Email** (optionnel)
- **Téléphone** (optionnel)
- **Date de naissance** (optionnel)

## 🛠️ Stack Technique

- **Backend** : PHP 7+, CodeIgniter 3
- **Frontend** : HTML5, CSS3, JavaScript
- **Base de données** : MySQL
- **Style** : CSS personnalisé (design minimaliste)
- **Sécurité** : CodeIgniter Security Library

## 📁 Structure du Projet

```
codeigniter1/
├── application/
│   ├── controllers/
│   │   └── Students.php          # Contrôleur principal CRUD
│   ├── models/
│   │   └── Student_model.php      # Modèle de données
│   └── views/
│       └── students/
│           ├── index.php          # Liste des étudiants
│           ├── create.php         # Formulaire d'ajout
│           └── edit.php           # Formulaire de modification
├── system/                        # Fichiers système CodeIgniter
└── README.md                      # Ce fichier
```



## 🎯 Utilisation

### Accès à l'application

Pour accéder à l'application apres le steup , ouvrez votre navigateur et naviguez vers :
```
http://localhost/codeigniter1/index.php/students
```

### Navigation

- **Page d'accueil** : Liste complète des étudiants
- **Ajouter un étudiant** : Bouton "➕ Ajouter un étudiant"
- **Modifier** : Bouton "Modifier" dans chaque ligne
- **Supprimer** : Bouton "Supprimer" avec confirmation

### Flux de travail typique

1. **Consultation** : La page d'accueil affiche tous les étudiants
2. **Ajout** : Cliquer sur "Ajouter un étudiant" → Remplir le formulaire → Valider
3. **Modification** : Cliquer sur "Modifier" → Changer les informations → Mettre à jour
4. **Suppression** : Cliquer sur "Supprimer" → Confirmer la suppression



**Note** : Ce projet est conçu pour être simple et éducatif, parfait pour apprendre les bases du développement web avec PHP et CodeIgniter.
