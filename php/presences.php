<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$students = readJson('students.json');
$sessions = readJson('sessions.json');
$attendance = readJson('attendance.json');

if ($method === 'GET') {
    $seanceId = (int) ($_GET['seance_id'] ?? 0);

    $statusByStudent = [];
    foreach ($attendance as $att) {
        if ((int) $att['seance_id'] === $seanceId) {
            $statusByStudent[(int) $att['etudiant_id']] = $att['statut'];
        }
    }

    $records = [];
    $presents = 0;
    $absents = 0;

    foreach ($students as $st) {
        $sid = (int) $st['id'];
        $statut = $statusByStudent[$sid] ?? 'non_marque';
        if ($statut === 'present') {
            $presents++;
        } elseif ($statut === 'absent') {
            $absents++;
        }
        $records[] = [
            'id' => $sid,
            'matricule' => $st['matricule'],
            'nom' => $st['nom'],
            'prenom' => $st['prenom'],
            'statut' => $statut,
        ];
    }

    $studentsMap = array_column($students, null, 'id');
    $sessionsMap = array_column($sessions, null, 'id');
    $history = [];

    foreach (array_reverse($attendance) as $att) {
        $st = $studentsMap[$att['etudiant_id']] ?? null;
        $se = $sessionsMap[$att['seance_id']] ?? null;
        if ($st && $se) {
            $history[] = [
                'date' => $se['date'],
                'matiere' => $se['matiere'],
                'horaire' => $se['heure_debut'] . ' - ' . $se['heure_fin'],
                'matricule' => $st['matricule'],
                'etudiant' => $st['prenom'] . ' ' . $st['nom'],
                'statut' => $att['statut'],
            ];
        }
    }

    $total = count($students);
    $taux = $total > 0 ? round(($presents / $total) * 100, 1) : 0;

    sendJson([
        'success' => true,
        'records' => $records,
        'history' => $history,
        'stats' => [
            'total' => $total,
            'presents' => $presents,
            'absents' => $absents,
            'taux' => $taux,
        ],
    ]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input') ?: '{}', true);
    $seanceId = (int) ($input['seance_id'] ?? 0);
    $etudiantId = (int) ($input['etudiant_id'] ?? 0);
    $statut = (string) ($input['statut'] ?? '');

    if ($seanceId <= 0 || $etudiantId <= 0 || !in_array($statut, ['present', 'absent'], true)) {
        sendJson(['success' => false, 'message' => 'Données de présence invalides.'], 400);
    }

    $updated = false;
    foreach ($attendance as &$att) {
        if ((int) $att['etudiant_id'] === $etudiantId && (int) $att['seance_id'] === $seanceId) {
            $att['statut'] = $statut;
            $updated = true;
            break;
        }
    }
    unset($att);

    if (!$updated) {
        $attendance[] = [
            'id' => getNextId($attendance),
            'etudiant_id' => $etudiantId,
            'seance_id' => $seanceId,
            'statut' => $statut,
        ];
    }

    writeJson('attendance.json', $attendance);
    sendJson(['success' => true, 'message' => 'Présence enregistrée.']);
}

sendJson(['success' => false, 'message' => 'Méthode non autorisée.'], 405);