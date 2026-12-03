<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$students = readJson('students.json');

if ($method === 'GET') {
    sendJson(['success' => true, 'students' => $students]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input') ?: '{}', true);
    $action = $input['action'] ?? 'add';

    if ($action === 'add' || $action === 'update') {
        $matricule = strtoupper(trim((string) ($input['matricule'] ?? '')));
        $nom = trim((string) ($input['nom'] ?? ''));
        $prenom = trim((string) ($input['prenom'] ?? ''));
        $id = (int) ($input['id'] ?? 0);

        if ($matricule === '' || $nom === '' || $prenom === '') {
            sendJson(['success' => false, 'message' => 'Tous les champs sont obligatoires.'], 400);
        }

        foreach ($students as $st) {
            if (strcasecmp($st['matricule'], $matricule) === 0 && (int) $st['id'] !== $id) {
                sendJson(['success' => false, 'message' => 'Ce matricule existe déjà.'], 409);
            }
        }

        if ($action === 'add') {
            $newStudent = [
                'id' => getNextId($students),
                'matricule' => $matricule,
                'nom' => $nom,
                'prenom' => $prenom,
            ];
            $students[] = $newStudent;
            writeJson('students.json', $students);
            sendJson(['success' => true, 'message' => 'Étudiant ajouté avec succès.', 'student' => $newStudent]);
        }

        foreach ($students as &$st) {
            if ((int) $st['id'] === $id) {
                $st['matricule'] = $matricule;
                $st['nom'] = $nom;
                $st['prenom'] = $prenom;
                writeJson('students.json', $students);
                sendJson(['success' => true, 'message' => 'Étudiant modifié avec succès.']);
            }
        }
        unset($st);
        sendJson(['success' => false, 'message' => 'Étudiant introuvable.'], 404);
    }

    if ($action === 'delete') {
        $id = (int) ($input['id'] ?? 0);
        $students = array_filter($students, fn($st) => (int) $st['id'] !== $id);
        writeJson('students.json', $students);

        $attendance = readJson('attendance.json');
        $attendance = array_filter($attendance, fn($att) => (int) $att['etudiant_id'] !== $id);
        writeJson('attendance.json', $attendance);

        sendJson(['success' => true, 'message' => 'Étudiant supprimé.']);
    }
}

sendJson(['success' => false, 'message' => 'Méthode non autorisée.'], 405);