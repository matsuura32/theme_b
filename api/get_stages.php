<?php
// ファイル②：C:\xampp\htdocs\theme_b\api\get_stages.php（API①：ステージ一覧を JSON で返す）
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';

try {
    $pdo = getDbConnection();
    $sql = 'SELECT id, name, recommended_level, description FROM stages ORDER BY id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $stages = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'stages' => $stages], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'ステージ取得エラー: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
