let allRecords = [];

function showToast(message, isError = false) {
    const toast = document.getElementById('toast-message');
    if (!toast) return;
    toast.textContent = message;
    toast.className = isError ? 'toast error show' : 'toast success show';
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

async function loadSessions(selectFirst = false) {
    const res = await fetch('php/seances.php');
    const data = await res.json();
    const select = document.getElementById('select-seance');
    if (!select || !data.success) return;

    const currentVal = select.value;
    select.innerHTML = '<option value="">-- Sélectionner une séance --</option>';

    data.sessions.forEach((s) => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = `${s.date} | ${s.matiere} (${s.heure_debut} - ${s.heure_fin})`;
        select.appendChild(opt);
    });

    if (selectFirst && data.sessions.length > 0) {
        select.value = data.sessions[0].id;
    } else if (currentVal) {
        select.value = currentVal;
    }

    await loadAttendance();
}

async function loadAttendance() {
    const seanceId = document.getElementById('select-seance')?.value || 0;
    const res = await fetch(`php/presences.php?seance_id=${encodeURIComponent(seanceId)}`);
    const data = await res.json();
    if (!data.success) return;

    allRecords = data.records;
    document.getElementById('stat-total').textContent = data.stats.total;
    document.getElementById('stat-presents').textContent = data.stats.presents;
    document.getElementById('stat-absents').textContent = data.stats.absents;
    document.getElementById('stat-taux').textContent = `${data.stats.taux}%`;

    renderStudentsTable();
    renderHistoryTable(data.history);
}

function renderStudentsTable() {
    const tbody = document.getElementById('tbody-etudiants');
    const query = (document.getElementById('search-etudiant')?.value || '').toLowerCase();
    const filter = document.getElementById('filter-statut')?.value || 'all';
    if (!tbody) return;

    const filtered = allRecords.filter((st) => {
        const matchText =
            st.matricule.toLowerCase().includes(query) ||
            st.nom.toLowerCase().includes(query) ||
            st.prenom.toLowerCase().includes(query);
        const matchStatus = filter === 'all' || st.statut === filter;
        return matchText && matchStatus;
    });

    if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="empty-row">Aucun étudiant trouvé.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered
        .map((st) => {
            let badge = '<span class="badge badge-neutral">Non marqué</span>';
            if (st.statut === 'present') badge = '<span class="badge badge-present">Présent</span>';
            if (st.statut === 'absent') badge = '<span class="badge badge-absent">Absent</span>';

            return `
            <tr>
                <td><strong>${escapeHtml(st.matricule)}</strong></td>
                <td>${escapeHtml(st.nom)} ${escapeHtml(st.prenom)}</td>
                <td>${badge}</td>
                <td class="actions-cell">
                    <button type="button" class="btn btn-sm btn-success" onclick="markAttendance(${st.id}, 'present')">Présent</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="markAttendance(${st.id}, 'absent')">Absent</button>
                </td>
                <td class="actions-cell">
                    <button type="button" class="btn btn-sm btn-warning" onclick="editStudent(${st.id}, '${escapeHtml(st.matricule)}', '${escapeHtml(st.nom)}', '${escapeHtml(st.prenom)}')">Modifier</button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="deleteStudent(${st.id})">Supprimer</button>
                </td>
            </tr>`;
        })
        .join('');
}

function renderHistoryTable(history) {
    const tbody = document.getElementById('tbody-historique');
    if (!tbody) return;

    if (history.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="empty-row">Aucun historique enregistré.</td></tr>';
        return;
    }

    tbody.innerHTML = history
        .map((item) => {
            const badge =
                item.statut === 'present'
                    ? '<span class="badge badge-present">Présent</span>'
                    : '<span class="badge badge-absent">Absent</span>';
            return `
            <tr>
                <td>${escapeHtml(item.date)} (${escapeHtml(item.horaire)})</td>
                <td>${escapeHtml(item.matiere)}</td>
                <td>${escapeHtml(item.matricule)}</td>
                <td>${escapeHtml(item.etudiant)}</td>
                <td>${badge}</td>
            </tr>`;
        })
        .join('');
}

async function markAttendance(etudiantId, statut) {
    const seanceId = document.getElementById('select-seance')?.value;
    if (!seanceId) {
        showToast('Veuillez d’abord sélectionner ou créer une séance.', true);
        return;
    }

    const res = await fetch('php/presences.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ seance_id: Number(seanceId), etudiant_id: etudiantId, statut }),
    });
    const data = await res.json();
    showToast(data.message, !data.success);
    if (data.success) await loadAttendance();
}

function editStudent(id, matricule, nom, prenom) {
    document.getElementById('etudiant-id').value = id;
    document.getElementById('etudiant-matricule').value = matricule;
    document.getElementById('etudiant-nom').value = nom;
    document.getElementById('etudiant-prenom').value = prenom;
    document.getElementById('btn-submit-etudiant').textContent = 'Mettre à jour';
    document.getElementById('btn-cancel-edit').style.display = 'inline-block';
}

function resetStudentForm() {
    document.getElementById('form-etudiant').reset();
    document.getElementById('etudiant-id').value = '';
    document.getElementById('btn-submit-etudiant').textContent = 'Ajouter l’étudiant';
    document.getElementById('btn-cancel-edit').style.display = 'none';
}

async function deleteStudent(id) {
    if (!confirm('Supprimer cet étudiant et ses présences ?')) return;
    const res = await fetch('php/etudiants.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', id }),
    });
    const data = await res.json();
    showToast(data.message, !data.success);
    if (data.success) await loadAttendance();
}

document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('seance-date');
    if (dateInput) dateInput.valueAsDate = new Date();

    loadSessions(true);

    document.getElementById('select-seance')?.addEventListener('change', loadAttendance);
    document.getElementById('search-etudiant')?.addEventListener('input', renderStudentsTable);
    document.getElementById('filter-statut')?.addEventListener('change', renderStudentsTable);
    document.getElementById('btn-cancel-edit')?.addEventListener('click', resetStudentForm);

    document.getElementById('form-seance')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            date: document.getElementById('seance-date').value,
            matiere: document.getElementById('seance-matiere').value,
            heure_debut: document.getElementById('seance-debut').value,
            heure_fin: document.getElementById('seance-fin').value,
        };
        const res = await fetch('php/seances.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        showToast(data.message, !data.success);
        if (data.success) {
            e.target.reset();
            if (dateInput) dateInput.valueAsDate = new Date();
            await loadSessions(true);
        }
    });

    document.getElementById('form-etudiant')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('etudiant-id').value;
        const payload = {
            action: id ? 'update' : 'add',
            id: id ? Number(id) : 0,
            matricule: document.getElementById('etudiant-matricule').value,
            nom: document.getElementById('etudiant-nom').value,
            prenom: document.getElementById('etudiant-prenom').value,
        };
        const res = await fetch('php/etudiants.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        showToast(data.message, !data.success);
        if (data.success) {
            resetStudentForm();
            await loadAttendance();
        }
    });
});