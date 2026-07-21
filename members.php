<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';

$conn = db();
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$stmt = $conn->prepare("SELECT * FROM members WHERE name LIKE CONCAT('%', ?, '%') OR email LIKE CONCAT('%', ?, '%') OR phone LIKE CONCAT('%', ?, '%') ORDER BY id DESC");
$stmt->bind_param("sss", $search, $search, $search);
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Members</h4>
    <form class="d-flex" method="get">
      <input class="form-control me-2" type="search" placeholder="Search name/email/phone" name="q" value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-outline-primary">Search</button>
    </form>
  </div>
  <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addMember">+ Add Member</button>
  <div id="addMember" class="collapse">
    <form class="row g-3" method="post" action="actions/member_save.php">
      <input type="hidden" name="id" value="">
      <div class="col-md-4">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control">
      </div>
      <div class="col-12">
        <button class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
  <div class="table-responsive mt-3">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo htmlspecialchars($row['address']); ?></td>
          <td>
            <div class="d-flex gap-1">
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['id']; ?>">Edit</button>
              <a class="btn btn-sm btn-outline-danger" href="actions/member_delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this member?')">Delete</a>
            </div>
            <!-- Edit Modal -->
            <div class="modal fade" id="edit<?php echo $row['id']; ?>">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post" action="actions/member_save.php">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Member</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                      <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($row['address']); ?>">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button class="btn btn-primary">Save changes</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
