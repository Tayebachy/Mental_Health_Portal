<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?type=error&message=' . urlencode('Please login first to access the protected page.'));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protected Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans min-h-screen flex items-center justify-center p-6">
    <div class="bg-white max-w-xl w-full p-8 rounded-3xl shadow-lg">
        <h1 class="text-3xl font-bold text-slate-800 mb-4">Protected Page</h1>
        <p class="text-slate-600 mb-3">Only logged-in users can access this page.</p>
        <p class="mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="mb-6"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="flex gap-3">
            <a href="dashboard.php" class="bg-sky-400 text-white px-5 py-3 rounded-xl">Go to Dashboard</a>
            <a href="logout.php" class="bg-rose-500 text-white px-5 py-3 rounded-xl">Logout</a>
        </div>
    </div>
</body>
</html>
