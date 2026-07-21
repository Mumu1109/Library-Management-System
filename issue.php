<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';
$conn = db();

$books = $conn->query("SELECT id, title, available_copies FROM books ORDER BY title ASC");
$members = $conn->query("SELECT id, name FROM members ORDER BY name ASC");
?>
<div class="card p-4">
  <h4 class="mb-3">Issue Book</h4>
  <form class="row g-3" method="post" action="actions/issue_save.php">
    <div class="col-md-6">
      <label class="form-label">Book</label>
      <select name="book_id" class="form-select" required>
        <option value="">Select a book</option>
        <?php while($b = $books->fetch_assoc()): ?>
          <option value="<?php echo $b['id']; ?>">
            <?php echo htmlspecialchars($b['title']); ?> (Available: <?php echo $b['available_copies']; ?>)
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Member</label>
      <select name="member_id" class="form-select" required>
        <option value="">Select a member</option>
        <?php while($m = $members->fetch_assoc()): ?>
          <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['name']); ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Issue Date</label>
      <input type="date" name="issue_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Due Date</label>
      <input type="date" name="due_date" class="form-control" required>
    </div>
    <div class="col-12">
      <button class="btn btn-success">Issue</button>
    </div>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
