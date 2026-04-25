<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: admin_panel.php');
    exit();
}

$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? 'error';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        header('Location: admin_login.php?type=error&message=' . urlencode('Email and password are required.'));
        exit();
    }

    $stmt = $conn->prepare('SELECT id, full_name, email, password FROM admins WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    if (!$admin || !password_verify($password, $admin['password'])) {
        header('Location: admin_login.php?type=error&message=' . urlencode('Invalid admin credentials.'));
        exit();
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['full_name'];
    $_SESSION['admin_email'] = $admin['email'];

    header('Location: admin_panel.php');
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6 font-sans">
    <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-xl">
        <div class="mb-6">
            <p class="text-sm font-semibold text-indigo-600">Serenity Portal</p>
            <h1 class="text-3xl font-bold text-slate-800 mt-2">Admin Login</h1>
            <p class="text-slate-500 mt-2">Use the seeded admin account from the SQL file to manage users and resources.</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="mb-5 rounded-2xl px-4 py-3 <?php echo $type === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?>">
                <?php echo h($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Admin Email</label>
                <input type="email" name="email" required class="w-full border rounded-xl px-4 py-3" placeholder="admin@serenity.com">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-xl px-4 py-3" placeholder="Enter admin password">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold">Login as Admin</button>
        </form>

        <div class="mt-6 text-center">
            <a href="index.php" class="text-sky-600 font-medium">Back to Home</a>
        </div>
    </div>
</body>
</html>
