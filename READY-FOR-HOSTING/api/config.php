<?php
// إعداد اتصال PDO بقاعدة بيانات MySQL
// عدّل القيم أدناه بعد رفع الملفات على الاستضافة
$DB_HOST = 'localhost';
$DB_NAME = 'stackbazaar';
$DB_USER = 'db_user_here';
$DB_PASS = 'db_pass_here';

header('Content-Type: application/json; charset=UTF-8');

try {
  $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'DB connection failed', 'error' => $e->getMessage()]);
  exit;
}

session_start();

function json_ok($data = [], $message = 'OK') {
  echo json_encode(['success' => true, 'message' => $message, 'data' => $data]);
  exit;
}

function json_fail($message = 'Error', $code = 400) {
  http_response_code($code);
  echo json_encode(['success' => false, 'message' => $message]);
  exit;
}

?>