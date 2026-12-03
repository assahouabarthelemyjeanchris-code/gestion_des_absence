<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$sessions = readJson('sessions.json');

if ($method === 'GET') {
    usort($sessions, fn($a, $b) => $b['id'] <=> $a['id']);
    sendJson(['success' => true, 'sessions' => $sessions]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input') ?: '{}', true);
    $date = trim((string) ($input['date'] ?? ''));
    $matiere = trim((string) ($input['matiere'] ?? ''));
    $heureDebut = trim((string) ($input['heure_debut'] ?? ''));
    $heureFin = trim((string) ($input['heure_fin'] ?? ''));

    if ($date === '' || $matiere === '' || $heureDebut === '' || $heureFin === '') {
        sendJson(['success' => false, 'message' => 'Veuillez remplir tous les champs de la séance.'], 400);
    }

    $newSession = [
        'id' => getNextId($sessions),
        'date' => $date,
        'matiere' => $matiere,
        'heure_debut' => $heureDebut,
        'heure_fin' => $heureFin,
    ];

    $sessions[] = $newSession;
    writeJson('sessions.json', $sessions);
    sendJson(['success' => true, 'message' => 'Séance créée.', 'session' => $newSession]);
}

sendJson(['success' => false, 'message' => 'Méthode non autorisée.'], 405);