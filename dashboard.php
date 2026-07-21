<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';

$conn = db();
$counts = [
  'books' => 0,
  'members' => 0,
  'available' => 0,
  'issued' => 0
];

$res = $conn->query("SELECT COUNT(*) c FROM books"); $counts['books'] = $res->fetch_assoc()['c'];
$res = $conn->query("SELECT COUNT(*) c FROM members"); $counts['members'] = $res->fetch_assoc()['c'];
$res = $conn->query("SELECT SUM(available_copies) c FROM books"); $counts['available'] = (int)($res->fetch_assoc()['c'] ?? 0);
$res = $conn->query("SELECT COUNT(*) c FROM transactions WHERE return_date IS NULL"); $counts['issued'] = $res->fetch_assoc()['c'];

?>
<div class="row g-4">
  <div class="col-md-3">
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Total Books</div>
          <div class="fs-3 fw-bold"><?php echo $counts['books']; ?></div>
        </div>
        <div class="fs-1">📚</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Members</div>
          <div class="fs-3 fw-bold"><?php echo $counts['members']; ?></div>
        </div>
        <div class="fs-1">🧑‍🤝‍🧑</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Available Copies</div>
          <div class="fs-3 fw-bold"><?php echo $counts['available']; ?></div>
        </div>
        <div class="fs-1">✅</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Issued (Active)</div>
          <div class="fs-3 fw-bold"><?php echo $counts['issued']; ?></div>
        </div>
        <div class="fs-1">🔖</div>
      </div>
    </div>
  </div>
</div>

<div class="mt-4 card p-4">
  <h5 class="mb-3">Quick Actions</h5>
  <div class="d-flex gap-2 flex-wrap">
    <a href="books.php" class="btn btn-outline-primary btn-round">Manage Books</a>
    <a href="members.php" class="btn btn-outline-secondary btn-round">Manage Members</a>
    <a href="issue.php" class="btn btn-outline-success btn-round">Issue a Book</a>
    <a href="return.php" class="btn btn-outline-danger btn-round">Return a Book</a>
    <a href="transactions.php" class="btn btn-outline-dark btn-round">View Transactions</a>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
