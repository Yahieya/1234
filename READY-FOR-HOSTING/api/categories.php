<?php
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

function require_admin() {
  if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','superadmin'])) {
    json_fail('يتطلب صلاحيات مدير', 403);
  }
}

if ($action === 'list') {
  $stmt = $pdo->query('SELECT id, name FROM categories ORDER BY id DESC');
  $categories = $stmt->fetchAll();
  echo json_encode(['success' => true, 'categories' => $categories]);
  exit;
}

if ($action === 'create') {
  require_admin();
  $name = trim($_POST['name'] ?? '');
  if (!$name) json_fail('الاسم مطلوب');
  $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
  $stmt->execute([$name]);
  json_ok(['id' => $pdo->lastInsertId()], 'تم الإنشاء');
}

if ($action === 'update') {
  require_admin();
  $id = intval($_POST['id'] ?? 0);
  $name = trim($_POST['name'] ?? '');
  if (!$id || !$name) json_fail('المعرف والاسم مطلوبان');
  $stmt = $pdo->prepare('UPDATE categories SET name=? WHERE id=?');
  $stmt->execute([$name, $id]);
  json_ok([], 'تم التحديث');
}

if ($action === 'delete') {
  require_admin();
  $id = intval($_POST['id'] ?? 0);
  if (!$id) json_fail('المعرف مطلوب');
  $stmt = $pdo->prepare('DELETE FROM categories WHERE id=?');
  $stmt->execute([$id]);
  json_ok([], 'تم الحذف');
}

json_fail('فعل غير مدعوم');
?>