<?php
session_start();

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$host = 'localhost'; $dbname = 'system'; $user = 'root'; $pass = ''; 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { die("Database connection failed."); }

$message = "";
$record = [];
$record_id = $_GET['edit_id'] ?? null;

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy(); header("Location: logout.php"); exit;
}

// 1. HANDLE SAVE RECORD (INSERT OR UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_record'])) {
    $fields = [
        'province' => $_POST['province'] ?? '', 'city' => $_POST['city'] ?? '', 'registry_no' => $_POST['registry'] ?? '',
        'child_first' => $_POST['child_first'] ?? '', 'child_middle' => $_POST['child_middle'] ?? '', 'child_last' => $_POST['child_last'] ?? '',
        'sex' => $_POST['sex'] ?? '', 'dod_day' => $_POST['dod_day'] ?? '', 'dod_month' => $_POST['dod_month'] ?? '', 'dod_year' => $_POST['dod_year'] ?? '',
        'place_hospital' => $_POST['place_hospital'] ?? '', 'place_city' => $_POST['place_city'] ?? '', 'place_province' => $_POST['place_province'] ?? '',
        'delivery_type' => $_POST['delivery_type'] ?? '', 'multiple_delivery' => $_POST['multiple_delivery'] ?? '', 'method_delivery' => $_POST['method_delivery'] ?? '',
        'birth_order' => $_POST['birth_order'] ?? '', 'weight' => $_POST['weight'] ?? '',
        'mom_first' => $_POST['mom_first'] ?? '', 'mom_middle' => $_POST['mom_middle'] ?? '', 'mom_last' => $_POST['mom_last'] ?? '',
        'mom_citizen' => $_POST['mom_citizen'] ?? '', 'mom_religion' => $_POST['mom_religion'] ?? '', 'mom_occupation' => $_POST['mom_occupation'] ?? '', 'mom_age' => $_POST['mom_age'] ?? '',
        'children_total' => $_POST['children_total'] ?? '', 'children_living' => $_POST['children_living'] ?? '', 'children_dead' => $_POST['children_dead'] ?? '',
        'res_house' => $_POST['res_house'] ?? '', 'res_city' => $_POST['res_city'] ?? '', 'res_province' => $_POST['res_province'] ?? '', 'res_country' => $_POST['res_country'] ?? '',
        'dad_first' => $_POST['dad_first'] ?? '', 'dad_middle' => $_POST['dad_middle'] ?? '', 'dad_last' => $_POST['dad_last'] ?? '',
        'dad_citizen' => $_POST['dad_citizen'] ?? '', 'dad_religion' => $_POST['dad_religion'] ?? '', 'dad_occupation' => $_POST['dad_occupation'] ?? '', 'dad_age' => $_POST['dad_age'] ?? '',
        'causes_of_death' => $_POST['causes_of_death'] ?? '', 'fetus_died' => $_POST['fetus_died'] ?? '', 'length_preg' => $_POST['length_preg'] ?? '', 'attendant' => $_POST['attendant'] ?? ''
    ];

    try {
        if ($record_id) {
            // UPDATE EXISTING
            $setClause = [];
            foreach ($fields as $key => $val) { $setClause[] = "$key = ?"; }
            $sql = "UPDATE fetal_death_records SET " . implode(", ", $setClause) . " WHERE id = ? AND user_id = ?";
            $params = array_merge(array_values($fields), [$record_id, $user_id]);
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $message = "<div class='bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm'>
                            <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>
                            Record updated successfully!
                        </div>";
        } else {
            // INSERT NEW
            $columns = implode(", ", array_keys($fields));
            $placeholders = implode(", ", array_fill(0, count($fields), "?"));
            $sql = "INSERT INTO fetal_death_records (user_id, $columns) VALUES (?, $placeholders)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_merge([$user_id], array_values($fields)));
            $record_id = $pdo->lastInsertId(); // Get new ID so we can update it next time
            $message = "<div class='bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm'>
                            <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>
                            Record saved successfully!
                        </div>";
        }
    } catch (PDOException $e) {
        $message = "<div class='bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 shadow-sm'>Error: " . $e->getMessage() . "</div>";
    }
}

// 2. FETCH RECORD TO DISPLAY
if ($record_id) {
    // Fetch specific record
    $stmt = $pdo->prepare("SELECT * FROM fetal_death_records WHERE id = ? AND user_id = ?");
    $stmt->execute([$record_id, $user_id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    if (!$record) {
        // If someone tries to edit an ID that doesn't belong to them or doesn't exist
        $record_id = null;
    }
} 

if (!$record_id) {
    // Fetch latest record if no specific ID requested
    $stmt = $pdo->prepare("SELECT * FROM fetal_death_records WHERE user_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    if ($record) $record_id = $record['id']; // Set the ID so future saves update it
}

// 3. FETCH SETTINGS
$stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$user_id]);
$settings = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

function val($key) { global $record; return htmlspecialchars($record[$key] ?? ''); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetal Death Registry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Print Styles */
        #print-layer { display: none; }
        @page { size: 8.5in 14in; margin: 0; }
        @media print {
            body * { visibility: hidden; }
            #print-layer, #print-layer * { visibility: visible; }
            #print-layer { display: block; position: absolute; top: 0; left: 0; width: 215.9mm; height: 355.6mm; background: white; }
            .print-text { position: absolute; font-family: Arial, sans-serif; font-size: 10pt; color: black; white-space: nowrap; text-transform: uppercase; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased pb-20">

    <!-- MODERN NAVBAR -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-8">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="bg-blue-600 p-2 rounded-lg shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <span class="font-bold text-xl text-slate-900 tracking-tight">RegistrySys</span>
                    </div>
                    <div class="hidden md:flex space-x-1">
                        <a href="dashboard.php" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Dashboard</a>
                        <a href="records.php" class="text-slate-500 hover:text-slate-900 hover:bg-slate-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Records</a>
                        <a href="settings.php" class="text-slate-500 hover:text-slate-900 hover:bg-slate-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Settings</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 text-sm font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <?= htmlspecialchars($username) ?>
                    </div>
                    <a href="?action=logout" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <?= $message ?>

        <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Certificate of Fetal Death</h1>
                <p class="text-slate-500 text-sm mt-1"><?= $record_id ? 'Editing Record #' . $record_id : 'Municipal Form 103A' ?></p>
            </div>
            <div class="flex gap-3 w-full md:w-auto">
                <?php if ($record_id): ?>
                    <a href="dashboard.php" class="flex-1 md:flex-none inline-flex justify-center items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2.5 rounded-xl font-medium text-sm shadow-sm transition-all focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Form
                    </a>
                <?php endif; ?>
                <button type="submit" form="deathForm" name="save_record" class="flex-1 md:flex-none inline-flex justify-center items-center gap-2 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2.5 rounded-xl font-medium text-sm shadow-sm transition-all focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    <?= $record_id ? 'Update Record' : 'Save Record' ?>
                </button>
                <button type="button" onclick="window.print()" class="flex-1 md:flex-none inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-sm shadow-blue-500/30 transition-all focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Print Form
                </button>
            </div>
        </div>

        <form id="deathForm" method="POST" class="space-y-6">
            <!-- Header Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-blue-100 text-blue-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Header Information</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Province</label>
                        <input type="text" name="province" id="inp-province" value="<?= val('province') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">City/Municipality</label>
                        <input type="text" name="city" id="inp-city" value="<?= val('city') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Registry No.</label>
                        <input type="text" name="registry" id="inp-registry" value="<?= val('registry_no') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Name -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-indigo-100 text-indigo-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">1. Name of Fetus</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">First Name</label>
                        <input type="text" name="child_first" id="inp-child-first" value="<?= val('child_first') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Middle Name</label>
                        <input type="text" name="child_middle" id="inp-child-middle" value="<?= val('child_middle') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Last Name</label>
                        <input type="text" name="child_last" id="inp-child-last" value="<?= val('child_last') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Sex & Date -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-teal-100 text-teal-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">2 & 3. Sex & Date of Delivery</h2>
                </div>
                <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Sex</label>
                        <input type="text" name="sex" id="inp-sex" value="<?= val('sex') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Day</label>
                        <input type="text" name="dod_day" id="inp-dod-day" value="<?= val('dod_day') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Month</label>
                        <input type="text" name="dod_month" id="inp-dod-month" value="<?= val('dod_month') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Year</label>
                        <input type="text" name="dod_year" id="inp-dod-year" value="<?= val('dod_year') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Place of Delivery -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-amber-100 text-amber-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">4. Place of Delivery</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Hospital/House No.</label>
                        <input type="text" name="place_hospital" id="inp-place-hospital" value="<?= val('place_hospital') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">City/Municipality</label>
                        <input type="text" name="place_city" id="inp-place-city" value="<?= val('place_city') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Province</label>
                        <input type="text" name="place_province" id="inp-place-province" value="<?= val('place_province') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Type of Delivery -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-rose-100 text-rose-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">5. Type of Delivery</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">5a. Type</label>
                            <input type="text" name="delivery_type" id="inp-type" value="<?= val('delivery_type') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">5b. Multiple Delivery</label>
                            <input type="text" name="multiple_delivery" id="inp-multiple" value="<?= val('multiple_delivery') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">5c. Method</label>
                            <input type="text" name="method_delivery" id="inp-method" value="<?= val('method_delivery') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">5d. Birth Order</label>
                            <input type="text" name="birth_order" id="inp-order" value="<?= val('birth_order') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">5e. Weight (grams)</label>
                            <input type="text" name="weight" id="inp-weight" value="<?= val('weight') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mother Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-fuchsia-100 text-fuchsia-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">6-10. Mother Details</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">First Name</label>
                            <input type="text" name="mom_first" id="inp-mom-first" value="<?= val('mom_first') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Middle Name</label>
                            <input type="text" name="mom_middle" id="inp-mom-middle" value="<?= val('mom_middle') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Last Name</label>
                            <input type="text" name="mom_last" id="inp-mom-last" value="<?= val('mom_last') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Citizenship</label>
                            <input type="text" name="mom_citizen" id="inp-mom-citizen" value="<?= val('mom_citizen') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Religion</label>
                            <input type="text" name="mom_religion" id="inp-mom-religion" value="<?= val('mom_religion') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Occupation</label>
                            <input type="text" name="mom_occupation" id="inp-mom-occupation" value="<?= val('mom_occupation') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Age</label>
                            <input type="text" name="mom_age" id="inp-mom-age" value="<?= val('mom_age') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Children Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-cyan-100 text-cyan-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">11. Number of Children</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Total Born Alive</label>
                        <input type="text" name="children_total" id="inp-children-total" value="<?= val('children_total') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Still Living</label>
                        <input type="text" name="children_living" id="inp-children-living" value="<?= val('children_living') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Born Alive but Dead</label>
                        <input type="text" name="children_dead" id="inp-children-dead" value="<?= val('children_dead') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Residence -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-emerald-100 text-emerald-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">12. Residence</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">House No. / Brgy</label>
                        <input type="text" name="res_house" id="inp-res-house" value="<?= val('res_house') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">City/Municipality</label>
                        <input type="text" name="res_city" id="inp-res-city" value="<?= val('res_city') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Province</label>
                        <input type="text" name="res_province" id="inp-res-province" value="<?= val('res_province') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Country</label>
                        <input type="text" name="res_country" id="inp-res-country" value="<?= val('res_country') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Father Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-blue-100 text-blue-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">13-17. Father Details</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">First Name</label>
                            <input type="text" name="dad_first" id="inp-dad-first" value="<?= val('dad_first') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Middle Name</label>
                            <input type="text" name="dad_middle" id="inp-dad-middle" value="<?= val('dad_middle') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Last Name</label>
                            <input type="text" name="dad_last" id="inp-dad-last" value="<?= val('dad_last') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Citizenship</label>
                            <input type="text" name="dad_citizen" id="inp-dad-citizen" value="<?= val('dad_citizen') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Religion</label>
                            <input type="text" name="dad_religion" id="inp-dad-religion" value="<?= val('dad_religion') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Occupation</label>
                            <input type="text" name="dad_occupation" id="inp-dad-occupation" value="<?= val('dad_occupation') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Age</label>
                            <input type="text" name="dad_age" id="inp-dad-age" value="<?= val('dad_age') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fetal Death Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-10">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="bg-slate-200 text-slate-700 p-1.5 rounded-md"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">19-21. Fetal Death Details</h2>
                </div>
                <div class="p-6">
                    <div class="mb-6">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">19. Causes of Fetal Death</label>
                        <textarea name="causes_of_death" id="inp-causes" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"><?= val('causes_of_death') ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">20. Fetus Died (1,2,3)</label>
                            <input type="text" name="fetus_died" id="inp-fetus-died" value="<?= val('fetus_died') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">21. Length of Pregnancy (Weeks)</label>
                            <input type="text" name="length_preg" id="inp-length-preg" value="<?= val('length_preg') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">22a. Attendant</label>
                            <input type="text" name="attendant" id="inp-attendant" value="<?= val('attendant') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <!-- ==========================================
         PRINT LAYER
         ========================================== -->
    <div id="print-layer">
        <?php 
            function calcPos($val, $offset) { return ((float)($val ?? 0)) + ((float)($offset ?? 0)); }
            $gTop = $settings['def_top'] ?? 0;
            $gLeft = $settings['def_left'] ?? 0;
        ?>

        <div class="print-text" id="prt-province" style="top: <?= calcPos($settings['c_province_top'] ?? 30, $gTop) ?>mm; left: <?= calcPos($settings['c_province_left'] ?? 39, $gLeft) ?>mm;"><?= val('province') ?></div>
        <div class="print-text" id="prt-city" style="top: <?= calcPos($settings['c_city_top'] ?? 35, $gTop) ?>mm; left: <?= calcPos($settings['c_city_left'] ?? 54, $gLeft) ?>mm;"><?= val('city') ?></div>
        <div class="print-text" id="prt-registry" style="top: <?= calcPos($settings['c_registry_top'] ?? 32, $gTop) ?>mm; left: <?= calcPos($settings['c_registry_left'] ?? 170, $gLeft) ?>mm;"><?= val('registry_no') ?></div>
        
        <div class="print-text" id="prt-child-first" style="top: <?= calcPos($settings['c_child_first_top'] ?? 45, $gTop) ?>mm; left: <?= calcPos($settings['c_child_first_left'] ?? 44, $gLeft) ?>mm;"><?= val('child_first') ?></div>
        <div class="print-text" id="prt-child-middle" style="top: <?= calcPos($settings['c_child_middle_top'] ?? 45, $gTop) ?>mm; left: <?= calcPos($settings['c_child_middle_left'] ?? 101, $gLeft) ?>mm;"><?= val('child_middle') ?></div>
        <div class="print-text" id="prt-child-last" style="top: <?= calcPos($settings['c_child_last_top'] ?? 45, $gTop) ?>mm; left: <?= calcPos($settings['c_child_last_left'] ?? 154, $gLeft) ?>mm;"><?= val('child_last') ?></div>
        
        <div class="print-text" id="prt-sex" style="top: <?= calcPos($settings['c_sex_top'] ?? 56, $gTop) ?>mm; left: <?= calcPos($settings['c_sex_left'] ?? 49, $gLeft) ?>mm;"><?= val('sex') ?></div>
        <div class="print-text" id="prt-dod-day" style="top: <?= calcPos($settings['c_dod_day_top'] ?? 56, $gTop) ?>mm; left: <?= calcPos($settings['c_dod_day_left'] ?? 131, $gLeft) ?>mm;"><?= val('dod_day') ?></div>
        <div class="print-text" id="prt-dod-month" style="top: <?= calcPos($settings['c_dod_month_top'] ?? 56, $gTop) ?>mm; left: <?= calcPos($settings['c_dod_month_left'] ?? 154, $gLeft) ?>mm;"><?= val('dod_month') ?></div>
        <div class="print-text" id="prt-dod-year" style="top: <?= calcPos($settings['c_dod_year_top'] ?? 56, $gTop) ?>mm; left: <?= calcPos($settings['c_dod_year_left'] ?? 180, $gLeft) ?>mm;"><?= val('dod_year') ?></div>
        
        <div class="print-text" id="prt-place-hospital" style="top: <?= calcPos($settings['c_place_hosp_top'] ?? 68, $gTop) ?>mm; left: <?= calcPos($settings['c_place_hosp_left'] ?? 52, $gLeft) ?>mm;"><?= val('place_hospital') ?></div>
        <div class="print-text" id="prt-place-city" style="top: <?= calcPos($settings['c_place_city_top'] ?? 68, $gTop) ?>mm; left: <?= calcPos($settings['c_place_city_left'] ?? 106, $gLeft) ?>mm;"><?= val('place_city') ?></div>
        <div class="print-text" id="prt-place-province" style="top: <?= calcPos($settings['c_place_prov_top'] ?? 68, $gTop) ?>mm; left: <?= calcPos($settings['c_place_prov_left'] ?? 166, $gLeft) ?>mm;"><?= val('place_province') ?></div>
        
        <div class="print-text" id="prt-type" style="top: <?= calcPos($settings['c_type_top'] ?? 74, $gTop) ?>mm; left: <?= calcPos($settings['c_type_left'] ?? 73, $gLeft) ?>mm;"><?= val('delivery_type') ?></div>
        <div class="print-text" id="prt-multiple" style="top: <?= calcPos($settings['c_multiple_top'] ?? 74, $gTop) ?>mm; left: <?= calcPos($settings['c_multiple_left'] ?? 173, $gLeft) ?>mm;"><?= val('multiple_delivery') ?></div>
        <div class="print-text" id="prt-method" style="top: <?= calcPos($settings['c_method_top'] ?? 88, $gTop) ?>mm; left: <?= calcPos($settings['c_method_left'] ?? 33, $gLeft) ?>mm;"><?= val('method_delivery') ?></div>
        <div class="print-text" id="prt-order" style="top: <?= calcPos($settings['c_order_top'] ?? 87, $gTop) ?>mm; left: <?= calcPos($settings['c_order_left'] ?? 105, $gLeft) ?>mm;"><?= val('birth_order') ?></div>
        <div class="print-text" id="prt-weight" style="top: <?= calcPos($settings['c_weight_top'] ?? 88, $gTop) ?>mm; left: <?= calcPos($settings['c_weight_left'] ?? 164, $gLeft) ?>mm;"><?= val('weight') ?></div>
        
        <div class="print-text" id="prt-mom-first" style="top: <?= calcPos($settings['c_mom_first_top'] ?? 97.5, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_first_left'] ?? 65, $gLeft) ?>mm;"><?= val('mom_first') ?></div>
        <div class="print-text" id="prt-mom-middle" style="top: <?= calcPos($settings['c_mom_middle_top'] ?? 97.5, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_middle_left'] ?? 112, $gLeft) ?>mm;"><?= val('mom_middle') ?></div>
        <div class="print-text" id="prt-mom-last" style="top: <?= calcPos($settings['c_mom_last_top'] ?? 97.5, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_last_left'] ?? 151, $gLeft) ?>mm;"><?= val('mom_last') ?></div>
        
        <div class="print-text" id="prt-mom-citizen" style="top: <?= calcPos($settings['c_mom_citizen_top'] ?? 109, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_citizen_left'] ?? 37, $gLeft) ?>mm;"><?= val('mom_citizen') ?></div>
        <div class="print-text" id="prt-mom-religion" style="top: <?= calcPos($settings['c_mom_religion_top'] ?? 109, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_religion_left'] ?? 72, $gLeft) ?>mm;"><?= val('mom_religion') ?></div>
        <div class="print-text" id="prt-mom-occupation" style="top: <?= calcPos($settings['c_mom_occ_top'] ?? 109, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_occ_left'] ?? 119, $gLeft) ?>mm;"><?= val('mom_occupation') ?></div>
        <div class="print-text" id="prt-mom-age" style="top: <?= calcPos($settings['c_mom_age_top'] ?? 109, $gTop) ?>mm; left: <?= calcPos($settings['c_mom_age_left'] ?? 173, $gLeft) ?>mm;"><?= val('mom_age') ?></div>
        
        <div class="print-text" id="prt-children-total" style="top: <?= calcPos($settings['c_child_total_top'] ?? 119, $gTop) ?>mm; left: <?= calcPos($settings['c_child_total_left'] ?? 53, $gLeft) ?>mm;"><?= val('children_total') ?></div>
        <div class="print-text" id="prt-children-living" style="top: <?= calcPos($settings['c_child_living_top'] ?? 119, $gTop) ?>mm; left: <?= calcPos($settings['c_child_living_left'] ?? 111, $gLeft) ?>mm;"><?= val('children_living') ?></div>
        <div class="print-text" id="prt-children-dead" style="top: <?= calcPos($settings['c_child_dead_top'] ?? 119, $gTop) ?>mm; left: <?= calcPos($settings['c_child_dead_left'] ?? 172, $gLeft) ?>mm;"><?= val('children_dead') ?></div>
        
        <div class="print-text" id="prt-res-house" style="top: <?= calcPos($settings['c_res_house_top'] ?? 129, $gTop) ?>mm; left: <?= calcPos($settings['c_res_house_left'] ?? 45, $gLeft) ?>mm;"><?= val('res_house') ?></div>
        <div class="print-text" id="prt-res-city" style="top: <?= calcPos($settings['c_res_city_top'] ?? 129, $gTop) ?>mm; left: <?= calcPos($settings['c_res_city_left'] ?? 96, $gLeft) ?>mm;"><?= val('res_city') ?></div>
        <div class="print-text" id="prt-res-province" style="top: <?= calcPos($settings['c_res_prov_top'] ?? 129, $gTop) ?>mm; left: <?= calcPos($settings['c_res_prov_left'] ?? 136, $gLeft) ?>mm;"><?= val('res_province') ?></div>
        <div class="print-text" id="prt-res-country" style="top: <?= calcPos($settings['c_res_country_top'] ?? 129, $gTop) ?>mm; left: <?= calcPos($settings['c_res_country_left'] ?? 161, $gLeft) ?>mm;"><?= val('res_country') ?></div>
        
        <div class="print-text" id="prt-dad-first" style="top: <?= calcPos($settings['c_dad_first_top'] ?? 139, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_first_left'] ?? 65, $gLeft) ?>mm;"><?= val('dad_first') ?></div>
        <div class="print-text" id="prt-dad-middle" style="top: <?= calcPos($settings['c_dad_middle_top'] ?? 139, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_middle_left'] ?? 112, $gLeft) ?>mm;"><?= val('dad_middle') ?></div>
        <div class="print-text" id="prt-dad-last" style="top: <?= calcPos($settings['c_dad_last_top'] ?? 139, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_last_left'] ?? 151, $gLeft) ?>mm;"><?= val('dad_last') ?></div>
        
        <div class="print-text" id="prt-dad-citizen" style="top: <?= calcPos($settings['c_dad_citizen_top'] ?? 149, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_citizen_left'] ?? 37, $gLeft) ?>mm;"><?= val('dad_citizen') ?></div>
        <div class="print-text" id="prt-dad-religion" style="top: <?= calcPos($settings['c_dad_religion_top'] ?? 149, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_religion_left'] ?? 72, $gLeft) ?>mm;"><?= val('dad_religion') ?></div>
        <div class="print-text" id="prt-dad-occupation" style="top: <?= calcPos($settings['c_dad_occ_top'] ?? 149, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_occ_left'] ?? 119, $gLeft) ?>mm;"><?= val('dad_occupation') ?></div>
        <div class="print-text" id="prt-dad-age" style="top: <?= calcPos($settings['c_dad_age_top'] ?? 149, $gTop) ?>mm; left: <?= calcPos($settings['c_dad_age_left'] ?? 173, $gLeft) ?>mm;"><?= val('dad_age') ?></div>

        <div class="print-text" id="prt-causes" style="top: <?= calcPos($settings['c_causes_top'] ?? 172, $gTop) ?>mm; left: <?= calcPos($settings['c_causes_left'] ?? 29, $gLeft) ?>mm; white-space: pre-wrap; max-width: 150mm;"><?= val('causes_of_death') ?></div>
        <div class="print-text" id="prt-fetus-died" style="top: <?= calcPos($settings['c_fetus_died_top'] ?? 195, $gTop) ?>mm; left: <?= calcPos($settings['c_fetus_died_left'] ?? 49, $gLeft) ?>mm;"><?= val('fetus_died') ?></div>
        <div class="print-text" id="prt-length-preg" style="top: <?= calcPos($settings['c_length_preg_top'] ?? 195, $gTop) ?>mm; left: <?= calcPos($settings['c_length_preg_left'] ?? 79, $gLeft) ?>mm;"><?= val('length_preg') ?></div>
        <div class="print-text" id="prt-attendant" style="top: <?= calcPos($settings['c_attendant_top'] ?? 195, $gTop) ?>mm; left: <?= calcPos($settings['c_attendant_left'] ?? 129, $gLeft) ?>mm;"><?= val('attendant') ?></div>
    </div>

    <!-- JAVASCRIPT: REAL-TIME SYNC -->
    <script>
        const fieldMappings = [
            'province', 'city', 'registry', 'child-first', 'child-middle', 'child-last',
            'sex', 'dod-day', 'dod-month', 'dod-year', 'place-hospital', 'place-city', 'place-province',
            'type', 'multiple', 'method', 'order', 'weight', 'mom-first', 'mom-middle', 'mom-last',
            'mom-citizen', 'mom-religion', 'mom-occupation', 'mom-age', 'children-total', 'children-living', 'children-dead',
            'res-house', 'res-city', 'res-province', 'res-country', 'dad-first', 'dad-middle', 'dad-last',
            'dad-citizen', 'dad-religion', 'dad-occupation', 'dad-age', 'causes', 'fetus-died', 'length-preg', 'attendant'
        ];

        fieldMappings.forEach(field => {
            const inputElement = document.getElementById('inp-' + field);
            const printElement = document.getElementById('prt-' + field);

            if (inputElement && printElement) {
                inputElement.addEventListener('input', function(e) {
                    printElement.innerText = e.target.value;
                });
            }
        });
    </script>
</body>
</html>