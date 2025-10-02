<?php
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

if ($action === 'login') {
  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');
  if (!$email || !$password) json_fail('بيانات تسجيل الدخول ناقصة');
  $stmt = $pdo->prepare('SELECT id, email, password, role FROM users WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if (!$user || $user['password'] !== $password) {
    json_fail('بيانات الدخول غير صحيحة', 401);
  }
  $_SESSION['user_id'] = $user['id'];
  $_SESSION['role'] = $user['role'];
  json_ok(['user' => ['id' => $user['id'], 'email' => $user['email'], 'role' => $user['role']]], 'تم تسجيل الدخول');
}

if ($action === 'logout') {
  session_destroy();
  json_ok([], 'تم تسجيل الخروج');
}

if ($action === 'me') {
  if (!isset($_SESSION['user_id'])) json_fail('غير مسجل', 401);
  $stmt = $pdo->prepare('SELECT id, email, role FROM users WHERE id = ?');
  $stmt->execute([$_SESSION['user_id']]);
  $user = $stmt->fetch();
  json_ok(['user' => $user], 'تم الجلب');
}

json_fail('فعل غير مدعوم');
?>