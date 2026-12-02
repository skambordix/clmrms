<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <script src="../assets/js/blueprints.js"></script>
    <script src="../assets/js/rooms.js"></script>
    <style>
        .sidebar nav a{cursor:pointer}
        .btn-sm{padding:7px 10px;font-size:12px}
        .pc.progress{background:#fff3da;color:#b56b00;border-color:#f7d99a}
        .pc.current{outline:3px solid rgba(22,93,255,.25)}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
        .filters .input{max-width:280px}.filters .select{max-width:170px}
        .empty{text-align:center;color:var(--muted);padding:26px 12px;font-size:14px}
        .sub{display:block;color:var(--muted);font-size:12px;margin-top:2px}
        .act{display:flex;gap:6px;flex-wrap:wrap}
        .report-card{border:1px solid var(--line);border-radius:12px;padding:14px;margin-top:12px;font-size:13px;background:#fafbfc}
        .report-card p{margin:6px 0}
        .modal-card{max-height:90vh;overflow:auto}
        .ai-output{white-space:pre-wrap;font-family:Consolas,Menlo,monospace;font-size:13px;line-height:1.6;background:#f8fafc;border:1px solid var(--line);border-radius:12px;padding:18px;margin-top:16px}
        .lab-card.active-lab{border-color:var(--blue);box-shadow:0 0 0 3px rgba(22,93,255,.12)}
        .lab-meta{font-size:12px;color:var(--muted);margin:-4px 0 10px}
        .toast{position:fixed;right:20px;bottom:20px;background:var(--navy);color:#fff;padding:14px 18px;border-radius:12px;box-shadow:var(--shadow);font-size:14px;z-index:90}

        /* Role gating */
        .tech-only{display:none}
        .is-tech .tech-only{display:block}
        .is-tech .admin-only{display:none!important}

        /* Modals stacking */
        #slabModal{z-index:40}
        #pcModal{z-index:45}
        #reportModal{z-index:50}
        #labModal,#assignModal{z-index:55}
        .modal-card.slab-card{width:min(960px,94vw);max-width:960px}
        .modal-card.pc-card{width:min(720px,94vw);max-width:720px}
        .modal-card.rep-card{width:min(720px,94vw);max-width:720px}
        .modal-card.sm-card{width:min(460px,94vw);max-width:460px}
        .slab-summary{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:4px 0 14px}
        .slab-legend{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}

        /* Room layout (matches the lab floor plan sketch) */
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

        /* Hardware specifications / detail grids */
        .spec-head{display:flex;justify-content:space-between;align-items:center;margin-top:22px;gap:10px}
        .spec-group{margin-top:14px}
        .spec-group h4{margin:0 0 8px;font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
        .spec-list{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .spec-item{border:1px solid var(--line);border-radius:10px;padding:9px 12px;background:#fafbfc;font-size:13px;min-width:0}
        .spec-item span{display:block;font-size:11px;color:var(--muted);margin-bottom:2px}
        .spec-item b{word-break:break-word;font-weight:600}
        .spec-field{display:block;font-size:12px;color:var(--muted)}
        .spec-field .input{margin-top:4px;width:100%;box-sizing:border-box}
        .spec-note{font-size:12px;color:var(--muted);margin-top:10px}
        @media(max-width:560px){.spec-list{grid-template-columns:1fr}}

        /* Forms */
        .field{display:block;font-size:12px;color:var(--muted);margin-top:12px}
        .field .input,.field .select{width:100%;box-sizing:border-box;margin-top:4px}
        .field textarea.input{resize:vertical;font-family:inherit}
        .form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;align-items:end}
        .form-grid .field{margin-top:0}
        .form-err{color:#c0262d;font-size:13px;min-height:18px;margin-top:8px}
        .check{display:flex;gap:8px;align-items:center;font-size:13px;margin-top:12px}

        /* Comments */
        .cmt{border:1px solid var(--line);border-radius:10px;padding:10px 12px;margin-top:8px;font-size:13px;background:#fff}
        .cmt small{color:var(--muted);display:block;margin-bottom:4px}
        .cmt-title{margin-top:22px;font-weight:700}

        /* Notifications */
        .nav-badge{display:inline-block;min-width:18px;padding:1px 6px;border-radius:999px;background:#e5484d;color:#fff;font-size:11px;font-weight:700;text-align:center;margin-left:8px}
        .nav-badge.hidden{display:none!important}
        .notif{display:flex;gap:12px;align-items:flex-start;padding:12px 14px;border:1px solid var(--line);border-radius:12px;margin-top:10px;cursor:pointer;background:#fff}
        .notif.unread{background:#eef4ff;border-color:#c9dbff}
        .notif .dot{width:9px;height:9px;border-radius:50%;background:var(--blue);margin-top:5px;flex:none}
        .notif.read .dot{background:transparent}

        @media print{.sidebar,.topbar,.no-print{display:none!important}.view:not(#view-ai){display:none!important}.app-shell{display:block}.main{padding:0}}
    </style>
</head>
<body>
<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">C</div>
            <div><h2>CLMRMS</h2><small id="portalLabel">Admin Portal</small></div>
        </div>

        <nav>
            <a class="active" data-view="dashboard">Dashboard</a>
            <a data-view="labs">Rooms</a>
            <a data-view="reporters">Reporters</a>
            <a data-view="reports">Reports</a>
            <a data-view="notifs">Notifications<span class="nav-badge hidden" id="notifBadge">0</span></a>
            <a data-view="staff" class="admin-only">Personnel</a>
            <a data-view="ai" class="admin-only">AI Report</a>
            <a id="logoutLink" href="login.php">Logout</a>
        </nav>

        <div class="profile-mini">
            <strong id="adminName">Admin Tech</strong><br>
            <span id="roleLabel">Administrator / Technical</span><br>
            <span style="color:#7ee2a8;">● Online</span>
        </div>
    </aside>

    <main class="main">

        <!-- ================= DASHBOARD ================= -->
        <section id="view-dashboard" class="view">
            <div class="topbar">
                <div>
                    <h1>Admin / Technical Dashboard</h1>
                    <p>Overview of all laboratories and computer sets.</p>
                </div>
                <div class="top-actions">
                    <span class="badge blue" id="slabBadge">0 Rooms</span>
                    <span class="badge green" id="pcBadge">225 Computers</span>
                    <span class="badge amber" id="openBadge">0 open reports</span>
                </div>
            </div>

            <section class="stats">
                <div class="card stat-card"><h3>Total Rooms</h3><strong id="totalLabs">5</strong></div>
                <div class="card stat-card"><h3>Total Computer Sets</h3><strong id="totalPCs">225</strong></div>
                <div class="card stat-card"><h3>Not Fixed</h3><strong id="badTotal">0</strong></div>
                <div class="card stat-card"><h3>Fixed</h3><strong id="goodTotal">225</strong></div>
            </section>

            <section class="card">
                <div class="section-title">
                    <h2>Rooms Overview</h2>
                    <div class="toolbar">
                        <span class="helper">Grouped by building and type. Click View Slab to see the computers.</span>
                        <button class="btn btn-primary btn-sm admin-only" data-act="addlab">+ Add Slab / Room</button>
                    </div>
                </div>
                <div id="labCardsDash"></div>
            </section>

            <div class="grid-2" style="margin-top:18px">
                <section class="card">
                    <div class="section-title">
                        <h2>Recent Reports</h2>
                        <button class="btn btn-light btn-sm" data-goto="reports">View all</button>
                    </div>
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>ID</th><th>Location</th><th>PC</th><th>Problem</th><th>Status</th><th>Reported</th></tr></thead>
                            <tbody id="recentBody"></tbody>
                        </table>
                    </div>
                </section>

                <section class="card admin-only">
                    <div class="section-title"><h2>AI Report Generator</h2></div>
                    <p class="helper">The summary becomes available when all laboratories are fully fixed.</p>
                    <div class="notice"><b>Current Status:</b> <span id="aiStatusDash"></span></div>
                    <button class="btn btn-primary btn-block" style="margin-top:14px" data-goto="ai">Open AI Report</button>
                </section>

                <section class="card tech-only">
                    <div class="section-title"><h2>My Assignments</h2></div>
                    <p class="helper">You can view reports and add comments to help verify them. Assigning and repair status are handled by the administrator.</p>
                    <div class="notice"><b>Open reports assigned to you:</b> <span id="myAssignCount">0</span></div>
                    <button class="btn btn-primary btn-block" style="margin-top:14px" data-act="myassign">View my assignments</button>
                </section>
            </div>
        </section>

        <!-- ================= LABORATORIES ================= -->
        <section id="view-labs" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Rooms</h1>
                    <p>Click View Slab to open its computers, then click a computer to review its reports and specifications.</p>
                </div>
                <div class="top-actions admin-only">
                    <button class="btn btn-primary" data-act="addlab">+ Add Slab / Room</button>
                </div>
            </div>

            <section class="card">
                <div id="labCardsLabs"></div>
            </section>
        </section>

        <!-- ================= REPORTS ================= -->
        <section id="view-reports" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Reports</h1>
                    <p id="reportsSub">Review hardware reports from students and employees, assign repairs and update status.</p>
                </div>
            </div>

            <section class="card">
                <div class="filters">
                    <input class="input" id="searchBox" placeholder="Search ID, PC, problem, reporter, or assignee...">
                    <select class="select" id="statusFilter">
                        <option value="">All Status</option>
                        <option>Pending</option><option>In Progress</option><option>Resolved</option><option>Cancelled</option>
                    </select>
                    <select class="select" id="bldgFilter"></select>
                    <select class="select" id="catFilter"><option value="">All Room Types</option><option value="laboratory">Laboratory</option><option value="library">Library</option><option value="office">Office</option></select>
                    <select class="select" id="labFilter"></select>
                    <select class="select" id="typeFilter">
                        <option value="">All Problems</option>
                        <option>Monitor</option><option>Mouse</option><option>Keyboard</option><option>HDMI Cable</option>
                        <option>System Unit</option><option>Power Cable</option><option>Network Cable</option><option>Other Hardware</option>
                    </select>
                    <select class="select" id="assignFilter"></select>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>ID</th><th>Reporter</th><th>Location</th><th>PC</th><th>Problem</th><th>Urgency</th><th>Status</th><th>Assigned To</th><th>Reported</th><th>Action</th></tr>
                        </thead>
                        <tbody id="reportsBody"></tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- ================= REPORTERS ================= -->
        <section id="view-reporters" class="view hidden">
            <div class="topbar"><div><h1>Reporters</h1><p>Who has been reporting, and from which building and room.</p></div></div>
            <section class="card">
                <div class="filters">
                    <input class="input" id="repSearch" placeholder="Search name or ID...">
                    <select class="select" id="repBldg"></select>
                    <select class="select" id="repCat"><option value="">All Room Types</option><option value="laboratory">Laboratory</option><option value="library">Library</option><option value="office">Office</option></select>
                </div>
                <div class="table-wrap"><table class="table">
                    <thead><tr><th>Reporter</th><th>Type</th><th>Reports</th><th>Open</th><th>Last report</th><th>Reported from</th><th></th></tr></thead>
                    <tbody id="repBody"></tbody></table></div>
            </section>
        </section>

        <!-- ================= NOTIFICATIONS ================= -->
        <section id="view-notifs" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Notifications</h1>
                    <p id="notifSub">New reports, assignments and comments appear here.</p>
                </div>
                <div class="top-actions">
                    <button class="btn btn-light" id="markAllBtn">Mark all as read</button>
                </div>
            </div>
            <section class="card">
                <div id="notifList"></div>
            </section>
        </section>

        <!-- ================= PERSONNEL (admin only) ================= -->
        <section id="view-staff" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>Personnel</h1>
                    <p>Create accounts for personnel who verify and fix reported problems.</p>
                </div>
            </div>

            <section class="card">
                <div class="section-title"><h2>Create Personnel Account</h2></div>
                <p class="helper">Technicians sign in at <b>/staff/login.php</b> (view and comment only). Directors sign in at <b>/director/login.php</b> and can only view everything; they cannot comment or change anything.</p>
                <div class="form-grid" style="margin-top:12px">
                    <label class="field">Role<select class="select" id="staffRole"><option value="technician">Technician (verifies and comments)</option><option value="director">Director (read-only view)</option></select></label>
                    <label class="field">Full name<input class="input" id="staffName" placeholder="e.g. Juan Dela Cruz" maxlength="60"></label>
                    <label class="field">Username<input class="input" id="staffUser" placeholder="e.g. jdelacruz" maxlength="20" autocomplete="off"></label>
                    <label class="field">Password<input class="input" id="staffPass" type="text" placeholder="At least 6 characters" autocomplete="off"></label>
                    <button class="btn btn-primary" id="createStaffBtn">Create Account</button>
                </div>
                <div class="form-err" id="staffErr"></div>
            </section>

            <section class="card" style="margin-top:18px">
                <div class="section-title"><h2>Personnel Accounts</h2></div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Name</th><th>Role</th><th>Username</th><th>Status</th><th>Open</th><th>Fixed</th><th>Created</th><th>Action</th></tr></thead>
                        <tbody id="staffBody"></tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- ================= AI REPORT ================= -->
        <section id="view-ai" class="view hidden">
            <div class="topbar">
                <div>
                    <h1>AI Report</h1>
                    <p>Consolidated maintenance summary for all laboratories.</p>
                </div>
            </div>

            <section class="card">
                <div class="notice"><b>Current Status:</b> <span id="aiStatus"></span></div>
                <div class="toolbar no-print" style="margin-top:14px">
                    <button class="btn btn-primary" id="genBtn">Generate AI Report</button>
                    <button class="btn btn-light hidden" id="copyBtn">Copy</button>
                    <button class="btn btn-light hidden" id="printBtn">Print</button>
                </div>
                <div id="aiOutput" class="ai-output hidden"></div>
            </section>
        </section>

    </main>
</div>

<!-- SLAB MODAL (opened by every "View Slab" button) -->
<div class="modal hidden" id="slabModal">
    <div class="modal-card slab-card">
        <div class="section-title">
            <h3 id="slabModalTitle" style="margin:0">Slab 1 - 45 Computer Sets</h3>
            <button class="btn btn-light btn-sm" id="closeSlabBtn">Close</button>
        </div>
        <div class="slab-summary" id="slabSummary"></div>
        <div class="slab-legend">
            <span class="badge red">Red = Not Fixed</span>
            <span class="badge amber">Amber = Repair in progress</span>
            <span class="badge green">Green = Fixed</span>
        </div>
        <div class="room" id="computerGrid"></div>
        <p class="helper" style="margin-top:12px">Click a computer to review its reports and specifications.</p>
    </div>
</div>

<!-- PC DETAILS MODAL -->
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

<!-- REPORT DETAILS + COMMENTS MODAL -->
<div class="modal hidden" id="reportModal">
    <div class="modal-card rep-card">
        <div class="section-title">
            <h3 id="reportTitle" style="margin:0">Report</h3>
            <button class="btn btn-light btn-sm" id="closeReportBtn">Close</button>
        </div>
        <div id="reportBody"></div>
    </div>
</div>

<!-- ADD / RENAME SLAB MODAL -->
<div class="modal hidden" id="labModal">
    <div class="modal-card sm-card">
        <div class="section-title">
            <h3 id="labModalTitle" style="margin:0">Add Slab / Room</h3>
            <button class="btn btn-light btn-sm" id="closeLabBtn">Close</button>
        </div>
        <label class="field">Slab / room name<input class="input" id="labName" maxlength="40" placeholder="e.g. Slab 6 or Networking Lab"></label>
        <label class="field">Building<input class="input" id="labBldg" list="bldgList" maxlength="40" placeholder="e.g. Main Building"><datalist id="bldgList"></datalist></label>
        <label class="field">Room type<select class="select" id="labCat"><option value="laboratory">Laboratory</option><option value="library">Library</option><option value="office">Office (cashier, admission, clinic...)</option></select></label>
        <label class="field">Number of computer sets<input class="input" id="labPcs" type="number" min="1" max="120" value="45"></label>
        <p class="helper" style="margin-top:10px">Renaming keeps all existing reports and specifications attached to this room.</p>
        <div class="form-err" id="labErr"></div>
        <div class="act" style="margin-top:8px">
            <button class="btn btn-primary" id="labSaveBtn">Save</button>
            <button class="btn btn-light" id="labCancelBtn">Cancel</button>
        </div>
    </div>
</div>

<!-- ASSIGN / START REPAIR MODAL -->
<div class="modal hidden" id="assignModal">
    <div class="modal-card sm-card">
        <div class="section-title">
            <h3 id="assignTitle" style="margin:0">Assign Repair</h3>
            <button class="btn btn-light btn-sm" id="closeAssignBtn">Close</button>
        </div>
        <div class="report-card" id="assignInfo" style="margin-top:0"></div>
        <label class="field">Who will fix this?
            <select class="select" id="assignSelect"></select>
        </label>
        <div class="helper" id="assignHint" style="margin-top:8px"></div>
        <label class="check" id="assignStartWrap"><input type="checkbox" id="assignStart"> Mark this report as In Progress</label>
        <p class="helper" style="margin-top:10px">The reporter will be able to see who is handling their report.</p>
        <div class="act" style="margin-top:14px">
            <button class="btn btn-primary" id="assignConfirmBtn">Confirm</button>
            <button class="btn btn-light" id="assignCancelBtn">Cancel</button>
        </div>
    </div>
</div>

<script>
/* ================= SESSION / ROLE =================
   Admin login sets sessionStorage "clmrms_admin" = { username }.
   Personnel login (staff/login.php) sets { username, name, role: "technician", staffId }.
   Technicians get a view + comment only dashboard. (Front-end only: real enforcement needs a backend.) */
function getSession() { try { return JSON.parse(sessionStorage.getItem("clmrms_admin")) || {}; } catch (e) { return {}; } }
const SESSION = getSession();
const ROLE = SESSION.role === "technician" ? "technician" : "admin";
const IS_ADMIN = ROLE === "admin";
const myName = IS_ADMIN ? (SESSION.username || "Admin") : (SESSION.name || SESSION.username || "Personnel");
if (!SESSION.username) { location.replace("login.php"); } // not signed in
if (!IS_ADMIN) { location.replace("../staff/dashboard.php"); } // personnel have their own dashboard
if (!IS_ADMIN) document.body.classList.add("is-tech");

/* ================= DATA LAYER =================
   Reads every user's saved reports (clmrms_reports_<schoolId>) so admin and
   user dashboards share the same data. Replace with backend/database calls later. */
const PREFIX = "clmrms_reports_";
const LABS_KEY = "clmrms_labs", STAFF_KEY = "clmrms_staff", NOTIF_KEY = "clmrms_notifs", KNOWN_KEY = "clmrms_notif_known", SPEC_KEY = "clmrms_specs";
let all = [], labs = [], staff = [], notifs = [], specs = {};
let selectedLab = 1, currentPC = null, editingSpec = false;

function readJSON(key, fallback) {
    try { const v = JSON.parse(localStorage.getItem(key)); return v == null ? fallback : v; } catch (e) { return fallback; }
}
function writeJSON(key, val) { try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {} }

function loadAll() {
    all = [];
    for (let i = 0; i < localStorage.length; i++) {
        const k = localStorage.key(i);
        if (!k || !k.startsWith(PREFIX)) continue;
        try {
            const arr = JSON.parse(localStorage.getItem(k));
            if (Array.isArray(arr)) arr.forEach(r => all.push({ ...r, _key: k }));
        } catch (e) {}
    }
}
/* Writes only the given reports back, merged into whatever is currently stored,
   so reports submitted by users after this page loaded are not lost. */
function persistReports(list) {
    const byKey = {};
    list.forEach(r => (byKey[r._key] = byKey[r._key] || []).push(r));
    Object.entries(byKey).forEach(([key, rs]) => {
        const stored = readJSON(key, null);
        const clean = r => { const { _key, ...c } = r; return c; };
        const map = new Map(rs.map(r => [String(r.id), clean(r)]));
        const out = Array.isArray(stored) ? stored.map(s => map.get(String(s.id)) || s) : rs.map(clean);
        writeJSON(key, out);
    });
}

/* ---- Labs (slabs / rooms) ---- */
function loadLabs() { labs = CLM.loadRooms(); }
const saveLabs = () => CLM.saveRooms(labs);
const roomOf = r => labById(labIdOf(r));
const bldgOf = r => (roomOf(r) || {}).building || "-";
const catOf = r => (roomOf(r) || {}).category || "";
const labById = id => labs.find(l => l.id === id);
const labName = id => (labById(id) || {}).name || "Unknown lab";
const labPcs = id => (labById(id) || {}).pcs || 0;
const totalPCs = () => labs.reduce((n, l) => n + l.pcs, 0);
/* Which lab does a report belong to? Uses labId when present, then the current name,
   then a former name (after a rename), then legacy "Slab N". */
function labIdOf(r) { return CLM.roomIdOf(labs, r); }

/* ---- Personnel accounts ---- */
const loadStaff = () => { const a = readJSON(STAFF_KEY, []); staff = Array.isArray(a) ? a : []; };
const saveStaff = () => writeJSON(STAFF_KEY, staff);
const isTech = s => s.role !== "director";
const activeStaff = () => staff.filter(s => s.active !== false && isTech(s));

/* ---- Hardware specs ---- */
const specId = (lab, pc) => lab + "-" + pc;
const loadSpecs = () => { specs = readJSON(SPEC_KEY, {}) || {}; };
const SPEC_GROUPS = CLM.SPEC_GROUPS;

/* ---- Notifications ----
   { id, to: "admin" | "staff:<id>" | "user:<schoolId>", text, reportId, uid, at, read } */
const loadNotifs = () => { const a = readJSON(NOTIF_KEY, []); notifs = Array.isArray(a) ? a : []; };
function pushNotif(to, text, r) {
    const arr = readJSON(NOTIF_KEY, []);
    arr.unshift({ id: "N" + Date.now().toString(36) + Math.random().toString(36).slice(2, 6), to, text, reportId: r ? r.id : null, uid: r ? uidOf(r) : null, at: new Date().toISOString(), read: false });
    writeJSON(NOTIF_KEY, arr.slice(0, 400));
    notifs = arr;
}
function markNotifsRead(ids) {
    const arr = readJSON(NOTIF_KEY, []);
    arr.forEach(n => { if (ids.has(n.id)) n.read = true; });
    writeJSON(NOTIF_KEY, arr);
    notifs = arr;
}
const myTarget = () => IS_ADMIN ? "admin" : "staff:" + SESSION.staffId;
const myNotifs = () => notifs.filter(n => n.to === myTarget()).sort((a, b) => Date.parse(b.at) - Date.parse(a.at));
const notifyUser = (r, text) => pushNotif("user:" + (r.schoolId || r._key.slice(PREFIX.length)), text, r);

/* Creates notifications for reports this browser has not seen yet (first run only records a baseline). */
function syncNewReports() {
    const known = readJSON(KNOWN_KEY, null);
    const first = !Array.isArray(known);
    const set = new Set(first ? [] : known);
    const fresh = all.filter(r => !set.has(uidOf(r)));
    if (!fresh.length && !first) return;
    all.forEach(r => set.add(uidOf(r)));
    writeJSON(KNOWN_KEY, [...set]);
    if (first) return;
    fresh.forEach(r => {
        const text = `New report ${r.id}: ${r.type} on ${labName(labIdOf(r))} ${r.pc}${r.by ? " (by " + r.by + ")" : ""}`;
        pushNotif("admin", text, r);
        activeStaff().forEach(s => pushNotif("staff:" + s.id, text, r));
    });
}

/* ================= HELPERS ================= */
const $ = id => document.getElementById(id);
const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const uidOf = r => r._key + "|" + r.id;
const findR = uid => all.find(x => uidOf(x) === uid);
const pcNum = r => parseInt(String(r.pc).replace(/\D/g, ""), 10);
const pcName = n => "PC-" + String(n).padStart(2, "0");
const isOpen = r => r.status === "Pending" || r.status === "In Progress";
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
const reporter = r => `${r.by ? esc(r.by) : "User"}<span class="sub">${esc(r.schoolId || r._key.slice(PREFIX.length))}</span>`;
const reportLab = r => { const id = labIdOf(r); return Number.isNaN(id) ? String(r.lab || "-") : labName(id); };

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
function pcReports(lab, pc) { return all.filter(r => labIdOf(r) === lab && pcNum(r) === pc); }

/* ================= NAVIGATION ================= */
function showView(name) {
    if (!IS_ADMIN && (name === "staff" || name === "ai")) name = "dashboard";
    document.querySelectorAll(".view").forEach(v => v.classList.add("hidden"));
    $("view-" + name).classList.remove("hidden");
    document.querySelectorAll(".sidebar nav a[data-view]").forEach(a => a.classList.toggle("active", a.dataset.view === name));
    window.scrollTo(0, 0);
}
document.querySelectorAll("[data-view]").forEach(a => a.addEventListener("click", () => showView(a.dataset.view)));
document.querySelectorAll("[data-goto]").forEach(b => b.addEventListener("click", () => showView(b.dataset.goto)));
$("logoutLink").addEventListener("click", () => sessionStorage.removeItem("clmrms_admin"));
$("adminName").textContent = myName;
if (!IS_ADMIN) {
    $("logoutLink").setAttribute("href", "../staff/login.php");
    $("roleLabel").textContent = "Assigned Personnel";
    $("portalLabel").textContent = "Personnel Portal";
    $("reportsSub").textContent = "View reports from students and employees and add comments to help verify them.";
}

/* ================= REPAIR ACTIONS (admin) ================= */
let assignUid = null;
function openAssign(uid, startNow) {
    if (!IS_ADMIN) return;
    const r = findR(uid); if (!r) return;
    assignUid = uid;
    const act = activeStaff();
    $("assignTitle").textContent = r.status === "Pending" ? "Start Repair" : "Reassign Repair";
    $("assignInfo").innerHTML = `<b>${esc(r.id)}</b> · ${esc(reportLab(r))} / ${esc(r.pc)} · ${esc(r.type)}<span class="sub">${esc(r.desc)}</span>`;
    $("assignSelect").innerHTML = `<option value="">Select who will fix this…</option>` +
        act.map(s => `<option value="${esc(s.id)}">${esc(s.name)} (${esc(s.username)})</option>`).join("") +
        `<option value="admin">Myself (${esc(myName)})</option>`;
    $("assignSelect").value = r.assignedTo || "";
    $("assignHint").textContent = act.length ? "" : "No personnel accounts yet. Create one in the Personnel page, or assign it to yourself.";
    $("assignStartWrap").classList.toggle("hidden", r.status !== "Pending");
    $("assignStart").checked = startNow;
    $("assignModal").classList.remove("hidden");
}
function closeAssign() { $("assignModal").classList.add("hidden"); assignUid = null; }
function assignReport(r, who, startNow) {
    const s = who === "admin" ? { id: "admin", name: myName } : staff.find(x => x.id === who);
    if (!s) { toast("That person no longer exists."); return; }
    const now = new Date().toISOString();
    const changed = r.assignedTo !== s.id;
    r.assignedTo = s.id; r.assignedName = s.name; r.assignedAt = now; r.updatedAt = now;
    const starting = startNow && r.status === "Pending";
    if (starting) { r.status = "In Progress"; r.startedAt = now; }
    persistReports([r]);
    const where = `${reportLab(r)} ${r.pc}`;
    if (s.id !== "admin" && changed) pushNotif("staff:" + s.id, `You were assigned to ${r.id}: ${r.type} on ${where}.`, r);
    if (starting || r.status === "In Progress") notifyUser(r, `Your report ${r.id} (${where}) is now being repaired by ${s.name}.`);
    else if (changed) notifyUser(r, `${s.name} was assigned to your report ${r.id} (${where}).`);
    closeAssign();
    refresh();
    toast(`${r.id} assigned to ${s.name}${starting ? " and marked In Progress" : ""}.`);
}
$("assignConfirmBtn").addEventListener("click", () => {
    const r = findR(assignUid); if (!r) return closeAssign();
    const v = $("assignSelect").value;
    if (!v) { toast("Please select who will fix this."); return; }
    assignReport(r, v, r.status === "Pending" && $("assignStart").checked);
});
$("assignCancelBtn").addEventListener("click", closeAssign);
$("closeAssignBtn").addEventListener("click", closeAssign);
$("assignModal").addEventListener("click", e => { if (e.target.id === "assignModal") closeAssign(); });

function resolveReport(r, now) {
    r.status = "Resolved"; r.updatedAt = now; r.resolvedAt = now;
    r.fixedBy = r.assignedName || myName;
    notifyUser(r, `Your report ${r.id} (${reportLab(r)} ${r.pc}) has been fixed by ${r.fixedBy}.`);
}
function markFixed(uid) {
    if (!IS_ADMIN) return;
    const r = findR(uid); if (!r) return;
    resolveReport(r, new Date().toISOString());
    persistReports([r]);
    refresh();
    toast(`${r.id} marked Resolved.`);
}
function fixWholePC() {
    if (!IS_ADMIN) return;
    const open = pcReports(selectedLab, currentPC).filter(isOpen);
    if (!open.length || !confirm(`Mark all ${open.length} open report(s) for ${pcName(currentPC)} as Resolved?`)) return;
    const now = new Date().toISOString();
    open.forEach(r => resolveReport(r, now));
    persistReports(open);
    refresh();
    toast(`${labName(selectedLab)} ${pcName(currentPC)} marked FIXED.`);
}

/* ================= COMMENTS (admin + personnel) ================= */
function addComment(uid, text) {
    const r = findR(uid); text = (text || "").trim();
    if (!r || !text) { toast("Write a comment first."); return; }
    const c = { id: "C" + Date.now().toString(36), by: myName, byId: IS_ADMIN ? "admin" : SESSION.staffId, role: ROLE, text, at: new Date().toISOString() };
    r.staffComments = (r.staffComments || []).concat(c);
    persistReports([r]);
    if (IS_ADMIN) { if (r.assignedTo && r.assignedTo !== "admin") pushNotif("staff:" + r.assignedTo, `Admin commented on ${r.id}.`, r); }
    else pushNotif("admin", `${myName} commented on ${r.id} (${reportLab(r)} ${r.pc}).`, r);
    $("cmtInput").value = "";
    refresh();
    toast("Comment added.");
}

/* ================= CLICK ROUTER ================= */
document.addEventListener("click", e => {
    const b = e.target.closest("[data-act]");
    if (!b) return;
    const act = b.dataset.act, uid = b.dataset.uid, id = b.dataset.id;
    if (act === "start") openAssign(uid, true);
    else if (act === "reassign") openAssign(uid, false);
    else if (act === "fix") markFixed(uid);
    else if (act === "fixpc") fixWholePC();
    else if (act === "details") openReport(uid);
    else if (act === "addcmt") addComment(reportUid, $("cmtInput").value);
    else if (act === "viewslab") openSlab(+id);
    else if (act === "editlab") openLab(+id);
    else if (act === "addlab") openLab(null);
    else if (act === "specedit") { if (IS_ADMIN) { editingSpec = true; renderPCModal(); } }
    else if (act === "speccancel") { editingSpec = false; renderPCModal(); }
    else if (act === "specsave") saveSpec();
    else if (act === "opennotif") openNotif(b.dataset.nid);
    else if (act === "myassign") { showView("reports"); $("assignFilter").value = SESSION.staffId || ""; renderReports(); }
    else if (act === "repreports") { showView("reports"); $("searchBox").value = id; renderReports(); }
    else if (act === "resetpw") resetStaffPw(id);
    else if (act === "togglestaff") toggleStaff(id);
    else if (act === "delstaff") deleteStaff(id);
});

const detailsBtn = r => {
    const n = (r.staffComments || []).length;
    return `<button class="btn btn-light btn-sm" data-act="details" data-uid="${esc(uidOf(r))}">Details${n ? ` (${n})` : ""}</button>`;
};
const adminBtns = r => {
    if (!IS_ADMIN || !isOpen(r)) return "";
    const u = esc(uidOf(r));
    return (r.status === "Pending"
        ? `<button class="btn btn-light btn-sm" data-act="start" data-uid="${u}">Start Repair</button>`
        : `<button class="btn btn-light btn-sm" data-act="reassign" data-uid="${u}">Reassign</button>`) +
        `<button class="btn btn-primary btn-sm" data-act="fix" data-uid="${u}">Mark Fixed</button>`;
};
const actions = r => `<div class="act">${adminBtns(r)}${detailsBtn(r)}</div>`;

/* ================= RENDER ================= */
function renderStats() {
    let bad = 0;
    labs.forEach(l => bad += openPCs(l.id).size);
    const openReports = all.filter(isOpen).length, pcs = totalPCs();
    $("badTotal").textContent = bad;
    $("goodTotal").textContent = pcs - bad;
    $("totalLabs").textContent = labs.length;
    $("totalPCs").textContent = pcs;
    $("slabBadge").textContent = `${labs.length} Room${labs.length === 1 ? "" : "s"}`;
    $("pcBadge").textContent = `${pcs} Computers`;
    $("openBadge").textContent = `${openReports} open report${openReports === 1 ? "" : "s"}`;
    if (!IS_ADMIN) $("myAssignCount").textContent = all.filter(r => r.assignedTo === SESSION.staffId && isOpen(r)).length;
}

function labCardsHTML() {
    const card = l => {
        const bad = openPCs(l.id).size, good = l.pcs - bad;
        return `<div class="lab-card">
            <h3>${esc(l.name)}</h3>
            <p>${l.pcs} computer set${l.pcs === 1 ? "" : "s"}</p>
            <div class="lab-counts">
                <span>Not Fixed<br><b class="bad">${bad}</b></span>
                <span>Fixed<br><b class="good">${good}</b></span>
            </div>
            <button class="btn btn-light btn-block" data-act="viewslab" data-id="${l.id}">View Slab</button>
            ${IS_ADMIN ? `<button class="btn btn-light btn-block btn-sm" style="margin-top:8px" data-act="editlab" data-id="${l.id}">Rename / Edit</button>` : ""}
        </div>`;
    };
    return CLM.group(labs).map(g => `<div class="bldg"><h3 class="bldg-head">${esc(g.building)}<small>${g.cats.reduce((n, c) => n + c.rooms.length, 0)} room(s)</small></h3>` +
        g.cats.map(c => `<div class="cat-head">${esc(c.label)}</div><div class="labs">${c.rooms.map(card).join("")}</div>`).join("") + `</div>`).join("");
}
function renderLabs() {
    $("labCardsDash").innerHTML = labCardsHTML();
    $("labCardsLabs").innerHTML = labCardsHTML();
}

/* ---- Add / rename slab ---- */
let editLabId = null;
function openLab(id) {
    if (!IS_ADMIN) return;
    loadLabs();
    editLabId = id;
    const l = id == null ? null : labById(id);
    $("labModalTitle").textContent = l ? "Rename / Edit Slab" : "Add Slab / Room";
    $("labName").value = l ? l.name : "";
    $("labPcs").value = l ? l.pcs : 45;
    $("labBldg").value = l ? l.building : CLM.MAIN;
    $("labCat").value = l ? l.category : "laboratory";
    $("bldgList").innerHTML = CLM.buildings(labs).concat(CLM.SHS).filter((v, i, a) => a.indexOf(v) === i).map(b => `<option value="${esc(b)}">`).join("");
    $("labErr").textContent = "";
    $("labModal").classList.remove("hidden");
    $("labName").focus(); $("labName").select();
}
function closeLab() { $("labModal").classList.add("hidden"); editLabId = null; }
function saveLab() {
    if (!IS_ADMIN) return;
    loadLabs();
    const name = $("labName").value.trim().replace(/\s+/g, " "), pcs = parseInt($("labPcs").value, 10);
    const building = $("labBldg").value.trim().replace(/\s+/g, " ") || CLM.MAIN, category = $("labCat").value;
    const fail = m => { $("labErr").textContent = m; };
    if (!name) return fail("Enter a name.");
    if (!(pcs >= 1 && pcs <= 120)) return fail("Computer sets must be between 1 and 120.");
    const lower = name.toLowerCase();
    const others = labs.filter(x => x.id !== editLabId);
    if (others.some(x => x.name.toLowerCase() === lower)) return fail("Another room already uses that name.");
    if (others.some(x => (x.aliases || []).some(a => a.toLowerCase() === lower))) return fail("That name was used by another room before. Pick a different one.");
    if (editLabId == null) {
        labs.push({ id: Math.max(0, ...labs.map(x => x.id)) + 1, name, pcs, aliases: [], building, category });
    } else {
        const l = labById(editLabId); if (!l) return closeLab();
        if (l.name !== name) {
            l.aliases = [...new Set([...(l.aliases || []), l.name])].filter(a => a.toLowerCase() !== lower);
            l.name = name;
        }
        l.pcs = pcs; l.building = building; l.category = category;
    }
    const wasNew = editLabId == null;
    saveLabs(); closeLab(); refresh();
    toast(wasNew ? `${name} added.` : `Saved ${name}.`);
}
$("labSaveBtn").addEventListener("click", saveLab);
$("labCancelBtn").addEventListener("click", closeLab);
$("closeLabBtn").addEventListener("click", closeLab);
$("labModal").addEventListener("click", e => { if (e.target.id === "labModal") closeLab(); });
$("labName").addEventListener("keydown", e => { if (e.key === "Enter") saveLab(); });

/* ================= SLAB MODAL ================= */
function openSlab(lab) {
    selectedLab = lab;
    $("slabModal").classList.remove("hidden");
    renderSlabModal();
}
function renderSlabModal() {
    const l = labById(selectedLab);
    if (!l) { closeSlab(); return; }
    $("slabModalTitle").textContent = `${l.name} - ${l.pcs} Computer Set${l.pcs === 1 ? "" : "s"}`;
    $("slabSummary").dataset.loc = `${l.building} · ${CLM.catLabel(l.category)}`;
    const bad = openPCs(selectedLab).size, good = l.pcs - bad;
    $("slabSummary").innerHTML =
        `<span class="badge blue">${esc(l.building)} · ${esc(CLM.catLabel(l.category))}</span><span class="badge red">Not Fixed: ${bad}</span><span class="badge green">Fixed: ${good}</span>`;
    $("computerGrid").innerHTML = CLM.floorPlan(l, {
        state: i => { const open = pcReports(selectedLab, i).filter(isOpen); return !open.length ? "fixed" : open.some(r => r.status === "Pending") ? "problem" : "progress"; },
        title: i => pcReports(selectedLab, i).filter(isOpen).length + " open report(s)"
    });
    $("computerGrid").querySelectorAll("[data-pc]").forEach(p => p.addEventListener("click", () => openPC(+p.dataset.pc)));
}
function closeSlab() { $("slabModal").classList.add("hidden"); }
$("closeSlabBtn").addEventListener("click", closeSlab);
$("slabModal").addEventListener("click", e => { if (e.target.id === "slabModal") closeSlab(); });

function renderRecent() {
    const rows = all.slice().sort(newest).slice(0, 5);
    $("recentBody").innerHTML = rows.length
        ? rows.map(r => `<tr><td>${esc(r.id)}</td><td>${esc(reportLab(r))}<span class="sub">${esc(bldgOf(r))}</span></td><td>${esc(r.pc)}</td><td>${esc(r.type)}</td><td>${badge(r.status)}</td><td>${esc(fmtDate(r))}</td></tr>`).join("")
        : `<tr><td colspan="6" class="empty">No reports submitted yet.</td></tr>`;
}

function bldgOptions(first) { return `<option value="">${first}</option>` + CLM.buildings(labs).map(b => `<option>${esc(b)}</option>`).join(""); }
function renderFilters() {
    const bf = $("bldgFilter"), bv = bf.value; bf.innerHTML = bldgOptions("All Buildings"); bf.value = bv;
    const rb = $("repBldg"), rv = rb.value; rb.innerHTML = bldgOptions("All Buildings"); rb.value = rv;
    const lf = $("labFilter"), lv = lf.value;
    lf.innerHTML = CLM.roomOptions(labs, "All Rooms");
    lf.value = lv;
    const af = $("assignFilter"), av = af.value;
    af.innerHTML = `<option value="">All Assignees</option><option value="__none">Unassigned</option>` +
        staff.filter(isTech).map(s => `<option value="${esc(s.id)}">${esc(s.name)}</option>`).join("") +
        (IS_ADMIN ? `<option value="admin">${esc(myName)} (Admin)</option>` : "");
    af.value = av;
}

function renderReports() {
    const q = $("searchBox").value.trim().toLowerCase();
    const st = $("statusFilter").value, bl = $("bldgFilter").value, ct = $("catFilter").value, lab = $("labFilter").value, ty = $("typeFilter").value, as = $("assignFilter").value;
    const rows = all.slice().sort(newest).filter(r =>
        (!st || r.status === st) && (!lab || labIdOf(r) === +lab) && (!bl || bldgOf(r) === bl) && (!ct || catOf(r) === ct) && (!ty || r.type === ty) &&
        (!as || (as === "__none" ? !r.assignedTo : r.assignedTo === as)) &&
        (!q || [r.id, r.pc, r.type, r.desc, r.by, r.schoolId, r._key, r.assignedName, reportLab(r)].join(" ").toLowerCase().includes(q)));
    $("reportsBody").innerHTML = rows.length
        ? rows.map(r => `<tr>
            <td>${esc(r.id)}</td><td>${reporter(r)}</td><td>${esc(reportLab(r))}<span class="sub">${esc(bldgOf(r))} · ${esc(CLM.catLabel(catOf(r)))}</span></td><td>${esc(r.pc)}</td>
            <td>${esc(r.type)}<span class="sub">${esc(r.desc)}</span>${r.origDesc ? `<span class="sub">Original: ${esc(r.origDesc)}</span>` : ""}</td>
            <td>${prioBadge(r.priority)}</td><td>${badge(r.status)}</td>
            <td>${r.assignedName ? esc(r.assignedName) : "-"}${r.status === "Resolved" && r.fixedBy ? `<span class="sub">Fixed by ${esc(r.fixedBy)}</span>` : ""}</td>
            <td>${esc(fmtDate(r))}</td><td>${actions(r)}</td></tr>`).join("")
        : `<tr><td colspan="10" class="empty">No reports found.</td></tr>`;
}
["searchBox", "statusFilter", "bldgFilter", "catFilter", "labFilter", "typeFilter", "assignFilter"].forEach(id => $(id).addEventListener("input", renderReports));

/* ================= REPORTERS ================= */
function renderReporters() {
    const q = $("repSearch").value.trim().toLowerCase(), bl = $("repBldg").value, ct = $("repCat").value;
    const map = {};
    all.forEach(r => {
        if ((bl && bldgOf(r) !== bl) || (ct && catOf(r) !== ct)) return;
        const id = r.schoolId || r._key.slice(PREFIX.length);
        const m = map[id] = map[id] || { id, name: r.by || "User", type: r.userType || "-", n: 0, open: 0, last: r, rooms: {} };
        m.n++; if (isOpen(r)) m.open++;
        if (ts(r) > ts(m.last)) m.last = r;
        const k = reportLab(r) + " (" + bldgOf(r) + ")"; m.rooms[k] = (m.rooms[k] || 0) + 1;
    });
    const rows = Object.values(map).filter(m => !q || (m.name + " " + m.id).toLowerCase().includes(q)).sort((a, b) => ts(b.last) - ts(a.last));
    $("repBody").innerHTML = rows.length ? rows.map(m => `<tr><td>${esc(m.name)}<span class="sub">${esc(m.id)}</span></td><td>${esc(m.type)}</td><td>${m.n}</td><td>${m.open}</td>
        <td>${esc(fmtDate(m.last))}</td><td>${Object.entries(m.rooms).map(([k, n]) => `<span class="sub" style="margin:0 0 2px">${esc(k)} × ${n}</span>`).join("")}</td>
        <td><button class="btn btn-light btn-sm" data-act="repreports" data-id="${esc(m.id)}">View reports</button></td></tr>`).join("")
        : `<tr><td colspan="7" class="empty">No reporters found.</td></tr>`;
}
["repSearch", "repBldg", "repCat"].forEach(id => $(id).addEventListener("input", renderReporters));

/* ================= REPORT DETAILS + COMMENTS ================= */
let reportUid = null;
function openReport(uid) {
    reportUid = uid;
    $("reportModal").classList.remove("hidden");
    renderReportModal();
}
function renderReportModal() {
    const r = findR(reportUid);
    if (!r) { closeReport(); return; }
    const draft = $("cmtInput") ? $("cmtInput").value : "";
    const cm = (r.staffComments || []).slice().sort((a, b) => Date.parse(a.at) - Date.parse(b.at));
    $("reportTitle").textContent = `${r.id} · ${reportLab(r)} / ${r.pc}`;
    let h = `<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px">${badge(r.status)} ${prioBadge(r.priority)}</div>
        <div class="spec-list">
            <div class="spec-item"><span>Problem</span><b>${esc(r.type)}</b></div>
            <div class="spec-item"><span>Reported by</span><b>${esc(r.by || "User")} (${esc(r.schoolId || r._key.slice(PREFIX.length))})</b></div>
            <div class="spec-item"><span>Reported</span><b>${esc(fmtDate(r))}</b></div>
            <div class="spec-item"><span>Assigned to</span><b>${esc(r.assignedName || "Not assigned yet")}</b></div>
            ${r.status === "Resolved" ? `<div class="spec-item"><span>Fixed by</span><b>${esc(r.fixedBy || "-")}</b></div><div class="spec-item"><span>Resolved</span><b>${esc(fmtIso(r.resolvedAt))}</b></div>` : ""}
        </div>
        <div class="spec-item" style="margin-top:8px"><span>Description</span><b>${esc(r.desc || "-")}</b>${r.origDesc ? `<span style="margin-top:6px">Original: ${esc(r.origDesc)}</span>` : ""}</div>`;
    const btns = adminBtns(r);
    if (btns) h += `<div class="act" style="margin-top:14px">${btns}</div>`;
    h += `<div class="cmt-title">Verification notes</div>
        <p class="helper" style="margin:2px 0 0">Internal: visible to the admin and personnel only, not to the reporter. Use it to record what you found when checking this report.</p>`;
    h += cm.length ? cm.map(c => `<div class="cmt"><small><b>${esc(c.by)}</b> · ${c.role === "admin" ? "Admin" : "Personnel"} · ${esc(fmtIso(c.at))}</small>${c.verdict ? `<span class="badge ${{ "Confirmed": "green", "Not confirmed": "red", "Partly confirmed": "amber", "Needs part": "amber" }[c.verdict] || "blue"}" style="margin-right:6px">${esc(c.verdict)}</span>` : ""}${esc(c.text)}</div>`).join("")
        : `<div class="empty" style="padding:14px">No comments yet.</div>`;
    h += `<label class="field">Add a comment
            <textarea class="input" id="cmtInput" rows="3" placeholder="e.g. Checked the PC: the monitor cable was loose, report confirmed."></textarea>
        </label>
        <div class="act" style="margin-top:10px"><button class="btn btn-primary" data-act="addcmt">Add Comment</button></div>`;
    $("reportBody").innerHTML = h;
    $("cmtInput").value = draft;
}
function closeReport() { $("reportModal").classList.add("hidden"); reportUid = null; }
$("closeReportBtn").addEventListener("click", closeReport);
$("reportModal").addEventListener("click", e => { if (e.target.id === "reportModal") closeReport(); });

/* ================= PC MODAL ================= */
function specHTML() {
    const s = specs[specId(selectedLab, currentPC)] || {};
    const has = SPEC_GROUPS.some(g => g.items.some(([k]) => s[k]));
    let h = `<div class="spec-head"><b>Hardware Specifications</b>`;
    if (IS_ADMIN && !editingSpec) h += `<button class="btn btn-light btn-sm" data-act="specedit">${has ? "Edit Specs" : "Add Specs"}</button>`;
    h += `</div>`;

    if (editingSpec && IS_ADMIN) {
        SPEC_GROUPS.forEach(g => {
            h += `<div class="spec-group"><h4>${esc(g.title)}</h4><div class="spec-list">` +
                g.items.map(([k, label]) => `<label class="spec-field">${esc(label)}<input class="input" data-spec="${k}" value="${esc(s[k] || "")}"></label>`).join("") +
                `</div></div>`;
        });
        h += `<div class="act" style="margin-top:14px"><button class="btn btn-primary" data-act="specsave">Save Specs</button><button class="btn btn-light" data-act="speccancel">Cancel</button></div>`;
        return h;
    }
    if (!has) return h + `<div class="notice" style="margin-top:10px">No specifications recorded for this computer yet.</div>`;

    SPEC_GROUPS.forEach(g => {
        const filled = g.items.filter(([k]) => s[k]);
        if (!filled.length) return;
        h += `<div class="spec-group"><h4>${esc(g.title)}</h4><div class="spec-list">` +
            filled.map(([k, label]) => `<div class="spec-item"><span>${esc(label)}</span><b>${esc(s[k])}</b></div>`).join("") +
            `</div></div>`;
    });
    if (s.updatedAt) h += `<p class="spec-note">Last updated ${esc(fmtIso(s.updatedAt))}</p>`;
    return h;
}
function saveSpec() {
    if (!IS_ADMIN) return;
    const data = {};
    $("modalBody").querySelectorAll("[data-spec]").forEach(i => { const v = i.value.trim(); if (v) data[i.dataset.spec] = v; });
    const id = specId(selectedLab, currentPC);
    loadSpecs();
    if (Object.keys(data).length) { data.updatedAt = new Date().toISOString(); specs[id] = data; } else delete specs[id];
    writeJSON(SPEC_KEY, specs);
    editingSpec = false;
    renderPCModal();
    toast(`${labName(selectedLab)} ${pcName(currentPC)} specs saved.`);
}

function openPC(n) {
    currentPC = n;
    editingSpec = false;
    $("pcModal").classList.remove("hidden");
    renderPCModal();
}
function renderPCModal() {
    const list = pcReports(selectedLab, currentPC);
    const open = list.filter(isOpen).sort(newest);
    const done = list.filter(r => r.status === "Resolved").sort(newest);
    $("modalTitle").textContent = `${labName(selectedLab)} / ${pcName(currentPC)}`;
    $("modalStatus").innerHTML = open.length ? '<span class="badge red">NOT FIXED</span>' : '<span class="badge green">FIXED</span>';

    let html = "";
    if (open.length) {
        html += open.map(r => `<div class="report-card">
            <b>${esc(r.type)}</b> ${prioBadge(r.priority)} ${badge(r.status)}
            <p>${esc(r.desc)}</p>${r.origDesc ? `<p style="color:var(--muted)">Original: ${esc(r.origDesc)}</p>` : ""}
            <p style="color:var(--muted)">${esc(r.id)} · ${esc(r.by || "User")} (${esc(r.schoolId || r._key.slice(PREFIX.length))}) · ${esc(fmtDate(r))}</p>
            <p style="color:var(--muted)">Assigned to: <b>${esc(r.assignedName || "Not assigned yet")}</b></p>
            ${actions(r)}</div>`).join("");
        if (IS_ADMIN) html += `<button class="btn btn-primary btn-block" style="margin-top:14px" data-act="fixpc">Mark PC as FIXED</button>`;
    } else {
        html += `<div class="notice" style="margin-top:8px">No active problem for this computer.</div>`;
    }
    html += specHTML();
    if (done.length) {
        html += `<p style="margin-top:16px"><b>Repair history</b> (${done.length})</p>` + done.slice(0, 3).map(r =>
            `<div class="detail-line" style="font-size:13px;color:var(--muted);padding:4px 0">${esc(r.type)} - resolved ${esc(r.resolvedAt ? new Date(r.resolvedAt).toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" }) : fmtDate(r))}${r.fixedBy ? ` by ${esc(r.fixedBy)}` : ""}</div>`).join("");
    }
    $("modalBody").innerHTML = html;
}
function closeModal() { $("pcModal").classList.add("hidden"); currentPC = null; editingSpec = false; }
$("closeModalBtn").addEventListener("click", closeModal);
$("pcModal").addEventListener("click", e => { if (e.target.id === "pcModal") closeModal(); });
// Escape closes the top-most modal first
document.addEventListener("keydown", e => {
    if (e.key !== "Escape") return;
    const order = [["assignModal", closeAssign], ["labModal", closeLab], ["reportModal", closeReport], ["pcModal", closeModal], ["slabModal", closeSlab]];
    for (const [id, fn] of order) if (!$(id).classList.contains("hidden")) { fn(); break; }
});

/* ================= NOTIFICATIONS ================= */
let lastUnread = -1;
function renderNotifs() {
    const mine = myNotifs(), unread = mine.filter(n => !n.read).length;
    const b = $("notifBadge");
    b.textContent = unread > 99 ? "99+" : unread;
    b.classList.toggle("hidden", !unread);
    $("markAllBtn").disabled = !unread;
    $("notifList").innerHTML = mine.length
        ? mine.slice(0, 100).map(n => `<div class="notif ${n.read ? "read" : "unread"}" data-act="opennotif" data-nid="${esc(n.id)}">
            <span class="dot"></span><div><div>${esc(n.text)}</div><span class="sub">${esc(fmtIso(n.at))}</span></div></div>`).join("")
        : `<div class="empty">No notifications yet.</div>`;
    if (lastUnread >= 0 && unread > lastUnread) toast(`${unread - lastUnread} new notification${unread - lastUnread === 1 ? "" : "s"}`);
    lastUnread = unread;
}
function openNotif(nid) {
    const n = notifs.find(x => x.id === nid); if (!n) return;
    markNotifsRead(new Set([nid]));
    renderNotifs();
    if (n.uid && findR(n.uid)) openReport(n.uid);
    else toast("That report is no longer available.");
}
$("markAllBtn").addEventListener("click", () => {
    markNotifsRead(new Set(myNotifs().filter(n => !n.read).map(n => n.id)));
    renderNotifs();
});

/* ================= PERSONNEL (admin) ================= */
function renderStaff() {
    if (!IS_ADMIN) return;
    $("staffBody").innerHTML = staff.length ? staff.map(s => {
        const open = s.role === "director" ? "-" : all.filter(r => r.assignedTo === s.id && isOpen(r)).length;
        const done = s.role === "director" ? "-" : all.filter(r => r.assignedTo === s.id && r.status === "Resolved").length;
        const on = s.active !== false;
        return `<tr><td>${esc(s.name)}</td><td>${s.role === "director" ? '<span class="badge amber">Director</span>' : '<span class="badge blue">Technician</span>'}</td><td>${esc(s.username)}</td>
            <td>${on ? '<span class="badge green">Active</span>' : '<span class="badge red">Disabled</span>'}</td>
            <td>${open}</td><td>${done}</td><td>${esc(fmtIso(s.createdAt))}</td>
            <td><div class="act">
                <button class="btn btn-light btn-sm" data-act="resetpw" data-id="${esc(s.id)}">Reset Password</button>
                <button class="btn btn-light btn-sm" data-act="togglestaff" data-id="${esc(s.id)}">${on ? "Disable" : "Enable"}</button>
                <button class="btn btn-light btn-sm" data-act="delstaff" data-id="${esc(s.id)}">Delete</button>
            </div></td></tr>`;
    }).join("") : `<tr><td colspan="8" class="empty">No accounts yet.</td></tr>`;
}
$("createStaffBtn").addEventListener("click", () => {
    if (!IS_ADMIN) return;
    const name = $("staffName").value.trim().replace(/\s+/g, " "), user = $("staffUser").value.trim().toLowerCase(), pass = $("staffPass").value;
    const fail = m => { $("staffErr").textContent = m; };
    if (!name) return fail("Enter the person's full name.");
    if (!/^[a-z0-9._-]{3,20}$/.test(user)) return fail("Username must be 3-20 characters: letters, numbers, . _ -");
    if (pass.length < 6) return fail("Password must be at least 6 characters.");
    loadStaff();
    if (user === "admin" || staff.some(s => s.username === user)) return fail("That username is already taken.");
    staff.push({ id: "S" + Date.now().toString(36), name, username: user, password: pass, role: $("staffRole").value === "director" ? "director" : "technician", active: true, createdAt: new Date().toISOString() });
    saveStaff();
    ["staffName", "staffUser", "staffPass"].forEach(id => $(id).value = "");
    $("staffErr").textContent = "";
    refresh();
    toast(`Account created for ${name} (username: ${user}).`);
});
function resetStaffPw(id) {
    if (!IS_ADMIN) return;
    loadStaff();
    const s = staff.find(x => x.id === id); if (!s) return;
    const p = prompt(`New password for ${s.name} (at least 6 characters):`);
    if (p == null) return;
    if (p.length < 6) { toast("Password must be at least 6 characters."); return; }
    s.password = p; saveStaff(); toast(`Password updated for ${s.name}.`);
}
function toggleStaff(id) {
    if (!IS_ADMIN) return;
    loadStaff();
    const s = staff.find(x => x.id === id); if (!s) return;
    s.active = s.active === false;
    saveStaff(); refresh();
    toast(`${s.name} ${s.active ? "enabled" : "disabled"}.`);
}
function deleteStaff(id) {
    if (!IS_ADMIN) return;
    loadStaff(); loadAll();
    const s = staff.find(x => x.id === id); if (!s) return;
    if (all.some(r => r.assignedTo === id && isOpen(r))) { toast("Reassign this person's open reports first, or disable the account instead."); return; }
    if (!confirm(`Delete the account for ${s.name}? Their past repair records stay in the reports.`)) return;
    staff = staff.filter(x => x.id !== id);
    saveStaff(); refresh();
    toast(`${s.name} deleted.`);
}

/* ================= AI REPORT ================= */
let reportText = "";
function aiState() {
    const open = all.filter(isOpen).length;
    if (!all.length) return { ok: false, msg: "No reports have been submitted yet, so there is nothing to summarize." };
    if (open) return { ok: false, msg: `${open} open report${open === 1 ? "" : "s"} still ${open === 1 ? "has" : "have"} unresolved hardware issues. Fix all computers to unlock the report.` };
    return { ok: true, msg: "All laboratories are fully fixed. The report is ready to generate." };
}
function renderAI() {
    const s = aiState();
    $("aiStatusDash").textContent = s.msg;
    $("aiStatus").textContent = s.msg;
    $("genBtn").disabled = !s.ok;
    $("genBtn").style.opacity = s.ok ? "1" : ".5";
    $("genBtn").style.cursor = s.ok ? "pointer" : "not-allowed";
    if (!s.ok) { ["aiOutput", "copyBtn", "printBtn"].forEach(id => $(id).classList.add("hidden")); }
}
const dur = ms => ms < 36e5 ? Math.max(1, Math.round(ms / 6e4)) + " min" : ms < 48 * 36e5 ? (ms / 36e5).toFixed(1) + " hrs" : (ms / 864e5).toFixed(1) + " days";
const countBy = (arr, fn) => arr.reduce((m, x) => (m[fn(x)] = (m[fn(x)] || 0) + 1, m), {});

function buildReport() {
    const resolved = all.filter(r => r.status === "Resolved"), cancelled = all.filter(r => r.status === "Cancelled");
    const L = [];
    L.push("COMPUTER LABORATORY MAINTENANCE SUMMARY REPORT");
    L.push("ACLC College of Mandaue - CLMRMS");
    L.push("Generated: " + new Date().toLocaleString("en-US", { dateStyle: "long", timeStyle: "short" }));
    L.push("");
    L.push("1. OVERVIEW");
    L.push(`   Laboratories: ${labs.length} | Computer sets: ${totalPCs()} | All computers fixed`);
    L.push(`   Total reports: ${all.length} | Resolved: ${resolved.length} | Cancelled: ${cancelled.length}`);
    const times = resolved.filter(r => r.createdAt && r.resolvedAt).map(r => Date.parse(r.resolvedAt) - Date.parse(r.createdAt)).filter(x => x >= 0);
    if (times.length) L.push(`   Average repair time: ${dur(times.reduce((a, b) => a + b, 0) / times.length)} (${times.length} timed report${times.length === 1 ? "" : "s"})`);
    L.push("");
    L.push("2. REPORTS PER LABORATORY");
    labs.forEach(l => {
        const rs = all.filter(r => labIdOf(r) === l.id);
        L.push(`   ${l.building} / ${l.name}: ${rs.length} report(s), ${rs.filter(r => r.status === "Resolved").length} resolved`);
    });
    L.push("");
    const byType = Object.entries(countBy(resolved, r => r.type)).sort((a, b) => b[1] - a[1]);
    L.push("3. COMMON PROBLEMS (resolved)");
    byType.length ? byType.forEach(([t, n]) => L.push(`   ${t}: ${n}`)) : L.push("   None");
    L.push("");
    const byPC = Object.entries(countBy(resolved, r => `${reportLab(r)} ${pcName(pcNum(r))}`)).filter(x => x[1] >= 2).sort((a, b) => b[1] - a[1]).slice(0, 5);
    L.push("4. COMPUTERS WITH REPEATED ISSUES");
    byPC.length ? byPC.forEach(([p, n]) => L.push(`   ${p}: ${n} reports`)) : L.push("   None");
    L.push("");
    const pr = countBy(all, r => r.priority || "Normal");
    L.push("5. URGENCY BREAKDOWN");
    ["High", "Normal", "Low"].forEach(p => L.push(`   ${p}: ${pr[p] || 0}`));
    L.push("");
    const byWho = Object.entries(countBy(resolved, r => r.fixedBy || r.assignedName || "Unassigned")).sort((a, b) => b[1] - a[1]);
    L.push("6. REPAIRS BY PERSONNEL");
    byWho.length ? byWho.forEach(([w, n]) => L.push(`   ${w}: ${n}`)) : L.push("   None");
    L.push("");
    L.push("7. RECOMMENDATIONS");
    if (byType.length) L.push(`   - Keep spare ${byType[0][0]} units in stock (most reported: ${byType[0][1]}).`);
    byPC.forEach(([p]) => L.push(`   - Inspect or replace hardware on ${p} (repeated failures).`));
    L.push(`   - Continue weekly checking of all ${labs.length} laboratories.`);
    return L.join("\n");
}
$("genBtn").addEventListener("click", () => {
    if (!IS_ADMIN || !aiState().ok) return;
    reportText = buildReport();
    const out = $("aiOutput");
    out.textContent = reportText;
    ["aiOutput", "copyBtn", "printBtn"].forEach(id => $(id).classList.remove("hidden"));
});
$("copyBtn").addEventListener("click", () => {
    (navigator.clipboard ? navigator.clipboard.writeText(reportText) : Promise.reject())
        .then(() => toast("Report copied."), () => toast("Copy not available - select the text manually."));
});
$("printBtn").addEventListener("click", () => window.print());

/* ================= REFRESH ================= */
function refresh() {
    loadLabs(); loadStaff(); loadSpecs(); loadAll();
    // a personnel account that was disabled or deleted is signed out
    if (!IS_ADMIN) {
        const me = staff.find(s => s.id === SESSION.staffId);
        if (!me || me.active === false) { sessionStorage.removeItem("clmrms_admin"); location.replace("../staff/login.php"); return; }
    }
    syncNewReports();
    loadNotifs();
    renderStats(); renderLabs(); renderFilters(); renderRecent(); renderReports(); renderReporters(); renderAI(); renderNotifs(); renderStaff();
    if (!$("slabModal").classList.contains("hidden")) renderSlabModal();
    // don't wipe a half-filled specs form
    if (!$("pcModal").classList.contains("hidden") && currentPC && !editingSpec) renderPCModal();
    if (!$("reportModal").classList.contains("hidden")) renderReportModal();
}
window.addEventListener("storage", e => {
    if (e.key && [PREFIX, LABS_KEY, STAFF_KEY, NOTIF_KEY, SPEC_KEY].some(k => e.key.startsWith(k))) refresh();
});
refresh();
</script>
</body>
</html>