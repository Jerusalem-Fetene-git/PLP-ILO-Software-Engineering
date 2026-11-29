<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mekatet Unlocking Displaced Talent in Ethiopia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Top Demo Switcher Banner (Instant Judge Testing) -->
    <div class="bg-teal-950 text-teal-100 text-xs py-2 px-4 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="bg-amber-500 text-teal-950 font-bold px-2 py-0.5 rounded">ETHIOPIA DEMO MODE</span>
            <span>Switch personas instantly:</span>
        </div>
        <div class="flex flex-wrap gap-2">
            <button onclick="switchDemoUser(1)" class="bg-teal-800 hover:bg-teal-700 px-2.5 py-1 rounded transition">Refugee: Tariq (Sudanese Civil Eng.)</button>
            <button onclick="switchDemoUser(3)" class="bg-teal-800 hover:bg-teal-700 px-2.5 py-1 rounded transition">Refugee: Abdi (Somali Nurse, Jigjiga)</button>
            <button onclick="switchDemoUser(4)" class="bg-amber-600 hover:bg-amber-500 text-white px-2.5 py-1 rounded transition">Employer: Habesha Build PLC</button>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3 cursor-pointer" onclick="showSection('home')">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-700 to-teal-900 text-amber-400 font-black flex items-center justify-center text-lg shadow">M</div>
                <div>
                    <h1 class="font-extrabold text-lg text-teal-950 leading-none">Mekatet</h1>
                    <p class="text-[11px] text-slate-500" data-i18n="tagline">Pathways for Skilled Refugees in Ethiopia</p>
                </div>
            </div>

            <nav class="flex items-center gap-2 text-sm font-medium">
                <button onclick="showSection('home')" class="nav-btn px-3 py-1.5 rounded-lg hover:bg-slate-100" data-i18n="nav_home">Impact Home</button>
                <button onclick="showSection('refugee')" id="nav-refugee" class="nav-btn px-3 py-1.5 rounded-lg hover:bg-slate-100" data-i18n="nav_refugee">Refugee Workspace</button>
                <button onclick="showSection('employer')" id="nav-employer" class="nav-btn px-3 py-1.5 rounded-lg hover:bg-slate-100" data-i18n="nav_employer">Employer & ILO Portal</button>
            </nav>

            <div class="flex items-center gap-3">
                <select id="lang-select" onchange="setLanguage(this.value)" class="text-xs border border-slate-300 rounded-lg px-2 py-1.5 bg-white">
                    <option value="en">English</option>
                    <option value="am">????</option>
                    <option value="ar">???????</option>
                </select>
                <div id="user-badge" class="text-xs bg-teal-50 border border-teal-200 text-teal-900 px-3 py-1.5 rounded-lg font-semibold">
                    Guest
                </div>
            </div>
        </div>
    </header>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-5 right-5 z-50 bg-teal-900 text-white px-4 py-3 rounded-xl shadow-lg text-sm font-medium"></div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">

        <!-- SECTION 1: HOME & LIVE SDG IMPACT DASHBOARD -->
        <section id="sec-home" class="space-y-8">
            <div class="bg-gradient-to-br from-teal-900 via-teal-800 to-teal-950 text-white rounded-3xl p-8 md:p-12 shadow-xl relative overflow-hidden">
                <div class="max-w-3xl space-y-4">
                    <span class="inline-block bg-amber-500/20 border border-amber-400/40 text-amber-300 text-xs font-bold px-3 py-1 rounded-full">
                        ALIGNED WITH ETHIOPIA MAKATE? � DIRECTIVE 1019/2024 � ILO PROSPECTS
                    </span>
                    <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight" data-i18n="hero_title">
                        Turn Displaced Talent into Verified, Legal Workforce Impact.
                    </h2>
                    <p class="text-teal-100 text-base md:text-lg" data-i18n="hero_desc">
                        Ethiopia hosts over 1.1 million refugees. Mekatet solves missing ETA paperwork, Fayda & Directive 1019/2024 employer friction, and local experience gaps in one AI-powered platform.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button onclick="switchDemoUser(1, 'refugee')" class="bg-amber-500 hover:bg-amber-400 text-teal-950 font-bold px-6 py-3 rounded-xl shadow transition">
                            Launch Refugee Workspace
                        </button>
                        <button onclick="switchDemoUser(4, 'employer')" class="bg-white/10 hover:bg-white/20 border border-white/30 text-white font-semibold px-6 py-3 rounded-xl transition">
                            Open Employer & ILO Portal
                        </button>
                    </div>
                </div>
            </div>

            <!-- Live MySQL Impact Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase">Verified Skills Passports</div>
                    <div id="stat-passports" class="text-3xl font-extrabold text-teal-800 mt-1">--</div>
                    <div class="text-xs text-emerald-600 mt-1">SDG 4 � Quality Upskilling</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase">Fayda & Legal Ready</div>
                    <div id="stat-compliant" class="text-3xl font-extrabold text-teal-800 mt-1">--</div>
                    <div class="text-xs text-emerald-600 mt-1">SDG 16 � Legal Identity</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase">ILO R-208 Opportunities</div>
                    <div id="stat-opps" class="text-3xl font-extrabold text-amber-600 mt-1">--</div>
                    <div class="text-xs text-emerald-600 mt-1">SDG 8 � Decent Work</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase">Active Talent Matches</div>
                    <div id="stat-matches" class="text-3xl font-extrabold text-amber-600 mt-1">--</div>
                    <div class="text-xs text-emerald-600 mt-1">SDG 10 & 17 � Inclusion</div>
                </div>
            </div>

            <!-- 3 Core Tracks -->
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-teal-100 text-teal-800 font-bold flex items-center justify-center">01</div>
                    <h3 class="font-bold text-lg text-slate-900">Credential Recognition & AI Verification</h3>
                    <p class="text-sm text-slate-600">Bypasses missing MoFA-authenticated ETA transcripts using AI scenario assessments mapped to Ethiopian MoLS TVET Levels & QR Skills Passports.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center">02</div>
                    <h3 class="font-bold text-lg text-slate-900">Directive 1019/2024 & Fayda Copilot</h3>
                    <p class="text-sm text-slate-600">Guides refugees from RRS ID ? Fayda Digital ID ? TIN ? CBE/Telebirr banking, while generating legal assurance packets for Ethiopian HR teams.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center">03</div>
                    <h3 class="font-bold text-lg text-slate-900">ILO R-208 Apprenticeships & Matching</h3>
                    <p class="text-sm text-slate-600">Matches verified talent blindly by skill score to paid local returnships, remote contracts, and Ethiopian mentors.</p>
                </div>
            </div>
        </section>

        <!-- SECTION 2: REFUGEE WORKSPACE -->
        <section id="sec-refugee" class="hidden space-y-6">
            <!-- Sub-Tabs -->
            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3">
                <button onclick="showRefugeeTab('passport')" id="rtab-passport" class="rtab px-4 py-2 rounded-xl text-sm font-bold bg-teal-800 text-white">1. AI Skills Passport</button>
                <button onclick="showRefugeeTab('compliance')" id="rtab-compliance" class="rtab px-4 py-2 rounded-xl text-sm font-bold bg-white border border-slate-300 text-slate-700">2. Directive 1019 & Fayda Copilot</button>
                <button onclick="showRefugeeTab('jobs')" id="rtab-jobs" class="rtab px-4 py-2 rounded-xl text-sm font-bold bg-white border border-slate-300 text-slate-700">3. Matched Jobs & Apprenticeships</button>
            </div>

            <!-- Sub-tab 1: AI Skills Passport -->
            <div id="rview-passport" class="grid lg:grid-cols-2 gap-6">
                <!-- Left: Assessment Generator & Grader -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">AI Alternative Credential Verification</h3>
                    <p class="text-xs text-slate-500">No MoFA-stamped ETA documents? Take a 3-scenario practical assessment to earn a verified Ethiopian Skills Passport.</p>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Profession / Track</label>
                            <input id="ass-prof" type="text" value="Civil & Structural Engineer" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Years Experience</label>
                            <input id="ass-years" type="number" value="5" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Prior Credential Status</label>
                        <input id="ass-cred" type="text" value="B.Sc. Degree (Originals lost during displacement)" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>

                    <button onclick="generateAssessment()" id="btn-gen-ass" class="w-full bg-teal-800 hover:bg-teal-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                        Generate Practical Ethiopia Assessment
                    </button>

                    <!-- Dynamic Questions Container -->
                    <div id="ass-questions-box" class="hidden space-y-4 pt-3 border-t border-slate-200">
                        <div class="bg-amber-50 border border-amber-200 p-3 rounded-lg text-xs text-amber-900">
                            <strong>Mapped Standard:</strong> <span id="ass-tvet-label"></span>
                        </div>
                        <div id="ass-questions-list" class="space-y-3"></div>
                        <button onclick="gradeAssessment()" id="btn-grade-ass" class="w-full bg-amber-500 hover:bg-amber-600 text-teal-950 font-extrabold py-2.5 rounded-xl text-sm transition">
                            Submit & Verify with AI Evaluator
                        </button>
                    </div>
                </div>

                <!-- Right: Live Passport Preview -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-900">Your Verified Skills Passport</h3>
                        <a id="passport-public-link" href="#" target="_blank" class="hidden text-xs bg-teal-50 border border-teal-300 text-teal-800 font-bold px-3 py-1.5 rounded-lg hover:bg-teal-100">
                            Open Public QR Passport ?
                        </a>
                    </div>
                    <div id="passport-preview-box" class="text-sm text-slate-500">Loading passport...</div>
                </div>
            </div>

            <!-- Sub-tab 2: Compliance & Legal Copilot -->
            <div id="rview-compliance" class="hidden grid lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Fayda & Directive 1019/2024 Readiness</h3>
                            <p class="text-xs text-slate-500">Track your Ethiopian legal & financial onboarding steps.</p>
                        </div>
                        <span id="comp-score-badge" class="bg-teal-100 text-teal-900 font-extrabold px-3 py-1 rounded-full text-sm">0%</span>
                    </div>

                    <div class="space-y-3 text-sm">
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" id="chk-rrs" class="w-4 h-4 accent-teal-700">
                            <span><strong>1. RRS Refugee / Asylum ID</strong> (Proclamation No. 1110/2019)</span>
                        </label>
                        <div class="p-3 rounded-xl border border-slate-200 space-y-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" id="chk-fayda" class="w-4 h-4 accent-teal-700">
                                <span><strong>2. 12-Digit Fayda Digital ID</strong> (NIDP + RRS Integration)</span>
                            </label>
                            <input id="inp-fayda4" type="text" maxlength="4" placeholder="Last 4 digits (optional)" class="ml-7 border border-slate-300 rounded px-2.5 py-1 text-xs w-44">
                        </div>
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" id="chk-tin" class="w-4 h-4 accent-teal-700">
                            <span><strong>3. Tax Identification Number (TIN)</strong> (Ministry of Revenue)</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" id="chk-bank" class="w-4 h-4 accent-teal-700">
                            <span><strong>4. Bank Account / Telebirr</strong> (NBE Fayda KYC Ready)</span>
                        </label>
                    </div>

                    <button onclick="saveCompliance()" class="w-full bg-teal-800 hover:bg-teal-700 text-white font-bold py-2.5 rounded-xl text-sm">
                        Save & Update Action Plan
                    </button>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <h4 class="text-xs font-bold uppercase text-slate-500 mb-2">Personalized Next Steps</h4>
                        <ul id="comp-action-list" class="list-disc pl-5 text-xs text-slate-700 space-y-1"></ul>
                    </div>
                </div>

                <!-- AI Legal Copilot Chat -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <h3 class="text-lg font-bold text-slate-900">Ethiopian Refugee Work-Rights AI Copilot</h3>
                        <p class="text-xs text-slate-500">Ask anything about Directive 1019/2024, Fayda ID, TIN, Banking, or ETA credential equivalence.</p>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="askCopilotPreset('How does Fayda ID help me open a bank account and get a TIN?')" class="text-xs bg-teal-50 text-teal-800 px-2.5 py-1 rounded-lg border border-teal-200">Fayda & Banking?</button>
                            <button onclick="askCopilotPreset('Can Ethiopian companies legally hire refugees under Directive 1019/2024?')" class="text-xs bg-teal-50 text-teal-800 px-2.5 py-1 rounded-lg border border-teal-200">Hiring legality?</button>
                            <button onclick="askCopilotPreset('What if I lost my university degree for ETA equivalence?')" class="text-xs bg-teal-50 text-teal-800 px-2.5 py-1 rounded-lg border border-teal-200">Missing ETA degree?</button>
                        </div>
                        <div id="copilot-chat-box" class="bg-slate-50 border border-slate-200 rounded-xl p-4 h-64 overflow-y-auto text-sm space-y-3">
                            <div class="text-slate-500 text-xs">Ask a question below to get instant guidance grounded in Ethiopian policy.</div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <input id="copilot-input" type="text" placeholder="Ask about Directive 1019, Fayda, TIN..." class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-sm">
                        <button onclick="askCopilot()" class="bg-amber-500 hover:bg-amber-600 text-teal-950 font-bold px-4 py-2 rounded-xl text-sm">Ask</button>
                    </div>
                </div>
            </div>

            <!-- Sub-tab 3: Matched Jobs & ILO Apprenticeships -->
            <div id="rview-jobs" class="hidden space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-900">AI-Matched Ethiopian Opportunities & ILO R-208 Apprenticeships</h3>
                    <span class="text-xs text-slate-500">Ranked by Skills Passport competency match</span>
                </div>
                <div id="refugee-opps-list" class="grid md:grid-cols-2 gap-4"></div>
            </div>
        </section>

        <!-- SECTION 3: EMPLOYER & ILO PARTNER PORTAL -->
        <section id="sec-employer" class="hidden space-y-6">
            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Post Opportunity Form -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                    <h3 class="text-lg font-bold text-slate-900">Post ILO R-208 Apprenticeship / Role</h3>
                    <input id="emp-title" type="text" placeholder="Role Title (e.g. Junior Civil Engineer)" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <select id="emp-type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        <option value="apprenticeship">ILO R-208 Apprenticeship / Returnship</option>
                        <option value="full_time">Full-Time Formal Employment</option>
                        <option value="remote_contract">Remote Contract</option>
                    </select>
                    <input id="emp-loc" type="text" value="Addis Ababa" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input id="emp-skills" type="text" placeholder="Required Skills (comma-separated)" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input id="emp-stipend" type="text" value="15,000 ETB / month" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <textarea id="emp-desc" rows="2" placeholder="Role & mentorship description..." class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"></textarea>
                    <button onclick="createOpportunity()" class="w-full bg-teal-800 hover:bg-teal-700 text-white font-bold py-2.5 rounded-xl text-sm">
                        Publish Opportunity
                    </button>
                </div>

                <!-- Incoming Applications & Vetted Talent -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <h3 class="text-lg font-bold text-slate-900">Incoming Refugee Applicants</h3>
                        <div id="emp-applications-list" class="space-y-3 text-sm"></div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <h3 class="text-lg font-bold text-slate-900">Verified Refugee Talent Pool (Blind Skill-First View)</h3>
                        <div id="emp-talent-list" class="grid md:grid-cols-2 gap-4"></div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        MekatetBridge Ethiopia � Built for Power Learn Project & ILO Mini-Hackathon (SDGs 4, 8, 10, 16, 17)
    </footer>

    <script src="assets/app.js"></script>
</body>
</html>