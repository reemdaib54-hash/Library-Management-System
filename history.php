<?php
session_start();
include "db.php";

// التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// جلب سجل الطلبات والاستعارات الخاصة بالطالب من جدول borrow_requests و books
$sql = "SELECT br.*, b.title, b.author, b.isbn 
        FROM borrow_requests br 
        JOIN books b ON br.book_id = b.id 
        WHERE br.user_id = ? 
        ORDER BY br.request_date DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$count = mysqli_num_rows($result);

$records = [];
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Borrowings | Library Management System</title>
    <link rel="stylesheet" href="history.css">
</head>
<body>

    <!-- Navbar (مطابق لـ search.php) -->
    <header class="navbar">
        <div class="logo">
            <span>📖</span>
            Library Management System
        </div>

        <nav class="navlink">
            <a href="search.php">Home</a>
            
            <a href="history.php" class="active">My Borrowings</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <!-- Header Section -->
        <section class="page-header">
            <h1>My Borrowing History</h1>
            <p>Track your borrowing requests, due dates, and past borrowed books.</p>
        </section>

        <!-- Records Section -->
        <section class="results-section">
            <div class="results-header">
                <div>
                    <h2>📚 Borrowing Records</h2>
                    <p><?php echo $count; ?> records found</p>
                </div>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Request Date</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($count > 0): ?>
                            <?php foreach ($records as $row): ?>
                                <tr>
                                    <td class="book-title"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                    <td><?php echo htmlspecialchars($row['request_date']); ?></td>
                                    <td><?php echo !empty($row['borrow_date']) ? htmlspecialchars($row['borrow_date']) : '-'; ?></td>
                                    <td><?php echo !empty($row['due_date']) ? htmlspecialchars($row['due_date']) : '-'; ?></td>
                                    <td><?php echo !empty($row['return_date']) ? htmlspecialchars($row['return_date']) : '-'; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                                            <?php echo htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="empty-msg">You haven't requested or borrowed any books yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>
