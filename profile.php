<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';
$conn = db();

$err = $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_pass'] ?? '';
    $new = $_POST['new_pass'] ?? '';
    $confirm = $_POST['confirm_pass'] ?? '';

    if (!$old || !$new || !$confirm) {
        $err = 'All fields are required.';
    } elseif ($new !== $confirm) {
        $err = 'New passwords do not match.';
    } else {
        $stmt = $conn->prepare('SELECT password_hash FROM users WHERE id=?');
        $stmt->bind_param('i', $_SESSION['user']['id']);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_assoc()['password_hash'] ?? '';
        if (!$hash || !password_verify($old, $hash)) {
            $err = 'Old password is incorrect.';
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET password_hash=? WHERE id=?');
            $stmt->bind_param('si', $newHash, $_SESSION['user']['id']);
            $stmt->execute();
            $ok = 'Password updated.';
        }
    }
}
?>
<div class="card p-4">
  <h4 class="mb-3">Profile</h4>
  <?php if($err): ?><div class="alert alert-danger py-2"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
  <?php if($ok): ?><div class="alert alert-success py-2"><?php echo htmlspecialchars($ok); ?></div><?php endif; ?>
  <form method="post" class="row g-3" autocomplete="off">
    <div class="col-md-4">
      <label class="form-label">Username</label>
      <input class="form-control" value="<?php echo htmlspecialchars($_SESSION['user']['username']); ?>" disabled>
    </div>
    <div class="col-md-4">
      <label class="form-label">Old Password</label>
      <input type="password" name="old_pass" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">New Password</label>
      <input type="password" name="new_pass" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Confirm New Password</label>
      <input type="password" name="confirm_pass" class="form-control" required>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Update</button>
    </div>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
