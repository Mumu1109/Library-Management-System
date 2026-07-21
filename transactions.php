<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';
$conn = db();

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$stmt = $conn->prepare("
  SELECT t.*, b.title, m.name member, u.username issued_by_name
  FROM transactions t
  JOIN books b ON b.id = t.book_id
  JOIN members m ON m.id = t.member_id
  LEFT JOIN users u ON u.id = t.issued_by
  WHERE b.title LIKE CONCAT('%', ?, '%') OR m.name LIKE CONCAT('%', ?, '%')
  ORDER BY t.id DESC
");
$stmt->bind_param("ss", $q, $q);
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Transactions</h4>
    <form class="d-flex" method="get">
      <input class="form-control me-2" type="search" placeholder="Search title/member" name="q" value="<?php echo htmlspecialchars($q); ?>">
      <button class="btn btn-outline-primary">Search</button>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>ID</th><th>Title</th><th>Member</th><th>Issue</th><th>Due</th><th>Return</th><th>Fine</th><th>Issued By</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr class="<?php echo (!$row['return_date'] && strtotime($row['due_date']) < time()) ? 'table-warning' : ''; ?>">
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo htmlspecialchars($row['member']); ?></td>
          <td><?php echo $row['issue_date']; ?></td>
          <td><?php echo $row['due_date']; ?></td>
          <td><?php echo $row['return_date'] ?: '—'; ?></td>
          <td><?php echo number_format($row['fine_amount'], 2); ?></td>
          <td><?php echo htmlspecialchars($row['issued_by_name'] ?: ''); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
