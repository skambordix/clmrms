<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <script src="../assets/js/blueprints.js"></script>
    <script src="../assets/js/rooms.js"></script>
    <style>
        .sidebar nav a{cursor:pointer}
        .btn-sm{padding:7px 10px;font-size:12px}
        .pc.progress{background:#fff3da;color:#b56b00;border-color:#f7d99a}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
        .filters .input{max-width:280px}.filters .select{max-width:180px}
        .empty{text-align:center;color:var(--muted);padding:26px 12px;font-size:14px}
        .sub{display:block;color:var(--muted);font-size:12px;margin-top:2px}
        .act{display:flex;gap:6px;flex-wrap:wrap}
        .modal-card{max-height:90vh;overflow:auto}
        .toast{position:fixed;right:20px;bottom:20px;background:var(--navy);color:#fff;padding:14px 18px;border-radius:12px;box-shadow:var(--shadow);font-size:14px;z-index:90}
        .stat-card{cursor:pointer}
        .stat-card:hover{border-color:#c9dbff}
        .stat-card small{display:block;color:var(--muted);font-size:12px;margin-top:4px}

        /* Modals stacking */
        #slabModal{z-index:40}
        #pcModal{z-index:45}
        #reportModal{z-index:50}
        .modal-card.slab-card{width:min(960px,94vw);max-width:960px}
        .modal-card.pc-card,.modal-card.rep-card{width:min(720px,94vw);max-width:720px}
        .slab-summary{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:4px 0 14px}
        .slab-legend{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}

        /* Room layout (matches the lab floor plan) */
        .room{border:1px solid var(--line);border-radius:14px;padding:16px;background:#fafbfc;overflow-x:auto}
        .room-inner{min-width:560px}
        .room-front{display:grid;grid-template-columns:1fr 1.4fr 1fr;gap:12px;align-items:center;margin-bottom:18px}
        .room-front .instr{justify-self:start;border:2px solid var(--line);border-radius:8px;padding:8px 12px;font-size:12px;font-weight:600;background:#fff;line-height:1.3}
        .room-front .tv{text-align:center;border:2px solid #334155;border-radius:6px;padding:6px;font-size:12px;font-weight:700;letter-spacing:3px;background:#e8ecf3}
        .room-front .door{justify-self:end;border:2px solid var(--line);border-radius:8px 8px 0 0;padding:8px 16px;font-size:12px;font-weight:600;background:#fff}
        .seat-row{display:grid;grid-template-columns:repeat(4,1fr) 30px repeat(3,1fr);gap:8px;margin-bottom:8px}
        .seat-row .pc{min-width:0;text-align:center;padding:12px 4px;font-size:13px;cursor:pointer}
        .seat-row .gap{min-height:1px}
        .aisle-label{text-align:center;font-size:11px;color:var(--muted);margin-top:4px}

        /* Detail grids */
        .spec-title{margin:18px 0 4px;font-weight:700;font-size:14px}
        .spec-group h4{margin:12px 0 6px;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
        .spec-list{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .spec-item{border:1px solid var(--line);border-radius:10px;padding:9px 12px;background:#fafbfc;font-size:13px;min-width:0}
        .spec-item span{display:block;font-size:11px;color:var(--muted);margin-bottom:2px}
        .spec-item b{word-break:break-word;font-weight:600}
        @media(max-width:560px){.spec-list{grid-template-columns:1fr}}
        .report-card{border:1px solid var(--line);border-radius:12px;padding:14px;margin-top:12px;font-size:13px;background:#fafbfc}
        .report-card p{margin:6px 0}

        /* Assignment cards */
        .task{border:1px solid var(--line);border-radius:14px;padding:14px;margin-top:12px;background:#fff}
        .task:first-child{margin-top:0}
        .task.high{border-left:4px solid var(--red)}
        .task-head{display:flex;justify-content:space-between;gap:10px;align-items:flex-start;flex-wrap:wrap}
        .task-head b{font-size:14px}
        .task p{margin:8px 0;font-size:13px;color:var(--text);word-break:break-word}
        .task-foot{display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;font-size:12px;color:var(--muted)}
        .chips{display:flex;gap:6px;flex-wrap:wrap}
        .needs{color:#b56b00;font-weight:700}

        /* Flow */
        .flow{list-style:none;margin:0;padding:0;counter-reset:s}
        .flow li{position:relative;padding:4px 0 16px 42px;font-size:13px;color:var(--muted);line-height:1.5}
        .flow li:before{counter-increment:s;content:counter(s);position:absolute;left:0;top:0;width:28px;height:28px;border-radius:50%;background:#e8f0ff;color:var(--blue);display:grid;place-items:center;font-weight:800;font-size:13px}
        .flow li:after{content:"";position:absolute;left:13px;top:32px;bottom:2px;width:2px;background:var(--line)}
        .flow li:last-child{padding-bottom:0}.flow li:last-child:after{display:none}
        .flow li b{display:block;color:var(--text);font-size:14px}
        .flow li.me:before{background:var(--blue);color:#fff}
        .flow li.me{color:var(--text)}
        .you{display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;background:var(--blue);color:#fff;font-size:11px;font-weight:700;vertical-align:middle}

        /* Verification notes */
        .field{display:block;font-size:12px;color:var(--muted);margin-top:12px}
        .field .input,.field .select,.field .textarea{width:100%;margin-top:4px}
        .field textarea{resize:vertical;font-family:inherit}
        .cmt{border:1px solid var(--line);border-radius:10px;padding:10px 12px;margin-top:8px;font-size:13px;background:#fff;word-break:break-word}
        .cmt.mine{border-color:#c9dbff;background:#f5f9ff}
        .cmt small{color:var(--muted);display:block;margin-bottom:4px}
        .cmt-title{margin-top:22px;font-weight:700}
        .hist{display:flex;justify-content:space-between;gap:10px;font-size:13px;color:var(--muted);padding:6px 0;border-bottom:1px solid var(--line)}
        .warn{background:#fff8e6;border-color:#f7d99a;color:#8a5200}

        /* Notifications */
        .nav-badge{display:inline-block;min-width:18px;padding:1px 6px;border-radius:999px;background:#e5484d;color:#fff;font-size:11px;font-weight:700;text-align:center;margin-left:8px}
        .nav-badge.hidden{display:none!important}
        .notif{display:flex;gap:12px;align-items:flex-start;padding:12px 14px;border:1px solid var(--line);border-radius:12px;margin-top:10px;cursor:pointer;background:#fff}
        .notif.unread{background:#eef4ff;border-color:#c9dbff}
        .notif .dot{width:9px;height:9px;border-radius:50%;background:var(--blue);margin-top:5px;flex:none}
        .notif.read .dot{background:transparent}
    </style>
</head>
<body>
<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">C</div>
            <div><h2>CLMRMS</h2><small>Personnel Portal</small></div>
        </div>

        <nav>
            <a class="active" data-view="dashboard">Dashboard</a>
            <a data-view="assignments">My Assignments<span class="nav-badge hidden" id="assignBadge">0</span></a>
            <a data-view="reports">All Reports</a>
            <a data-view="labs">Rooms</a>
            <a data-view="notifs">Notifications<span class="nav-badge hidden" id="notifBadge">0</span></a>
            <a id="logoutLink" href="login.php">Logout</a>
        </nav>

        <div class="profile-mini">
            <strong id="staffNameSide">Personnel</strong><br>
            Assigned Personnel<br>
            <span style="color:#7ee2a8;">● Online</span>
        </div>
    </aside>

    <main class="main">

        <!-- ================= DASHBOARD ================= -->
        <section id="view-dashboard" class="view">
            <div class="topbar">
                <div>
                    <h1 id="welcome">Personnel Dashboard</h1>
                    <p>Verify reported problems and help the admin keep every laboratory running.</p>
                </div>
                <div class="top-actions">
                    <span class="badge blue" id="slabBadge">0 Rooms</span>
                    <span class="badge amber" id="openBadge">0 open reports</span>
                </div>
            </div>

            <section class="stats">
                <div class="card stat-card" data-goto="assignments"><h3>Assigned to Me</h3><strong id="stMine">0</strong><small>open right now</small></div>
                <div class="card stat-card" data-goto="assignments"><h3>Needs My Note</h3><strong id="stNeeds">0</strong><small>not verified yet</small></div>
                <div class="card stat-card" data-goto="assignments"><h3>My Notes</h3><strong id="stNotes">0</strong><small>verification notes written</small></div>
                <div class="card stat-card" data-goto="assignments"><h3>Fixed (Mine)</h3><strong id="stDone">0</strong><small>completed assignments</small></div>
            </section>

            <div class="grid-2">
                <section class="card">
                    <div class="section-title">
                        <h2>My Open Assignments</h2>
                        <button class="btn btn-light btn-sm" data-goto="assignments">View all</button>
                    </div>
                    <div id="myTasks"></div>
                </section>

                <section class="card">
                    <div class="section-title"><h2>How a report moves</h2></div>
                    <ol class="flow">
                        <li><b>Reporter submits</b>A student or employee reports a hardware problem.</li>
                        <li><b>Admin assigns</b>The admin picks who will look into it and starts the repair.</li>
                        <li class="me"><b>You verify <span class="you">YOU ARE HERE</span></b>Check the computer, compare it with its recorded specs and history, then add a note.</li>
                        <li><b>Admin marks it fixed</b>The reporter is notified and can see who fixed it.</li>
                    </ol>
                    <div class="notice" style="margin-top:14px">You can view everything and add notes, but only the admin can assign, start or finish a repair.</div>
                </section>
            </div>

            <div class="grid-2" style="margin-top:18px">
                <section class="card">
                    <div class="section-title">
                        <h2>Incoming Reports</h2>
                        <button class="btn btn-light btn-sm" data-goto="reports">All reports</button>
                    </div>
                    <p class="helper" style="margin-top:0">New reports still waiting for the admin to assign someone.</p>
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>ID</th><th>Location</th><th>PC</th><th>Problem</th><th>Reported</th><th></th></tr></thead>
                            <tbody id="incomingBody"></tbody>
                        </table>
                    </div>
                </section>

                <section class="card">
                    <div class="section-title"><h2>Laboratories</h2></div>
                    <div id="labMini"></div>
                </section>
            </div>
        </section>

        <!-- ================= MY ASSIGNMENTS ================= -->
        <section id="view-assignments" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>My Assignments</h1>
                    <p>Reports the admin assigned to you. Open one to check the details and add your verification note.</p>
                </div>
            </div>
            <section class="card">
                <div class="filters">
                    <select class="select" id="mineFilter">
                        <option value="open">Open</option>
                        <option value="done">Resolved</option>
                        <option value="">All</option>
                    </select>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>ID</th><th>Reporter</th><th>Location</th><th>PC</th><th>Problem</th><th>Urgency</th><th>Status</th><th>Reported</th><th>Action</th></tr></thead>
                        <tbody id="mineBody"></tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- ================= ALL REPORTS ================= -->
        <section id="view-reports" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>All Reports</h1>
                    <p>View every report and add notes to help confirm what was reported.</p>
                </div>
            </div>
            <section class="card">
                <div class="filters">
                    <input class="input" id="searchBox" placeholder="Search ID, PC, problem, reporter, or assignee...">
                    <select class="select" id="statusFilter">
                        <option value="">All Status</option>
                        <option>Pending</option><option>In Progress</option><option>Resolved</option><option>Cancelled</option>
                    </select>
                    <select class="select" id="labFilter"></select>
                    <select class="select" id="typeFilter">
                        <option value="">All Problems</option>
                        <option>Monitor</option><option>Mouse</option><option>Keyboard</option><option>HDMI Cable</option>
                        <option>System Unit</option><option>Power Cable</option><option>Network Cable</option><option>Other Hardware</option>
                    </select>
                    <select class="select" id="whoFilter">
                        <option value="">Everyone</option>
                        <option value="me">Assigned to me</option>
                        <option value="none">Unassigned</option>
                    </select>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>ID</th><th>Reporter</th><th>Location</th><th>PC</th><th>Problem</th><th>Urgency</th><th>Status</th><th>Assigned To</th><th>Reported</th><th>Action</th></tr></thead>
                        <tbody id="reportsBody"></tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- ================= LABORATORIES ================= -->
        <section id="view-labs" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Laboratories</h1>
                    <p>Open a slab to see each computer's status, recorded hardware and repair history.</p>
                </div>
            </div>
            <section class="card">
                <div id="labCards"></div>
            </section>
        </section>

        <!-- ================= NOTIFICATIONS ================= -->
        <section id="view-notifs" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Notifications</h1>
                    <p>New assignments and notes from the admin appear here.</p>
                </div>
                <div class="top-actions"><button class="btn btn-light" id="markAllBtn">Mark all as read</button></div>
            </div>
            <section class="card"><div id="notifList"></div></section>
        </section>

    </main>
</div>

<!-- SLAB MODAL (read-only) -->
<div class="modal hidden" id="slabModal">
    <div class="modal-card slab-card">
        <div class="section-title">
            <h3 id="slabModalTitle" style="margin:0">Slab</h3>
            <button class="btn btn-light btn-sm" id="closeSlabBtn">Close</button>
        </div>
        <div class="slab-summary" id="slabSummary"></div>
        <div class="slab-legend">
            <span class="badge red">Red = Not Fixed</span>
            <span class="badge amber">Amber = Repair in progress</span>
            <span class="badge green">Green = Fixed</span>
        </div>
        <div class="room" id="computerGrid"></div>
        <p class="helper" style="margin-top:12px">Click a computer to see its reports, specifications and history.</p>
    </div>
</div>

<!-- PC MODAL (read-only) -->
<div class="modal hidden" id="pcModal">
    <div class="modal-card pc-card">
        <div class="section-title">
            <h3 id="modalTitle" style="margin:0">PC Details</h3>
            <button class="btn btn-light btn-sm" id="closeModalBtn">Close</button>
        </div>
        <p><b>Status:</b> <span id="modalStatus"></span></p>
        <div id="modalBody"></div>
    </div>
</div>

<!-- REPORT DETAILS + VERIFICATION NOTES -->
<div class="modal hidden" id="reportModal">
    <div class="modal-card rep-card">
        <div class="section-title">
            <h3 id="reportTitle" style="margin:0">Report</h3>
            <button class="btn btn-light btn-sm" id="closeReportBtn">Close</button>
        </div>
        <div id="reportBody"></div>
    </div>
</div>

<script>
/* ================= SESSION =================
   staff/login.php sets sessionStorage "clmrms_admin" = { username, name, role: "technician", staffId }.
   Front-end only: real enforcement of "view + comment only" needs a backend. */
let SESSION = {};
try { SESSION = JSON.parse(sessionStorage.getItem("clmrms_admin")) || {}; } catch (e) {}
const AUTH_OK = SESSION.role === "technician" && !!SESSION.staffId;
const ME = SESSION.staffId || "";
const myName = SESSION.name || SESSION.username || "Personnel";

/* ================= DATA LAYER ================= */
const PREFIX = "clmrms_reports_";
const LABS_KEY = "clmrms_labs", STAFF_KEY = "clmrms_staff", NOTIF_KEY = "clmrms_notifs", SPEC_KEY = "clmrms_specs";
let all = [], labs = [], staff = [], notifs = [], specs = {};
let selectedLab = 1, currentPC = null, reportUid = null;

function readJSON(key, fallback) {
    try { const v = JSON.parse(localStorage.getItem(key)); return v == null ? fallback : v; } catch (e) { return fallback; }
}
function writeJSON(key, val) { try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {} }

function loadAll() {
    all = [];
    for (let i = 0; i < localStorage.length; i++) {
        const k = localStorage.key(i);
        if (!k || !k.startsWith(PREFIX)) continue;
        const arr = readJSON(k, null);
        if (Array.isArray(arr)) arr.forEach(r => all.push({ ...r, _key: k }));
    }
}
function loadLabs() { labs = CLM.loadRooms(); }
const labById = id => labs.find(l => l.id === id);
const labName = id => (labById(id) || {}).name || "Unknown lab";
const labPcs = id => (labById(id) || {}).pcs || 0;
function labIdOf(r) { return CLM.roomIdOf(labs, r); }
const bldgOf = r => (labById(labIdOf(r)) || {}).building || "-";
const loadStaff = () => { const a = readJSON(STAFF_KEY, []); staff = Array.isArray(a) ? a : []; };
const loadSpecs = () => { specs = readJSON(SPEC_KEY, {}) || {}; };
const loadNotifs = () => { const a = readJSON(NOTIF_KEY, []); notifs = Array.isArray(a) ? a : []; };

const SPEC_GROUPS = CLM.SPEC_GROUPS;
const FINDINGS = [
    ["Confirmed", "green", "Confirmed - problem found as reported"],
    ["Partly confirmed", "amber", "Partly confirmed - something is wrong, but not as described"],
    ["Not confirmed", "red", "Not confirmed - could not find the problem"],
    ["Needs part", "amber", "Needs replacement part"],
    ["Note", "blue", "General note"]
];
const findingColor = f => (FINDINGS.find(x => x[0] === f) || [0, "blue"])[1];

/* Notifications: { id, to: "admin" | "staff:<id>" | "user:<schoolId>", text, reportId, uid, at, read } */
function pushNotif(to, text, r) {
    const arr = readJSON(NOTIF_KEY, []);
    arr.unshift({ id: "N" + Date.now().toString(36) + Math.random().toString(36).slice(2, 6), to, text, reportId: r ? r.id : null, uid: r ? uidOf(r) : null, at: new Date().toISOString(), read: false });
    writeJSON(NOTIF_KEY, arr.slice(0, 400));
}
function markNotifsRead(ids) {
    const arr = readJSON(NOTIF_KEY, []);
    arr.forEach(n => { if (ids.has(n.id)) n.read = true; });
    writeJSON(NOTIF_KEY, arr);
}
const myNotifs = () => notifs.filter(n => n.to === "staff:" + ME).sort((a, b) => Date.parse(b.at) - Date.parse(a.at));

/* ================= HELPERS ================= */
const $ = id => document.getElementById(id);
const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const uidOf = r => r._key + "|" + r.id;
const findR = uid => all.find(x => uidOf(x) === uid);
const pcNum = r => parseInt(String(r.pc).replace(/\D/g, ""), 10);
const pcName = n => "PC-" + String(n).padStart(2, "0");
const isOpen = r => r.status === "Pending" || r.status === "In Progress";
const isMine = r => r.assignedTo === ME;
const badgeClass = { "Pending": "amber", "In Progress": "blue", "Resolved": "green", "Cancelled": "red" };
const badge = s => `<span class="badge ${badgeClass[s] || "blue"}">${esc(s)}</span>`;
const prioBadge = p => `<span class="badge ${p === "High" ? "red" : p === "Low" ? "green" : "blue"}">${esc(p || "Normal")}</span>`;
const ts = r => Date.parse(r.createdAt || r.date) || 0;
const idNum = r => parseInt(String(r.id).replace(/\D/g, ""), 10) || 0;
const newest = (a, b) => (ts(b) - ts(a)) || (idNum(b) - idNum(a));
const fmtDate = r => r.createdAt
    ? new Date(r.createdAt).toLocaleString("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "2-digit" })
    : (r.date || "-");
const fmtIso = iso => iso ? new Date(iso).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "2-digit" }) : "-";
const reporterOf = r => r.schoolId || r._key.slice(PREFIX.length);
const reporter = r => `${esc(r.by || "User")}<span class="sub">${esc(reporterOf(r))}</span>`;
const reportLab = r => { const id = labIdOf(r); return Number.isNaN(id) ? String(r.lab || "-") : labName(id); };
const notesOf = r => (r.staffComments || []).slice().sort((a, b) => Date.parse(a.at) - Date.parse(b.at));
const iNoted = r => (r.staffComments || []).some(c => c.byId === ME);
const prioRank = r => r.priority === "High" ? 0 : r.priority === "Low" ? 2 : 1;

function toast(msg) {
    const t = document.createElement("div");
    t.className = "toast"; t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2800);
}
function openPCs(lab) {
    const set = new Set(), max = labPcs(lab);
    all.forEach(r => { if (labIdOf(r) === lab && isOpen(r) && pcNum(r) >= 1 && pcNum(r) <= max) set.add(pcNum(r)); });
    return set;
}
const pcReports = (lab, pc) => all.filter(r => labIdOf(r) === lab && pcNum(r) === pc);

/* ================= NAVIGATION ================= */
function showView(name) {
    document.querySelectorAll(".view").forEach(v => v.classList.add("hidden"));
    $("view-" + name).classList.remove("hidden");
    document.querySelectorAll(".sidebar nav a[data-view]").forEach(a => a.classList.toggle("active", a.dataset.view === name));
    window.scrollTo(0, 0);
}
document.querySelectorAll("[data-view]").forEach(a => a.addEventListener("click", () => showView(a.dataset.view)));
document.addEventListener("click", e => {
    const g = e.target.closest("[data-goto]");
    if (g) return showView(g.dataset.goto);
    const b = e.target.closest("[data-act]");
    if (!b) return;
    const act = b.dataset.act;
    if (act === "details") openReport(b.dataset.uid);
    else if (act === "viewslab") openSlab(+b.dataset.id);
    else if (act === "opennotif") openNotif(b.dataset.nid);
    else if (act === "addnote") addNote();
});
$("logoutLink").addEventListener("click", () => sessionStorage.removeItem("clmrms_admin"));
$("staffNameSide").textContent = myName;
$("welcome").textContent = "Welcome, " + myName;

/* ================= RENDER: DASHBOARD ================= */
const detailsBtn = (r, label) => {
    const n = (r.staffComments || []).length;
    return `<button class="btn ${label ? "btn-primary" : "btn-light"} btn-sm" data-act="details" data-uid="${esc(uidOf(r))}">${label || "Details"}${!label && n ? ` (${n})` : ""}</button>`;
};

function renderStats() {
    const mine = all.filter(r => isMine(r));
    const open = mine.filter(isOpen);
    $("stMine").textContent = open.length;
    $("stNeeds").textContent = open.filter(r => !iNoted(r)).length;
    $("stNotes").textContent = all.reduce((n, r) => n + (r.staffComments || []).filter(c => c.byId === ME).length, 0);
    $("stDone").textContent = mine.filter(r => r.status === "Resolved").length;
    const ob = all.filter(isOpen).length;
    $("openBadge").textContent = `${ob} open report${ob === 1 ? "" : "s"}`;
    $("slabBadge").textContent = `${labs.length} Room${labs.length === 1 ? "" : "s"}`;
    const ab = $("assignBadge"), need = open.filter(r => !iNoted(r)).length;
    ab.textContent = need; ab.classList.toggle("hidden", !need);
}

function renderTasks() {
    const open = all.filter(r => isMine(r) && isOpen(r)).sort((a, b) => prioRank(a) - prioRank(b) || ts(a) - ts(b));
    $("myTasks").innerHTML = open.length ? open.slice(0, 6).map(r => `<div class="task ${r.priority === "High" ? "high" : ""}">
        <div class="task-head"><b>${esc(r.id)} · ${esc(reportLab(r))} / ${esc(r.pc)}</b><div class="chips">${prioBadge(r.priority)} ${badge(r.status)}</div></div>
        <p><b>${esc(r.type)}:</b> ${esc(r.desc)}</p>
        <div class="task-foot">
            <span>${esc(r.by || "User")} · ${esc(fmtDate(r))} · ${iNoted(r) ? "you added a note" : '<span class="needs">needs your note</span>'}</span>
            ${detailsBtn(r, iNoted(r) ? "Open" : "Verify")}
        </div></div>`).join("") + (open.length > 6 ? `<p class="helper">+ ${open.length - 6} more in My Assignments.</p>` : "")
        : `<div class="empty">Nothing is assigned to you right now.<br>New assignments from the admin appear here and in Notifications.</div>`;
}

function renderIncoming() {
    const rows = all.filter(r => r.status === "Pending" && !r.assignedTo).sort(newest).slice(0, 5);
    $("incomingBody").innerHTML = rows.length
        ? rows.map(r => `<tr><td>${esc(r.id)}</td><td>${esc(reportLab(r))}<span class="sub">${esc(bldgOf(r))}</span></td><td>${esc(r.pc)}</td><td>${esc(r.type)}</td><td>${esc(fmtDate(r))}</td><td>${detailsBtn(r)}</td></tr>`).join("")
        : `<tr><td colspan="6" class="empty">No unassigned reports.</td></tr>`;
}

function labCardsHTML(mini) {
    const card = l => {
        const bad = openPCs(l.id).size, good = l.pcs - bad;
        if (mini) return `<div class="hist"><span><b style="color:var(--text)">${esc(l.name)}</b> · ${l.pcs} PCs</span><span><span class="badge red">${bad}</span> <span class="badge green">${good}</span> <button class="btn btn-light btn-sm" data-act="viewslab" data-id="${l.id}">View Slab</button></span></div>`;
        return `<div class="lab-card"><h3>${esc(l.name)}</h3><p>${l.pcs} computer set${l.pcs === 1 ? "" : "s"}</p>
            <div class="lab-counts"><span>Not Fixed<br><b class="bad">${bad}</b></span><span>Fixed<br><b class="good">${good}</b></span></div>
            <button class="btn btn-light btn-block" data-act="viewslab" data-id="${l.id}">View Slab</button></div>`;
    };
    return CLM.group(labs).map(g => `<div class="bldg"><h3 class="bldg-head">${esc(g.building)}</h3>` +
        g.cats.map(c => `<div class="cat-head">${esc(c.label)}</div>` + (mini ? c.rooms.map(card).join("") : `<div class="labs">${c.rooms.map(card).join("")}</div>`)).join("") + `</div>`).join("");
}
function renderLabs() {
    $("labCards").innerHTML = labCardsHTML(false);
    $("labMini").innerHTML = labCardsHTML(true);
}

/* ================= RENDER: TABLES ================= */
function renderMine() {
    const f = $("mineFilter").value;
    const rows = all.filter(r => isMine(r) && (!f || (f === "open" ? isOpen(r) : r.status === "Resolved")))
        .sort((a, b) => (isOpen(b) - isOpen(a)) || prioRank(a) - prioRank(b) || newest(a, b));
    $("mineBody").innerHTML = rows.length ? rows.map(r => `<tr>
        <td>${esc(r.id)}</td><td>${reporter(r)}</td><td>${esc(reportLab(r))}<span class="sub">${esc(bldgOf(r))}</span></td><td>${esc(r.pc)}</td>
        <td>${esc(r.type)}<span class="sub">${esc(r.desc)}</span></td><td>${prioBadge(r.priority)}</td><td>${badge(r.status)}</td>
        <td>${esc(fmtDate(r))}</td><td>${isOpen(r) && !iNoted(r) ? detailsBtn(r, "Verify") : detailsBtn(r)}</td></tr>`).join("")
        : `<tr><td colspan="9" class="empty">${f === "done" ? "Nothing resolved yet." : "No assignments here."}</td></tr>`;
}
$("mineFilter").addEventListener("input", renderMine);

function renderFilters() {
    const lf = $("labFilter"), v = lf.value;
    lf.innerHTML = CLM.roomOptions(labs, "All Rooms");
    lf.value = v;
}
function renderReports() {
    const q = $("searchBox").value.trim().toLowerCase();
    const st = $("statusFilter").value, lab = $("labFilter").value, ty = $("typeFilter").value, who = $("whoFilter").value;
    const rows = all.slice().sort(newest).filter(r =>
        (!st || r.status === st) && (!lab || labIdOf(r) === +lab) && (!ty || r.type === ty) &&
        (!who || (who === "me" ? isMine(r) : !r.assignedTo)) &&
        (!q || [r.id, r.pc, r.type, r.desc, r.by, r.schoolId, r._key, r.assignedName, reportLab(r)].join(" ").toLowerCase().includes(q)));
    $("reportsBody").innerHTML = rows.length ? rows.map(r => `<tr>
        <td>${esc(r.id)}</td><td>${reporter(r)}</td><td>${esc(reportLab(r))}<span class="sub">${esc(bldgOf(r))}</span></td><td>${esc(r.pc)}</td>
        <td>${esc(r.type)}<span class="sub">${esc(r.desc)}</span></td><td>${prioBadge(r.priority)}</td><td>${badge(r.status)}</td>
        <td>${r.assignedName ? esc(r.assignedName) + (isMine(r) ? ' <span class="you">YOU</span>' : "") : "-"}${r.status === "Resolved" && r.fixedBy ? `<span class="sub">Fixed by ${esc(r.fixedBy)}</span>` : ""}</td>
        <td>${esc(fmtDate(r))}</td><td>${detailsBtn(r)}</td></tr>`).join("")
        : `<tr><td colspan="10" class="empty">No reports found.</td></tr>`;
}
["searchBox", "statusFilter", "labFilter", "typeFilter", "whoFilter"].forEach(id => $(id).addEventListener("input", renderReports));

/* ================= SLAB + PC MODALS (read-only) ================= */
function openSlab(lab) { selectedLab = lab; $("slabModal").classList.remove("hidden"); renderSlabModal(); }
function renderSlabModal() {
    const l = labById(selectedLab);
    if (!l) { closeSlab(); return; }
    $("slabModalTitle").textContent = `${l.name} - ${l.pcs} Computer Sets`;
    const bad = openPCs(selectedLab).size;
    $("slabSummary").innerHTML = `<span class="badge blue">${esc(l.building)} · ${esc(CLM.catLabel(l.category))}</span><span class="badge red">Not Fixed: ${bad}</span><span class="badge green">Fixed: ${l.pcs - bad}</span>`;
    $("computerGrid").innerHTML = CLM.floorPlan(l, {
        state: i => { const open = pcReports(selectedLab, i).filter(isOpen); return !open.length ? "fixed" : open.some(r => r.status === "Pending") ? "problem" : "progress"; },
        title: i => pcReports(selectedLab, i).filter(isOpen).length + " open report(s)"
    });
    $("computerGrid").querySelectorAll("[data-pc]").forEach(p => p.addEventListener("click", () => openPC(+p.dataset.pc)));
}
function closeSlab() { $("slabModal").classList.add("hidden"); }
$("closeSlabBtn").addEventListener("click", closeSlab);
$("slabModal").addEventListener("click", e => { if (e.target.id === "slabModal") closeSlab(); });

function specsHTML(s) {
    let h = "";
    SPEC_GROUPS.forEach(g => {
        const filled = g.items.filter(([k]) => s && s[k]);
        if (!filled.length) return;
        h += `<div class="spec-group"><h4>${esc(g.title)}</h4><div class="spec-list">` +
            filled.map(([k, label]) => `<div class="spec-item"><span>${esc(label)}</span><b>${esc(s[k])}</b></div>`).join("") + `</div></div>`;
    });
    return h;
}
const specsFor = (labId, pc) => specs[labId + "-" + pc] || null;

function openPC(n) { currentPC = n; $("pcModal").classList.remove("hidden"); renderPCModal(); }
function renderPCModal() {
    const list = pcReports(selectedLab, currentPC);
    const open = list.filter(isOpen).sort(newest), done = list.filter(r => r.status === "Resolved").sort(newest);
    $("modalTitle").textContent = `${labName(selectedLab)} / ${pcName(currentPC)}`;
    $("modalStatus").innerHTML = open.length ? '<span class="badge red">NOT FIXED</span>' : '<span class="badge green">FIXED</span>';
    let html = open.length ? open.map(r => `<div class="report-card">
            <b>${esc(r.type)}</b> ${prioBadge(r.priority)} ${badge(r.status)}
            <p>${esc(r.desc)}</p>
            <p style="color:var(--muted)">${esc(r.id)} · ${esc(r.by || "User")} · ${esc(fmtDate(r))}</p>
            <p style="color:var(--muted)">Assigned to: <b>${esc(r.assignedName || "Not assigned yet")}</b>${isMine(r) ? ' <span class="you">YOU</span>' : ""}</p>
            <div class="act">${detailsBtn(r, isMine(r) && !iNoted(r) ? "Verify" : "")}</div></div>`).join("")
        : `<div class="notice" style="margin-top:8px">No active problem for this computer.</div>`;
    const sp = specsHTML(specsFor(selectedLab, currentPC));
    html += `<div class="spec-title">Hardware on record</div>` + (sp || `<div class="notice" style="margin-top:8px">No specifications recorded for this computer yet.</div>`);
    if (done.length) html += `<p style="margin-top:16px"><b>Repair history</b> (${done.length})</p>` + done.slice(0, 5).map(r =>
        `<div class="hist"><span>${esc(r.type)} · ${esc(r.id)}</span><span>${esc(r.resolvedAt ? new Date(r.resolvedAt).toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" }) : fmtDate(r))}${r.fixedBy ? " · " + esc(r.fixedBy) : ""}</span></div>`).join("");
    $("modalBody").innerHTML = html;
}
function closePC() { $("pcModal").classList.add("hidden"); currentPC = null; }
$("closeModalBtn").addEventListener("click", closePC);
$("pcModal").addEventListener("click", e => { if (e.target.id === "pcModal") closePC(); });

/* ================= REPORT DETAILS + VERIFICATION NOTES ================= */
function openReport(uid) { reportUid = uid; $("reportModal").classList.remove("hidden"); renderReportModal(); }
function renderReportModal() {
    const r = findR(reportUid);
    if (!r) { closeReport(); return; }
    const labId = labIdOf(r), pcn = pcNum(r);
    const draftTxt = $("noteText") ? $("noteText").value : "", draftSel = $("noteFinding") ? $("noteFinding").value : "";
    const notes = notesOf(r);
    const others = all.filter(x => x !== r && labIdOf(x) === labId && pcNum(x) === pcn).sort(newest);
    const same = others.filter(x => x.type === r.type).length;
    const byRep = all.filter(x => reporterOf(x) === reporterOf(r));

    $("reportTitle").textContent = `${r.id} · ${reportLab(r)} / ${r.pc}`;
    let h = `<div class="chips" style="margin-bottom:10px">${badge(r.status)} ${prioBadge(r.priority)}${isMine(r) ? ' <span class="you">ASSIGNED TO YOU</span>' : ""}</div>
        <div class="spec-list">
            <div class="spec-item"><span>Problem</span><b>${esc(r.type)}</b></div>
            <div class="spec-item"><span>Reported by</span><b>${esc(r.by || "User")} (${esc(reporterOf(r))})${r.userType ? " · " + esc(r.userType) : ""}</b></div>
            <div class="spec-item"><span>Reported</span><b>${esc(fmtDate(r))}</b></div>
            <div class="spec-item"><span>Assigned to</span><b>${esc(r.assignedName || "Not assigned yet")}</b></div>
            ${r.startedAt ? `<div class="spec-item"><span>Repair started</span><b>${esc(fmtIso(r.startedAt))}</b></div>` : ""}
            ${r.status === "Resolved" ? `<div class="spec-item"><span>Fixed by</span><b>${esc(r.fixedBy || "-")}</b></div>` : ""}
        </div>
        <div class="spec-item" style="margin-top:8px"><span>Description</span><b>${esc(r.desc || "-")}</b>${r.origDesc ? `<span style="margin-top:6px">Original wording (before AI help): ${esc(r.origDesc)}</span>` : ""}</div>`;

    // Things that help decide whether the report is accurate
    h += `<div class="spec-title">Check this report</div>`;
    h += `<div class="notice ${same ? "warn" : ""}" style="margin-top:6px">${same
        ? `This computer already had <b>${same}</b> earlier ${esc(r.type)} report${same === 1 ? "" : "s"}. Look for a repeating fault.`
        : others.length ? `This computer has ${others.length} other report${others.length === 1 ? "" : "s"} on record, none for the same problem type.` : "No other reports on record for this computer."}
        <br>${esc(r.by || "This reporter")} has submitted ${byRep.length} report${byRep.length === 1 ? "" : "s"} in total.</div>`;
    if (others.length) h += `<div style="margin-top:8px">` + others.slice(0, 4).map(x =>
        `<div class="hist"><span>${esc(x.id)} · ${esc(x.type)}</span><span>${badge(x.status)} ${esc(fmtDate(x))}</span></div>`).join("") + `</div>`;
    const sp = specsHTML(specsFor(labId, pcn));
    h += `<div class="spec-title">Hardware on record (${esc(r.pc)})</div>` + (sp || `<div class="notice" style="margin-top:6px">No specifications recorded yet. If the admin has the serial numbers, they can add them.</div>`);

    // Notes
    h += `<div class="cmt-title">Verification notes</div>
        <p class="helper" style="margin:2px 0 0">Internal: only the admin and personnel can read these. The reporter cannot.</p>`;
    h += notes.length ? notes.map(c => `<div class="cmt ${c.byId === ME ? "mine" : ""}"><small><b>${esc(c.by)}</b>${c.byId === ME ? " (you)" : ""} · ${c.role === "admin" ? "Admin" : "Personnel"} · ${esc(fmtIso(c.at))}</small>${c.verdict ? `<span class="badge ${findingColor(c.verdict)}" style="margin-right:6px">${esc(c.verdict)}</span>` : ""}${esc(c.text)}</div>`).join("")
        : `<div class="empty" style="padding:14px">No notes yet.</div>`;
    h += `<label class="field">Your finding
            <select class="select" id="noteFinding">${FINDINGS.map(f => `<option value="${esc(f[0])}">${esc(f[2])}</option>`).join("")}</select>
        </label>
        <label class="field">Add a note
            <textarea class="textarea" id="noteText" rows="3" maxlength="500" placeholder="What did you check and what did you find? e.g. Mouse cable was cut near the plug; the USB port works fine."></textarea>
        </label>
        <div class="act" style="margin-top:10px"><button class="btn btn-primary" data-act="addnote">Add Note</button></div>`;
    $("reportBody").innerHTML = h;
    $("noteText").value = draftTxt;
    if (draftSel) $("noteFinding").value = draftSel;
}
function closeReport() { $("reportModal").classList.add("hidden"); reportUid = null; }
$("closeReportBtn").addEventListener("click", closeReport);
$("reportModal").addEventListener("click", e => { if (e.target.id === "reportModal") closeReport(); });

/* Adds a note by re-reading the stored report first, so admin changes made meanwhile (status, assignee) are never overwritten. */
function addNote() {
    const r = findR(reportUid), text = ($("noteText").value || "").trim(), finding = $("noteFinding").value;
    if (!r) return;
    if (!text) { toast("Write what you found first."); return; }
    const stored = readJSON(r._key, null);
    const target = Array.isArray(stored) ? stored.find(x => String(x.id) === String(r.id)) : null;
    if (!target) { toast("That report no longer exists."); refresh(); return; }
    const note = { id: "C" + Date.now().toString(36), by: myName, byId: ME, role: "technician", verdict: finding, text, at: new Date().toISOString() };
    target.staffComments = (target.staffComments || []).concat(note);
    writeJSON(r._key, stored);
    pushNotif("admin", `${myName} added a note on ${r.id} (${reportLab(r)} ${r.pc}): ${finding}.`, r);
    $("noteText").value = "";
    refresh();
    toast("Note added. The admin can see it now.");
}

/* ================= NOTIFICATIONS ================= */
let lastUnread = -1;
function renderNotifs() {
    const mine = myNotifs(), unread = mine.filter(n => !n.read).length;
    const b = $("notifBadge");
    b.textContent = unread > 99 ? "99+" : unread; b.classList.toggle("hidden", !unread);
    $("markAllBtn").disabled = !unread;
    $("notifList").innerHTML = mine.length ? mine.slice(0, 100).map(n => `<div class="notif ${n.read ? "read" : "unread"}" data-act="opennotif" data-nid="${esc(n.id)}">
        <span class="dot"></span><div><div>${esc(n.text)}</div><span class="sub">${esc(fmtIso(n.at))}</span></div></div>`).join("")
        : `<div class="empty">No notifications yet.</div>`;
    if (lastUnread >= 0 && unread > lastUnread) toast(`${unread - lastUnread} new notification${unread - lastUnread === 1 ? "" : "s"}`);
    lastUnread = unread;
}
function openNotif(nid) {
    const n = notifs.find(x => x.id === nid); if (!n) return;
    markNotifsRead(new Set([nid])); loadNotifs(); renderNotifs();
    if (n.uid && findR(n.uid)) openReport(n.uid); else toast("That report is no longer available.");
}
$("markAllBtn").addEventListener("click", () => {
    markNotifsRead(new Set(myNotifs().filter(n => !n.read).map(n => n.id))); loadNotifs(); renderNotifs();
});

document.addEventListener("keydown", e => {
    if (e.key !== "Escape") return;
    for (const [id, fn] of [["reportModal", closeReport], ["pcModal", closePC], ["slabModal", closeSlab]])
        if (!$(id).classList.contains("hidden")) { fn(); break; }
});

/* ================= REFRESH ================= */
function refresh() {
    loadLabs(); loadStaff(); loadSpecs(); loadAll(); loadNotifs();
    // an account that was disabled or deleted by the admin is signed out
    const me = staff.find(s => s.id === ME);
    if (!me || me.active === false) { sessionStorage.removeItem("clmrms_admin"); location.replace("login.php"); return; }
    renderStats(); renderTasks(); renderIncoming(); renderLabs(); renderMine(); renderFilters(); renderReports(); renderNotifs();
    if (!$("slabModal").classList.contains("hidden")) renderSlabModal();
    if (!$("pcModal").classList.contains("hidden") && currentPC) renderPCModal();
    if (!$("reportModal").classList.contains("hidden")) renderReportModal();
}
window.addEventListener("storage", e => {
    if (e.key && [PREFIX, LABS_KEY, STAFF_KEY, NOTIF_KEY, SPEC_KEY].some(k => e.key.startsWith(k))) refresh();
});
window.addEventListener("focus", () => { if (AUTH_OK) refresh(); });

if (!AUTH_OK) location.replace("login.php");
else refresh();
</script>
</body>
</html>
