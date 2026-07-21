<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';
$conn = db();

$sql = "SELECT t.id, b.title, m.name member, t.issue_date, t.due_date 
        FROM transactions t 
        JOIN books b ON b.id = t.book_id 
        JOIN members m ON m.id = t.member_id
        WHERE t.return_date IS NULL
        ORDER BY t.id DESC";
$active = $conn->query($sql);
?>
<div class="card p-4">
  <h4 class="mb-3">Return Book</h4>
  <form class="row g-3" method="post" action="actions/return_save.php">
    <div class="col-md-8">
      <label class="form-label">Active Issues</label>
      <select name="transaction_id" class="form-select" required>
        <option value="">Select issued book</option>
        <?php while($t = $active->fetch_assoc()): ?>
        <option value="<?php echo $t['id']; ?>">
          #<?php echo $t['id']; ?> — <?php echo htmlspecialchars($t['title']); ?> to <?php echo htmlspecialchars($t['member']); ?> (Due: <?php echo $t['due_date']; ?>)
        </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Return Date</label>
      <input type="date" name="return_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="col-12">
      <button class="btn btn-danger">Process Return</button>
    </div>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
