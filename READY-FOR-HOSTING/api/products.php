<?php
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

function require_admin() {
  if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','superadmin'])) {
    json_fail('يتطلب صلاحيات مدير', 403);
  }
}

if ($action === 'list') {
  $stmt = $pdo->query('SELECT id, name, description, price, image FROM products ORDER BY id DESC');
  $products = $stmt->fetchAll();
  echo json_encode(['success' => true, 'products' => $products]);
  exit;
}

if ($action === 'get') {
  $id = intval($_GET['id'] ?? 0);
  $stmt = $pdo->prepare('SELECT id, name, description, price, image FROM products WHERE id = ?');
  $stmt->execute([$id]);
  $product = $stmt->fetch();
  if (!$product) json_fail('غير موجود', 404);
  echo json_encode(['success' => true, 'product' => $product]);
  exit;
}

if ($action === 'create') {
  require_admin();
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $price = floatval($_POST['price'] ?? 0);
  $image = trim($_POST['image'] ?? '');
  if (!$name) json_fail('الاسم مطلوب');
  $stmt = $pdo->prepare('INSERT INTO products (name, description, price, image) VALUES (?,?,?,?)');
  $stmt->execute([$name, $description, $price, $image]);
  json_ok(['id' => $pdo->lastInsertId()], 'تم الإنشاء');
}

if ($action === 'update') {
  require_admin();
  $id = intval($_POST['id'] ?? 0);
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $price = floatval($_POST['price'] ?? 0);
  $image = trim($_POST['image'] ?? '');
  if (!$id) json_fail('المعرف مطلوب');
  $stmt = $pdo->prepare('UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?');
  $stmt->execute([$name, $description, $price, $image, $id]);
  json_ok([], 'تم التحديث');
}

if ($action === 'delete') {
  require_admin();
  $id = intval($_POST['id'] ?? 0);
  if (!$id) json_fail('المعرف مطلوب');
  $stmt = $pdo->prepare('DELETE FROM products WHERE id=?');
  $stmt->execute([$id]);
  json_ok([], 'تم الحذف');
}

json_fail('فعل غير مدعوم');
?>