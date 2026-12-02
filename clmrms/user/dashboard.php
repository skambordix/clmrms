<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <script src="../assets/js/blueprints.js"></script>
    <script src="../assets/js/rooms.js"></script>
    <style>
        .sidebar nav a{cursor:pointer}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
        .filters .input{max-width:280px}.filters .select{max-width:180px}
        .empty{text-align:center;color:var(--muted);padding:28px 12px;font-size:14px}
        .form-grid{display:grid;gap:14px}
        .detail-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--line);font-size:14px}
        .detail-row span:first-child{color:var(--muted)}
        .detail-row span:last-child{text-align:right}
        .timeline{margin:16px 0 0;padding:0;list-style:none;font-size:13px}
        .timeline li{padding:6px 0 6px 18px;position:relative;color:var(--muted)}
        .timeline li:before{content:"";position:absolute;left:0;top:11px;width:8px;height:8px;border-radius:50%;background:#cbd5e1}
        .timeline li.done{color:var(--text);font-weight:700}.timeline li.done:before{background:var(--green)}
        .tips{margin:0;padding-left:18px;font-size:13px;color:var(--muted);line-height:1.8}
        .modal-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:18px}
        .modal-card{max-height:90vh;overflow:auto}
        .ai-box{margin-top:10px;border:1px solid #cfe0ff;background:#f5f9ff;border-radius:12px;padding:12px 14px}
        .ai-text{font-family:Consolas,Menlo,monospace;font-size:13px;line-height:1.6;color:var(--text);white-space:pre-wrap;word-break:break-word}
        .ai-actions{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
        .ai-box .btn{padding:7px 12px;font-size:13px}
        .ai-meta{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:7px}
        .ai-tag{font-size:11px;font-weight:700;color:var(--blue);letter-spacing:.3px;margin-bottom:6px}
        .toast{position:fixed;right:20px;bottom:20px;background:var(--navy);color:#fff;padding:14px 18px;border-radius:12px;box-shadow:var(--shadow);font-size:14px;z-index:90}

        /* Notifications */
        .nav-badge{display:inline-block;min-width:18px;padding:1px 6px;border-radius:999px;background:#e5484d;color:#fff;font-size:11px;font-weight:700;text-align:center;margin-left:8px}
        .nav-badge.hidden{display:none!important}
        .notif{display:flex;gap:12px;align-items:flex-start;padding:12px 14px;border:1px solid var(--line);border-radius:12px;margin-top:10px;cursor:pointer;background:#fff}
        .notif.unread{background:#eef4ff;border-color:#c9dbff}
        .notif .dot{width:9px;height:9px;border-radius:50%;background:var(--blue);margin-top:5px;flex:none}
        .notif.read .dot{background:transparent}
        .notif small{display:block;color:var(--muted);font-size:12px;margin-top:2px}

        /* Computer specs (read-only) */
        .spec-title{margin:18px 0 4px;font-weight:700;font-size:14px}
        .spec-group h4{margin:12px 0 6px;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
        .spec-list{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .spec-item{border:1px solid var(--line);border-radius:10px;padding:8px 11px;background:#fafbfc;font-size:13px;min-width:0}
        .spec-item span{display:block;font-size:11px;color:var(--muted);margin-bottom:2px}
        .spec-item b{word-break:break-word;font-weight:600}
        @media(max-width:560px){.spec-list{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">C</div>
            <div><h2>CLMRMS</h2><small>User Portal</small></div>
        </div>

        <nav>
            <a class="active" data-view="dashboard">Dashboard</a>
            <a data-view="create">Create Report</a>
            <a data-view="reports">My Reports</a>
            <a data-view="notifs">Notifications<span class="nav-badge hidden" id="notifBadge">0</span></a>
            <a id="logoutLink" href="login.php">Logout</a>
        </nav>

        <div class="profile-mini">
            <strong id="pName">Juan Dela Cruz</strong><br>
            <span id="pType">Student</span><br>
            School ID: <span id="pId">2024-12345</span>
        </div>
    </aside>

    <main class="main">

        <!-- ================= DASHBOARD VIEW ================= -->
        <section id="view-dashboard" class="view">
            <div class="topbar">
                <div>
                    <h1>User Dashboard</h1>
                    <p>Report computer hardware problems and track your requests.</p>
                </div>
                <span class="badge green">Account Active</span>
            </div>

            <section class="stats">
                <div class="card stat-card"><h3>My Reports</h3><strong id="stTotal">0</strong></div>
                <div class="card stat-card"><h3>Pending</h3><strong id="stPending">0</strong></div>
                <div class="card stat-card"><h3>In Progress</h3><strong id="stProgress">0</strong></div>
                <div class="card stat-card"><h3>Resolved</h3><strong id="stResolved">0</strong></div>
            </section>

            <div class="grid-2">
                <section class="card">
                    <div class="section-title">
                        <h2>Recent Reports</h2>
                        <button class="btn btn-light" data-goto="reports">View all</button>
                    </div>
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>ID</th><th>Lab</th><th>PC</th><th>Problem</th><th>Status</th></tr></thead>
                            <tbody id="recentBody"></tbody>
                        </table>
                    </div>
                </section>

                <section class="card">
                    <div class="section-title"><h2>Announcements</h2></div>
                    <div class="quick-report">
                        <div class="notice"><b>Lab Maintenance Schedule</b><br>Scheduled checking of all computer hardware this week.</div>
                        <div class="notice"><b>Reporting Reminder</b><br>Please choose the correct building room and computer number.</div>
                        <button class="btn btn-primary" data-goto="create">+ Create New Report</button>
                    </div>
                </section>
            </div>
        </section>

        <!-- ================= CREATE REPORT VIEW ================= -->
        <section id="view-create" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Create Report</h1>
                    <p>Tell the technical team which computer has a problem.</p>
                </div>
            </div>

            <div class="grid-2">
                <section class="card">
                    <div class="section-title"><h2>Hardware Problem Details</h2></div>

                    <form id="reportForm" class="form-grid">
                        <div class="row">
                            <div>
                                <label for="laboratory" style="font-weight:700;font-size:14px;display:block;margin-bottom:7px">Room</label>
                                <select class="select" id="laboratory" required>
                                    <option value="">Select room</option>
                                </select>
                            </div>
                            <div>
                                <label for="computer" style="font-weight:700;font-size:14px;display:block;margin-bottom:7px">Computer No.</label>
                                <select class="select" id="computer" required>
                                    <option value="">Computer No.</option>
                                </select>
                            </div>
                        </div>

                        <div id="pcInfo" class="notice hidden" style="font-size:13px"></div>

                        <div class="row">
                            <div>
                                <label for="problemType" style="font-weight:700;font-size:14px;display:block;margin-bottom:7px">Problem Type</label>
                                <select class="select" id="problemType" required>
                                    <option value="">Problem Type</option>
                                    <option>Monitor</option><option>Mouse</option><option>Keyboard</option>
                                    <option>HDMI Cable</option><option>System Unit</option><option>Power Cable</option>
                                    <option>Network Cable</option><option>Other Hardware</option>
                                </select>
                            </div>
                            <div>
                                <label for="priority" style="font-weight:700;font-size:14px;display:block;margin-bottom:7px">Urgency</label>
                                <select class="select" id="priority" required>
                                    <option>Low</option><option selected>Normal</option><option>High</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="description" style="font-weight:700;font-size:14px;display:block;margin-bottom:7px">Description</label>
                            <textarea class="textarea" id="description" rows="5" maxlength="300"
                                placeholder="Describe the problem (e.g. mouse cursor does not move, monitor has no display)..." required></textarea>
                            <div id="aiBox" class="ai-box hidden">
                                <div class="ai-tag" id="aiTag">AI SUGGESTION</div>
                                <div class="ai-text" id="aiText"></div>
                                <div class="ai-actions">
                                    <button type="button" class="btn btn-light" id="aiContinue">Continue</button>
                                    <button type="button" class="btn btn-primary" id="aiUse">Use it</button>
                                </div>
                                <div class="helper" id="aiNote"></div>
                            </div>
                            <div class="ai-meta">
                                <div class="helper" style="margin:0"><span id="charCount">0</span>/300 characters</div>
                                <button type="button" class="btn btn-light" id="aiCheckBtn" style="padding:6px 10px;font-size:12px">Check grammar with AI</button>
                            </div>
                            <div class="helper" id="aiStatus"></div>
                        </div>

                        <div class="toolbar">
                            <button type="submit" class="btn btn-primary">Submit Report</button>
                            <button type="reset" class="btn btn-light" id="resetBtn">Clear</button>
                        </div>
                    </form>
                </section>

                <section class="card">
                    <div class="section-title"><h2>Reporting Guide</h2></div>
                    <ul class="tips">
                        <li>Choose the laboratory first, then the computer number.</li>
                        <li>Check the number on the computer before reporting (PC-01, PC-02, ...).</li>
                        <li>Choose the closest problem type; use "Other Hardware" if unsure.</li>
                        <li>Describe what happened and when it started.</li>
                        <li>Use "High" urgency only if the computer blocks a class.</li>
                        <li>Be accurate: the technical team may check the computer and add notes to verify your report.</li>
                        <li>Track progress and see who is fixing it under <b>My Reports</b>.</li>
                    </ul>
                    <div class="notice" style="margin-top:14px">
                        <b>Status meanings</b><br>
                        <span class="badge amber">Pending</span> waiting for review<br><br>
                        <span class="badge blue">In Progress</span> being repaired<br><br>
                        <span class="badge green">Resolved</span> fixed by technical staff
                    </div>
                </section>
            </div>
        </section>

        <!-- ================= MY REPORTS VIEW ================= -->
        <section id="view-reports" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>My Reports</h1>
                    <p>All hardware reports you have submitted.</p>
                </div>
                <button class="btn btn-primary" data-goto="create">+ New Report</button>
            </div>

            <section class="card">
                <div class="filters">
                    <input class="input" id="searchBox" placeholder="Search ID, lab, PC, problem, or technician...">
                    <select class="select" id="statusFilter">
                        <option value="">All Status</option>
                        <option>Pending</option><option>In Progress</option><option>Resolved</option><option>Cancelled</option>
                    </select>
                    <select class="select" id="labFilter">
                        <option value="">All Labs</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>Report ID</th><th>Laboratory</th><th>Computer</th><th>Problem</th><th>Urgency</th><th>Status</th><th>Handled By</th><th>Date</th><th>Action</th></tr>
                        </thead>
                        <tbody id="reportsBody"></tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- ================= NOTIFICATIONS VIEW ================= -->
        <section id="view-notifs" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Notifications</h1>
                    <p>Updates about your reports: who is assigned, repairs started, and fixes completed.</p>
                </div>
                <button class="btn btn-light" id="markAllBtn">Mark all as read</button>
            </div>
            <section class="card">
                <div id="notifList"></div>
            </section>
        </section>

    </main>
</div>

<!-- DETAILS MODAL -->
<div id="detailModal" class="modal hidden">
    <div class="modal-card">
        <h3 id="mTitle">Report</h3>
        <div id="mBody"></div>
        <ul class="timeline" id="mTimeline"></ul>
        <div id="mSpecs"></div>
        <div class="modal-actions">
            <button class="btn btn-danger hidden" id="cancelReportBtn">Cancel Report</button>
            <button class="btn btn-light" id="closeModalBtn">Close</button>
        </div>
    </div>
</div>

<script>
/* ---------- Demo storage (replace with backend later) ---------- */
let session = {};
try { session = JSON.parse(sessionStorage.getItem("clmrms_user")) || {}; } catch (e) {}
const user = {
    name: session.name || "Juan Dela Cruz",
    type: session.type || "Student",
    schoolId: session.schoolId || "2024-12345"
};
document.getElementById("pName").textContent = user.name;
document.getElementById("pType").textContent = user.type;
document.getElementById("pId").textContent = user.schoolId;

const KEY = "clmrms_reports_" + user.schoolId;
const LABS_KEY = "clmrms_labs", NOTIF_KEY = "clmrms_notifs", SPEC_KEY = "clmrms_specs";
const SEED = [
    { id: "RPT-001", lab: "Slab 1", pc: "PC-12", type: "Mouse",      priority: "Normal", desc: "Mouse not working.",  status: "Pending",     date: "May 17, 2026" },
    { id: "RPT-002", lab: "Slab 3", pc: "PC-28", type: "HDMI Cable", priority: "Normal", desc: "HDMI cable missing.", status: "In Progress", date: "May 16, 2026" },
    { id: "RPT-003", lab: "Slab 5", pc: "PC-07", type: "Keyboard",   priority: "Normal", desc: "Keyboard not working.", status: "Resolved",  date: "May 15, 2026" }
];

function readJSON(key, fallback) {
    try { const v = JSON.parse(localStorage.getItem(key)); return v == null ? fallback : v; } catch (e) { return fallback; }
}
function load() {
    try {
        const d = JSON.parse(localStorage.getItem(KEY));
        if (Array.isArray(d)) return d;
    } catch (e) {}
    // Sample reports only for the demo profile; real accounts start empty.
    const initial = session.schoolId ? [] : SEED.slice();
    save(initial);
    return initial;
}
function save(list) { try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {} }

let reports = load();

/* ---------- Laboratories (managed by the admin) ---------- */
function getLabs() { return CLM.loadRooms(); }
let labs = getLabs(), labsSig = JSON.stringify(labs);
const labById = id => labs.find(l => l.id === id);
/* Same matching rules as the admin dashboard: labId, current name, former name, legacy "Slab N". */
function labIdOf(r) { return CLM.roomIdOf(labs, r); }
const labNameOf = r => { const id = labIdOf(r); return Number.isNaN(id) ? String(r.lab || "-") : labById(id).name; };

/* ---------- Helpers ---------- */
const $ = id => document.getElementById(id);
const esc = s => String(s).replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const badgeClass = { "Pending": "amber", "In Progress": "blue", "Resolved": "green", "Cancelled": "red" };
const badge = s => `<span class="badge ${badgeClass[s] || "blue"}">${esc(s)}</span>`;
const fmtIso = iso => iso ? new Date(iso).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "2-digit" }) : "-";
const handledBy = r => r.status === "Resolved" ? (r.fixedBy || r.assignedName || "-") : (r.assignedName || "-");

function toast(msg) {
    const t = document.createElement("div");
    t.className = "toast"; t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2800);
}

/* ---------- Navigation ---------- */
function showView(name) {
    document.querySelectorAll(".view").forEach(v => v.classList.add("hidden"));
    $("view-" + name).classList.remove("hidden");
    document.querySelectorAll(".sidebar nav a[data-view]").forEach(a =>
        a.classList.toggle("active", a.dataset.view === name));
    window.scrollTo(0, 0);
}
document.querySelectorAll("[data-view]").forEach(a => a.addEventListener("click", () => showView(a.dataset.view)));
document.querySelectorAll("[data-goto]").forEach(b => b.addEventListener("click", () => showView(b.dataset.goto)));
$("logoutLink").addEventListener("click", () => sessionStorage.removeItem("clmrms_user"));

/* ---------- Render ---------- */
function renderStats() {
    const c = s => reports.filter(r => r.status === s).length;
    $("stTotal").textContent = reports.length;
    $("stPending").textContent = c("Pending");
    $("stProgress").textContent = c("In Progress");
    $("stResolved").textContent = c("Resolved");
}

function renderRecent() {
    const rows = reports.slice().reverse().slice(0, 5);
    $("recentBody").innerHTML = rows.length
        ? rows.map(r => `<tr><td>${esc(r.id)}</td><td>${esc(labNameOf(r))}</td><td>${esc(r.pc)}</td><td>${esc(r.type)}</td><td>${badge(r.status)}</td></tr>`).join("")
        : `<tr><td colspan="5" class="empty">No reports yet.</td></tr>`;
}

function renderReports() {
    const q = $("searchBox").value.trim().toLowerCase();
    const st = $("statusFilter").value, lab = $("labFilter").value;
    const rows = reports.slice().reverse().filter(r =>
        (!st || r.status === st) && (!lab || labIdOf(r) === +lab) &&
        (!q || [r.id, labNameOf(r), r.pc, r.type, r.desc, r.assignedName, r.fixedBy].join(" ").toLowerCase().includes(q)));

    $("reportsBody").innerHTML = rows.length
        ? rows.map(r => `<tr>
            <td>${esc(r.id)}</td><td>${esc(labNameOf(r))}</td><td>${esc(r.pc)}</td>
            <td>${esc(r.type)}</td><td>${esc(r.priority || "Normal")}</td>
            <td>${badge(r.status)}</td><td>${esc(handledBy(r))}</td><td>${esc(r.date)}</td>
            <td><button class="btn btn-light" data-open="${esc(r.id)}">View</button></td></tr>`).join("")
        : `<tr><td colspan="9" class="empty">No reports found.</td></tr>`;

    document.querySelectorAll("[data-open]").forEach(b => b.addEventListener("click", () => openReport(b.dataset.open)));
}

function renderAll() { renderStats(); renderRecent(); renderReports(); }

["searchBox", "statusFilter", "labFilter"].forEach(id => $(id).addEventListener("input", renderReports));

/* ---------- Laboratory / computer dropdowns ---------- */
function renderLabOptions() {
    const sel = $("laboratory"), v = sel.value;
    sel.innerHTML = CLM.roomOptions(labs, "Select room (laboratory, library, office)");
    sel.value = v;
    const f = $("labFilter"), fv = f.value;
    f.innerHTML = CLM.roomOptions(labs, "All Rooms");
    f.value = fv;
    fillPCs();
}
function fillPCs() {
    const l = labById(+$("laboratory").value), keep = $("computer").value;
    const sel = $("computer");
    sel.innerHTML = `<option value="">Computer No.</option>`;
    if (l) for (let i = 1; i <= l.pcs; i++) {
        const v = "PC-" + String(i).padStart(2, "0");
        sel.add(new Option(v, v));
    }
    sel.value = keep;
    renderPcInfo();
}
$("laboratory").addEventListener("change", () => { $("computer").value = ""; fillPCs(); });
$("computer").addEventListener("change", renderPcInfo);

/* ---------- Computer specifications (read-only, entered by the admin) ---------- */
const SPEC_GROUPS = [
    { title: "Peripherals", items: [
        ["monitorModel", "Monitor - Brand / Model"], ["monitorSN", "Monitor - S/N"],
        ["keyboardModel", "Keyboard - Brand / Model"], ["keyboardSN", "Keyboard - S/N"],
        ["mouseModel", "Mouse - Brand / Model"], ["mouseSN", "Mouse - S/N"]
    ]},
    { title: "System Unit (inside the CPU)", items: [
        ["sysSN", "System Unit S/N"], ["cpu", "Processor"],
        ["motherboard", "Motherboard"], ["mbSN", "Motherboard S/N"],
        ["ram", "Memory (RAM)"], ["ramSN", "RAM S/N"],
        ["storage", "Hard Disk / SSD"], ["storageSN", "Hard Disk / SSD S/N"],
        ["gpu", "Graphics Card"], ["psu", "Power Supply"],
        ["os", "Operating System"], ["notes", "Other / Notes"]
    ]}
];
const pcNo = pc => parseInt(String(pc).replace(/\D/g, ""), 10);
function specsFor(labId, pc) {
    const all = readJSON(SPEC_KEY, {}) || {};
    return all[labId + "-" + pcNo(pc)] || null;
}
function specsHTML(s) {
    if (!s) return "";
    let h = "";
    SPEC_GROUPS.forEach(g => {
        const filled = g.items.filter(([k]) => s[k]);
        if (!filled.length) return;
        h += `<div class="spec-group"><h4>${esc(g.title)}</h4><div class="spec-list">` +
            filled.map(([k, label]) => `<div class="spec-item"><span>${esc(label)}</span><b>${esc(s[k])}</b></div>`).join("") +
            `</div></div>`;
    });
    return h;
}
function renderPcInfo() {
    const box = $("pcInfo"), labId = +$("laboratory").value, pc = $("computer").value;
    const html = labId && pc ? specsHTML(specsFor(labId, pc)) : "";
    box.classList.toggle("hidden", !html);
    box.innerHTML = html ? `<b>Computer ${esc(pc)} - recorded hardware</b>${html}` : "";
}

/* ---------- Report details modal ---------- */
let openId = null;
function openReport(id) {
    const r = reports.find(x => x.id === id);
    if (!r) return;
    openId = id;
    $("mTitle").textContent = r.id + " Details";
    const rows = [
        ["Laboratory", labNameOf(r)], ["Computer", r.pc], ["Problem Type", r.type],
        ["Urgency", r.priority || "Normal"], ["Date Submitted", r.date]
    ];
    if (r.assignedName && r.status !== "Cancelled") rows.push([r.status === "Resolved" ? "Assigned to" : "Technician", r.assignedName]);
    if (r.startedAt) rows.push(["Repair started", fmtIso(r.startedAt)]);
    if (r.status === "Resolved") {
        rows.push(["Fixed by", r.fixedBy || r.assignedName || "Technical staff"]);
        if (r.resolvedAt) rows.push(["Resolved on", fmtIso(r.resolvedAt)]);
    }
    $("mBody").innerHTML = rows.map(([k, v]) => `<div class="detail-row"><span>${k}</span><span>${esc(v)}</span></div>`).join("")
     + `<div class="detail-row"><span>Status</span><span>${badge(r.status)}</span></div>`
     + `<div class="notice" style="margin-top:12px"><b>Description</b><br>${esc(r.desc)}${r.origDesc ? `<br><span style="color:var(--muted)">Original: ${esc(r.origDesc)}</span>` : ""}</div>`;

    if (r.status === "Cancelled") {
        $("mTimeline").innerHTML = `<li class="done">Submitted</li><li class="done">Cancelled by user</li>`;
    } else {
        const idx = r.status === "Resolved" ? 3 : r.status === "In Progress" ? 2 : 1;
        const steps = [
            "Submitted",
            "Waiting for review" + (r.status === "Pending" && r.assignedName ? ` (assigned to ${r.assignedName})` : ""),
            "Being repaired" + (r.assignedName && idx >= 2 ? ` by ${r.assignedName}` : ""),
            "Fixed" + (r.status === "Resolved" && (r.fixedBy || r.assignedName) ? ` by ${r.fixedBy || r.assignedName}` : "")
        ];
        $("mTimeline").innerHTML = steps.map((s, i) => `<li class="${i <= idx ? "done" : ""}">${esc(s)}</li>`).join("");
    }

    const spec = specsHTML(specsFor(labIdOf(r), r.pc));
    $("mSpecs").innerHTML = spec ? `<div class="spec-title">Computer specifications (${esc(r.pc)})</div>${spec}` : "";

    $("cancelReportBtn").classList.toggle("hidden", r.status !== "Pending");
    $("detailModal").classList.remove("hidden");
}
function closeModal() { $("detailModal").classList.add("hidden"); openId = null; }
$("closeModalBtn").addEventListener("click", closeModal);
$("detailModal").addEventListener("click", e => { if (e.target.id === "detailModal") closeModal(); });
document.addEventListener("keydown", e => { if (e.key === "Escape") closeModal(); });
$("cancelReportBtn").addEventListener("click", () => {
    reports = load(); // pick up any change the admin just made
    const r = reports.find(x => x.id === openId);
    if (!r) return;
    if (r.status !== "Pending") { toast("This report is already being handled and can no longer be cancelled."); renderAll(); openReport(r.id); return; }
    if (confirm("Cancel this report?")) {
        r.status = "Cancelled"; save(reports); renderAll(); closeModal(); toast(r.id + " cancelled.");
    }
});

/* ---------- Notifications (written by the admin dashboard) ---------- */
const myTarget = "user:" + user.schoolId;
let notifs = [], lastUnread = -1;
const loadNotifs = () => { const a = readJSON(NOTIF_KEY, []); notifs = (Array.isArray(a) ? a : []).filter(n => n.to === myTarget).sort((a, b) => Date.parse(b.at) - Date.parse(a.at)); };
function markRead(ids) {
    const arr = readJSON(NOTIF_KEY, []);
    arr.forEach(n => { if (ids.has(n.id)) n.read = true; });
    try { localStorage.setItem(NOTIF_KEY, JSON.stringify(arr)); } catch (e) {}
}
function renderNotifs() {
    loadNotifs();
    const unread = notifs.filter(n => !n.read).length;
    const b = $("notifBadge");
    b.textContent = unread > 99 ? "99+" : unread;
    b.classList.toggle("hidden", !unread);
    $("markAllBtn").disabled = !unread;
    $("notifList").innerHTML = notifs.length
        ? notifs.slice(0, 100).map(n => `<div class="notif ${n.read ? "read" : "unread"}" data-nid="${esc(n.id)}">
            <span class="dot"></span><div><div>${esc(n.text)}</div><small>${esc(fmtIso(n.at))}</small></div></div>`).join("")
        : `<div class="empty">No notifications yet.</div>`;
    if (lastUnread >= 0 && unread > lastUnread) toast(`${unread - lastUnread} new notification${unread - lastUnread === 1 ? "" : "s"}`);
    lastUnread = unread;
}
$("notifList").addEventListener("click", e => {
    const el = e.target.closest("[data-nid]"); if (!el) return;
    const n = notifs.find(x => x.id === el.dataset.nid); if (!n) return;
    markRead(new Set([n.id]));
    renderNotifs();
    if (n.reportId && reports.some(r => r.id === n.reportId)) openReport(n.reportId);
});
$("markAllBtn").addEventListener("click", () => {
    markRead(new Set(notifs.filter(n => !n.read).map(n => n.id)));
    renderNotifs();
});

/* ---------- Create report form ---------- */
$("description").addEventListener("input", e => $("charCount").textContent = e.target.value.length);
$("resetBtn").addEventListener("click", () => setTimeout(() => { $("charCount").textContent = "0"; fillPCs(); }));

/* ---------- AI grammar / translation helper ----------
   Type Bisaya/Tagalog (or any non-English text) and an English version appears
   below the box with two choices: Continue (keep mine) or Use it (replace).
   To use a real AI, set AI_ENDPOINT to YOUR backend route (POST {text} -> {suggestion}).
   Never put an AI API key in this file; keep it on your server. */
const AI_ENDPOINT = "http://localhost:3000/api/improve"; // run server.js first (see README steps); "" = offline demo mode
const MAX_DESC = 300;
const LOCAL_WORDS = new Set(("guba,naguba,gubaon,ilisan,ilisdan,ilis,daan,nani,nako,akong,ako,nimo,wala,walay,dili,dile,kay,ug,ang," +
    "kini,kana,mao,naay,nagana,mugana,maayo,sira,nasira,kulang,nawala,gamay,dako,hinay,init,mabuto,gani,pero,apan,unta," +
    "palihug,tabang,lagi,gyud,kaayo,daghan,unsa,asa,karon,kagahapon,kinahanglan,nagkidlap,btw").split(","));
const RULES = [
    [/\b(?:na)?guba (?:na )?ang ([\w-]+),?\s*(?:need|kinahanglan) (?:na )?(?:ilisan|ilisdan|ilisi)\b/gi, "The $1 is broken and needs to be replaced."],
    [/\b(?:need|kinahanglan) (?:na )?(?:ilisan|ilisdan|ilisi)\b/gi, "needs to be replaced"],
    [/\b(?:na)?guba (?:na )?ang ([\w-]+)/gi, "The $1 is broken"],
    [/\bwalay display\b/gi, "has no display"],
    [/\bwalay ([\w-]+)/gi, "has no $1"],
    [/\bwala (?:na )?(?:ang )?([\w-]+)/gi, "the $1 is missing"],
    [/\bkulang (?:ang )?([\w-]+)/gi, "the $1 is missing"],
    [/\b(?:dili|dile) (?:mo)?(?:nagana|mugana|molihok|work)\b/gi, "is not working"],
    [/\bnagkidlap\b/gi, "is flickering"],
    [/\bbtw\b/gi, "By the way,"],
    [/\bdaan nani pag open nako\b/gi, "it was already like this when I opened it."],
    [/\bpag open nako\b/gi, "when I opened it"],
    [/\bdaan na\b/gi, "already"],
    [/\bnani\b/gi, "like this"],
    [/\b(?:na)?sira\b/gi, "is broken"],
    [/\bnawala\b/gi, "is missing"],
    [/\bkaayo\b/gi, "very"], [/\bgyud\b/gi, ""], [/\bkay\b/gi, "because"], [/\bug\b/gi, "and"],
    [/\b(?:pero|apan)\b/gi, "but"], [/\bunta\b/gi, "please"]
];
const words = t => t.toLowerCase().match(/[a-zñ'-]+/g) || [];
function detectNonEnglish(t) {
    const w = words(t), hits = w.filter(x => LOCAL_WORDS.has(x)).length;
    return hits >= 2 || (hits >= 1 && w.length && hits / w.length >= 0.25);
}
const norm = t => t.toLowerCase().replace(/[^a-z0-9ñ ]/g, "").replace(/\s+/g, " ").trim();
function tidy(t) {
    t = t.replace(/\s+/g, " ").replace(/\s+([,.!?])/g, "$1").replace(/\.\s*,/g, ".").replace(/,\s*,/g, ",").trim();
    t = t.replace(/(^|[.!?]\s+)([a-z])/g, (m, a, b) => a + b.toUpperCase());
    return t && !/[.!?]$/.test(t) ? t + "." : t;
}
function localImprove(text) {
    let out = text;
    RULES.forEach(([re, to]) => { out = out.replace(re, to); });
    return tidy(out);
}
async function getSuggestion(text) {
    if (AI_ENDPOINT) {
        try {
            const res = await fetch(AI_ENDPOINT, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ text }) });
            if (!res.ok) throw new Error("bad response");
            const d = await res.json();
            return { suggestion: String(d.suggestion || "").trim(), mode: "ai" };
        } catch (err) {
            return { suggestion: localImprove(text), mode: "fallback" };
        }
    }
    return { suggestion: localImprove(text), mode: "demo" };
}

let aiTimer = null, aiPending = null, aiChecked = "", aiApplied = null, aiSeq = 0;
function hideAI() { $("aiBox").classList.add("hidden"); aiPending = null; }

async function runAICheck(force) {
    const text = $("description").value.trim();
    if (!text) return;
    if (!force && (!detectNonEnglish(text) || text === aiChecked)) return;
    const seq = ++aiSeq;
    $("aiStatus").textContent = "AI is checking your description...";
    const { suggestion, mode } = await getSuggestion(text);
    if (seq !== aiSeq) return;
    $("aiStatus").textContent = "";
    aiChecked = text;
    if (!suggestion || norm(suggestion) === norm(text)) {
        hideAI();
        if (force) $("aiStatus").textContent = "No changes needed.";
        else if (detectNonEnglish(text)) $("aiStatus").textContent = "Could not translate automatically. You can still submit as written.";
        return;
    }
    aiPending = { orig: text, sugg: suggestion };
    $("aiTag").textContent = detectNonEnglish(text) ? "AI SUGGESTION - ENGLISH VERSION" : "AI SUGGESTION - GRAMMAR FIX";
    $("aiText").textContent = "//" + suggestion;
    const left = words(suggestion).filter(x => LOCAL_WORDS.has(x));
    let note = "";
    if (mode === "demo") note = "Demo mode: offline word matching only. Connect an AI endpoint for full translation.";
    if (mode === "fallback") note = "AI service unavailable, used offline matching.";
    if (left.length) note += (note ? " " : "") + "Some words could not be translated: " + [...new Set(left)].join(", ") + ".";
    if (suggestion.length > MAX_DESC) note += (note ? " " : "") + `Suggestion is over ${MAX_DESC} characters; shorten it to use it.`;
    $("aiNote").textContent = note;
    $("aiUse").disabled = suggestion.length > MAX_DESC;
    $("aiBox").classList.remove("hidden");
}
$("description").addEventListener("input", () => {
    clearTimeout(aiTimer); aiSeq++; hideAI(); $("aiStatus").textContent = "";
    aiTimer = setTimeout(() => runAICheck(false), 900);
});
$("aiCheckBtn").addEventListener("click", () => {
    if (!$("description").value.trim()) { $("aiStatus").textContent = "Type a description first."; return; }
    runAICheck(true);
});
$("aiContinue").addEventListener("click", () => { aiChecked = $("description").value.trim(); hideAI(); });
$("aiUse").addEventListener("click", () => {
    if (!aiPending) return;
    $("description").value = aiPending.sugg;
    $("charCount").textContent = aiPending.sugg.length;
    aiApplied = { ...aiPending }; aiChecked = aiPending.sugg;
    hideAI(); toast("AI version applied.");
});
$("resetBtn").addEventListener("click", () => { clearTimeout(aiTimer); aiSeq++; aiApplied = null; aiChecked = ""; hideAI(); $("aiStatus").textContent = ""; });

$("reportForm").addEventListener("submit", async e => {
    e.preventDefault();
    clearTimeout(aiTimer);
    const typed = $("description").value.trim();
    if (detectNonEnglish(typed) && typed !== aiChecked) await runAICheck(false);
    if (aiPending) {
        $("aiBox").scrollIntoView({ behavior: "smooth", block: "center" });
        toast("Choose Continue or Use it before submitting.");
        return;
    }

    reports = load(); // start from the latest saved data so admin updates are not overwritten
    labs = getLabs();
    const labObj = labById(+$("laboratory").value);
    if (!labObj) { toast("Please select a room."); return; }
    const lab = labObj.name, pc = $("computer").value;
    // Prevent duplicate open report for the same computer & problem
    const dup = reports.find(r => labIdOf(r) === labObj.id && r.pc === pc && r.type === $("problemType").value &&
                                  (r.status === "Pending" || r.status === "In Progress"));
    if (dup && !confirm(`You already have an open report (${dup.id}) for ${lab} ${pc} with the same problem. Submit anyway?`)) return;

    const next = reports.reduce((m, r) => Math.max(m, parseInt(r.id.replace(/\D/g, ""), 10) || 0), 0) + 1;
    const report = {
        id: "RPT-" + String(next).padStart(3, "0"),
        lab, labId: labObj.id, building: labObj.building, category: labObj.category, pc,
        type: $("problemType").value,
        priority: $("priority").value,
        desc: $("description").value.trim(),
        ...(aiApplied && aiApplied.sugg === $("description").value.trim() ? { origDesc: aiApplied.orig, aiAssisted: true } : {}),
        status: "Pending",
        by: user.name,
        schoolId: user.schoolId,
        userType: user.type,
        createdAt: new Date().toISOString(),
        date: new Date().toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" })
    };
    reports.push(report); save(reports);

    e.target.reset(); $("charCount").textContent = "0"; fillPCs();
    aiApplied = null; aiChecked = ""; hideAI(); $("aiStatus").textContent = "";
    renderAll(); showView("reports");
    toast(report.id + " submitted to Admin / Technical Personnel.");
});

/* ---------- Refresh ---------- */
function refreshAll() {
    reports = load();
    labs = getLabs();
    const sig = JSON.stringify(labs);
    if (sig !== labsSig) { labsSig = sig; renderLabOptions(); } else renderPcInfo();
    renderAll();
    renderNotifs();
    if (openId && !$("detailModal").classList.contains("hidden")) openReport(openId);
}
renderLabOptions();
renderAll();
renderNotifs();

// Refresh when the admin updates a report, a lab, specs or notifications (other tab), or when returning to this tab
window.addEventListener("storage", e => {
    if (e.key && (e.key === KEY || e.key === LABS_KEY || e.key === NOTIF_KEY || e.key === SPEC_KEY)) refreshAll();
});
window.addEventListener("focus", refreshAll);
</script>
</body>
</html>
