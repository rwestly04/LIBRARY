<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = "Dashboard — Library Management System";

$totalBooks     = $conn->query("SELECT COUNT(*) AS c FROM books")->fetch_assoc()['c'];
$totalCopies    = $conn->query("SELECT COALESCE(SUM(total_copies),0) AS c FROM books")->fetch_assoc()['c'];
$totalBorrowers = $conn->query("SELECT COUNT(*) AS c FROM borrowers")->fetch_assoc()['c'];
$activeLoans    = $conn->query("SELECT COUNT(*) AS c FROM transactions WHERE status = 'Borrowed'")->fetch_assoc()['c'];
$overdue        = $conn->query("SELECT COUNT(*) AS c FROM transactions WHERE status = 'Borrowed' AND due_date < CURDATE()")->fetch_assoc()['c'];

$recent = $conn->query("
    SELECT t.transaction_id, b.title, CONCAT(br.first_name,' ',br.last_name) AS borrower_name,
           t.borrow_date, t.due_date, t.status
    FROM transactions t
    JOIN books b ON t.book_id = b.book_id
    JOIN borrowers br ON t.borrower_id = br.borrower_id
    ORDER BY t.transaction_id DESC
    LIMIT 5
");

include __DIR__ . '/includes/header.php';
?>

<h1>Welcome, <?= h(current_user_name()) ?></h1>
<p class="help-text">Here's a quick overview of the library right now.</p>

<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-value"><?= (int)$totalBooks ?></div>
        <div class="stat-label">Book Titles</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int)$totalCopies ?></div>
        <div class="stat-label">Total Copies</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int)$totalBorrowers ?></div>
        <div class="stat-label">Registered Borrowers</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int)$activeLoans ?></div>
        <div class="stat-label">Active Loans</div>
    </div>
    <div class="stat-card" style="border-left-color:#b3423b;">
        <div class="stat-value"><?= (int)$overdue ?></div>
        <div class="stat-label">Overdue Loans</div>
    </div>
</div>

<div class="card">
    <h2>Recent Transactions</h2>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Book</th><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php if ($recent->num_rows === 0): ?>
            <tr><td colspan="5">No transactions yet.</td></tr>
        <?php else: while ($row = $recent->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['title']) ?></td>
                <td><?= h($row['borrower_name']) ?></td>
                <td><?= h($row['borrow_date']) ?></td>
                <td><?= h($row['due_date']) ?></td>
                <td>
                    <?php if ($row['status'] === 'Returned'): ?>
                        <span class="badge badge-success">Returned</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Borrowed</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
