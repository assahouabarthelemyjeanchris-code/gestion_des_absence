# UniPrésence — Application web de gestion des présences universitaires

Dépôt GitHub : https://github.com/assahouabarthelemyjeanchris-code/gestion_des_absence

## 1. Présentation du projet
**UniPrésence** est une application web collaborative permettant à un enseignant ou un responsable de classe d'enregistrer, consulter et suivre numériquement les présences et absences des étudiants d'une classe universitaire par séance de cours.

## 2. Fonctionnalités principales
- **Gestion des séances** : création et sélection des séances de cours (date, matière, heure de début et heure de fin).
- **Gestion des étudiants** : ajout, modification et suppression avec contrôle d'unicité du matricule.
- **Feuille d'appel** : marquage des présences (`Présent` / `Absent`) sans doublon par étudiant et par séance.
- **Recherche et filtrage** : recherche instantanée par nom, prénom ou matricule et filtre par statut.
- **Historique et statistiques** : suivi chronologique complet et calcul automatique du total d'étudiants, présents, absents et taux de présence.

## 3. Technologies utilisées
- **Frontend** : HTML5, CSS3, JavaScript (Fetch API)
- **Backend & Stockage** : PHP 8.2, stockage léger au format JSON sécurisé (`data/`)
- **Collaboration & CI/CD** : Git, GitHub, GitHub Actions (`verification.yml` et `build.yml`)
- **Conteneurisation** : Docker, Docker Compose, GitHub Container Registry (GHCR)

## 4. Membres de l'équipe et répartition des rôles

| Nom et prénom | Rôle | Branche GitHub | Responsabilités |
| :--- | :--- | :--- | :--- |
| **Assahoua Barthélémy Jean Chris** | Chef de projet & Développeur Backend | `feature/backend` (Mainteneur `main`) | Coordination, revue et fusion des PR, API PHP (`php/`), stockage JSON (`data/`), logique JavaScript (`js/script.js`), CI/CD et Docker |
| **Gnagne Keanet Marc-Yvann** | Développeur Frontend | `feature/frontend` | Structure HTML complète de l'interface, formulaires et tableaux (`index.php`) |
| **Kouya Yvan** | Développeur Design | `feature/design` | Conception graphique, mise en page responsive et composants UI (`css/style.css`) |

## 5. Organisation Git et intégration continue (CI/CD)
- **Branche principale (`main`)** : version stable validée uniquement par Pull Request (aucun push direct).
- **Quotas respectés** : maximum **10 commits** et **5 Pull Requests** par collaborateur.
- **Vérification continue (`.github/workflows/verification.yml`)** : contrôle automatique de la syntaxe de tous les fichiers PHP (`php -l`) à chaque `push` et chaque `pull_request`.
- **Build continu (`.github/workflows/build.yml`)** : construction et publication automatiques de l'image Docker sur GHCR après chaque fusion sur `main`.

## 6. Installation et exécution

### Option A — Via l'image Docker publiée (recommandé)
```bash
docker pull ghcr.io/assahouabarthelemyjeanchris-code/gestion_des_absence:latest
docker run -d -p 8080:80 ghcr.io/assahouabarthelemyjeanchris-code/gestion_des_absence:latest
