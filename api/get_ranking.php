<?php
// ファイル③：C:\xampp\htdocs\theme_b\api\get_ranking.php（API②：指定ステージのランキング一覧・GET）
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';

$stageId = isset($_GET['stage_id']) ? (int)$_GET['stage_id'] : 1; // URL の ?stage_id=1 を取得（未指定時は 1）

try {
    $pdo = getDbConnection();

    // 1. ステージ情報を 1 件取得
    $stmtStage = $pdo->prepare('SELECT id, name, recommended_level, description FROM stages WHERE id = :stage_id');
    $stmtStage->execute([':stage_id' => $stageId]);
    $stage = $stmtStage->fetch();

    if (!$stage) {
        echo json_encode(['status' => 'error', 'message' => '指定されたステージが見つかりません。'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. スコア上位10件をプレイヤー名と結合して取得（スコア降順・同点なら達成日時昇順）
    $sqlRanking = 'SELECT s.id AS score_id, s.user_id, u.name AS player_name, s.score, s.played_at
                   FROM scores s
                   INNER JOIN users u ON s.user_id = u.id
                   WHERE s.stage_id = :stage_id
                   ORDER BY s.score DESC, s.played_at ASC
                   LIMIT 10';
    $stmtRanking = $pdo->prepare($sqlRanking);
    $stmtRanking->execute([':stage_id' => $stageId]);
    $ranking = $stmtRanking->fetchAll();

    // 3. ステージ情報とランキング一覧をまとめて JSON 返却
    echo json_encode(['status' => 'success', 'stage' => $stage, 'ranking' => $ranking], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'ランキング取得エラー: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
