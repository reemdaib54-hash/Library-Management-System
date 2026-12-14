<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

// 1. إضافة أو تعديل مستخدم
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'] ?? '';
    $edit_id = isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : 0;

    if (empty($name) || empty($email) || empty($role)) {
        $error = "Please fill in all required fields.";
    } elseif ($edit_id == 0 && empty($password)) {
        $error = "Password is required for new users.";
    } else {
        $check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "si", $email, $edit_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "This email is already registered.";
        } else {
            if ($edit_id > 0) {
                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "UPDATE users SET name = ?, email = ?, password = ?, role = ? WHERE id = ?";
                    $up_stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($up_stmt, "ssssi", $name, $email, $hashed, $role, $edit_id);
                } else {
                    $sql = "UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?";
                    $up_stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($up_stmt, "sssi", $name, $email, $role, $edit_id);
                }
                if (mysqli_stmt_execute($up_stmt)) {
                    $message = "User updated successfully!";
                } else {
                    $error = "Error updating user.";
                }
                mysqli_stmt_close($up_stmt);
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
                $in_stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($in_stmt, "ssss", $name, $email, $hashed, $role);
                if (mysqli_stmt_execute($in_stmt)) {
                    $message = "User added successfully!";
                } else {
                    $error = "Error adding user.";
                }
                mysqli_stmt_close($in_stmt);
            }
        }
        mysqli_stmt_close($stmt);
    }
}

// 2. حذف مستخدم
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user'])) {
    $delete_id = (int)$_POST['delete_id'];
    if ($delete_id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account.";
    } else {
        $del_sql = "DELETE FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $del_sql);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "User deleted successfully!";
        } else {
            $error = "Cannot delete user (may have active borrowing records).";
        }
        mysqli_stmt_close($stmt);
    }
}

// 3. تحديد الصفحة المعروضة (الجدول أم الفورم)
$show_form = false;
$edit_user = null;

if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $show_form = true;
} elseif (isset($_GET['edit_id'])) {
    $show_form = true;
    $id = (int)$_GET['edit_id'];
    $stmt = mysqli_prepare($conn, "SELECT id, name, email, role FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $edit_user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
} elseif (!empty($error) && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_user'])) {
    $show_form = true;
}

// 4. جلب المستخدمين
$users = [];
$result = mysqli_query($conn, "SELECT id, name, email, role FROM users ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
$user_count = count($users);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Library Management System</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php if (!$show_form): ?>

    <!-- صفحة عرض المستخدمين -->
    <section id="management-page">
        <div class="container">
            <header class="page-header">
                <div>
                    <p class="eyebrow">LIBRARY MANAGEMENT SYSTEM</p>
                    <h1>User Management</h1>
                    <p class="subtitle">Manage student, librarian, and administrator accounts.</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    
    <a href="admin.php?action=add" class="primary-btn" style="text-decoration: none;">+ Add New User</a>
    <a href="search.php" class="secondary-btn" style="text-decoration: none;">Browse Library</a>
    <a href="logout.php" class="secondary-btn" style="text-decoration: none;">Logout</a>
            
            </div>

            </header>

            <?php if ($message != ""): ?>
                <p style="background: #e8f5e9; color: #246b35; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <p style="background: #fdecea; color: #b71c1c; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>All Users</h2>
                        <p class="muted">View, edit, or remove user accounts.</p>
                    </div>
                    <span class="count-badge"><?php echo $user_count; ?> Users</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($user_count > 0): ?>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td>#<?php echo $u['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($u['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><span class="role"><?php echo htmlspecialchars($u['role']); ?></span></td>
                                        <td class="actions">
                                            <a href="admin.php?edit_id=<?php echo $u['id']; ?>" class="action-btn edit-btn" style="text-decoration: none;">Edit</a>
                                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" action="admin.php" style="display: inline;">
                                                    <input type="hidden" name="delete_id" value="<?php echo $u['id']; ?>">
                                                    <button type="submit" name="delete_user" class="action-btn delete-btn">Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="empty-state">No users found in the database.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

<?php else: ?>

    <!-- صفحة إضافة أو تعديل مستخدم -->
    <section id="form-page">
        <div class="form-container">
            <div class="form-card">
                <p class="eyebrow">LIBRARY MANAGEMENT SYSTEM</p>
                <h1><?php echo $edit_user ? "Edit User" : "Add New User"; ?></h1>
                <p class="subtitle">Enter the account information below.</p>

                <form method="POST" action="admin.php">
                    <?php if ($edit_user): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $edit_user['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter full name" value="<?php echo $edit_user ? htmlspecialchars($edit_user['name']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter email address" value="<?php echo $edit_user ? htmlspecialchars($edit_user['email']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password <?php echo $edit_user ? "(Leave blank to keep current)" : ""; ?></label>
                        <input type="password" id="password" name="password" placeholder="Enter password" <?php echo $edit_user ? "" : "required"; ?>>
                    </div>

                    <div class="form-group">
                        <label for="role">User Role</label>
                        <select id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="Student" <?php echo ($edit_user && $edit_user['role'] == 'Student') ? 'selected' : ''; ?>>Student</option>
                            <option value="Librarian" <?php echo ($edit_user && $edit_user['role'] == 'Librarian') ? 'selected' : ''; ?>>Librarian</option>
                            <option value="Admin" <?php echo ($edit_user && $edit_user['role'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <?php if ($error != ""): ?>
                        <p class="form-message"><?php echo htmlspecialchars($error); ?></p>
                    <?php endif; ?>

                    <div class="form-actions">
                        <button type="submit" name="save_user" class="primary-btn">Save User</button>
                        <a href="admin.php" class="secondary-btn" style="text-decoration: none; text-align: center; flex: 1;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

<?php endif; ?>

</body>
</html>
