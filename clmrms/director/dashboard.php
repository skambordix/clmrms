<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Director Dashboard - CLMRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <script src="../assets/js/blueprints.js"></script>
    <script src="../assets/js/rooms.js"></script>
    <style>.sidebar nav a{cursor:pointer}.seat-row .pc,.simple-grid .pc{cursor:pointer}</style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand"><div class="brand-badge">C</div><div><h2>CLMRMS</h2><small>Director Portal</small></div></div>
        <nav>
            <a class="active" data-view="overview">Overview</a>
            <a data-view="rooms">Rooms</a>
            <a data-view="reports">Reports</a>
            <a data-view="reporters">Reporters</a>
            <a id="logoutLink" href="login.php">Logout</a>
        </nav>
        <div class="profile-mini"><strong id="dirName">Director</strong><br><span>View-only access</span><br><span style="color:#7ee2a8;">● Online</span></div>
    </aside>

    <main class="main">
        <!-- OVERVIEW -->
        <section id="view-overview" class="view">
            <div class="topbar"><div><h1>Director Overview</h1><p>Status of every room with computers, by building.</p></div>
                <div class="top-actions"><span class="view-only">View only: nothing here can be edited.</span></div></div>
            <section class="stats">
                <div class="card stat-card"><h3>Rooms with computers</h3><strong id="sRooms">0</strong></div>
                <div class="card stat-card"><h3>Computer sets</h3><strong id="sPcs">0</strong></div>
                <div class="card stat-card"><h3>Not fixed</h3><strong id="sBad">0</strong></div>
                <div class="card stat-card"><h3>Fixed</h3><strong id="sGood">0</strong></div>
            </section>
            <section class="card"><div class="section-title"><h2>By Building and Type</h2></div>
                <div class="table-wrap"><table class="table">
                    <thead><tr><th>Building</th><th>Type</th><th>Rooms</th><th>Computers</th><th>Not fixed</th><th>Fixed</th></tr></thead>
                    <tbody id="sumBody"></tbody></table></div></section>
            <section class="card" style="margin-top:18px"><div class="section-title"><h2>Latest Reports</h2><button class="btn btn-light btn-sm" data-goto="reports">View all</button></div>
                <div class="table-wrap"><table class="table">
                    <thead><tr><th>ID</th><th>Reporter</th><th>Location</th><th>PC</th><th>Problem</th><th>Status</th><th>Reported</th></tr></thead>
                    <tbody id="recentBody"></tbody></table></div></section>
        </section>

        <!-- ROOMS -->
        <section id="view-rooms" class="view hidden">
            <div class="topbar"><div><h1>Rooms</h1><p>Laboratories, library and offices grouped by building. Open a room to see each computer.</p></div></div>
            <div class="filters card" style="padding:12px 14px">
                <select class="select" id="rmBldg"></select>
                <select class="select" id="rmCat"><option value="">All Room Types</option><option value="laboratory">Laboratory</option><option value="library">Library</option><option value="office">Office</option></select>
                <select class="select" id="rmState"><option value="">Fixed and not fixed</option><option value="bad">Only rooms with problems</option><option value="good">Only fully fixed rooms</option></select>
            </div>
            <section class="card" style="margin-top:14px"><div id="roomCards"></div></section>
        </section>

        <!-- REPORTS -->
        <section id="view-reports" class="view hidden">
            <div class="topbar"><div><h1>Reports</h1><p>Find reports by building, room type, room, status or reporter.</p></div></div>
            <section class="card">
                <div class="filters">
                    <input class="input" id="searchBox" placeholder="Search ID, PC, problem, reporter...">
                    <select class="select" id="bldgFilter"></select>
                    <select class="select" id="catFilter"><option value="">All Room Types</option><option value="laboratory">Laboratory</option><option value="library">Library</option><option value="office">Office</option></select>
                    <select class="select" id="roomFilter"></select>
                    <select class="select" id="statusFilter"><option value="">All Status</option><option>Pending</option><option>In Progress</option><option>Resolved</option><option>Cancelled</option></select>
                </div>
                <div class="table-wrap"><table class="table">
                    <thead><tr><th>ID</th><th>Reporter</th><th>Location</th><th>PC</th><th>Problem</th><th>Urgency</th><th>Status</th><th>Handled by</th><th>Reported</th><th></th></tr></thead>
                    <tbody id="reportsBody"></tbody></table></div>
            </section>
        </section>

        <!-- REPORTERS -->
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
    </main>
</div>

<!-- ROOM MODAL (read-only) -->
<div class="modal hidden" id="roomModal"><div class="modal-card slab-card">
    <div class="section-title"><h3 id="roomTitle" style="margin:0">Room</h3><button class="btn btn-light btn-sm" id="closeRoomBtn">Close</button></div>
    <div class="slab-summary" id="roomSummary"></div>
    <div class="slab-legend"><span class="badge red">Red = Not Fixed</span><span class="badge amber">Amber = Repair in progress</span><span class="badge green">Green = Fixed</span></div>
    <div class="room" id="roomPlan"></div>
    <p class="helper" style="margin-top:12px">Click a computer to see its reports and hardware.</p>
</div></div>

<!-- PC MODAL (read-only) -->
<div class="modal hidden" id="pcModal"><div class="modal-card pc-card">
    <div class="section-title"><h3 id="pcTitle" style="margin:0">PC</h3><button class="btn btn-light btn-sm" id="closePcBtn">Close</button></div>
    <p><b>Status:</b> <span id="pcStatus"></span></p><div id="pcBody"></div>
</div></div>

<!-- REPORT MODAL (read-only) -->
<div class="modal hidden" id="reportModal"><div class="modal-card rep-card">
    <div class="section-title"><h3 id="reportTitle" style="margin:0">Report</h3><button class="btn btn-light btn-sm" id="closeReportBtn">Close</button></div>
    <div id="reportBody"></div>
</div></div>

<script>
/* ================= DIRECTOR PORTAL: READ-ONLY =================
   This page only READS localStorage. It never writes reports, rooms, specs, accounts or notifications.
   (Front-end only prototype: real enforcement needs a backend.) */
let SESSION = {};
try { SESSION = JSON.parse(sessionStorage.getItem("clmrms_director")) || {}; } catch (e) {}
if (!SESSION.id) location.replace("login.php");

const PREFIX = "clmrms_reports_", STAFF_KEY = "clmrms_staff", SPEC_KEY = "clmrms_specs";
let all = [], rooms = [], specs = {}, selectedRoom = null, currentPC = null, reportUid = null;

const $ = id => document.getElementById(id);
const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const readJSON = (k, f) => { try { const v = JSON.parse(localStorage.getItem(k)); return v == null ? f : v; } catch (e) { return f; } };
const uidOf = r => r._key + "|" + r.id;
const findR = uid => all.find(x => uidOf(x) === uid);
const pcNum = r => parseInt(String(r.pc).replace(/\D/g, ""), 10);
const pcName = CLM.pcName;
const isOpen = r => r.status === "Pending" || r.status === "In Progress";
const badge = s => `<span class="badge ${{ "Pending": "amber", "In Progress": "blue", "Resolved": "green", "Cancelled": "red" }[s] || "blue"}">${esc(s)}</span>`;
const prioBadge = p => `<span class="badge ${p === "High" ? "red" : p === "Low" ? "green" : "blue"}">${esc(p || "Normal")}</span>`;
const ts = r => Date.parse(r.createdAt || r.date) || 0;
const idNum = r => parseInt(String(r.id).replace(/\D/g, ""), 10) || 0;
const newest = (a, b) => (ts(b) - ts(a)) || (idNum(b) - idNum(a));
const fmtDate = r => r.createdAt ? new Date(r.createdAt).toLocaleString("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "2-digit" }) : (r.date || "-");
const fmtIso = iso => iso ? new Date(iso).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "2-digit" }) : "-";
const roomById = id => rooms.find(l => l.id === id);
const roomIdOf = r => CLM.roomIdOf(rooms, r);
const roomOf = r => roomById(roomIdOf(r));
const reportRoom = r => (roomOf(r) || {}).name || String(r.lab || "-");
const bldgOf = r => (roomOf(r) || {}).building || "-";
const catOf = r => (roomOf(r) || {}).category || "";
const rid = r => r.schoolId || r._key.slice(PREFIX.length);
const reporter = r => `${esc(r.by || "User")}<span class="sub">${esc(rid(r))}</span>`;
const where = r => `${esc(reportRoom(r))}<span class="sub">${esc(bldgOf(r))} · ${esc(CLM.catLabel(catOf(r)))}</span>`;
const openSet = id => { const s = new Set(), max = (roomById(id) || {}).pcs || 0; all.forEach(r => { if (roomIdOf(r) === id && isOpen(r) && pcNum(r) >= 1 && pcNum(r) <= max) s.add(pcNum(r)); }); return s; };
const pcReports = (id, pc) => all.filter(r => roomIdOf(r) === id && pcNum(r) === pc);

function load() {
    rooms = CLM.loadRooms();           // (first run only: stores the default room list)
    specs = readJSON(SPEC_KEY, {}) || {};
    const me = readJSON(STAFF_KEY, []).find(s => s.id === SESSION.id);
    if (!me || me.active === false || me.role !== "director") { sessionStorage.removeItem("clmrms_director"); location.replace("login.php"); return false; }
    all = [];
    for (let i = 0; i < localStorage.length; i++) {
        const k = localStorage.key(i);
        if (!k || !k.startsWith(PREFIX)) continue;
        const a = readJSON(k, []);
        if (Array.isArray(a)) a.forEach(r => all.push({ ...r, _key: k }));
    }
    return true;
}

/* ---- navigation ---- */
function showView(n) {
    document.querySelectorAll(".view").forEach(v => v.classList.add("hidden"));
    $("view-" + n).classList.remove("hidden");
    document.querySelectorAll(".sidebar nav a[data-view]").forEach(a => a.classList.toggle("active", a.dataset.view === n));
    window.scrollTo(0, 0);
}
document.querySelectorAll("[data-view]").forEach(a => a.addEventListener("click", () => showView(a.dataset.view)));
document.querySelectorAll("[data-goto]").forEach(a => a.addEventListener("click", () => showView(a.dataset.goto)));
$("logoutLink").addEventListener("click", () => sessionStorage.removeItem("clmrms_director"));
$("dirName").textContent = SESSION.name || SESSION.username || "Director";

/* ---- overview ---- */
function renderOverview() {
    let bad = 0, pcs = 0;
    rooms.forEach(r => { bad += openSet(r.id).size; pcs += r.pcs; });
    $("sRooms").textContent = rooms.length; $("sPcs").textContent = pcs; $("sBad").textContent = bad; $("sGood").textContent = pcs - bad;
    const rows = [];
    CLM.group(rooms).forEach(g => g.cats.forEach(c => {
        const n = c.rooms.reduce((a, r) => a + r.pcs, 0), b = c.rooms.reduce((a, r) => a + openSet(r.id).size, 0);
        rows.push(`<tr><td>${esc(g.building)}</td><td>${esc(c.label)}</td><td>${c.rooms.length}</td><td>${n}</td><td><b style="color:var(--red)">${b}</b></td><td><b style="color:var(--green)">${n - b}</b></td></tr>`);
    }));
    $("sumBody").innerHTML = rows.join("") || `<tr><td colspan="6" class="empty">No rooms yet.</td></tr>`;
    const rec = all.slice().sort(newest).slice(0, 6);
    $("recentBody").innerHTML = rec.length ? rec.map(r => `<tr><td>${esc(r.id)}</td><td>${reporter(r)}</td><td>${where(r)}</td><td>${esc(r.pc)}</td><td>${esc(r.type)}</td><td>${badge(r.status)}</td><td>${esc(fmtDate(r))}</td></tr>`).join("")
        : `<tr><td colspan="7" class="empty">No reports submitted yet.</td></tr>`;
}

/* ---- rooms ---- */
function bldgOptions(first) { return `<option value="">${first}</option>` + CLM.buildings(rooms).map(b => `<option>${esc(b)}</option>`).join(""); }
function renderRooms() {
    const bl = $("rmBldg").value, ct = $("rmCat").value, st = $("rmState").value;
    const keep = l => (!bl || l.building === bl) && (!ct || l.category === ct) && (!st || (st === "bad" ? openSet(l.id).size > 0 : openSet(l.id).size === 0));
    const card = l => { const bad = openSet(l.id).size;
        return `<div class="lab-card"><h3>${esc(l.name)}</h3><p>${l.pcs} computer set${l.pcs === 1 ? "" : "s"}</p>
        <div class="lab-counts"><span>Not Fixed<br><b class="bad">${bad}</b></span><span>Fixed<br><b class="good">${l.pcs - bad}</b></span></div>
        <button class="btn btn-light btn-block" data-room="${l.id}">View Room</button></div>`; };
    const h = CLM.group(rooms.filter(keep)).map(g => `<div class="bldg"><h3 class="bldg-head">${esc(g.building)}</h3>` +
        g.cats.map(c => `<div class="cat-head">${esc(c.label)}</div><div class="labs">${c.rooms.map(card).join("")}</div>`).join("") + `</div>`).join("");
    $("roomCards").innerHTML = h || `<div class="empty">No rooms match.</div>`;
    document.querySelectorAll("[data-room]").forEach(b => b.addEventListener("click", () => openRoom(+b.dataset.room)));
}
["rmBldg", "rmCat", "rmState"].forEach(id => $(id).addEventListener("input", renderRooms));

function openRoom(id) { selectedRoom = id; $("roomModal").classList.remove("hidden"); renderRoomModal(); }
function renderRoomModal() {
    const l = roomById(selectedRoom); if (!l) { closeRoom(); return; }
    const bad = openSet(l.id).size;
    $("roomTitle").textContent = `${l.name} - ${l.pcs} Computer Set${l.pcs === 1 ? "" : "s"}`;
    $("roomSummary").innerHTML = `<span class="badge blue">${esc(l.building)} · ${esc(CLM.catLabel(l.category))}</span><span class="badge red">Not Fixed: ${bad}</span><span class="badge green">Fixed: ${l.pcs - bad}</span>`;
    $("roomPlan").innerHTML = CLM.floorPlan(l, {
        state: i => { const o = pcReports(l.id, i).filter(isOpen); return !o.length ? "fixed" : o.some(r => r.status === "Pending") ? "problem" : "progress"; },
        title: i => pcReports(l.id, i).filter(isOpen).length + " open report(s)"
    });
    $("roomPlan").querySelectorAll("[data-pc]").forEach(p => p.addEventListener("click", () => openPC(+p.dataset.pc)));
}
const closeRoom = () => $("roomModal").classList.add("hidden");
$("closeRoomBtn").addEventListener("click", closeRoom);
$("roomModal").addEventListener("click", e => { if (e.target.id === "roomModal") closeRoom(); });

/* ---- computer details ---- */
function openPC(n) { currentPC = n; $("pcModal").classList.remove("hidden"); renderPC(); }
function renderPC() {
    const l = roomById(selectedRoom); if (!l) return;
    const list = pcReports(l.id, currentPC), open = list.filter(isOpen).sort(newest), done = list.filter(r => r.status === "Resolved").sort(newest);
    $("pcTitle").textContent = `${l.name} / ${pcName(currentPC)}`;
    $("pcStatus").innerHTML = open.length ? '<span class="badge red">NOT FIXED</span>' : '<span class="badge green">FIXED</span>';
    let h = open.length ? open.map(r => `<div class="report-card"><b>${esc(r.type)}</b> ${prioBadge(r.priority)} ${badge(r.status)}
        <p>${esc(r.desc)}</p><p style="color:var(--muted)">${esc(r.id)} · ${esc(r.by || "User")} (${esc(rid(r))}) · ${esc(fmtDate(r))}</p>
        <p style="color:var(--muted)">Handled by: <b>${esc(r.assignedName || "Not assigned yet")}</b></p>
        <button class="btn btn-light btn-sm" data-uid="${esc(uidOf(r))}">Details</button></div>`).join("") : `<div class="notice" style="margin-top:8px">No active problem for this computer.</div>`;
    const s = specs[l.id + "-" + currentPC] || {};
    h += `<div class="spec-head"><b>Hardware Specifications</b></div>`;
    const groups = CLM.SPEC_GROUPS.map(g => ({ g, f: g.items.filter(([k]) => s[k]) })).filter(x => x.f.length);
    h += groups.length ? groups.map(({ g, f }) => `<div class="spec-group"><h4>${esc(g.title)}</h4><div class="spec-list">${f.map(([k, lb]) => `<div class="spec-item"><span>${esc(lb)}</span><b>${esc(s[k])}</b></div>`).join("")}</div></div>`).join("")
        : `<div class="notice" style="margin-top:10px">No specifications recorded for this computer yet.</div>`;
    if (done.length) h += `<p style="margin-top:16px"><b>Repair history</b> (${done.length})</p>` + done.slice(0, 5).map(r => `<div style="font-size:13px;color:var(--muted);padding:4px 0">${esc(r.type)} - resolved ${esc(fmtIso(r.resolvedAt))}${r.fixedBy ? ` by ${esc(r.fixedBy)}` : ""}</div>`).join("");
    $("pcBody").innerHTML = h;
    $("pcBody").querySelectorAll("[data-uid]").forEach(b => b.addEventListener("click", () => openReport(b.dataset.uid)));
}
const closePC = () => { $("pcModal").classList.add("hidden"); currentPC = null; };
$("closePcBtn").addEventListener("click", closePC);
$("pcModal").addEventListener("click", e => { if (e.target.id === "pcModal") closePC(); });

/* ---- reports ---- */
function renderFilters() {
    const set = (id, html) => { const el = $(id), v = el.value; el.innerHTML = html; el.value = v; };
    set("bldgFilter", bldgOptions("All Buildings")); set("rmBldg", bldgOptions("All Buildings")); set("repBldg", bldgOptions("All Buildings"));
    set("roomFilter", CLM.roomOptions(rooms, "All Rooms"));
}
function renderReports() {
    const q = $("searchBox").value.trim().toLowerCase(), bl = $("bldgFilter").value, ct = $("catFilter").value, rm = $("roomFilter").value, st = $("statusFilter").value;
    const rows = all.slice().sort(newest).filter(r => (!st || r.status === st) && (!bl || bldgOf(r) === bl) && (!ct || catOf(r) === ct) && (!rm || roomIdOf(r) === +rm) &&
        (!q || [r.id, r.pc, r.type, r.desc, r.by, r.schoolId, r._key, r.assignedName, reportRoom(r)].join(" ").toLowerCase().includes(q)));
    $("reportsBody").innerHTML = rows.length ? rows.map(r => `<tr><td>${esc(r.id)}</td><td>${reporter(r)}</td><td>${where(r)}</td><td>${esc(r.pc)}</td>
        <td>${esc(r.type)}<span class="sub">${esc(r.desc)}</span></td><td>${prioBadge(r.priority)}</td><td>${badge(r.status)}</td>
        <td>${esc(r.assignedName || "-")}${r.status === "Resolved" && r.fixedBy ? `<span class="sub">Fixed by ${esc(r.fixedBy)}</span>` : ""}</td>
        <td>${esc(fmtDate(r))}</td><td><button class="btn btn-light btn-sm" data-uid="${esc(uidOf(r))}">Details</button></td></tr>`).join("")
        : `<tr><td colspan="10" class="empty">No reports found.</td></tr>`;
}
["searchBox", "bldgFilter", "catFilter", "roomFilter", "statusFilter"].forEach(id => $(id).addEventListener("input", renderReports));
document.addEventListener("click", e => { const b = e.target.closest("#reportsBody [data-uid], #recentBody [data-uid]"); if (b) openReport(b.dataset.uid);
    const rp = e.target.closest("[data-rep]"); if (rp) { showView("reports"); $("searchBox").value = rp.dataset.rep; renderReports(); } });

function openReport(uid) { reportUid = uid; $("reportModal").classList.remove("hidden"); renderReport(); }
function renderReport() {
    const r = findR(reportUid); if (!r) { closeReport(); return; }
    $("reportTitle").textContent = `${r.id} · ${reportRoom(r)} / ${r.pc}`;
    $("reportBody").innerHTML = `<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px">${badge(r.status)} ${prioBadge(r.priority)}</div>
        <div class="spec-list">
            <div class="spec-item"><span>Building</span><b>${esc(bldgOf(r))}</b></div>
            <div class="spec-item"><span>Room type</span><b>${esc(CLM.catLabel(catOf(r)))}</b></div>
            <div class="spec-item"><span>Problem</span><b>${esc(r.type)}</b></div>
            <div class="spec-item"><span>Reported by</span><b>${esc(r.by || "User")} (${esc(rid(r))})${r.userType ? " · " + esc(r.userType) : ""}</b></div>
            <div class="spec-item"><span>Reported</span><b>${esc(fmtDate(r))}</b></div>
            <div class="spec-item"><span>Handled by</span><b>${esc(r.assignedName || "Not assigned yet")}</b></div>
            ${r.status === "Resolved" ? `<div class="spec-item"><span>Fixed by</span><b>${esc(r.fixedBy || "-")}</b></div><div class="spec-item"><span>Resolved</span><b>${esc(fmtIso(r.resolvedAt))}</b></div>` : ""}
        </div>
        <div class="spec-item" style="margin-top:8px"><span>Description</span><b>${esc(r.desc || "-")}</b></div>`;
}
const closeReport = () => { $("reportModal").classList.add("hidden"); reportUid = null; };
$("closeReportBtn").addEventListener("click", closeReport);
$("reportModal").addEventListener("click", e => { if (e.target.id === "reportModal") closeReport(); });

/* ---- reporters ---- */
function renderReporters() {
    const q = $("repSearch").value.trim().toLowerCase(), bl = $("repBldg").value, ct = $("repCat").value, map = {};
    all.forEach(r => {
        if ((bl && bldgOf(r) !== bl) || (ct && catOf(r) !== ct)) return;
        const m = map[rid(r)] = map[rid(r)] || { id: rid(r), name: r.by || "User", type: r.userType || "-", n: 0, open: 0, last: r, rooms: {} };
        m.n++; if (isOpen(r)) m.open++; if (ts(r) > ts(m.last)) m.last = r;
        const k = reportRoom(r) + " (" + bldgOf(r) + ")"; m.rooms[k] = (m.rooms[k] || 0) + 1;
    });
    const rows = Object.values(map).filter(m => !q || (m.name + " " + m.id).toLowerCase().includes(q)).sort((a, b) => ts(b.last) - ts(a.last));
    $("repBody").innerHTML = rows.length ? rows.map(m => `<tr><td>${esc(m.name)}<span class="sub">${esc(m.id)}</span></td><td>${esc(m.type)}</td><td>${m.n}</td><td>${m.open}</td><td>${esc(fmtDate(m.last))}</td>
        <td>${Object.entries(m.rooms).map(([k, n]) => `<span class="sub" style="margin:0 0 2px">${esc(k)} × ${n}</span>`).join("")}</td>
        <td><button class="btn btn-light btn-sm" data-rep="${esc(m.id)}">View reports</button></td></tr>`).join("") : `<tr><td colspan="7" class="empty">No reporters found.</td></tr>`;
}
["repSearch", "repBldg", "repCat"].forEach(id => $(id).addEventListener("input", renderReporters));

document.addEventListener("keydown", e => { if (e.key !== "Escape") return;
    for (const [id, fn] of [["reportModal", closeReport], ["pcModal", closePC], ["roomModal", closeRoom]]) if (!$(id).classList.contains("hidden")) { fn(); break; } });

function refresh() {
    if (!load()) return;
    renderFilters(); renderOverview(); renderRooms(); renderReports(); renderReporters();
    if (!$("roomModal").classList.contains("hidden")) renderRoomModal();
    if (!$("pcModal").classList.contains("hidden") && currentPC) renderPC();
    if (!$("reportModal").classList.contains("hidden")) renderReport();
}
window.addEventListener("storage", e => { if (e.key && e.key.startsWith("clmrms_")) refresh(); });
window.addEventListener("focus", refresh);
refresh();
</script>
</body>
</html>
