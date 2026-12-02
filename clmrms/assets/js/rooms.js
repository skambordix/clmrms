/* =====================================================================
   CLMRMS shared room model  (window.CLM)
   Every portal (user, admin, staff, director) loads this file so rooms,
   buildings, types and floor plans behave the same everywhere.
   Rooms are stored in localStorage "clmrms_labs" (name kept for
   compatibility): { id, name, pcs, aliases[], building, category }
   ===================================================================== */
(function () {
    const KEY = "clmrms_labs", SEED_KEY = "clmrms_rooms_seed_v2";
    const MAIN = "Main Building", SHS = "Senior High School Building";

    const CATEGORIES = { laboratory: "Laboratory", library: "Library", office: "Office" };
    const CAT_ORDER = ["laboratory", "library", "office"];

    // Starting rooms. Counts for the NEW rooms are placeholders - edit them in Admin > Rooms.
    const SEED = [
        { id: 1, name: "Slab 1", pcs: 45, building: MAIN, category: "laboratory" },
        { id: 2, name: "Slab 2", pcs: 45, building: MAIN, category: "laboratory" },
        { id: 3, name: "Slab 3", pcs: 45, building: MAIN, category: "laboratory" },
        { id: 4, name: "Slab 4", pcs: 45, building: MAIN, category: "laboratory" },
        { id: 5, name: "Slab 5", pcs: 45, building: MAIN, category: "laboratory" },
        { id: 6, name: "SHS Laboratory 1", pcs: 40, building: SHS, category: "laboratory" },
        { id: 7, name: "Library", pcs: 10, building: MAIN, category: "library" },
        { id: 8, name: "Cashier Office", pcs: 2, building: MAIN, category: "office" },
        { id: 9, name: "Admission Office", pcs: 3, building: MAIN, category: "office" },
        { id: 10, name: "Clinic", pcs: 1, building: MAIN, category: "office" }
    ];

    const readJSON = (k, f) => { try { const v = JSON.parse(localStorage.getItem(k)); return v == null ? f : v; } catch (e) { return f; } };
    const writeJSON = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };
    const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

    function normalize(r) {
        const cat = CATEGORIES[r.category] ? r.category : "laboratory";
        return { id: +r.id, name: String(r.name), pcs: +r.pcs || 1, aliases: Array.isArray(r.aliases) ? r.aliases : [],
            building: (r.building && String(r.building).trim()) || MAIN, category: cat };
    }

    /* Loads rooms. Fresh install: all seed rooms. Existing install: old rooms are kept
       (given a building + type) and the new seed rooms are added once, never twice. */
    function loadRooms() {
        let a = readJSON(KEY, null);
        const seeded = !!readJSON(SEED_KEY, false);
        if (!Array.isArray(a) || !a.length) {
            a = SEED.map(normalize);
            writeJSON(KEY, a); writeJSON(SEED_KEY, true);
            return a;
        }
        let changed = false;
        a = a.map(r => { const n = normalize(r); if (!r.building || !r.category) changed = true; return n; });
        if (!seeded) {
            SEED.filter(s => s.id > 5).forEach(s => {
                const taken = a.some(r => r.name.toLowerCase() === s.name.toLowerCase());
                if (!taken) a.push(normalize({ ...s, id: Math.max(0, ...a.map(r => r.id)) + 1 }));
            });
            writeJSON(SEED_KEY, true); changed = true;
        }
        if (changed) writeJSON(KEY, a);
        return a;
    }
    const saveRooms = rooms => writeJSON(KEY, rooms);

    /* Room matching for a report: labId, current name, former name, legacy "Slab N". */
    function roomIdOf(rooms, r) {
        if (r.labId != null && rooms.some(x => x.id === +r.labId)) return +r.labId;
        const s = String(r.lab ?? "").trim().toLowerCase();
        const cur = rooms.find(x => x.name.toLowerCase() === s);
        if (cur) return cur.id;
        const old = rooms.find(x => x.aliases.some(a => a.toLowerCase() === s));
        if (old) return old.id;
        const m = s.match(/^slab\s*(\d+)$/);
        return m && rooms.some(x => x.id === +m[1]) ? +m[1] : NaN;
    }

    const PLURAL = { laboratory: "Laboratories", library: "Library", office: "Offices" };
    const catLabel = c => CATEGORIES[c] || "Laboratory";
    const buildings = rooms => [...new Set(rooms.map(r => r.building))].sort((a, b) => (a === MAIN ? -1 : b === MAIN ? 1 : a.localeCompare(b)));

    /* [{ building, cats:[{ category, label, rooms[] }] }] - the one structure every portal lists rooms by. */
    function group(rooms) {
        return buildings(rooms).map(b => ({
            building: b,
            cats: CAT_ORDER.map(c => ({ category: c, label: PLURAL[c],
                rooms: rooms.filter(r => r.building === b && r.category === c) })).filter(x => x.rooms.length)
        }));
    }
    function groupLabel(c) { return PLURAL[c]; }

    /* <select> options grouped by building: <optgroup label="Main Building"> ... */
    function roomOptions(rooms, placeholder) {
        let h = placeholder ? `<option value="">${esc(placeholder)}</option>` : "";
        buildings(rooms).forEach(b => {
            h += `<optgroup label="${esc(b)}">`;
            rooms.filter(r => r.building === b)
                .sort((x, y) => CAT_ORDER.indexOf(x.category) - CAT_ORDER.indexOf(y.category) || x.id - y.id)
                .forEach(r => { h += `<option value="${r.id}">${esc(r.name)} (${catLabel(r.category)})</option>`; });
            h += `</optgroup>`;
        });
        return h;
    }

    /* ---------------- Floor plans ---------------- */
    const pcName = n => "PC-" + String(n).padStart(2, "0");
    function planFor(room) {
        const B = (typeof BLUEPRINTS !== "undefined") ? BLUEPRINTS : {};
        return room.plan || B[String(room.id)] || null;
    }
    /* opts.state(pc) -> "fixed" | "problem" | "progress";  opts.title(pc) -> tooltip.
       Returns HTML. Computer sets carry data-pc so the page can attach click handlers. */
    function floorPlan(room, opts) {
        opts = opts || {};
        const state = opts.state || (() => "fixed"), title = opts.title || (() => "");
        const seat = (i, extra) => `<div class="pc ${state(i)}" data-pc="${i}" title="${esc(title(i))}"${extra || ""}>${pcName(i)}</div>`;
        const plan = planFor(room);

        if (plan) {   // custom blueprint
            const listed = new Set((plan.seats || []).map(s => +s.pc));
            const missing = []; for (let i = 1; i <= room.pcs; i++) if (!listed.has(i)) missing.push(i);
            const bg = plan.image ? `background-image:url('${esc(plan.image)}');background-size:100% 100%;` : "";
            const fx = (plan.fixtures || []).map(f =>
                `<div class="fx fx-${esc(f.kind || "block")}" style="left:${f.x}%;top:${f.y}%;width:${f.w}%;height:${f.h}%">${esc(f.label || "")}</div>`).join("");
            const st = (plan.seats || []).filter(s => s.pc >= 1 && s.pc <= room.pcs).map(s =>
                `<div class="pc ${state(+s.pc)}" data-pc="${+s.pc}" title="${esc(title(+s.pc))}" style="left:${s.x}%;top:${s.y}%;width:${s.w}%;height:${s.h}%">${esc(s.label || pcName(s.pc))}</div>`).join("");
            return `<div class="plan" style="aspect-ratio:${+plan.aspect || 1.6};${bg}">${fx}${st}</div>` +
                (missing.length ? `<div class="plan-missing"><b>Not on the plan yet</b><div class="plan-missing-grid">${missing.map(i => seat(i)).join("")}</div></div>` : "");
        }
        if (room.category === "laboratory") {   // classroom layout from the sketch
            const s = i => i > room.pcs ? `<div class="gap"></div>` : seat(i);
            let h = `<div class="room-inner"><div class="room-front">
                <div class="instr">PC-00<br>Instructor PC</div><div class="tv">TV</div><div class="door">Door</div></div>`;
            for (let r = 0; r < Math.ceil(room.pcs / 7); r++) {
                const b = r * 7; h += `<div class="seat-row">`;
                for (let c = 1; c <= 4; c++) h += s(b + c);
                h += `<div class="gap"></div>`;
                for (let c = 5; c <= 7; c++) h += s(b + c);
                h += `</div>`;
            }
            return h + `<div class="aisle-label">Front of room is at the top</div></div>`;
        }
        // Library / office: simple grid, entrance at the bottom
        const cols = Math.min(5, Math.max(1, room.pcs));
        let h = `<div class="room-inner room-simple"><div class="room-front"><div class="instr">${esc(room.name)}</div><div class="tv">${esc(catLabel(room.category).toUpperCase())}</div><div class="door">Entrance</div></div>
            <div class="simple-grid" style="grid-template-columns:repeat(${cols},minmax(0,1fr))">`;
        for (let i = 1; i <= room.pcs; i++) h += seat(i);
        return h + `</div><div class="aisle-label">Layout will follow the blueprint once it is added</div></div>`;
    }

    /* ---------------- Hardware specs ---------------- */
    const SPEC_GROUPS = [
        { title: "Peripherals", items: [
            ["monitorModel", "Monitor - Brand / Model"], ["monitorSN", "Monitor - S/N"],
            ["keyboardModel", "Keyboard - Brand / Model"], ["keyboardSN", "Keyboard - S/N"],
            ["mouseModel", "Mouse - Brand / Model"], ["mouseSN", "Mouse - S/N"] ] },
        { title: "System Unit (inside the CPU)", items: [
            ["sysSN", "System Unit S/N"], ["cpu", "Processor"], ["motherboard", "Motherboard"], ["mbSN", "Motherboard S/N"],
            ["ram", "Memory (RAM)"], ["ramSN", "RAM S/N"], ["storage", "Hard Disk / SSD"], ["storageSN", "Hard Disk / SSD S/N"],
            ["gpu", "Graphics Card"], ["psu", "Power Supply"], ["os", "Operating System"], ["notes", "Other / Notes"] ] }
    ];

    window.CLM = { KEY, MAIN, SHS, CATEGORIES, CAT_ORDER, SEED, loadRooms, saveRooms, normalize, roomIdOf, catLabel, groupLabel,
        buildings, group, roomOptions, floorPlan, planFor, pcName, SPEC_GROUPS, esc };
})();
