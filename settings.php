<?php
session_start();

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: logout.php"); // Make sure you have a logout.php file
    exit;
}

// Security Check: If not logged in, kick them back to index.php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];


$host = 'localhost'; $dbname = 'system'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { die("Database connection failed."); }

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $updateFields = [];
    $params = [':user_id' => $user_id];

    foreach ($_POST as $key => $value) {
        if ($key !== 'save_settings') {
            $updateFields[] = "$key = :$key";
            $params[":$key"] = $value;
        }
    }

    $sql = "UPDATE user_settings SET " . implode(", ", $updateFields) . " WHERE user_id = :user_id";
    $check = $pdo->prepare("SELECT COUNT(*) FROM user_settings WHERE user_id = ?");
    $check->execute([$user_id]);
    if ($check->fetchColumn() == 0) { $pdo->query("INSERT INTO user_settings (user_id) VALUES ($user_id)"); }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $message = "<div class='bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm'>
                        <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>
                        Coordinates saved successfully!
                    </div>";
    } catch (PDOException $e) {
        $message = "<div class='bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 shadow-sm'>Error: " . $e->getMessage() . "</div>";
    }
}

$stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$user_id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

// Updated function to accept default fallback values (-1mm on Left)
function coordinateInput($label, $field_base, $s, $def_top, $def_left) {
    $top = $s["c_{$field_base}_top"] ?? $def_top;
    $left = $s["c_{$field_base}_left"] ?? $def_left;
    echo "
    <div class='bg-white border border-slate-200 p-4 rounded-xl shadow-sm hover:border-blue-300 transition-colors'>
        <label class='block text-xs font-bold text-slate-700 mb-3 truncate'>$label</label>
        <div class='flex gap-3'>
            <div class='flex-1'>
                <span class='block text-[10px] font-semibold text-slate-400 uppercase mb-1'>Top</span>
                <input type='number' step='0.1' name='c_{$field_base}_top' value='$top' class='w-full bg-slate-50 border border-slate-200 rounded-lg px-2 py-1.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all'>
            </div>
            <div class='flex-1'>
                <span class='block text-[10px] font-semibold text-slate-400 uppercase mb-1'>Left</span>
                <input type='number' step='0.1' name='c_{$field_base}_left' value='$left' class='w-full bg-slate-50 border border-slate-200 rounded-lg px-2 py-1.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all'>
            </div>
        </div>
    </div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - Fetal Death Registry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased pb-20">

    <!-- NAVBAR -->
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
                        <a href="dashboard.php" class="text-slate-500 hover:text-slate-900 hover:bg-slate-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Dashboard</a>
                        <a href="records.php" class="text-slate-500 hover:text-slate-900 hover:bg-slate-100 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Records</a>
                        <a href="settings.php" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Settings</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 text-sm font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <?= htmlspecialchars($_SESSION['username']) ?>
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
        
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Printer Coordinates</h1>
                <p class="text-slate-500 text-sm mt-1">Adjust exact mm distances to align with the pre-printed form.</p>
            </div>
        </div>

        <form method="POST">
            
            <!-- GLOBAL OFFSET -->
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-8 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-blue-600 p-2 rounded-lg shadow-sm text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-blue-900">Global Offset</h3>
                        <p class="text-xs text-blue-700 mt-0.5">Shift <b>every field</b> at once. Use negative numbers to move left/up.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl">
                    <div>
                        <label class="block text-xs font-bold text-blue-800 uppercase mb-2">Global Top Offset (mm)</label>
                        <input type="number" step="0.1" name="def_top" value="<?= $s['def_top'] ?? 0 ?>" class="w-full bg-white border border-blue-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-blue-800 uppercase mb-2">Global Left Offset (mm)</label>
                        <input type="number" step="0.1" name="def_left" value="<?= $s['def_left'] ?? 0 ?>" class="w-full bg-white border border-blue-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- INDIVIDUAL FIELDS (Defaults now match the -1mm adjustment) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                <?php
                    coordinateInput("Header: Province", 'province', $s, 30, 39);
                    coordinateInput("Header: City/Municipality", 'city', $s, 35, 54);
                    coordinateInput("Header: Registry No.", 'registry', $s, 32, 170);
                    
                    coordinateInput("1. Child First Name", 'child_first', $s, 45, 44);
                    coordinateInput("1. Child Middle Name", 'child_middle', $s, 45, 101);
                    coordinateInput("1. Child Last Name", 'child_last', $s, 45, 154);
                    
                    coordinateInput("2. Sex", 'sex', $s, 56, 49);
                    coordinateInput("3. Date: Day", 'dod_day', $s, 56, 131);
                    coordinateInput("3. Date: Month", 'dod_month', $s, 56, 154);
                    coordinateInput("3. Date: Year", 'dod_year', $s, 56, 180);
                    
                    coordinateInput("4. Place: Hospital", 'place_hosp', $s, 68, 52);
                    coordinateInput("4. Place: City", 'place_city', $s, 68, 106);
                    coordinateInput("4. Place: Province", 'place_prov', $s, 68, 166);
                    
                    coordinateInput("5a. Type of Delivery", 'type', $s, 74, 73);
                    coordinateInput("5b. Multiple Delivery", 'multiple', $s, 74, 173);
                    coordinateInput("5c. Method", 'method', $s, 88, 33);
                    coordinateInput("5d. Birth Order", 'order', $s, 87, 105);
                    coordinateInput("5e. Weight", 'weight', $s, 88, 164);

                    coordinateInput("6. Mother First Name", 'mom_first', $s, 97.5, 65);
                    coordinateInput("6. Mother Middle Name", 'mom_middle', $s, 97.5, 112);
                    coordinateInput("6. Mother Last Name", 'mom_last', $s, 97.5, 151);
                    coordinateInput("7. Mother Citizenship", 'mom_citizen', $s, 109, 37);
                    coordinateInput("8. Mother Religion", 'mom_religion', $s, 109, 72);
                    coordinateInput("9. Mother Occupation", 'mom_occ', $s, 109, 119);
                    coordinateInput("10. Mother Age", 'mom_age', $s, 109, 173);
                    
                    coordinateInput("11a. Children Total", 'child_total', $s, 119, 53);
                    coordinateInput("11b. Children Living", 'child_living', $s, 119, 111);
                    coordinateInput("11c. Children Dead", 'child_dead', $s, 119, 172);
                    
                    coordinateInput("12. Res: House", 'res_house', $s, 129, 45);
                    coordinateInput("12. Res: City", 'res_city', $s, 129, 96);
                    coordinateInput("12. Res: Province", 'res_prov', $s, 129, 136);
                    coordinateInput("12. Res: Country", 'res_country', $s, 129, 161);

                    coordinateInput("13. Father First Name", 'dad_first', $s, 139, 65);
                    coordinateInput("13. Father Middle Name", 'dad_middle', $s, 139, 112);
                    coordinateInput("13. Father Last Name", 'dad_last', $s, 139, 151);
                    coordinateInput("14. Father Citizenship", 'dad_citizen', $s, 149, 37);
                    coordinateInput("15. Father Religion", 'dad_religion', $s, 149, 72);
                    coordinateInput("16. Father Occupation", 'dad_occ', $s, 149, 119);
                    coordinateInput("17. Father Age", 'dad_age', $s, 149, 173);

                    coordinateInput("19. Causes of Death", 'causes', $s, 172, 29);
                    coordinateInput("20. Fetus Died (1,2,3)", 'fetus_died', $s, 195, 49);
                    coordinateInput("21. Length of Pregnancy", 'length_preg', $s, 195, 79);
                    coordinateInput("22a. Attendant", 'attendant', $s, 195, 129);
                ?>
            </div>

            <!-- FLOATING SAVE BUTTON -->
            <div class="fixed bottom-8 right-8 z-50">
                <button type="submit" name="save_settings" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl shadow-blue-500/30 transition-all hover:-translate-y-1 flex items-center gap-3 focus:ring-4 focus:ring-blue-500/50 outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Save All Coordinates
                </button>
            </div>
        </form>
    </main>
</body>
</html>