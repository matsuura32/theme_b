<?php
// ファイル①：C:\xampp\htdocs\theme_b\api\db_connect.php
function getDbConnection() {
    $dsn = 'mysql:host=localhost;dbname=game_ranking_db;charset=utf8mb4';
    $user = 'root';
    $password = ''; // XAMPP 初期設定は空文字

    try {
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'DB 接続エラー: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
