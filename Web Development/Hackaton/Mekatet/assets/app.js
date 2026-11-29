// assets/app.js
let currentUser = null;
let generatedAssessment = null;

const I18N = {
    en: {
        tagline: "Pathways for Skilled Refugees in Ethiopia",
        nav_home: "Impact Home",
        nav_refugee: "Refugee Workspace",
        nav_employer: "Employer & ILO Portal",
        hero_title: "Turn Displaced Talent into Verified, Legal Workforce Impact.",
        hero_desc: "Ethiopia hosts over 1.1 million refugees. Mekatet solves missing ETA paperwork, Fayda & Directive 1019/2024 employer friction, and local experience gaps in one AI-powered platform."
    },
    am: {
        tagline: "?????? ????? ????? ??? ????",
        nav_home: "?? ??",
        nav_refugee: "????? ???? ??",
        nav_employer: "??????? ILO ????",
        hero_title: "?????? ??????? ?? ????? ?? ??? ??? ??? ?????",
        hero_desc: "????? ?1.1 ???? ??? ?????? ????????? ???? ?????? ????? ???? ????? ?? ??? ??? ????? ?AI ?????"
    },
    ar: {
        tagline: "?????? ???????? ??????? ?? ???????",
        nav_home: "????????",
        nav_refugee: "????? ??????",
        nav_employer: "????? ????? ?????",
        hero_title: "????? ???????? ??????? ??? ??? ??? ?????? ????????.",
        hero_desc: "?????? ??????? ???? ?? 1.1 ????? ????. ??? ???? ????? ?????? ?????? ???????? ??????? ??????? ????? ???????? 1019/2024."
    }
};

function setLanguage(lang) {
    const dict = I18N[lang] || I18N.en;
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (dict[key]) el.textContent = dict[key];
    });
    document.documentElement.dir = (lang === 'ar') ? 'rtl' : 'ltr';
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.remove('hidden');
    setTimeout(() => t.classList.add('hidden'), 3200);
}

async function api(url, method = 'GET', body = null) {
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    if (body) opts.body = JSON.stringify(body);
    const res = await fetch(url, opts);
    const data = await res.json();
    if (!res.ok) throw new Error(data.error || 'Request failed');
    return data;
}

function showSection(sec) {
    ['home', 'refugee', 'employer'].forEach(s => {
        document.getElementById('sec-' + s).classList.toggle('hidden', s !== sec);
    });
    if (sec === 'home') loadStats();
    if (sec === 'refugee') { loadPassport(); loadCompliance(); loadOpportunities(); }
    if (sec === 'employer') { loadEmployerPortal(); }
}

function showRefugeeTab(tab) {
    ['passport', 'compliance', 'jobs'].forEach(t => {
        document.getElementById('rview-' + t).classList.toggle('hidden', t !== tab);
        const btn = document.getElementById('rtab-' + t);
        if (t === tab) {
            btn.className = 'rtab px-4 py-2 rounded-xl text-sm font-bold bg-teal-800 text-white';
        } else {
            btn.className = 'rtab px-4 py-2 rounded-xl text-sm font-bold bg-white border border-slate-300 text-slate-700';
        }
    });
}

async function initApp() {
    loadStats();
    const res = await api('api/auth.php?action=me');
    if (res.user) {
        setCurrentUser(res.user);
    } else {
        await switchDemoUser(1, 'home');
    }
}

async function switchDemoUser(userId, targetSection = null) {
    try {
        const res = await api('api/auth.php?action=demo_switch', 'POST', { user_id: userId });
        setCurrentUser(res.user);
        showToast(`Switched to ${res.user.full_name} (${res.user.role.toUpperCase()})`);
        if (targetSection) {
            showSection(targetSection);
        } else {
            showSection(res.user.role === 'employer' ? 'employer' : 'refugee');
        }
    } catch (e) {
        showToast(e.message);
    }
}

function setCurrentUser(user) {
    currentUser = user;
    document.getElementById('user-badge').textContent = `${user.full_name} (${user.role})`;
    document.getElementById('nav-refugee').classList.toggle('hidden', user.role === 'employer');
    document.getElementById('nav-employer').classList.toggle('hidden', user.role !== 'employer');
}

async function loadStats() {
    try {
        const s = await api('api/stats.php');
        document.getElementById('stat-passports').textContent = s.verified_passports;
        document.getElementById('stat-compliant').textContent = s.compliance_ready;
        document.getElementById('stat-opps').textContent = s.active_opportunities;
        document.getElementById('stat-matches').textContent = s.talent_matches;
    } catch (e) {}
}

// ===================================
// TRACK 1: AI ASSESSMENT & PASSPORT
// ===================================
async function loadPassport() {
    try {
        const res = await api('api/assessment.php?action=get_passport');
        renderPassport(res.passport);
    } catch (e) {}
}

function renderPassport(p) {
    const box = document.getElementById('passport-preview-box');
    const link = document.getElementById('passport-public-link');
    if (!p) {
        link.classList.add('hidden');
        box.innerHTML = `<div class="p-4 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-center">No Skills Passport yet. Complete the AI assessment on the left to generate yours!</div>`;
        return;
    }
    link.href = `passport.php?slug=${encodeURIComponent(p.passport_slug)}`;
    link.classList.remove('hidden');

    const tagsHtml = (p.competency_tags || []).map(t =>
        `<span class="bg-teal-50 border border-teal-200 text-teal-900 px-2.5 py-0.5 rounded-full text-xs font-semibold">${t}</span>`
    ).join('');

    box.innerHTML = `
        <div class="border border-slate-200 rounded-xl p-4 space-y-3 bg-slate-50">
            <div class="flex justify-between items-start gap-4">
                <div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">${p.is_verified ? '? VERIFIED' : 'IN REVIEW'}</span>
                    <h4 class="font-extrabold text-lg text-slate-900 mt-1">${p.profession}</h4>
                    <p class="text-xs text-slate-600">${p.ethiopian_tvet_equivalent}</p>
                </div>
                <div class="text-center bg-white border border-slate-200 px-3 py-2 rounded-xl">
                    <div class="text-[10px] uppercase font-bold text-slate-400">AI Score</div>
                    <div class="text-2xl font-black text-teal-800">${p.ai_verified_score}%</div>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5">${tagsHtml}</div>
            <p class="text-xs text-slate-700"><strong>Strengths:</strong> ${p.strengths}</p>
            <p class="text-xs text-amber-800"><strong>Bridging Tip:</strong> ${p.gaps_to_bridge}</p>
            <div class="flex items-center justify-between pt-2 border-t border-slate-200">
                <div id="mini-qr" class="bg-white p-1 rounded border"></div>
                <a href="passport.php?slug=${encodeURIComponent(p.passport_slug)}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-teal-950 font-bold text-xs px-3 py-2 rounded-lg">
                    View Full & Print ILO R-208 Pack
                </a>
            </div>
        </div>
    `;
    const fullUrl = window.location.origin + window.location.pathname.replace('index.php', '') + `passport.php?slug=${p.passport_slug}`;
    new QRCode(document.getElementById('mini-qr'), { text: fullUrl, width: 64, height: 64, colorDark: "#0f766e" });
}

async function generateAssessment() {
    const btn = document.getElementById('btn-gen-ass');
    btn.textContent = 'Generating Ethiopian Scenarios...';
    btn.disabled = true;
    try {
        const data = await api('api/assessment.php?action=generate', 'POST', {
            profession: document.getElementById('ass-prof').value,
            years_exp: document.getElementById('ass-years').value,
            prior_credential: document.getElementById('ass-cred').value
        });
        generatedAssessment = data;
        document.getElementById('ass-tvet-label').textContent = data.tvet_equivalent;
        const list = document.getElementById('ass-questions-list');
        list.innerHTML = data.questions.map((q, idx) => `
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1">Scenario ${idx + 1}: ${q}</label>
                <textarea id="ass-ans-${idx}" rows="3" placeholder="Write your practical solution..." class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"></textarea>
            </div>
        `).join('');
        document.getElementById('ass-questions-box').classList.remove('hidden');
    } catch (e) {
        showToast(e.message);
    } finally {
        btn.textContent = 'Generate Practical Ethiopia Assessment';
        btn.disabled = false;
    }
}

async function gradeAssessment() {
    if (!generatedAssessment) return;
    const answers = [0, 1, 2].map(i => document.getElementById(`ass-ans-${i}`).value.trim());
    if (answers.some(a => a.length < 10)) {
        return showToast('Please write complete answers to all 3 scenarios.');
    }
    const btn = document.getElementById('btn-grade-ass');
    btn.textContent = 'AI Evaluator Grading...';
    btn.disabled = true;
    try {
        const res = await api('api/assessment.php?action=grade', 'POST', {
            ...generatedAssessment,
            answers
        });
        renderPassport(res.passport);
        loadStats();
        showToast(`Verified! Score: ${res.evaluation.score}%`);
    } catch (e) {
        showToast(e.message);
    } finally {
        btn.textContent = 'Submit & Verify with AI Evaluator';
        btn.disabled = false;
    }
}

// ===================================
// TRACK 2: COMPLIANCE & LEGAL COPILOT
// ===================================
async function loadCompliance() {
    try {
        const res = await api('api/compliance.php?action=get');
        const c = res.compliance;
        document.getElementById('chk-rrs').checked = !!Number(c.has_rrs_id);
        document.getElementById('chk-fayda').checked = !!Number(c.has_fayda_id);
        document.getElementById('inp-fayda4').value = c.fayda_last4 || '';
        document.getElementById('chk-tin').checked = !!Number(c.has_tin);
        document.getElementById('chk-bank').checked = !!Number(c.has_bank_telebirr);
        renderComplianceUI(c);
    } catch (e) {}
}

function renderComplianceUI(c) {
    document.getElementById('comp-score-badge').textContent = `${c.readiness_score}% Ready`;
    const list = document.getElementById('comp-action-list');
    list.innerHTML = (c.action_plan || []).map(item => `<li>${item}</li>`).join('');
}

async function saveCompliance() {
    try {
        const res = await api('api/compliance.php?action=save', 'POST', {
            has_rrs_id: document.getElementById('chk-rrs').checked,
            has_fayda_id: document.getElementById('chk-fayda').checked,
            fayda_last4: document.getElementById('inp-fayda4').value,
            has_tin: document.getElementById('chk-tin').checked,
            has_bank_telebirr: document.getElementById('chk-bank').checked
        });
        renderComplianceUI(res.compliance);
        loadStats();
        showToast('Compliance status saved!');
    } catch (e) {
        showToast(e.message);
    }
}

function askCopilotPreset(q) {
    document.getElementById('copilot-input').value = q;
    askCopilot();
}

async function askCopilot() {
    const inp = document.getElementById('copilot-input');
    const q = inp.value.trim();
    if (!q) return;
    const box = document.getElementById('copilot-chat-box');
    box.innerHTML += `<div class="bg-teal-800 text-white p-2.5 rounded-xl ml-8 text-xs">${q}</div>`;
    inp.value = '';
    box.scrollTop = box.scrollHeight;
    try {
        const res = await api('api/compliance.php?action=copilot', 'POST', { question: q });
        const formatted = res.answer.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        box.innerHTML += `<div class="bg-white border border-slate-200 p-3 rounded-xl mr-6 text-xs text-slate-800">${formatted}</div>`;
        box.scrollTop = box.scrollHeight;
    } catch (e) {
        showToast(e.message);
    }
}

// ===================================
// TRACK 3: JOBS & EMPLOYER PORTAL
// ===================================
async function loadOpportunities() {
    try {
        const res = await api('api/opportunities.php?action=list');
        const list = document.getElementById('refugee-opps-list');
        list.innerHTML = res.opportunities.map(o => {
            const btn = o.application_status
                ? `<span class="px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold uppercase">Status: ${o.application_status}</span>`
                : `<button onclick="applyOpp(${o.id}, ${o.match_score})" class="bg-teal-800 hover:bg-teal-700 text-white text-xs font-bold px-4 py-2 rounded-lg">1-Click Apply</button>`;

            return `
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between space-y-3">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-900 uppercase">${o.opp_type.replace('_', ' ')}</span>
                            <span class="text-xs font-extrabold text-teal-800 bg-teal-50 px-2.5 py-0.5 rounded-full border border-teal-200">${o.match_score}% Skill Match</span>
                        </div>
                        <h4 class="font-bold text-base text-slate-900 mt-2">${o.title}</h4>
                        <p class="text-xs font-semibold text-slate-600">${o.company_name} • ${o.location}</p>
                        <p class="text-xs text-slate-600 mt-2">${o.description}</p>
                        <p class="text-xs text-slate-500 mt-2"><strong>Skills:</strong> ${o.required_skills}</p>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-800">${o.stipend_etb}</span>
                        ${btn}
                    </div>
                </div>
            `;
        }).join('');
    } catch (e) {}
}

async function applyOpp(oppId, matchScore) {
    try {
        await api('api/opportunities.php?action=apply', 'POST', { opportunity_id: oppId, match_score: matchScore });
        showToast('Application submitted with your Verified Skills Passport!');
        loadOpportunities();
        loadStats();
    } catch (e) {
        showToast(e.message);
    }
}

async function loadEmployerPortal() {
    try {
        const res = await api('api/opportunities.php?action=list');

        // Incoming Applications
        const appBox = document.getElementById('emp-applications-list');
        appBox.innerHTML = res.incoming_applications.length ? res.incoming_applications.map(a => `
            <div class="p-4 border border-slate-200 rounded-xl flex flex-wrap justify-between items-center gap-3 bg-slate-50">
                <div>
                    <div class="font-bold text-slate-900">${a.candidate_name} <span class="text-xs font-normal text-slate-500">(${a.profession})</span></div>
                    <div class="text-xs text-slate-600">Applied to: <strong>${a.opp_title}</strong> • Match: ${a.match_score}% • AI Score: ${a.ai_verified_score}% • Readiness: ${a.readiness_score}%</div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="passport.php?slug=${encodeURIComponent(a.passport_slug)}" target="_blank" class="text-xs bg-white border border-slate-300 px-3 py-1.5 rounded-lg font-semibold hover:bg-slate-100">Passport & Contract</a>
                    <select onchange="updateAppStatus(${a.application_id}, this.value)" class="text-xs border border-slate-300 rounded-lg px-2 py-1.5 bg-white font-bold">
                        <option value="pending" ${a.status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="shortlisted" ${a.status === 'shortlisted' ? 'selected' : ''}>Shortlisted</option>
                        <option value="accepted" ${a.status === 'accepted' ? 'selected' : ''}>Accepted</option>
                    </select>
                </div>
            </div>
        `).join('') : '<p class="text-slate-500 text-xs">No applications yet.</p>';

        // Talent Pool
        const tBox = document.getElementById('emp-talent-list');
        tBox.innerHTML = res.talent.map(t => `
            <div class="p-4 border border-slate-200 rounded-xl space-y-2">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">${t.full_name}</h4>
                        <p class="text-xs text-slate-600">${t.profession} (${t.years_exp} yrs)</p>
                        <p class="text-[11px] text-slate-500">${t.ethiopia_location} • Origin: ${t.origin_country}</p>
                    </div>
                    <span class="bg-teal-100 text-teal-900 font-extrabold text-xs px-2.5 py-1 rounded-full">${t.ai_verified_score}%</span>
                </div>
                <div class="flex flex-wrap gap-1">${(t.competency_tags || []).slice(0, 4).map(x => `<span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded">${x}</span>`).join('')}</div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-100 text-xs">
                    <span class="font-semibold ${t.readiness_score >= 75 ? 'text-emerald-700' : 'text-amber-700'}">Legal Readiness: ${t.readiness_score}%</span>
                    <a href="passport.php?slug=${encodeURIComponent(t.passport_slug)}" target="_blank" class="text-teal-800 font-bold hover:underline">Open Passport & ILO Pack ?</a>
                </div>
            </div>
        `).join('');
    } catch (e) {}
}

async function createOpportunity() {
    try {
        await api('api/opportunities.php?action=create', 'POST', {
            title: document.getElementById('emp-title').value,
            opp_type: document.getElementById('emp-type').value,
            location: document.getElementById('emp-loc').value,
            required_skills: document.getElementById('emp-skills').value,
            stipend_etb: document.getElementById('emp-stipend').value,
            description: document.getElementById('emp-desc').value
        });
        showToast('ILO R-208 Opportunity Published!');
        document.getElementById('emp-title').value = '';
        document.getElementById('emp-skills').value = '';
        document.getElementById('emp-desc').value = '';
        loadEmployerPortal();
        loadStats();
    } catch (e) {
        showToast(e.message);
    }
}

async function updateAppStatus(appId, status) {
    try {
        await api('api/opportunities.php?action=update_status', 'POST', { application_id: appId, status });
        showToast(`Applicant marked as ${status.toUpperCase()}`);
    } catch (e) {
        showToast(e.message);
    }
}

document.addEventListener('DOMContentLoaded', initApp);