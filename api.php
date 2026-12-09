<?php
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Jakarta');

try {
    // Pastikan memakai titik dua 'sqlite:'
    $db = new PDO('sqlite:' . __DIR__ . '/todo.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("PRAGMA journal_mode = MEMORY;");

    // Buat tabel tugas otomatis jika belum ada
    $db->exec("CREATE TABLE IF NOT EXISTS tasks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        is_done INTEGER DEFAULT 0,
        created_at TEXT NOT NULL
    )");

    $method = $_SERVER['REQUEST_METHOD'];
    $input = json_decode(file_get_contents('php://input'), true);

    // 1. READ: Ambil semua daftar tugas
    if ($method === 'GET') {
        $stmt = $db->query("SELECT * FROM tasks ORDER BY is_done ASC, id DESC");
        echo json_encode(['status' => 'ok', 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // 2. CREATE: Tambah tugas baru
    if ($method === 'POST') {
        $title = trim($input['title'] ?? '');
        if ($title === '') {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Judul tugas tidak boleh kosong']);
            exit;
        }
        $stmt = $db->prepare("INSERT INTO tasks (title, is_done, created_at) VALUES (:title, 0, :created_at)");
        $stmt->execute([
            ':title' => $title,
            ':created_at' => date('d M Y, H:i') . ' WIB'
        ]);
        echo json_encode(['status' => 'ok', 'id' => $db->lastInsertId()]);
        exit;
    }

    // 3. UPDATE: Ubah status selesai atau edit judul tugas
    if ($method === 'PUT') {
        $id = (int) ($input['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
            exit;
        }

        if (isset($input['is_done'])) {
            $stmt = $db->prepare("UPDATE tasks SET is_done = :is_done WHERE id = :id");
            $stmt->execute([':is_done' => (int) $input['is_done'], ':id' => $id]);
        }

        if (isset($input['title'])) {
            $title = trim($input['title']);
            if ($title !== '') {
                $stmt = $db->prepare("UPDATE tasks SET title = :title WHERE id = :id");
                $stmt->execute([':title' => $title, ':id' => $id]);
            }
        }

        echo json_encode(['status' => 'ok']);
        exit;
    }

    // 4. DELETE: Hapus tugas
    if ($method === 'DELETE') {
        $id = (int) ($input['id'] ?? 0);
        $stmt = $db->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['status' => 'ok']);
        exit;
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}