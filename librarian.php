<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Librarian') {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve_request'])) {
    $req_id = (int) $_POST['request_id'];
    $book_id = (int) $_POST['book_id'];

    $check = mysqli_query($conn, "SELECT status FROM books WHERE id = $book_id");
    $book_row = mysqli_fetch_assoc($check);

    if ($book_row && $book_row['status'] == 'Available') {
        $sql1 = "UPDATE borrow_requests SET status = 'Approved', borrow_date = CURDATE(), due_date = DATE_ADD(CURDATE(), INTERVAL 14 DAY) WHERE id = ?";
        $stmt1 = mysqli_prepare($conn, $sql1);
        mysqli_stmt_bind_param($stmt1, "i", $req_id);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);

        $sql2 = "UPDATE books SET status = 'Borrowed' WHERE id = ?";
        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, "i", $book_id);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        $message = "Borrowing request approved.";
    } else {
        $error = "This book is no longer available.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reject_request'])) {
    $req_id = (int) $_POST['request_id'];
    $sql = "UPDATE borrow_requests SET status = 'Rejected' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $req_id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "Borrowing request rejected.";
    }
    mysqli_stmt_close($stmt);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return_book'])) {
    $req_id = (int) $_POST['request_id'];
    $book_id = (int) $_POST['book_id'];

    $sql1 = "UPDATE borrow_requests SET status = 'Returned', return_date = CURDATE() WHERE id = ?";
    $stmt1 = mysqli_prepare($conn, $sql1);
    mysqli_stmt_bind_param($stmt1, "i", $req_id);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    $sql2 = "UPDATE books SET status = 'Available' WHERE id = ?";
    $stmt2 = mysqli_prepare($conn, $sql2);
    mysqli_stmt_bind_param($stmt2, "i", $book_id);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);

    $message = "Book return recorded.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $category = $_POST['category'];
    $image_name = "default.png";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "img/" . $image_name);
    }

    $sql = "INSERT INTO books (title, author, isbn, category, image, status) VALUES (?, ?, ?, ?, ?, 'Available')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $title, $author, $isbn, $category, $image_name);

    if (mysqli_stmt_execute($stmt)) {
        $message = "New book added!";
    } else {
        $error = "Error adding book.";
    }
    mysqli_stmt_close($stmt);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_book'])) {
    $book_id = (int) $_POST['book_id'];
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $category = $_POST['category'];
    $status = $_POST['status'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "img/" . $image_name);

        $sql = "UPDATE books SET title=?, author=?, isbn=?, category=?, status=?, image=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $title, $author, $isbn, $category, $status, $image_name, $book_id);
    } else {
        $sql = "UPDATE books SET title=?, author=?, isbn=?, category=?, status=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssi", $title, $author, $isbn, $category, $status, $book_id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $message = "Book updated!";
    } else {
        $error = "Error updating book.";
    }
    mysqli_stmt_close($stmt);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_book'])) {
    $book_id = (int) $_POST['book_id'];

    $check = mysqli_query($conn, "SELECT id FROM borrow_requests WHERE book_id = $book_id AND status = 'Approved'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Cannot delete a borrowed book!";
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM books WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $book_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Book deleted.";
        } else {
            $error = "Cannot delete book.";
        }
        mysqli_stmt_close($stmt);
    }
}

$req_sql = "SELECT br.*, u.name AS student_name, u.email AS student_email, b.title AS book_title 
            FROM borrow_requests br 
            JOIN users u ON br.user_id = u.id 
            JOIN books b ON br.book_id = b.id 
            ORDER BY FIELD(br.status, 'Pending', 'Approved', 'Returned', 'Rejected'), br.request_date DESC";
$requests_res = mysqli_query($conn, $req_sql);

$books_res = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
$books_list = [];
while ($b = mysqli_fetch_assoc($books_res)) {
    $books_list[] = $b;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian Dashboard | LMS</title>
    <link rel="stylesheet" href="librarian.css">
</head>
<body>

    <header class="navbar">
        <div class="logo"><span>📚</span> LMS - Librarian Portal</div>
        <nav>
            <a href="#requests-section">Borrowing Requests</a>
            <a href="#books-section">Manage Books</a>
            <a href="search.php">View Catalog</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <section class="page-header">
            <h1>Librarian Dashboard</h1>
            <p>Review borrowing requests, record book returns, and manage the catalog.</p>
        </section>

        <?php if ($message != ""): ?>
            <p class="message success"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <?php if ($error != ""): ?>
            <p class="message error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="container">

            <section id="requests-section" class="section-block">
                <div class="section-top">
                    <div>
                        <h2>📋 Borrowing Requests & Active Loans</h2>
                        <p>Approve/reject pending requests or record returned books.</p>
                    </div>
                </div>

                <div class="table-card">
                    <table>
                        <thead>
                    <tr>
                    <th>Req ID</th>
                    <th>Student</th>
                    <th>Book Title</th>
                    <th>Request Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($requests_res) > 0): ?>
                            <?php while ($req = mysqli_fetch_assoc($requests_res)): ?>
                            <tr>
                            <td>#<?php echo $req['id']; ?></td>
                            <td>
                            <strong><?php echo htmlspecialchars($req['student_name']); ?></strong><br>
                            <small class="muted-text"><?php echo htmlspecialchars($req['student_email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($req['book_title']); ?></td>
                            <td><?php echo $req['request_date']; ?></td>
                            <td><?php echo $req['due_date'] ? $req['due_date'] : '-'; ?></td>
                                <td>
                                <span class="badge <?php echo strtolower($req['status']); ?>">
                                <?php echo htmlspecialchars($req['status']); ?>
                                            </span>
                                </td>
                                <td class="actions-cell">
                                    <?php if ($req['status'] == 'Pending'): ?>
                                    <form method="POST" action="librarian.php" style="display:inline;">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <input type="hidden" name="book_id" value="<?php echo $req['book_id']; ?>">
                                    <button type="submit" name="approve_request" class="btn-approve">Approve</button>
                                    </form>
                                                <form method="POST" action="librarian.php" style="display:inline;">
                                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                                    <button type="submit" name="reject_request" class="btn-reject">Reject</button>
                                                </form>
                                            <?php elseif ($req['status'] == 'Approved'): ?>
                                                <form method="POST" action="librarian.php" style="display:inline;">
                                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                                    <input type="hidden" name="book_id" value="<?php echo $req['book_id']; ?>">
                                                    <button type="submit" name="return_book" class="btn-return">Record Return</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="muted-text">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="empty-msg">No borrowing requests found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <section id="books-section" class="section-block">
                <div class="section-top">
                    <div>
                        <h2>📚 Book Catalog Management</h2>
                        <p>Add new books, edit details, or remove unavailable titles.</p>
                    </div>
                    <a href="#add-book-modal" class="primary-btn">+ Add New Book</a>
                </div>

                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Cover</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>ISBN</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($books_list) > 0): ?>
                                <?php foreach ($books_list as $b): ?>
                                    <tr>
                                        <td><img src="img/<?php echo htmlspecialchars($b['image']); ?>" alt="Cover" class="thumb-img"></td>
<td><strong><?php echo htmlspecialchars($b['title']); ?></strong></td>
<td><?php echo htmlspecialchars($b['author']); ?></td>
<td><?php echo htmlspecialchars($b['isbn']); ?></td>
<td><?php echo htmlspecialchars($b['category']); ?></td>
<td><span class="badge <?php echo strtolower($b['status']); ?>"><?php echo htmlspecialchars($b['status']); ?></span></td>
<td class="actions-cell">
    <a href="#edit-book-<?php echo $b['id']; ?>" class="btn-edit">Edit</a>
    <?php if ($b['status'] == 'Available'): ?>
        <form method="POST" action="librarian.php" style="display:inline;">
            <input type="hidden" name="book_id" value="<?php echo $b['id']; ?>">
            <button type="submit" name="delete_book" class="btn-reject">Delete</button>
        </form>
    <?php else: ?>
        <span class="muted-text" title="Cannot delete borrowed book">In Use</span>
    <?php endif; ?>
</td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="empty-msg">No books in the catalog yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>

    <!-- نوافذ تعديل الكتب -->
    <?php foreach ($books_list as $b): ?>
        <div id="edit-book-<?php echo $b['id']; ?>" class="modal">
            <div class="modal-content">
                <a href="#" class="close-x">&times;</a>
                <h2>Edit Book Details</h2>
                <form method="POST" action="librarian.php" enctype="multipart/form-data">
                    <input type="hidden" name="book_id" value="<?php echo $b['id']; ?>">
                    <label>Book Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($b['title']); ?>" required>
                    <label>Author</label>
                    <input type="text" name="author" value="<?php echo htmlspecialchars($b['author']); ?>" required>
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="<?php echo htmlspecialchars($b['isbn']); ?>" required>
                    <label>Category</label>
                    <select name="category" required>
                        <?php
                        $cats = ["Programming", "Science", "Literature", "History", "Computer Science", "Others"];
                        foreach ($cats as $c) {
                            $sel = ($b['category'] == $c) ? "selected" : "";
                            echo "<option value='$c' $sel>$c</option>";
                        }
                        ?>
                    </select>
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Available" <?php echo ($b['status'] == 'Available') ? 'selected' : ''; ?>>Available</option>
                        <option value="Borrowed" <?php echo ($b['status'] == 'Borrowed') ? 'selected' : ''; ?>>Borrowed</option>
                    </select>
                    <label>Change Cover Image (Optional)</label>
                    <input type="file" name="image" accept="image/*">
                    <button type="submit" name="update_book" class="primary-btn full-width">Save Changes</button>
                    <a href="#" class="cancel-btn">Cancel</a>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- نافذة إضافة كتاب جديد -->
    <div id="add-book-modal" class="modal">
        <div class="modal-content">
            <a href="#" class="close-x">&times;</a>
            <h2>Add New Book</h2>
            <form method="POST" action="librarian.php" enctype="multipart/form-data">
                <label>Book Title</label>
                <input type="text" name="title" placeholder="Enter book title" required>
                <label>Author</label>
                <input type="text" name="author" placeholder="Enter author name" required>
                <label>ISBN</label>
                <input type="text" name="isbn" placeholder="Enter ISBN" required>
                <label>Category</label>
                <select name="category" required>
                    <option value="Programming">Programming</option>
                    <option value="Science">Science</option>
                    <option value="Literature">Literature</option>
                    <option value="History">History</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Others">Others</option>
                </select>
                <label>Book Cover Image</label>
                <input type="file" name="image" accept="image/*">
                <button type="submit" name="add_book" class="primary-btn full-width">Add Book</button>
                <a href="#" class="cancel-btn">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
