# gestion_des_absence
# UniPrésence — Application de gestion des présences

## 1. Présentation du projet

**UniPrésence** est une application web destinée à faciliter la gestion des présences et des absences des étudiants d'une classe universitaire.

Le projet est réalisé dans un cadre académique collaboratif. Il vise à mettre en pratique les connaissances en développement web, en gestion de versions avec Git/GitHub et en intégration continue.

L'application sera développée avec HTML, CSS, JavaScript et PHP. Les données seront enregistrées dans des fichiers JSON, sans utilisation de base de données MySQL.

## 2. Objectifs

- Faciliter l'enregistrement des présences.
- Gérer la liste des étudiants d'une classe.
- Organiser les séances de cours.
- Consulter l'historique des présences et des absences.
- Produire des statistiques simples.
- Apprendre à travailler en équipe avec Git et GitHub.

## 3. Fonctionnalités principales

- Ajouter, modifier et supprimer un étudiant.
- Afficher la liste des étudiants.
- Créer une séance de cours.
- Enregistrer la présence ou l'absence d'un étudiant.
- Consulter l'historique des présences.
- Calculer les statistiques de présence et d'absence.
- Rechercher un étudiant.

## 4. Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Mise en forme et design |
| JavaScript | Interactions et dynamisme |
| PHP | Traitement des données |
| JSON | Stockage des informations |
| Git | Gestion des versions |
| GitHub | Collaboration et hébergement du code |
| GitHub Actions | Intégration continue |
| Docker | Conteneurisation de l'application |

## 5. Membres de l'équipe

| Nom et prénom | Responsabilité |
|---|---|
| Assahoua Barthélémy Jean Chris | Chef de projet, coordination et Développement JavaScript et Backend PHP/JSON |
| Kouya Yvan | Développement CSS et conception du design |
| Gnagne Keanet Marc-Yvann | développement Frontend |

## 6. Organisation des branches

Le projet utilise une organisation basée sur plusieurs branches :

- `main` : branche principale contenant les versions validées du projet.
- `feature/frontend` : développement de l'interface HTML.
- `feature/design` : développement du design CSS.
- `feature/backend` : développement des fonctionnalités JavaScript et PHP.

Chaque collaborateur travaille sur sa propre branche et propose ses modifications à travers une Pull Request.

Les modifications ne sont intégrées à `main` qu'après vérification.

## 7. Règles de collaboration

- Chaque membre doit utiliser sa branche de travail.
- Chaque membre est limité à 10 commits maximum.
- Chaque membre est limité à 5 Pull Requests maximum.
- Les messages de commit doivent être explicites.
- Les Pull Requests doivent être vérifiées avant leur fusion.
- Les modifications directes sur `main` sont interdites.
- Les vérifications automatiques doivent réussir avant la fusion.

## 8. Intégration continue

GitHub Actions sera utilisé pour :

1. Vérifier la syntaxe des fichiers PHP à chaque push.
2. Vérifier les Pull Requests.
3. Construire automatiquement l'image Docker lorsque des modifications sont intégrées à `main`.

## 9. Docker

Une image Docker sera créée afin de faciliter l'installation et l'exécution de l'application sur différentes machines.

Le projet utilisera PHP avec Apache comme environnement d'exécution.


**Nom du projet :** Gestion des Absences  
**Dépôt GitHub :** gestion_des_absence  
**Branche principale :** main  
**Équipe :** 3 collaborateurs
