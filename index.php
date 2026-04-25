<?php
session_start();
require_once 'db.php';

$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? '';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$sections = [];
$sectionResult = $conn->query("SELECT * FROM homepage_sections WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
if ($sectionResult) {
    while ($row = $sectionResult->fetch_assoc()) {
        $sections[$row['section_key']] = $row;
    }
    $sectionResult->free();
}

$sectionItems = [];
$itemResult = $conn->query("SELECT * FROM homepage_items ORDER BY section_key ASC, sort_order ASC, id ASC");
if ($itemResult) {
    while ($row = $itemResult->fetch_assoc()) {
        $sectionItems[$row['section_key']][] = $row;
    }
    $itemResult->free();
}

$resources = [];
$result = $conn->query("SELECT id, title, description, section_target, card_color, icon_class FROM resources ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $resources[] = $row;
    }
    $result->free();
}
$conn->close();

$getSection = function ($key, $defaults = []) use ($sections) {
    return array_merge([
        'section_key' => $key,
        'nav_label' => ucfirst($key),
        'title' => ucfirst($key),
        'subtitle' => '',
        'content_text' => '',
        'button1_text' => '',
        'button1_link' => '',
        'button2_text' => '',
        'button2_link' => ''
    ], $defaults, $sections[$key] ?? []);
};

$homeSection = $getSection('home', [
    'nav_label' => 'Home',
    'title' => 'A safe mental health portal for students',
    'subtitle' => 'Track how you feel, learn calming habits, and access emergency and counseling support from one simple portal.',
    'button1_text' => 'Get Started',
    'button1_link' => '#auth',
    'button2_text' => 'Take Wellness Check',
    'button2_link' => '#assessment'
]);
$featuresSection = $getSection('features', [
    'nav_label' => 'Features',
    'title' => 'Portal Features',
    'subtitle' => 'Everything on the home page is now manageable from the admin panel.'
]);
$assessmentSection = $getSection('assessment', [
    'nav_label' => 'Assessment',
    'title' => 'Quick Mental Wellness Check',
    'subtitle' => 'This is only a simple self-check and not a medical diagnosis.'
]);
$supportSection = $getSection('support', [
    'nav_label' => 'Support',
    'title' => 'Support & Motivation',
    'subtitle' => 'Keep your quotes, contacts, and emergency information updated from the admin panel.'
]);
$resourcesSection = $getSection('resources', [
    'nav_label' => 'Resources',
    'title' => 'Helpful Resources',
    'subtitle' => 'These cards are manageable from the admin panel with full CRUD.'
]);
$authSection = $getSection('auth', [
    'nav_label' => 'Login / Register',
    'title' => 'Join Serenity Portal',
    'subtitle' => 'Create an account or log in to continue.'
]);

$homeHighlights = $sectionItems['home'] ?? [];
$featureItems = $sectionItems['features'] ?? [];
$supportItems = $sectionItems['support'] ?? [];

$searchItems = [
    ['type' => 'section', 'title' => $homeSection['nav_label'], 'description' => $homeSection['title'], 'target' => '#home'],
    ['type' => 'section', 'title' => $featuresSection['nav_label'], 'description' => $featuresSection['title'], 'target' => '#features'],
    ['type' => 'section', 'title' => $assessmentSection['nav_label'], 'description' => $assessmentSection['title'], 'target' => '#assessment'],
    ['type' => 'section', 'title' => $supportSection['nav_label'], 'description' => $supportSection['title'], 'target' => '#support'],
    ['type' => 'section', 'title' => $resourcesSection['nav_label'], 'description' => $resourcesSection['title'], 'target' => '#resources'],
    ['type' => 'section', 'title' => $authSection['nav_label'], 'description' => $authSection['title'], 'target' => '#auth'],
];

foreach ($homeHighlights as $item) {
    $searchItems[] = ['type' => 'home', 'title' => $item['item_title'], 'description' => $item['item_description'], 'target' => '#home-item-' . (int)$item['id']];
}
foreach ($featureItems as $item) {
    $searchItems[] = ['type' => 'feature', 'title' => $item['item_title'], 'description' => $item['item_description'], 'target' => '#feature-item-' . (int)$item['id']];
}
foreach ($supportItems as $item) {
    $searchItems[] = ['type' => 'support', 'title' => $item['item_title'], 'description' => $item['item_description'], 'target' => '#support-item-' . (int)$item['id']];
}
foreach ($resources as $resource) {
    $searchItems[] = ['type' => 'resource', 'title' => $resource['title'], 'description' => $resource['description'], 'target' => '#resource-' . (int)$resource['id']];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serenity Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        body { background: #f8fafc; color: #334155; }
        .glass-nav { background: rgba(224,242,254,.88); backdrop-filter: blur(12px); }
    </style>
</head>
<body class="font-sans min-h-screen">
    <nav class="glass-nav fixed top-0 left-0 right-0 z-50 border-b border-white/60 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="#home" class="font-bold text-xl text-slate-700 flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-leaf text-sky-400"></i>
                <span>Serenity Portal</span>
            </a>

            <div class="hidden lg:block relative w-full max-w-md">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input id="liveSearch" type="text" placeholder="Search sections, cards, resources..." class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 outline-none focus:ring-2 focus:ring-sky-200">
                </div>
                <div id="searchResults" class="hidden absolute top-full mt-2 w-full bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden"></div>
            </div>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium shrink-0">
                <a href="#features" class="hover:text-sky-500"><?php echo h($featuresSection['nav_label']); ?></a>
                <a href="#assessment" class="hover:text-sky-500"><?php echo h($assessmentSection['nav_label']); ?></a>
                <a href="#support" class="hover:text-sky-500"><?php echo h($supportSection['nav_label']); ?></a>
                <a href="#resources" class="hover:text-sky-500"><?php echo h($resourcesSection['nav_label']); ?></a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="bg-white px-4 py-2 rounded-full shadow-sm">Dashboard</a>
                    <a href="logout.php" class="text-rose-500">Logout</a>
                <?php else: ?>
                    <a href="#auth" class="bg-white px-4 py-2 rounded-full shadow-sm"><?php echo h($authSection['nav_label']); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <div class="lg:hidden px-4 pb-4">
            <div class="relative max-w-7xl mx-auto">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input id="liveSearchMobile" type="text" placeholder="Search sections, cards, resources..." class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 outline-none focus:ring-2 focus:ring-sky-200">
                <div id="searchResultsMobile" class="hidden absolute top-full mt-2 w-full bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden"></div>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-12">
        <section id="home" class="max-w-7xl mx-auto px-4 py-10 scroll-mt-28">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-slate-800 leading-tight"><?php echo h($homeSection['title']); ?></h1>
                    <p class="mt-5 text-lg text-slate-600"><?php echo h($homeSection['subtitle']); ?></p>
                    <?php if ($homeSection['content_text'] !== ''): ?>
                        <p class="mt-4 text-slate-500"><?php echo h($homeSection['content_text']); ?></p>
                    <?php endif; ?>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <?php if ($homeSection['button1_text'] !== ''): ?>
                            <a href="<?php echo h($homeSection['button1_link'] ?: '#auth'); ?>" class="bg-sky-400 hover:bg-sky-500 text-white px-6 py-3 rounded-full shadow"><?php echo h($homeSection['button1_text']); ?></a>
                        <?php endif; ?>
                        <?php if ($homeSection['button2_text'] !== ''): ?>
                            <a href="<?php echo h($homeSection['button2_link'] ?: '#assessment'); ?>" class="bg-white border border-slate-200 px-6 py-3 rounded-full shadow-sm"><?php echo h($homeSection['button2_text']); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($homeHighlights as $item): ?>
                            <div id="home-item-<?php echo (int)$item['id']; ?>" class="rounded-2xl <?php echo h($item['bg_class'] ?: 'bg-sky-50'); ?> p-5 scroll-mt-28">
                                <i class="<?php echo h($item['icon_class'] ?: 'fa-solid fa-star'); ?> text-slate-700 text-2xl"></i>
                                <h3 class="font-semibold mt-3"><?php echo h($item['item_title']); ?></h3>
                                <p class="text-sm text-slate-500 mt-2"><?php echo h($item['item_description']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="max-w-7xl mx-auto px-4 py-10 scroll-mt-28">
            <h2 class="text-3xl font-bold text-center mb-2"><?php echo h($featuresSection['title']); ?></h2>
            <p class="text-center text-slate-500 mb-8"><?php echo h($featuresSection['subtitle']); ?></p>
            <div class="grid md:grid-cols-3 gap-6">
                <?php foreach ($featureItems as $item): ?>
                    <div id="feature-item-<?php echo (int)$item['id']; ?>" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 scroll-mt-28">
                        <i class="<?php echo h($item['icon_class'] ?: 'fa-solid fa-layer-group'); ?> text-3xl"></i>
                        <h3 class="font-semibold mt-4"><?php echo h($item['item_title']); ?></h3>
                        <p class="text-sm text-slate-500 mt-2"><?php echo h($item['item_description']); ?></p>
                        <?php if ($item['item_link'] !== ''): ?>
                            <a href="<?php echo h($item['item_link']); ?>" class="inline-flex mt-4 text-sky-600 font-medium">Open</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="assessment" class="max-w-4xl mx-auto px-4 py-10 scroll-mt-28">
            <div class="bg-white rounded-3xl p-8 shadow-md border border-slate-100">
                <h2 class="text-2xl font-bold text-center mb-2"><?php echo h($assessmentSection['title']); ?></h2>
                <p class="text-center text-slate-500 mb-8"><?php echo h($assessmentSection['subtitle']); ?></p>
                <form id="quizForm" class="space-y-6">
                    <div>
                        <label class="font-medium block mb-2">1. How often do you feel stressed because of studies?</label>
                        <select class="w-full border rounded-xl px-4 py-3" name="q1">
                            <option value="0">Rarely</option><option value="1">Sometimes</option><option value="2">Often</option><option value="3">Almost every day</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-medium block mb-2">2. Are you sleeping well recently?</label>
                        <select class="w-full border rounded-xl px-4 py-3" name="q2">
                            <option value="0">Yes, mostly well</option><option value="1">Not always</option><option value="2">Poor sleep</option><option value="3">Very poor sleep</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-medium block mb-2">3. How connected do you feel with friends or family?</label>
                        <select class="w-full border rounded-xl px-4 py-3" name="q3">
                            <option value="0">Very connected</option><option value="1">Somewhat connected</option><option value="2">A bit isolated</option><option value="3">Very isolated</option>
                        </select>
                    </div>
                    <button type="button" onclick="calculateScore()" class="bg-sky-400 hover:bg-sky-500 text-white px-6 py-3 rounded-xl">See Result</button>
                </form>
                <div id="resultBox" class="hidden mt-6 rounded-2xl p-5"></div>
            </div>
        </section>

        <section id="support" class="max-w-7xl mx-auto px-4 py-10 scroll-mt-28">
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-bold"><?php echo h($supportSection['title']); ?></h2>
                <p class="text-slate-500 mt-2"><?php echo h($supportSection['subtitle']); ?></p>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($supportItems as $item): ?>
                    <div id="support-item-<?php echo (int)$item['id']; ?>" class="bg-white rounded-3xl p-8 shadow-md border border-slate-100 scroll-mt-28">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl <?php echo h($item['bg_class'] ?: 'bg-slate-100'); ?>">
                                <i class="<?php echo h($item['icon_class'] ?: 'fa-solid fa-circle-info'); ?> text-slate-700"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold"><?php echo h($item['item_title']); ?></h3>
                                <?php if ($item['badge_text'] !== ''): ?><p class="text-xs uppercase tracking-wide text-slate-400 mt-1"><?php echo h($item['badge_text']); ?></p><?php endif; ?>
                            </div>
                        </div>
                        <p class="text-slate-600 whitespace-pre-line"><?php echo h($item['item_description']); ?></p>
                        <?php if ($item['item_link'] !== ''): ?>
                            <a href="<?php echo h($item['item_link']); ?>" class="inline-flex mt-4 text-sky-600 font-medium">Visit link</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="resources" class="max-w-7xl mx-auto px-4 py-10 scroll-mt-28">
            <div class="flex items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold"><?php echo h($resourcesSection['title']); ?></h2>
                    <p class="text-slate-500 mt-2"><?php echo h($resourcesSection['subtitle']); ?></p>
                </div>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <?php foreach ($resources as $resource): ?>
                    <article id="resource-<?php echo (int)$resource['id']; ?>" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 scroll-mt-28">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl <?php echo h($resource['card_color'] ?: 'bg-sky-50'); ?>">
                            <i class="<?php echo h($resource['icon_class'] ?: 'fa-solid fa-book-open'); ?> text-xl text-slate-700"></i>
                        </div>
                        <h3 class="font-semibold text-lg mt-4"><?php echo h($resource['title']); ?></h3>
                        <p class="text-sm text-slate-500 mt-2"><?php echo h($resource['description']); ?></p>
                        <a href="<?php echo h($resource['section_target'] ?: '#resources'); ?>" class="inline-flex items-center gap-2 text-sky-600 font-medium mt-4">Visit <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="auth" class="max-w-5xl mx-auto px-4 py-10 scroll-mt-28">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold"><?php echo h($authSection['title']); ?></h2>
                <p class="text-slate-500 mt-2"><?php echo h($authSection['subtitle']); ?></p>
            </div>
            <?php if ($message !== ''): ?>
                <div class="mb-6 rounded-2xl px-5 py-4 <?php echo $type === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?>"><?php echo h($message); ?></div>
            <?php endif; ?>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-slate-100">
                    <h2 class="text-2xl font-bold mb-6">Login</h2>
                    <form action="login.php" method="POST" class="space-y-4">
                        <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" required class="w-full border rounded-xl px-4 py-3" placeholder="student@example.com"></div>
                        <div><label class="block text-sm font-medium mb-1">Password</label><input type="password" name="password" required class="w-full border rounded-xl px-4 py-3" placeholder="Enter your password"></div>
                        <button type="submit" class="w-full bg-sky-400 hover:bg-sky-500 text-white font-semibold py-3 rounded-xl">Login</button>
                    </form>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-slate-100">
                    <h2 class="text-2xl font-bold mb-6">Register</h2>
                    <form action="register.php" method="POST" class="space-y-4">
                        <div><label class="block text-sm font-medium mb-1">Full Name</label><input type="text" name="name" required class="w-full border rounded-xl px-4 py-3" placeholder="John Doe"></div>
                        <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" required class="w-full border rounded-xl px-4 py-3" placeholder="john@example.com"></div>
                        <div><label class="block text-sm font-medium mb-1">Password</label><input type="password" name="password" required minlength="6" class="w-full border rounded-xl px-4 py-3" placeholder="Minimum 6 characters"></div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Department</label>
                            <select name="department" required class="w-full border rounded-xl px-4 py-3">
                                <option value="Computer Science">Computer Science</option><option value="Business Administration">Business Administration</option><option value="Arts & Humanities">Arts & Humanities</option><option value="Engineering">Engineering</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-indigo-400 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl">Create Account</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <script>
        const searchData = <?php echo json_encode($searchItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
        function calculateScore() {
            const form = document.getElementById('quizForm');
            const data = new FormData(form);
            let score = 0;
            for (const value of data.values()) score += Number(value);
            const box = document.getElementById('resultBox');
            box.classList.remove('hidden', 'bg-emerald-50', 'bg-amber-50', 'bg-rose-50', 'text-emerald-700', 'text-amber-700', 'text-rose-700');
            if (score <= 2) { box.classList.add('bg-emerald-50', 'text-emerald-700'); box.innerHTML = '<strong>Low stress level.</strong> Keep doing healthy routines and stay connected with supportive people.'; }
            else if (score <= 5) { box.classList.add('bg-amber-50', 'text-amber-700'); box.innerHTML = '<strong>Moderate stress level.</strong> Try rest, routine, and talking to someone you trust.'; }
            else { box.classList.add('bg-rose-50', 'text-rose-700'); box.innerHTML = '<strong>High stress level.</strong> Please reach out to a counselor, friend, or emergency support if needed.'; }
        }
        function setupLiveSearch(inputId, resultId) {
            const input = document.getElementById(inputId);
            const resultBox = document.getElementById(resultId);
            if (!input || !resultBox) return;
            input.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();
                if (!query) { resultBox.innerHTML = ''; resultBox.classList.add('hidden'); return; }
                const matches = searchData.filter(item => (item.title + ' ' + item.description).toLowerCase().includes(query)).slice(0, 8);
                if (!matches.length) { resultBox.innerHTML = '<div class="px-4 py-3 text-sm text-slate-500">No result found.</div>'; resultBox.classList.remove('hidden'); return; }
                resultBox.innerHTML = matches.map(item => `<a href="${item.target}" class="block px-4 py-3 hover:bg-sky-50 border-b last:border-b-0"><div class="font-semibold text-slate-700">${item.title}</div><div class="text-xs text-slate-500 mt-1">${item.description}</div></a>`).join('');
                resultBox.classList.remove('hidden');
            });
            document.addEventListener('click', function (e) {
                if (!resultBox.contains(e.target) && e.target !== input) resultBox.classList.add('hidden');
            });
        }
        setupLiveSearch('liveSearch', 'searchResults');
        setupLiveSearch('liveSearchMobile', 'searchResultsMobile');
    </script>
</body>
</html>
