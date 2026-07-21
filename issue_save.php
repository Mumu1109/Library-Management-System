<?php
require_once __DIR__.'/../includes/guard.php';
require_once __DIR__.'/../includes/db.php';
$conn = db();

$book_id = (int)($_POST['book_id'] ?? 0);
$member_id = (int)($_POST['member_id'] ?? 0);
$issue_date = $_POST['issue_date'] ?? date('Y-m-d');
$due_date = $_POST['due_date'] ?? '';

if (!$book_id || !$member_id || !$due_date) {
    header('Location: ../issue.php?msg=Missing+fields'); exit;
}

// Check availability
$stmt = $conn->prepare('SELECT available_copies FROM books WHERE id=?');
$stmt->bind_param('i', $book_id);
$stmt->execute();
$avail = $stmt->get_result()->fetch_assoc()['available_copies'] ?? 0;
if ($avail <= 0) { header('Location: ../issue.php?msg=Book+not+available'); exit; }

// Insert transaction
$issued_by = $_SESSION['user']['id'];
$stmt = $conn->prepare('INSERT INTO transactions (book_id, member_id, issue_date, due_date, issued_by) VALUES (?,?,?,?,?)');
$stmt->bind_param('isssi', $book_id, $member_id, $issue_date, $due_date, $issued_by);
$stmt->execute();

// Decrease availability
$stmt = $conn->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id=?');
$stmt->bind_param('i', $book_id);
$stmt->execute();

header('Location: ../transactions.php');
