<?php
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

function require_login() {
  if (!isset($_SESSION['user_id'])) {
    json_fail('يتطلب تسجيل الدخول', 401);
  }
}

// قائمة الطلبات: المدير يرى الجميع، المستخدم يرى طلباته فقط
if ($action === 'list') {
  if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','superadmin'])) {
    $stmt = $pdo->query('SELECT id, user_id, status, created_at FROM orders ORDER BY id DESC');
    $orders = $stmt->fetchAll();
  } else if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT id, user_id, status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC');
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
  } else {
    $orders = [];
  }
  echo json_encode(['success' => true, 'orders' => $orders]);
  exit;
}

// إنشاء طلب بسيط لمنتج واحد (ديمو)
if ($action === 'create') {
  require_login();
  $product_id = intval($_POST['product_id'] ?? 0);
  $quantity = intval($_POST['quantity'] ?? 1);
  if (!$product_id || $quantity < 1) json_fail('بيانات الطلب غير صحيحة');

  // تحقق من المنتج
  $stmtP = $pdo->prepare('SELECT id, price FROM products WHERE id = ?');
  $stmtP->execute([$product_id]);
  $product = $stmtP->fetch();
  if (!$product) json_fail('المنتج غير موجود', 404);

  // إنشاء الطلب
  $status = 'pending';
  $stmtO = $pdo->prepare('INSERT INTO orders (user_id, status) VALUES (?, ?)');
  $stmtO->execute([$_SESSION['user_id'], $status]);
  $order_id = $pdo->lastInsertId();

  // بند الطلب
  $stmtI = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)');
  $stmtI->execute([$order_id, $product_id, $quantity]);

  json_ok(['order_id' => $order_id], 'تم إنشاء الطلب');
}

// تحديث حالة الطلب (مدير فقط)
if ($action === 'update_status') {
  if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','superadmin'])) json_fail('يتطلب صلاحيات مدير', 403);
  $id = intval($_POST['id'] ?? 0);
  $status = trim($_POST['status'] ?? '');
  if (!$id || !$status) json_fail('المعرف والحالة مطلوبان');
  $stmt = $pdo->prepare('UPDATE orders SET status=? WHERE id=?');
  $stmt->execute([$status, $id]);
  json_ok([], 'تم تحديث الحالة');
}

json_fail('فعل غير مدعوم');
?>