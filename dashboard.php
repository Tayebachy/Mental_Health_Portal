<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?type=error&message=' . urlencode('Please login to continue.'));
    exit();
}
function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Welcome, <?php echo h($_SESSION['user_name']); ?></h1>
                <p class="text-slate-500 mt-1">Department: <?php echo h($_SESSION['user_department']); ?> | Email: <?php echo h($_SESSION['user_email']); ?></p>
            </div>
            <div class="flex gap-3">
                <a href="protected.php" class="bg-white border px-4 py-3 rounded-xl shadow-sm">Protected Page</a>
                <a href="logout.php" class="bg-rose-500 text-white px-4 py-3 rounded-xl shadow-sm">Logout</a>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <i class="fa-solid fa-face-smile text-amber-400 text-3xl"></i>
                <h2 class="text-xl font-semibold mt-4">Daily Reminder</h2>
                <p class="text-slate-500 mt-2">Drink water, take a small break, and be kind to yourself today.</p>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <i class="fa-solid fa-spa text-emerald-400 text-3xl"></i>
                <h2 class="text-xl font-semibold mt-4">Breathing Exercise</h2>
                <p class="text-slate-500 mt-2">Breathe in for 4 seconds, hold for 4, breathe out for 6. Repeat 5 times.</p>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <i class="fa-solid fa-phone-volume text-rose-400 text-3xl"></i>
                <h2 class="text-xl font-semibold mt-4">Need Urgent Help?</h2>
                <p class="text-slate-500 mt-2">Call campus support or national emergency number immediately if needed.</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <h2 class="text-2xl font-bold mb-4">Positive Quotes</h2>
                <ul class="space-y-3 text-slate-600 list-disc list-inside">
                    <li>Healing is not linear, and that is okay.</li>
                    <li>You have survived every difficult day so far.</li>
                    <li>Asking for help is a sign of strength.</li>
                </ul>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <h2 class="text-2xl font-bold mb-4">Emergency Contacts</h2>
                <div class="space-y-2 text-slate-600">
                    <p><strong>Campus Counselor:</strong> +880 1700-000000</p>
                    <p><strong>Emergency Hotline:</strong> 999</p>
                    <p><strong>Email:</strong> help@serenity-portal.local</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
