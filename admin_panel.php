<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php?type=error&message=' . urlencode('Please login as admin first.'));
    exit();
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirectWithMessage($message, $type = 'success') { header('Location: admin_panel.php?type=' . urlencode($type) . '&message=' . urlencode($message)); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_user' || $action === 'update_user') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name === '' || $email === '' || $department === '' || ($action === 'add_user' && $password === '')) redirectWithMessage('All required user fields must be filled.', 'error');
        if ($action === 'add_user') {
            $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $check->bind_param('s', $email); $check->execute(); $check->store_result();
            if ($check->num_rows > 0) { $check->close(); redirectWithMessage('User email already exists.', 'error'); }
            $check->close();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (full_name, email, password, department) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $name, $email, $hash, $department); $stmt->execute(); $stmt->close();
            redirectWithMessage('User created successfully.');
        }
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET full_name=?, email=?, department=?, password=? WHERE id=?');
            $stmt->bind_param('ssssi', $name, $email, $department, $hash, $id);
        } else {
            $stmt = $conn->prepare('UPDATE users SET full_name=?, email=?, department=? WHERE id=?');
            $stmt->bind_param('sssi', $name, $email, $department, $id);
        }
        $stmt->execute(); $stmt->close(); redirectWithMessage('User updated successfully.');
    }
    if ($action === 'delete_user') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM users WHERE id=?'); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
        redirectWithMessage('User deleted successfully.');
    }
    if ($action === 'add_resource' || $action === 'update_resource') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $sectionTarget = trim($_POST['section_target'] ?? '#resources');
        $cardColor = trim($_POST['card_color'] ?? 'bg-sky-50');
        $iconClass = trim($_POST['icon_class'] ?? 'fa-solid fa-book-open');
        if ($title === '' || $description === '') redirectWithMessage('Resource title and description are required.', 'error');
        if ($action === 'add_resource') {
            $stmt = $conn->prepare('INSERT INTO resources (title, description, section_target, card_color, icon_class) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $title, $description, $sectionTarget, $cardColor, $iconClass);
        } else {
            $stmt = $conn->prepare('UPDATE resources SET title=?, description=?, section_target=?, card_color=?, icon_class=? WHERE id=?');
            $stmt->bind_param('sssssi', $title, $description, $sectionTarget, $cardColor, $iconClass, $id);
        }
        $stmt->execute(); $stmt->close(); redirectWithMessage('Resource saved successfully.');
    }
    if ($action === 'delete_resource') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM resources WHERE id=?'); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
        redirectWithMessage('Resource deleted successfully.');
    }
    if ($action === 'add_section' || $action === 'update_section') {
        $id = (int)($_POST['id'] ?? 0);
        $sectionKey = trim($_POST['section_key'] ?? '');
        $navLabel = trim($_POST['nav_label'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $contentText = trim($_POST['content_text'] ?? '');
        $button1Text = trim($_POST['button1_text'] ?? '');
        $button1Link = trim($_POST['button1_link'] ?? '');
        $button2Text = trim($_POST['button2_text'] ?? '');
        $button2Link = trim($_POST['button2_link'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        if ($sectionKey === '' || $title === '') redirectWithMessage('Section key and title are required.', 'error');
        if ($action === 'add_section') {
            $stmt = $conn->prepare('INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssssssii', $sectionKey, $navLabel, $title, $subtitle, $contentText, $button1Text, $button1Link, $button2Text, $button2Link, $isActive, $sortOrder);
        } else {
            $stmt = $conn->prepare('UPDATE homepage_sections SET section_key=?, nav_label=?, title=?, subtitle=?, content_text=?, button1_text=?, button1_link=?, button2_text=?, button2_link=?, is_active=?, sort_order=? WHERE id=?');
            $stmt->bind_param('sssssssssiii', $sectionKey, $navLabel, $title, $subtitle, $contentText, $button1Text, $button1Link, $button2Text, $button2Link, $isActive, $sortOrder, $id);
        }
        $stmt->execute(); $stmt->close(); redirectWithMessage('Homepage section saved successfully.');
    }
    if ($action === 'delete_section') {
        $id = (int)($_POST['id'] ?? 0); $stmt = $conn->prepare('DELETE FROM homepage_sections WHERE id=?'); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); redirectWithMessage('Homepage section deleted successfully.');
    }
    if ($action === 'add_item' || $action === 'update_item') {
        $id = (int)($_POST['id'] ?? 0);
        $sectionKey = trim($_POST['section_key'] ?? '');
        $itemTitle = trim($_POST['item_title'] ?? '');
        $itemDescription = trim($_POST['item_description'] ?? '');
        $itemLink = trim($_POST['item_link'] ?? '');
        $bgClass = trim($_POST['bg_class'] ?? 'bg-sky-50');
        $iconClass = trim($_POST['icon_class'] ?? 'fa-solid fa-star');
        $badgeText = trim($_POST['badge_text'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        if ($sectionKey === '' || $itemTitle === '' || $itemDescription === '') redirectWithMessage('Homepage item section, title, and description are required.', 'error');
        if ($action === 'add_item') {
            $stmt = $conn->prepare('INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssssi', $sectionKey, $itemTitle, $itemDescription, $itemLink, $bgClass, $iconClass, $badgeText, $sortOrder);
        } else {
            $stmt = $conn->prepare('UPDATE homepage_items SET section_key=?, item_title=?, item_description=?, item_link=?, bg_class=?, icon_class=?, badge_text=?, sort_order=? WHERE id=?');
            $stmt->bind_param('sssssssii', $sectionKey, $itemTitle, $itemDescription, $itemLink, $bgClass, $iconClass, $badgeText, $sortOrder, $id);
        }
        $stmt->execute(); $stmt->close(); redirectWithMessage('Homepage item saved successfully.');
    }
    if ($action === 'delete_item') {
        $id = (int)($_POST['id'] ?? 0); $stmt = $conn->prepare('DELETE FROM homepage_items WHERE id=?'); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); redirectWithMessage('Homepage item deleted successfully.');
    }
}

$message = $_GET['message'] ?? ''; $type = $_GET['type'] ?? '';
$editUserId = (int)($_GET['edit_user'] ?? 0); $editResourceId = (int)($_GET['edit_resource'] ?? 0); $editSectionId = (int)($_GET['edit_section'] ?? 0); $editItemId = (int)($_GET['edit_item'] ?? 0);
$users = []; $resources = []; $homepageSections = []; $homepageItems = [];
foreach ($conn->query('SELECT id, full_name, email, department, created_at FROM users ORDER BY id DESC') ?: [] as $row) { $users[] = $row; }
foreach ($conn->query('SELECT * FROM resources ORDER BY id DESC') ?: [] as $row) { $resources[] = $row; }
foreach ($conn->query('SELECT * FROM homepage_sections ORDER BY sort_order ASC, id ASC') ?: [] as $row) { $homepageSections[] = $row; }
foreach ($conn->query('SELECT * FROM homepage_items ORDER BY section_key ASC, sort_order ASC, id ASC') ?: [] as $row) { $homepageItems[] = $row; }
$editingUser = null; foreach ($users as $r) if ((int)$r['id'] === $editUserId) $editingUser = $r;
$editingResource = null; foreach ($resources as $r) if ((int)$r['id'] === $editResourceId) $editingResource = $r;
$editingSection = null; foreach ($homepageSections as $r) if ((int)$r['id'] === $editSectionId) $editingSection = $r;
$editingItem = null; foreach ($homepageItems as $r) if ((int)$r['id'] === $editItemId) $editingItem = $r;
$conn->close();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Panel</title><script src="https://cdn.tailwindcss.com"></script><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>
<body class="bg-slate-100 min-h-screen font-sans">
<div class="max-w-7xl mx-auto px-4 py-8">
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8"><div><p class="text-sm font-semibold text-indigo-600">Admin Area</p><h1 class="text-3xl font-bold text-slate-800 mt-1">Welcome, <?php echo h($_SESSION['admin_name']); ?></h1></div><div class="flex gap-3 flex-wrap"><a href="index.php" class="bg-white px-4 py-3 rounded-xl border">View Site</a><a href="admin_logout.php" class="bg-rose-500 text-white px-4 py-3 rounded-xl">Logout</a></div></div>
<?php if ($message !== ''): ?><div class="mb-6 rounded-2xl px-5 py-4 <?php echo $type === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?>"><?php echo h($message); ?></div><?php endif; ?>

<div class="grid gap-8">
<section class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
<div class="flex items-center justify-between gap-4 mb-6"><h2 class="text-2xl font-bold">Homepage Section CRUD</h2><span class="text-sm bg-slate-100 px-3 py-1 rounded-full"><?php echo count($homepageSections); ?> sections</span></div>
<form method="POST" class="grid md:grid-cols-2 gap-4 mb-6"><input type="hidden" name="action" value="<?php echo $editingSection ? 'update_section' : 'add_section'; ?>"><?php if ($editingSection): ?><input type="hidden" name="id" value="<?php echo (int)$editingSection['id']; ?>"><?php endif; ?>
<div><label class="block text-sm font-medium mb-1">Section Key</label><input type="text" name="section_key" required class="w-full border rounded-xl px-4 py-3" placeholder="home, features, support" value="<?php echo h($editingSection['section_key'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Nav Label</label><input type="text" name="nav_label" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['nav_label'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Title</label><input type="text" name="title" required class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['title'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Subtitle</label><input type="text" name="subtitle" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['subtitle'] ?? ''); ?>"></div>
<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Extra Content</label><textarea name="content_text" class="w-full border rounded-xl px-4 py-3 min-h-[90px]"><?php echo h($editingSection['content_text'] ?? ''); ?></textarea></div>
<div><label class="block text-sm font-medium mb-1">Button 1 Text</label><input type="text" name="button1_text" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['button1_text'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Button 1 Link</label><input type="text" name="button1_link" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['button1_link'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Button 2 Text</label><input type="text" name="button2_text" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['button2_text'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Button 2 Link</label><input type="text" name="button2_link" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['button2_link'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingSection['sort_order'] ?? '0'); ?>"></div>
<div class="flex items-center gap-3 pt-8"><input type="checkbox" name="is_active" value="1" <?php echo isset($editingSection) ? ((int)($editingSection['is_active'] ?? 0) === 1 ? 'checked' : '') : 'checked'; ?>><span>Active section</span></div>
<div class="md:col-span-2 flex gap-3 flex-wrap"><button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-semibold"><?php echo $editingSection ? 'Update Section' : 'Create Section'; ?></button><?php if ($editingSection): ?><a href="admin_panel.php" class="bg-slate-100 px-5 py-3 rounded-xl">Cancel Edit</a><?php endif; ?></div></form>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-3">Key</th><th class="py-3">Title</th><th class="py-3">Nav</th><th class="py-3">Status</th><th class="py-3">Action</th></tr></thead><tbody><?php foreach ($homepageSections as $row): ?><tr class="border-b"><td class="py-3 pr-3"><?php echo h($row['section_key']); ?></td><td class="py-3 pr-3"><?php echo h($row['title']); ?></td><td class="py-3 pr-3"><?php echo h($row['nav_label']); ?></td><td class="py-3 pr-3"><?php echo (int)$row['is_active'] === 1 ? 'Active' : 'Hidden'; ?></td><td class="py-3"><div class="flex gap-2 flex-wrap"><a href="admin_panel.php?edit_section=<?php echo (int)$row['id']; ?>" class="bg-amber-100 text-amber-700 px-3 py-2 rounded-lg">Edit</a><form method="POST" onsubmit="return confirm('Delete this section?');"><input type="hidden" name="action" value="delete_section"><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button type="submit" class="bg-rose-100 text-rose-700 px-3 py-2 rounded-lg">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div>
</section>

<section class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
<div class="flex items-center justify-between gap-4 mb-6"><h2 class="text-2xl font-bold">Homepage Card / Item CRUD</h2><span class="text-sm bg-slate-100 px-3 py-1 rounded-full"><?php echo count($homepageItems); ?> items</span></div>
<form method="POST" class="grid md:grid-cols-2 gap-4 mb-6"><input type="hidden" name="action" value="<?php echo $editingItem ? 'update_item' : 'add_item'; ?>"><?php if ($editingItem): ?><input type="hidden" name="id" value="<?php echo (int)$editingItem['id']; ?>"><?php endif; ?>
<div><label class="block text-sm font-medium mb-1">Section Key</label><input type="text" name="section_key" required class="w-full border rounded-xl px-4 py-3" placeholder="home / features / support" value="<?php echo h($editingItem['section_key'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Title</label><input type="text" name="item_title" required class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingItem['item_title'] ?? ''); ?>"></div>
<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Description</label><textarea name="item_description" required class="w-full border rounded-xl px-4 py-3 min-h-[90px]"><?php echo h($editingItem['item_description'] ?? ''); ?></textarea></div>
<div><label class="block text-sm font-medium mb-1">Link</label><input type="text" name="item_link" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingItem['item_link'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Badge Text</label><input type="text" name="badge_text" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingItem['badge_text'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Background Class</label><input type="text" name="bg_class" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingItem['bg_class'] ?? 'bg-sky-50'); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Icon Class</label><input type="text" name="icon_class" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingItem['icon_class'] ?? 'fa-solid fa-star'); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingItem['sort_order'] ?? '0'); ?>"></div>
<div class="md:col-span-2 flex gap-3 flex-wrap"><button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-semibold"><?php echo $editingItem ? 'Update Item' : 'Create Item'; ?></button><?php if ($editingItem): ?><a href="admin_panel.php" class="bg-slate-100 px-5 py-3 rounded-xl">Cancel Edit</a><?php endif; ?></div></form>
<div class="space-y-4"><?php foreach ($homepageItems as $row): ?><div class="border border-slate-200 rounded-2xl p-4"><div class="flex items-start justify-between gap-4"><div><p class="text-xs uppercase tracking-wide text-slate-400"><?php echo h($row['section_key']); ?></p><h3 class="font-semibold text-lg"><?php echo h($row['item_title']); ?></h3><p class="text-sm text-slate-500 mt-1 whitespace-pre-line"><?php echo h($row['item_description']); ?></p></div><div class="flex gap-2 flex-wrap shrink-0"><a href="admin_panel.php?edit_item=<?php echo (int)$row['id']; ?>" class="bg-amber-100 text-amber-700 px-3 py-2 rounded-lg">Edit</a><form method="POST" onsubmit="return confirm('Delete this item?');"><input type="hidden" name="action" value="delete_item"><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button type="submit" class="bg-rose-100 text-rose-700 px-3 py-2 rounded-lg">Delete</button></form></div></div></div><?php endforeach; ?></div>
</section>

<div class="grid xl:grid-cols-2 gap-8">
<section class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
<div class="flex items-center justify-between gap-4 mb-6"><h2 class="text-2xl font-bold">User CRUD</h2><span class="text-sm bg-slate-100 px-3 py-1 rounded-full"><?php echo count($users); ?> users</span></div>
<form method="POST" class="grid md:grid-cols-2 gap-4 mb-6"><input type="hidden" name="action" value="<?php echo $editingUser ? 'update_user' : 'add_user'; ?>"><?php if ($editingUser): ?><input type="hidden" name="id" value="<?php echo (int)$editingUser['id']; ?>"><?php endif; ?>
<div><label class="block text-sm font-medium mb-1">Full Name</label><input type="text" name="full_name" required class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingUser['full_name'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" required class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingUser['email'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Department</label><input type="text" name="department" required class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingUser['department'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1"><?php echo $editingUser ? 'New Password (optional)' : 'Password'; ?></label><input type="password" name="password" <?php echo $editingUser ? '' : 'required'; ?> class="w-full border rounded-xl px-4 py-3"></div>
<div class="md:col-span-2 flex gap-3 flex-wrap"><button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-semibold"><?php echo $editingUser ? 'Update User' : 'Create User'; ?></button><?php if ($editingUser): ?><a href="admin_panel.php" class="bg-slate-100 px-5 py-3 rounded-xl">Cancel Edit</a><?php endif; ?></div></form>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-3">Name</th><th class="py-3">Email</th><th class="py-3">Department</th><th class="py-3">Action</th></tr></thead><tbody><?php foreach ($users as $user): ?><tr class="border-b align-top"><td class="py-3 pr-3"><?php echo h($user['full_name']); ?></td><td class="py-3 pr-3"><?php echo h($user['email']); ?></td><td class="py-3 pr-3"><?php echo h($user['department']); ?></td><td class="py-3"><div class="flex gap-2 flex-wrap"><a href="admin_panel.php?edit_user=<?php echo (int)$user['id']; ?>" class="bg-amber-100 text-amber-700 px-3 py-2 rounded-lg">Edit</a><form method="POST" onsubmit="return confirm('Delete this user?');"><input type="hidden" name="action" value="delete_user"><input type="hidden" name="id" value="<?php echo (int)$user['id']; ?>"><button type="submit" class="bg-rose-100 text-rose-700 px-3 py-2 rounded-lg">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<section class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200"><div class="flex items-center justify-between gap-4 mb-6"><h2 class="text-2xl font-bold">Resource CRUD</h2><span class="text-sm bg-slate-100 px-3 py-1 rounded-full"><?php echo count($resources); ?> resources</span></div>
<form method="POST" class="grid md:grid-cols-2 gap-4 mb-6"><input type="hidden" name="action" value="<?php echo $editingResource ? 'update_resource' : 'add_resource'; ?>"><?php if ($editingResource): ?><input type="hidden" name="id" value="<?php echo (int)$editingResource['id']; ?>"><?php endif; ?>
<div><label class="block text-sm font-medium mb-1">Title</label><input type="text" name="title" required class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingResource['title'] ?? ''); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Section Target / Link</label><input type="text" name="section_target" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingResource['section_target'] ?? '#resources'); ?>"></div>
<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Description</label><textarea name="description" required class="w-full border rounded-xl px-4 py-3 min-h-[100px]"><?php echo h($editingResource['description'] ?? ''); ?></textarea></div>
<div><label class="block text-sm font-medium mb-1">Card Color Class</label><input type="text" name="card_color" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingResource['card_color'] ?? 'bg-sky-50'); ?>"></div>
<div><label class="block text-sm font-medium mb-1">Font Awesome Icon Class</label><input type="text" name="icon_class" class="w-full border rounded-xl px-4 py-3" value="<?php echo h($editingResource['icon_class'] ?? 'fa-solid fa-book-open'); ?>"></div>
<div class="md:col-span-2 flex gap-3 flex-wrap"><button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-semibold"><?php echo $editingResource ? 'Update Resource' : 'Create Resource'; ?></button><?php if ($editingResource): ?><a href="admin_panel.php" class="bg-slate-100 px-5 py-3 rounded-xl">Cancel Edit</a><?php endif; ?></div></form>
<div class="space-y-4"><?php foreach ($resources as $resource): ?><div class="border border-slate-200 rounded-2xl p-4"><div class="flex items-start justify-between gap-4"><div><h3 class="font-semibold text-lg"><?php echo h($resource['title']); ?></h3><p class="text-sm text-slate-500 mt-1"><?php echo h($resource['description']); ?></p><p class="text-xs text-slate-400 mt-2">Link: <?php echo h($resource['section_target']); ?></p></div><div class="flex gap-2 flex-wrap shrink-0"><a href="admin_panel.php?edit_resource=<?php echo (int)$resource['id']; ?>" class="bg-amber-100 text-amber-700 px-3 py-2 rounded-lg">Edit</a><form method="POST" onsubmit="return confirm('Delete this resource?');"><input type="hidden" name="action" value="delete_resource"><input type="hidden" name="id" value="<?php echo (int)$resource['id']; ?>"><button type="submit" class="bg-rose-100 text-rose-700 px-3 py-2 rounded-lg">Delete</button></form></div></div></div><?php endforeach; ?></div>
</section></div></div></div></body></html>
