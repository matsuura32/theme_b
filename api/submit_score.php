<?php
// ファイル④：C:\xampp\htdocs\theme_b\api\submit_score.php（API③：スコア送信・戦績登録・POST）
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';

$userId  = isset($_POST['user_id'])  ? (int)$_POST['user_id']  : 0;
$stageId = isset($_POST['stage_id']) ? (int)$_POST['stage_id'] : 0;
$score   = isset($_POST['score'])    ? (int)$_POST['score']    : -1;

if ($userId <= 0 || $stageId <= 0 || $score < 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'user_id、stage_id、score（0以上）を正しく指定してください。'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = getDbConnection();

    // 1. プレイヤーとステージの存在確認
    $stmtUser = $pdo->prepare('SELECT id, name FROM users WHERE id = :user_id');
    $stmtUser->execute([':user_id' => $userId]);
    $user = $stmtUser->fetch();

    $stmtStage = $pdo->prepare('SELECT id, name FROM stages WHERE id = :stage_id');
    $stmtStage->execute([':stage_id' => $stageId]);
    $stage = $stmtStage->fetch();

    if (!$user || !$stage) {
        echo json_encode(['status' => 'error', 'message' => 'プレイヤーまたはステージが存在しません。'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. 戦績履歴として新規 INSERT（同じプレイヤーの複数回挑戦もすべて履歴に残す）
    $sqlInsert = 'INSERT INTO scores (user_id, stage_id, score, played_at)
                  VALUES (:user_id, :stage_id, :score, NOW())';
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([
        ':user_id'  => $userId,
        ':stage_id' => $stageId,
        ':score'    => $score
    ]);

    $insertedId = (int)$pdo->lastInsertId();

    echo json_encode([
        'status'   => 'success',
        'message'  => $user['name'] . ' の「' . $stage['name'] . '」スコア（' . $score . '点）を登録しました！',
        'score_id' => $insertedId
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'スコア登録エラー: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
