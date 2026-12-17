<?php
// JamLab: egne låter lagret på kontoen. Generert av JamLab-bygget fra server/api.php, ikke rediger her.
//   GET                          -> {songs:[{id,song}], limit}
//   POST {action:save,id,song}   -> {ok:true}
//   POST {action:delete,id}      -> {ok:true}
// Skriving krever full tilgang (VIP på Rockeskolen). POST må ha headeren X-JamLab: 1,
// som et skjema fra et annet nettsted ikke kan sette.
require $_SERVER['DOCUMENT_ROOT'] . '/members/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const JAMLAB_SONG_LIMIT = 1000;
const JAMLAB_SONG_MAX_BYTES = 65536;

function jamlab_reply(int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$user = current_user();
if (!$user) jamlab_reply(401, ['error' => 'login']);
if (!$pdo instanceof PDO) jamlab_reply(500, ['error' => 'db']);

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS jamlab_songs (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        song_id VARCHAR(80) NOT NULL,
        title VARCHAR(200) NOT NULL,
        data MEDIUMTEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY user_song (user_id, song_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Throwable $e) {
    jamlab_reply(500, ['error' => 'db']);
}

$userId = (int)$user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT song_id, data FROM jamlab_songs WHERE user_id = ? ORDER BY created_at, id');
    $stmt->execute([$userId]);
    $songs = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $song = json_decode($row['data'], true);
        if (is_array($song)) $songs[] = ['id' => $row['song_id'], 'song' => $song];
    }
    jamlab_reply(200, ['songs' => $songs, 'limit' => JAMLAB_SONG_LIMIT]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jamlab_reply(405, ['error' => 'method']);
if (($_SERVER['HTTP_X_JAMLAB'] ?? '') !== '1') jamlab_reply(403, ['error' => 'header']);
if (!(bool)(has_rockeskolen_access($user))) jamlab_reply(403, ['error' => 'access']);

$raw = file_get_contents('php://input', false, null, 0, JAMLAB_SONG_MAX_BYTES + 1024);
$in = json_decode((string)$raw, true);
if (!is_array($in)) jamlab_reply(400, ['error' => 'json']);

$songId = (string)($in['id'] ?? '');
if (!preg_match('/^user-[a-z0-9-]{1,74}$/', $songId)) jamlab_reply(400, ['error' => 'id']);

$action = (string)($in['action'] ?? '');

if ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM jamlab_songs WHERE user_id = ? AND song_id = ?');
    $stmt->execute([$userId, $songId]);
    jamlab_reply(200, ['ok' => true]);
}

if ($action !== 'save') jamlab_reply(400, ['error' => 'action']);

$song = $in['song'] ?? null;
if (!is_array($song) || !is_string($song['title'] ?? null) || !is_array($song['sections'] ?? null)) jamlab_reply(400, ['error' => 'song']);
$data = json_encode($song, JSON_UNESCAPED_UNICODE);
if ($data === false || strlen($data) > JAMLAB_SONG_MAX_BYTES) jamlab_reply(413, ['error' => 'size']);
$title = mb_substr(trim($song['title']), 0, 200) ?: '?';

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT 1 FROM jamlab_songs WHERE user_id = ? AND song_id = ? FOR UPDATE');
    $stmt->execute([$userId, $songId]);
    if (!$stmt->fetchColumn()) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM jamlab_songs WHERE user_id = ?');
        $stmt->execute([$userId]);
        if ((int)$stmt->fetchColumn() >= JAMLAB_SONG_LIMIT) {
            $pdo->rollBack();
            jamlab_reply(409, ['error' => 'limit', 'limit' => JAMLAB_SONG_LIMIT]);
        }
    }
    $stmt = $pdo->prepare('INSERT INTO jamlab_songs (user_id, song_id, title, data) VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE title = VALUES(title), data = VALUES(data)');
    $stmt->execute([$userId, $songId, $title, $data]);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    jamlab_reply(500, ['error' => 'db']);
}
jamlab_reply(200, ['ok' => true]);
