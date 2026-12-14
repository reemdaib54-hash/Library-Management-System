<?php
session_start();
include "db.php";

$message = "";

// Handle Borrowing Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrow_request'])) {

    if (!isset($_SESSION['user_id'])) {
        $message = "Please login first.";
    } else {
        $user_id = $_SESSION['user_id'];
        $book_id = (int) $_POST['book_id'];

        // Check book availability
        $sql = "SELECT status FROM books WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $book_id);
        mysqli_stmt_execute($stmt);
        $result_check = mysqli_stmt_get_result($stmt);
        $book_check = mysqli_fetch_assoc($result_check);
        mysqli_stmt_close($stmt);

        if (!$book_check) {
            $message = "Book not found.";
        } elseif ($book_check['status'] != "Available") {
            $message = "This book is not available.";
        } else {
            // Check existing request
            $sql = "SELECT id FROM borrow_requests
                    WHERE user_id = ?
                    AND book_id = ?
                    AND status IN ('Pending', 'Approved')";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
            mysqli_stmt_execute($stmt);
            $result_check = mysqli_stmt_get_result($stmt);
            $existing = mysqli_fetch_assoc($result_check);
            mysqli_stmt_close($stmt);

            if ($existing) {
                $message = "You already have an active request.";
            } else {
                // Insert request
                $sql = "INSERT INTO borrow_requests
                        (user_id, book_id, request_date, status)
                        VALUES (?, ?, NOW(), 'Pending')";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);

                if (mysqli_stmt_execute($stmt)) {
                    $message = "Your borrowing request was submitted successfully!";
                } else {
                    $message = "Something went wrong.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Get search and category values
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? 'All';

// Get books from database
$sql = "SELECT * FROM books WHERE 1=1";
$params = [];
$types = "";

// Search
if ($search != "") {
    $sql .= " AND (
        title LIKE ?
        OR author LIKE ?
        OR isbn LIKE ?
        OR category LIKE ?
    )";
    $value = "%$search%";
    $params[] = $value;
    $params[] = $value;
    $params[] = $value;
    $params[] = $value;
    $types .= "ssss";
}

// Filter by category
if ($category != "All") {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

// Execute query
$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$count = mysqli_num_rows($result);

// Save books in array
$books = [];
while ($book = mysqli_fetch_assoc($result)) {
    $books[] = $book;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books | Library Management System</title>
    <link rel="stylesheet" href="search.css">
</head>
<body>

<!-- Navbar -->
<header class="navbar">
    <div class="logo">
        <span>📖</span>
        Library Management System
    </div>

       <nav>
        <a href="search.php" class="active">Home</a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Librarian'): ?>
            <!-- يظهر لأمين المكتبة فقط -->
            <a href="librarian.php">Librarian Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin'): ?>
            <!-- يظهر للمدير فقط -->
            <a href="admin.php">Admin Panel</a>
            <a href="logout.php">Logout</a>
        <?php elseif (isset($_SESSION['user_id'])): ?>
            <!-- يظهر للطالب المسجل دخول -->
            <a href="history.php">My Borrowings</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <!-- يظهر للزائر غير المسجل -->
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>


</header>

<main>

    <!-- Message -->
    <?php if ($message != ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <!-- Search Section -->
    <section class="search-section">
        <h1>Search Through Our Library</h1>
        <p>Find books by title, author, ISBN or category.</p>

        <!-- Search Form -->
        <form method="GET" action="search.php" class="search-box">
            <input
                type="text"
                name="search"
                placeholder="Search by title, author, ISBN or category..."
                value="<?php echo htmlspecialchars($search); ?>"
            >
            <input
                type="hidden"
                name="category"
                value="<?php echo htmlspecialchars($category); ?>"
            >
            <button type="submit">
                🔍 Search
            </button>
        </form>

        <!-- Categories -->
        <div class="categories">
            <span>Filter by Category:</span>
            <?php
            $categories = [
                "All",
                "Programming",
                "Science",
                "Literature",
                "History",
                "Computer Science",
                "Others"
            ];
            foreach ($categories as $cat):
            ?>
                <a
                    href="search.php?category=<?php echo urlencode($cat); ?>&search=<?php echo urlencode($search); ?>"
                    class="category-btn <?php echo ($category == $cat) ? 'active' : ''; ?>"
                >
                    <?php echo ($cat == "All") ? "All Books" : htmlspecialchars($cat); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Books Section -->
    <section class="results-section">
        <div class="results-header">
            <div>
                <h2>📚 Library Books</h2>
                <p><?php echo $count; ?> books found</p>
            </div>
        </div>

        <!-- Books Container -->
        <div class="books-container">
            <?php if ($count > 0): ?>
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <!-- Book Image -->
                        <img
                            src="img/<?php echo htmlspecialchars($book['image']); ?>"
                            alt="<?php echo htmlspecialchars($book['title']); ?>"
                            class="book-image"
                        >

                        <!-- Book Title -->
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>

                        <!-- Author -->
                        <p>
                            <strong>Author:</strong>
                            <?php echo htmlspecialchars($book['author']); ?>
                        </p>

                        <!-- ISBN -->
                        <p>
                            <strong>ISBN:</strong>
                            <?php echo htmlspecialchars($book['isbn']); ?>
                        </p>

                        <!-- Category -->
                        <span class="category-label">
                            <?php echo htmlspecialchars($book['category']); ?>
                        </span>

                        <!-- Availability -->
                        <p class="<?php echo ($book['status'] == 'Available') ? 'available' : 'borrowed'; ?>">
                            <?php echo htmlspecialchars($book['status']); ?>
                        </p>

                        <!-- View Details Link (بدون JS) -->
                        <a href="#book-<?php echo $book['id']; ?>" class="details-btn">
                            View Details
                        </a>
                    </div>

                    <!-- النافذة المنبثقة (Modal) بالـ CSS فقط -->
                    <div id="book-<?php echo $book['id']; ?>" class="modal">
                        <div class="modal-content">
                            <a href="#" class="close-btn">&times;</a>

                            <img src="img/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">

                            <h2><?php echo htmlspecialchars($book['title']); ?></h2>
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                            <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn']); ?></p>
                            <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category']); ?></p>
                            <p><strong>Status:</strong> <?php echo htmlspecialchars($book['status']); ?></p>

                            <form method="POST" action="search.php">
                                <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                
                               <?php if (!isset($_SESSION['role']) || $_SESSION['role'] === 'Student'): ?>
    <?php if ($book['status'] == 'Available'): ?>
        <button type="submit" name="borrow_request" class="borrow-btn">Borrow Request</button>
    <?php else: ?>
        <button type="button" class="borrow-btn" disabled>Unavailable</button>
    <?php endif; ?>
<?php endif; ?>


                                <a href="#" class="close-modal">Close</a>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No books found.</p>
            <?php endif; ?>
        </div>
    </section>

</main>

</body>
</html>
