<?php
require_once __DIR__ . '/config.php';
$slug = trim($_GET['slug'] ?? 'tariq-civil-eth-01');
$db = getDB();

$stmt = $db->prepare("
    SELECT sp.*, u.full_name, u.origin_country, u.ethiopia_location, u.languages,
           cr.has_rrs_id, cr.has_fayda_id, cr.fayda_last4, cr.has_tin, cr.has_bank_telebirr, cr.readiness_score
    FROM skills_passports sp
    JOIN users u ON u.id = sp.user_id
    LEFT JOIN compliance_records cr ON cr.user_id = u.id
    WHERE sp.passport_slug = ?
");
$stmt->execute([$slug]);
$p = $stmt->fetch();

if (!$p) {
    die("<h2>Skills Passport not found.</h2><a href='index.php'>Return to Mekatet</a>");
}
$tags = json_decode($p['competency_tags'], true) ?: [];
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$currentUrl = $scheme . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mekatet Skills Passport — <?= e($p['full_name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="no-print bg-teal-900 text-white py-3 px-6 flex justify-between items-center shadow">
        <a href="index.php" class="font-bold tracking-tight flex items-center gap-2">
            <span class="bg-amber-500 text-teal-950 px-2 py-0.5 rounded font-extrabold">M</span>
            MekatetBridge Ethiopia
        </a>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-amber-500 hover:bg-amber-600 text-teal-950 font-semibold px-4 py-1.5 rounded-lg text-sm transition">
                Print / Save Employer Legal & ILO R-208 Contract Pack (PDF)
            </button>
            <a href="index.php" class="bg-teal-800 hover:bg-teal-700 px-4 py-1.5 rounded-lg text-sm">Back to App</a>
        </div>
    </div>

    <main class="max-w-4xl mx-auto my-8 px-4 space-y-6">
        <!-- Verified Passport Card -->
        <section class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
            <div class="bg-gradient-to-r from-teal-800 to-teal-700 text-white p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 bg-teal-950/50 border border-teal-400/30 px-3 py-1 rounded-full text-xs font-semibold text-amber-300 mb-2">
                        ? VERIFIED ALTERNATIVE CREDENTIAL & SKILLS PASSPORT
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold"><?= e($p['full_name']) ?></h1>
                    <p class="text-teal-100 text-lg"><?= e($p['profession']) ?> • <?= (int)$p['years_exp'] ?> Years Experience</p>
                    <p class="text-teal-200 text-sm mt-1">Origin: <?= e($p['origin_country']) ?> | Location: <?= e($p['ethiopia_location']) ?> | Languages: <?= e($p['languages']) ?></p>
                </div>
                <div class="bg-white p-2.5 rounded-xl text-center shadow">
                    <div id="qrcode"></div>
                    <p class="text-[10px] text-slate-500 mt-1 font-mono"><?= e($p['passport_slug']) ?></p>
                </div>
            </div>

            <div class="p-6 grid md:grid-cols-3 gap-6">
                <div class="bg-teal-50 border border-teal-200 rounded-xl p-4 text-center">
                    <div class="text-xs uppercase font-bold text-teal-700">AI Competency Score</div>
                    <div class="text-4xl font-extrabold text-teal-900 my-1"><?= (int)$p['ai_verified_score'] ?>%</div>
                    <div class="text-xs text-teal-700">Scenario-Assessed & Rubric Verified</div>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 md:col-span-2">
                    <div class="text-xs uppercase font-bold text-amber-800">Ethiopian TVET / ETA Equivalency Mapping</div>
                    <div class="text-lg font-bold text-slate-900 mt-1"><?= e($p['ethiopian_tvet_equivalent']) ?></div>
                    <div class="text-xs text-slate-600 mt-1">Prior Background: <?= e($p['prior_credential']) ?></div>
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">Verified Competency Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($tags as $tag): ?>
                            <span class="bg-slate-100 border border-slate-300 text-slate-800 px-3 py-1 rounded-full text-sm font-medium"><?= e($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-4 pt-2">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <h4 class="font-bold text-sm text-teal-800 mb-1">Assessed Strengths</h4>
                        <p class="text-sm text-slate-700"><?= e($p['strengths']) ?></p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <h4 class="font-bold text-sm text-amber-700 mb-1">Recommended Bridging / Upskilling</h4>
                        <p class="text-sm text-slate-700"><?= e($p['gaps_to_bridge']) ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Directive 1019/2024 & Fayda Readiness -->
        <section class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Ethiopian Legal & Financial Onboarding Readiness</h2>
                    <p class="text-xs text-slate-500">Aligned with Refugees Proclamation No. 1110/2019, Directive No. 1019/2024 & Fayda Digital ID</p>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-bold <?= ((int)$p['readiness_score'] >= 75) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                    <?= (int)($p['readiness_score'] ?? 0) ?>% Ready
                </span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                <div class="p-3 rounded-lg border <?= !empty($p['has_rrs_id']) ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-500' ?>">
                    <strong>RRS Registration:</strong> <?= !empty($p['has_rrs_id']) ? '? Verified' : 'Pending' ?>
                </div>
                <div class="p-3 rounded-lg border <?= !empty($p['has_fayda_id']) ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-500' ?>">
                    <strong>Fayda Digital ID:</strong> <?= !empty($p['has_fayda_id']) ? '? ****' . e($p['fayda_last4']) : 'Pending' ?>
                </div>
                <div class="p-3 rounded-lg border <?= !empty($p['has_tin']) ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-500' ?>">
                    <strong>Tax ID (TIN):</strong> <?= !empty($p['has_tin']) ? '? Active' : 'Pending' ?>
                </div>
                <div class="p-3 rounded-lg border <?= !empty($p['has_bank_telebirr']) ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-500' ?>">
                    <strong>Bank / Telebirr:</strong> <?= !empty($p['has_bank_telebirr']) ? '? Ready' : 'Pending' ?>
                </div>
            </div>
        </section>

        <!-- Printable Legal Assurance & ILO R-208 Contract Template -->
        <section class="bg-white rounded-2xl shadow-md border border-slate-200 p-6 space-y-4">
            <h2 class="text-lg font-bold text-teal-900 border-b pb-2">Employer Legal Assurance & ILO Recommendation No. 208 Apprenticeship Pack</h2>
            <p class="text-sm text-slate-700 leading-relaxed">
                <strong>Legal Basis for Ethiopian Employers:</strong> Under Ethiopia’s <em>Refugees Proclamation No. 1110/2019</em> and <em>Directive No. 1019/2024 (Right to Work of Recognized Refugees and Asylum Seekers)</em>, recognized refugees holding valid RRS documentation and Fayda Digital ID are eligible to engage in formal employment, structured returnships, and apprenticeships, subject to standard Ministry of Labor and Skills (MoLS) and tax registration (TIN) procedures.
            </p>
            <div class="bg-slate-50 border border-slate-300 rounded-xl p-4 text-sm space-y-2">
                <h3 class="font-bold text-slate-900">ILO R-208 Structured Apprenticeship / Returnship Agreement (Template)</h3>
                <p><strong>Apprentice / Candidate:</strong> <?= e($p['full_name']) ?> (Passport ID: <?= e($p['passport_slug']) ?>)</p>
                <p><strong>Host Employer:</strong> ________________________________________ (TIN: __________________)</p>
                <p><strong>Role & Occupational Standard:</strong> <?= e($p['profession']) ?> — <?= e($p['ethiopian_tvet_equivalent']) ?></p>
                <p><strong>Duration & Monthly Stipend (ETB):</strong> 12 Weeks | Stipend: ____________ ETB / month (payable via Bank/Telebirr)</p>
                <p><strong>Mentorship & Decent Work Standards:</strong> Host employer assigns an industry mentor and upholds ILO Recommendation No. 208 workplace safety, written learning outcomes, and non-discrimination.</p>
                <div class="grid grid-cols-2 gap-6 pt-6 text-xs text-slate-600">
                    <div class="border-t border-slate-400 pt-2">Candidate Signature & Date</div>
                    <div class="border-t border-slate-400 pt-2">Employer HR Signature, Stamp & Date</div>
                </div>
            </div>
        </section>
    </main>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: <?= json_encode($currentUrl) ?>,
            width: 96,
            height: 96,
            colorDark: "#0f766e",
            colorLight: "#ffffff"
        });
    </script>
</body>
</html>