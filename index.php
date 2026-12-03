<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPrésence — Gestion des présences universitaires</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container">
            <h1>UniPrésence</h1>
            <p>Suivi numérique des présences et absences universitaires</p>
        </div>
    </header>

    <main class="container">
        <div id="toast-message" class="toast"></div>

        <!-- Statistiques -->
        <section class="stats-grid">
            <article class="stat-card">
                <span class="stat-label">Total Étudiants</span>
                <strong id="stat-total" class="stat-value">0</strong>
            </article>
            <article class="stat-card stat-success">
                <span class="stat-label">Présents (Séance)</span>
                <strong id="stat-presents" class="stat-value">0</strong>
            </article>
            <article class="stat-card stat-danger">
                <span class="stat-label">Absents (Séance)</span>
                <strong id="stat-absents" class="stat-value">0</strong>
            </article>
            <article class="stat-card stat-info">
                <span class="stat-label">Taux de présence</span>
                <strong id="stat-taux" class="stat-value">0%</strong>
            </article>
        </section>

        <!-- Formulaires Séance & Étudiant -->
        <section class="grid-2">
            <div class="card">
                <h2>1. Séances de cours</h2>
                <form id="form-seance" class="form-grid">
                    <input type="date" id="seance-date" required>
                    <input type="text" id="seance-matiere" placeholder="Matière (ex: Algorithmique)" required>
                    <div class="time-row">
                        <input type="time" id="seance-debut" value="08:00" required>
                        <input type="time" id="seance-fin" value="10:00" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Créer la séance</button>
                </form>
                <div class="select-box">
                    <label for="select-seance">Séance active pour l'appel :</label>
                    <select id="select-seance"></select>
                </div>
            </div>

            <div class="card">
                <h2>2. Gestion des étudiants</h2>
                <form id="form-etudiant" class="form-grid">
                    <input type="hidden" id="etudiant-id">
                    <input type="text" id="etudiant-matricule" placeholder="Matricule (ex: INF001)" required>
                    <input type="text" id="etudiant-nom" placeholder="Nom" required>
                    <input type="text" id="etudiant-prenom" placeholder="Prénom" required>
                    <div class="btn-group">
                        <button type="submit" id="btn-submit-etudiant" class="btn btn-primary">Ajouter l’étudiant</button>
                        <button type="button" id="btn-cancel-edit" class="btn btn-secondary" style="display:none;">Annuler</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Feuille d'appel -->
        <section class="card">
            <div class="section-header">
                <h2>3. Feuille d'appel de la classe</h2>
                <div class="filters">
                    <input type="text" id="search-etudiant" placeholder="Rechercher nom ou matricule...">
                    <select id="filter-statut">
                        <option value="all">Tous les statuts</option>
                        <option value="present">Présents</option>
                        <option value="absent">Absents</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom & Prénom</th>
                            <th>Statut</th>
                            <th>Marquer présence</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-etudiants"></tbody>
                </table>
            </div>
        </section>

        <!-- Historique -->
        <section class="card">
            <h2>4. Historique complet des présences</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date & Horaire</th>
                            <th>Matière</th>
                            <th>Matricule</th>
                            <th>Étudiant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-historique"></tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>