<?php
require_once 'includes/guard.php';
require_once 'includes/header.php';
require_once 'includes/db.php';

$conn = db();
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE CONCAT('%', ?, '%') OR author LIKE CONCAT('%', ?, '%') OR isbn LIKE CONCAT('%', ?, '%') ORDER BY id DESC");
$stmt->bind_param("sss", $search, $search, $search);
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Books</h4>
    <form class="d-flex" method="get">
      <input class="form-control me-2" type="search" placeholder="Search title/author/ISBN" name="q" value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-outline-primary">Search</button>
    </form>
  </div>
  <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addBook">+ Add Book</button>
  <div id="addBook" class="collapse">
    <form class="row g-3" method="post" action="actions/book_save.php">
      <input type="hidden" name="id" value="">
      <div class="col-md-4">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Author</label>
        <input type="text" name="author" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control">
      </div>
      <div class="col-md-1">
        <label class="form-label">Copies</label>
        <input type="number" name="total_copies" class="form-control" min="1" value="1" required>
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
          <th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th>Total</th><th>Available</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo htmlspecialchars($row['author']); ?></td>
          <td><?php echo htmlspecialchars($row['isbn']); ?></td>
          <td><?php echo htmlspecialchars($row['category']); ?></td>
          <td><?php echo $row['total_copies']; ?></td>
          <td><?php echo $row['available_copies']; ?></td>
          <td>
            <div class="d-flex gap-1">
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['id']; ?>">Edit</button>
              <a class="btn btn-sm btn-outline-danger" href="actions/book_delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this book?')">Delete</a>
            </div>
            <!-- Edit Modal -->
            <div class="modal fade" id="edit<?php echo $row['id']; ?>">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post" action="actions/book_save.php">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Book</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                      <div class="mb-2">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($row['author']); ?>" required>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control" value="<?php echo htmlspecialchars($row['isbn']); ?>" required>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($row['category']); ?>">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Total Copies</label>
                        <input type="number" name="total_copies" class="form-control" min="1" value="<?php echo $row['total_copies']; ?>" required>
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
