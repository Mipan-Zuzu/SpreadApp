<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Calendar Todo</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite('resources/css/app.css')
    <style>
        :root {
            --ivory: #E1DAD3;
            --nude: #E4C9B6;
            --dusty-rose: #D7A49A;
            --sage: #A9AF98;
            --baby-blue: #A4B1BA;
            --text-main: #4E4642;
        }

        .card-dot-menu { display: none; }
        .card-dot-menu.open { display: block; }
    </style>
</head>
<body class="min-h-screen transition-colors duration-200" id="pageBody" style="background-color: var(--ivory); color: var(--text-main);">
<div class="flex min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full p-5 transition-transform shadow-2xl duration-200 lg:static lg:w-80 lg:translate-x-0" id="sidePanel" style="background-color: #f5efeb; color: var(--text-main);">
        <div class="flex items-center gap-2 text-xl font-bold">
            <span>#Spread</span>
        </div>

        <div class="mt-5 relative">
            <i class='bx bx-search absolute left-3 top-1/2 -translate-y-1/2' style="color: var(--text-main);"></i>
            <input id="searchInput" type="text" placeholder="Search activity" class="w-full rounded-xl  py-2 pl-10 pr-3 outline-none" style="background-color: var(--ivory); color: var(--text-main);">
        </div>

        <div class="mt-6 space-y-2 text-sm">
            <h1 class="font-mono"># Future list</h1>
            <button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-white" style="background-color: var(--dusty-rose);"><i class='bx bx-calendar'></i>Calendar</button>
            <button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-white" style="background-color: var(--sage);"><i class='bx bx-list-ul'></i>To do list</button>
        </div>

        <div class="mt-6 border-t border-stone-400 pt-5">
            <p class="text-xs font-semibold">THEME</p>
            <div id="colorOptions" class="mt-3 flex items-center gap-2"></div>
        </div>

        <div class="mt-6 border-t border-stone-400 pt-5">
            <h3 class="text-sm font-semibold">Overview Today</h3>
            <ul id="overviewToday" class="mt-3 space-y-2 text-sm"></ul>
        </div>
    </aside>

    <main class="flex-1 p-4 lg:p-6">
        <div class="mb-3 flex items-center justify-between lg:hidden">
            <button id="openSidebar" class="rounded-lg border  px-3 py-2 text-sm">
                <i class='bx bx-menu mr-1'></i>Menu
            </button>
            <div class="text-xs" id="clockWitaMobile"></div>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <button id="prevMonth" class="rounded-full  p-2"><i class='bx bx-chevron-left'></i></button>
                <h1 id="monthLabel" class="text-lg font-semibold sm:text-2xl"></h1>
                <button id="nextMonth" class="rounded-full  p-2"><i class='bx bx-chevron-right'></i></button>
            </div>
            <div class="hidden text-sm lg:block" id="clockWita"></div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-3 lg:grid-cols-8 lg:gap-2">
            <div class="rounded-lg border border-stone-400 p-3 lg:col-span-1" style="background-color: #F4EEEA;">
                <p class="text-sm font-semibold">Jam</p>
                <div id="hourLabels" class="mt-3 grid grid-cols-4 gap-2 text-xs lg:grid-cols-1 lg:gap-3"></div>
            </div>
            <div class="rounded-lg shadow-2xl p-3 lg:col-span-7" style="background-color: #F4EEEA;">
                <div class="overflow-x-auto">
                    <div id="calendarGrid" class="grid min-w-[720px] grid-cols-7 gap-2"></div>
                </div>
            </div>
        </div>
    </main>
</div>

<div id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 ">
    <div class="w-full max-w-md rounded-2xl p-5 bg-[#f6f2ed]" id="modalCard" style=" color: var(--text-main);">
        <h2 id="modalTitle" class="text-lg font-semibold text-stone-800">Add Activity</h2>
        <p id="selectedDateLabel" class="mt-1 text-sm"></p>

        <div class="mt-4 space-y-3">
            <input id="activityTitle" class="w-full rounded-lg  px-3 py-2 outline-none" placeholder="Title" style="background-color: #dad1c6; color: var(--text-main);" />
            <textarea id="activityDesc" class="w-full outline-none rounded-lg  px-3 py-2" rows="3" placeholder="Description" style="background-color: #dad1c6; color: var(--text-main);"></textarea>
            <div class="grid grid-cols-2 gap-2">
                <input id="activityTime" type="time" class="outline-none focus:bg-stone-500 rounded-lg px-3 py-2" style="background-color: #dad1c6; color: var(--text-main);" />
                <select id="activityColor" class="rounded-lg px-3 py-2" style="background-color: #dad1c6; color: var(--text-main);"></select>
            </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <button id="cancelModal" class="rounded-lg border border-stone-500 px-4 py-2">Cancel</button>
            <button id="saveModal" class="rounded-lg px-4 py-2 text-white bg-[#dad1c6]">Save</button>
        </div>
    </div>
</div>

<script>
const userId = @json($userId);
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const TZ = "Asia/Makassar";

const themeList = [
    { key: "ivory", dot: "#E1DAD3", bg: "#EDE5DF", text: "#4E4642" },
    { key: "nude", dot: "#E4C9B6", bg: "#E4C9B6", text: "#4E4642" },
    { key: "dusty-rose", dot: "#D7A49A", bg: "#D7A49A", text: "#4E4642" },
    { key: "sage", dot: "#A9AF98", bg: "#A9AF98", text: "#2F3A2D" },
    { key: "baby-blue", dot: "#A4B1BA", bg: "#A4B1BA", text: "#2E3A44" },
];

const state = {
    notes: [],
    currentMonthDate: new Date(),
    selectedDate: null,
    selectedColor: "baby-blue",
    editingNoteId: null,
    search: "",
};

const userRaw = localStorage.getItem("user");
let userEmail = "";
try {
    const parsed = userRaw ? JSON.parse(userRaw) : {};
    ({ email: userEmail = "" } = parsed || {});
} catch (_) {
    userEmail = "";
}

if (!userEmail) {
    alert("Email user tidak ditemukan di localStorage user.email");
}

const el = {
    monthLabel: document.getElementById("monthLabel"),
    calendarGrid: document.getElementById("calendarGrid"),
    hourLabels: document.getElementById("hourLabels"),
    overviewToday: document.getElementById("overviewToday"),
    clockWita: document.getElementById("clockWita"),
    clockWitaMobile: document.getElementById("clockWitaMobile"),
    searchInput: document.getElementById("searchInput"),
    colorOptions: document.getElementById("colorOptions"),
    sidePanel: document.getElementById("sidePanel"),
    modal: document.getElementById("modal"),
    modalTitle: document.getElementById("modalTitle"),
    selectedDateLabel: document.getElementById("selectedDateLabel"),
    activityTitle: document.getElementById("activityTitle"),
    activityDesc: document.getElementById("activityDesc"),
    activityTime: document.getElementById("activityTime"),
    activityColor: document.getElementById("activityColor"),
    cancelModal: document.getElementById("cancelModal"),
    saveModal: document.getElementById("saveModal"),
    openSidebar: document.getElementById("openSidebar"),
    sidebarBackdrop: document.getElementById("sidebarBackdrop"),
};

const apiRequest = async (url, method, body = null) => {
    const response = await fetch(url, {
        method,
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
        },
        body: body ? JSON.stringify(body) : null,
    });

    if (!response.ok) {
        const msg = await response.text();
        throw new Error(`HTTP ${response.status}: ${msg}`);
    }

    if (response.status === 204) return null;
    return response.json();
};

const formatDateLabel = (date) => new Intl.DateTimeFormat("id-ID", {
    weekday: "long", day: "2-digit", month: "long", year: "numeric", timeZone: TZ,
}).format(date);

const toLocalDateTimeString = (date) => {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, "0");
    const dd = String(date.getDate()).padStart(2, "0");
    const hh = String(date.getHours()).padStart(2, "0");
    const mi = String(date.getMinutes()).padStart(2, "0");
    return `${yyyy}-${mm}-${dd} ${hh}:${mi}:00`;
};

const parseScheduledAt = (scheduledAt) => scheduledAt ? new Date(scheduledAt.replace(" ", "T")) : null;

const renderThemeControls = () => {
    el.colorOptions.innerHTML = "";
    el.activityColor.innerHTML = "";

    themeList.forEach((theme) => {
        const btn = document.createElement("button");
        btn.className = `h-5 w-5 rounded-full border-2 ${state.selectedColor === theme.key ? "border-black" : "border-transparent"}`;
        btn.style.backgroundColor = theme.dot;
        btn.type = "button";
        btn.onclick = () => {
            state.selectedColor = theme.key;
            renderThemeControls();
        };
        el.colorOptions.appendChild(btn);

        const opt = document.createElement("option");
        opt.value = theme.key;
        opt.textContent = theme.key;
        el.activityColor.appendChild(opt);
    });

    el.activityColor.value = state.selectedColor;
};

const getThemeCardStyle = (key) => {
    const theme = themeList.find((v) => v.key === key) || themeList[0];
    return `background-color:${theme.bg}; color:${theme.text};`;
};

const openModal = (date, note = null) => {
    state.selectedDate = date;
    state.editingNoteId = note?.id || null;
    el.modalTitle.textContent = note ? "Edit Activity" : "Add Activity";
    el.selectedDateLabel.textContent = formatDateLabel(date);
    el.activityTitle.value = note?.title || "";
    el.activityDesc.value = note?.body || "";

    const defaultTime = note?.scheduled_at ? parseScheduledAt(note.scheduled_at) : date;
    const hh = String(defaultTime.getHours()).padStart(2, "0");
    const mm = String(defaultTime.getMinutes()).padStart(2, "0");
    el.activityTime.value = `${hh}:${mm}`;

    el.activityColor.value = note?.color || state.selectedColor;
    el.modal.classList.remove("hidden");
    el.modal.classList.add("flex");
};

const closeModal = () => {
    el.modal.classList.add("hidden");
    el.modal.classList.remove("flex");
};

const saveActivity = async () => {
    if (!el.activityTitle.value.trim()) {
        alert("Title wajib diisi");
        return;
    }

    const base = new Date(state.selectedDate);
    const [h, m] = el.activityTime.value.split(":").map(Number);
    base.setHours(Number.isNaN(h) ? 9 : h, Number.isNaN(m) ? 0 : m, 0, 0);

    const payload = {
        email: userEmail,
        title: el.activityTitle.value.trim(),
        body: el.activityDesc.value.trim(),
        scheduled_at: toLocalDateTimeString(base),
        color: el.activityColor.value || state.selectedColor,
    };

    if (state.editingNoteId) {
        await apiRequest(`/user/${userId}/notes/${state.editingNoteId}`, "PUT", payload);
    } else {
        await apiRequest(`/user/${userId}/notes`, "POST", payload);
    }

    closeModal();
    await loadNotes();
};

const deleteNote = async (id) => {
    if (!confirm("Hapus activity ini?")) return;
    await apiRequest(`/user/${userId}/notes/${id}`, "DELETE", { email: userEmail });
    await loadNotes();
};

const renderOverview = () => {
    const todayKey = new Intl.DateTimeFormat("en-CA", { timeZone: TZ }).format(new Date());
    const items = state.notes
        .filter((n) => n.scheduled_at)
        .filter((n) => new Intl.DateTimeFormat("en-CA", { timeZone: TZ }).format(parseScheduledAt(n.scheduled_at)) === todayKey)
        .sort((a, b) => new Date(a.scheduled_at) - new Date(b.scheduled_at));

    el.overviewToday.innerHTML = items.length
        ? items.map((n) => `<li class="rounded-md border border-stone-300 p-2" style="background-color:#F8F3EF;"><p class="font-medium">${n.title}</p><p class="text-xs">${new Intl.DateTimeFormat("id-ID", { hour: "2-digit", minute: "2-digit", hour12: true, timeZone: TZ }).format(parseScheduledAt(n.scheduled_at))}</p></li>`).join("")
        : "<li style='opacity:.7;'>Belum ada kegiatan hari ini</li>";
};

const renderHourLabels = () => {
    el.hourLabels.innerHTML = "";
    for (let i = 6; i <= 21; i++) {
        const ap = i >= 12 ? "PM" : "AM";
        const hour = i % 12 || 12;
        const div = document.createElement("div");
        div.textContent = `${hour}:00 ${ap}`;
        el.hourLabels.appendChild(div);
    }
};

const getMonthDates = () => {
    const y = state.currentMonthDate.getFullYear();
    const m = state.currentMonthDate.getMonth();
    const firstDay = new Date(y, m, 1);
    const startDay = firstDay.getDay();
    const start = new Date(y, m, 1 - startDay);
    const dates = [];
    for (let i = 0; i < 42; i++) {
        const d = new Date(start);
        d.setDate(start.getDate() + i);
        dates.push(d);
    }
    return dates;
};

const renderCalendar = () => {
    const monthTitle = new Intl.DateTimeFormat("id-ID", { month: "long", year: "numeric", timeZone: TZ }).format(state.currentMonthDate);
    el.monthLabel.textContent = monthTitle;

    const filtered = state.search
        ? state.notes.filter((n) => `${n.title} ${n.body}`.toLowerCase().includes(state.search.toLowerCase()))
        : state.notes;

    const dates = getMonthDates();
    el.calendarGrid.innerHTML = "";

    const dayNames = ["Ming", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
    dayNames.forEach((n) => {
        const head = document.createElement("div");
        head.className = "px-1 pb-1 text-xs font-semibold";
        head.textContent = n;
        el.calendarGrid.appendChild(head);
    });

    dates.forEach((date) => {
        const sameMonth = date.getMonth() === state.currentMonthDate.getMonth();
        const dayNotes = filtered
            .filter((note) => note.scheduled_at)
            .filter((note) => {
                const d = parseScheduledAt(note.scheduled_at);
                return d.getFullYear() === date.getFullYear() && d.getMonth() === date.getMonth() && d.getDate() === date.getDate();
            })
            .sort((a, b) => new Date(a.scheduled_at) - new Date(b.scheduled_at));

        const cell = document.createElement("div");
        cell.className = `min-h-40 rounded-lg border p-2 ${sameMonth ? "border-stone-300" : "border-stone-400 opacity-70"}`;
        cell.style.backgroundColor = sameMonth ? "#F6EFEB" : "#ECE6E1";
        cell.innerHTML = `<div class="mb-2 flex items-center justify-between"><span class="text-xs font-semibold">${date.getDate()}</span><button class="rounded px-2 py-1 text-xs text-white" style="background-color: var(--dusty-rose);">+</button></div>`;

        cell.querySelector("button").onclick = () => openModal(date);

        dayNotes.forEach((note) => {
            const card = document.createElement("div");
            card.className = "relative mb-2 rounded-md border border-stone-300 p-2 text-xs";
            card.style = getThemeCardStyle(note.color);
            card.innerHTML = `
                <div class="flex items-start justify-between gap-2">
                    <div class="cursor-pointer" data-role="open-detail">
                        <p class="font-semibold">${note.title}</p>
                        <p>${new Intl.DateTimeFormat("id-ID", { hour: "2-digit", minute: "2-digit", hour12: true, timeZone: TZ }).format(parseScheduledAt(note.scheduled_at))}</p>
                    </div>
                    <button class="text-base leading-none" data-role="menu-trigger"><i class='bx bx-dots-horizontal-rounded'></i></button>
                </div>
                <div class="card-dot-menu absolute right-1 top-7 z-20 w-24 rounded border border-stone-500 p-1 shadow" style="background-color:#F8F3EF; color: var(--text-main);">
                    <button class="block w-full rounded px-2 py-1 text-left hover:bg-stone-400" data-role="edit">Edit</button>
                    <button class="block w-full rounded px-2 py-1 text-left text-red-600 hover:bg-red-50" data-role="delete">Delete</button>
                </div>
            `;

            card.querySelector('[data-role="open-detail"]').onclick = () => {
                alert(`${note.title}\n\n${note.body || "Tanpa deskripsi"}`);
            };

            const trigger = card.querySelector('[data-role="menu-trigger"]');
            const menu = card.querySelector('.card-dot-menu');
            trigger.onclick = (e) => {
                e.stopPropagation();
                menu.classList.toggle("open");
            };

            card.querySelector('[data-role="edit"]').onclick = () => openModal(parseScheduledAt(note.scheduled_at), note);
            card.querySelector('[data-role="delete"]').onclick = () => deleteNote(note.id);
            cell.appendChild(card);
        });

        el.calendarGrid.appendChild(cell);
    });
};

const loadNotes = async () => {
    if (!userEmail) return;
    const data = await apiRequest(`/user/${userId}/notes?email=${encodeURIComponent(userEmail)}`, "GET");
    state.notes = Array.isArray(data) ? data : [];
    renderOverview();
    renderCalendar();
};

const tickClock = () => {
    const timeText = new Intl.DateTimeFormat("id-ID", {
        weekday: "long", day: "2-digit", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: false, timeZone: TZ
    }).format(new Date()) + " WITA";
    el.clockWita.textContent = timeText;
    el.clockWitaMobile.textContent = timeText;
};

const openSidebar = () => {
    el.sidePanel.classList.remove("-translate-x-full");
    el.sidebarBackdrop.classList.remove("hidden");
};

const closeSidebar = () => {
    if (window.innerWidth >= 1024) return;
    el.sidePanel.classList.add("-translate-x-full");
    el.sidebarBackdrop.classList.add("hidden");
};

document.addEventListener("click", () => {
    document.querySelectorAll(".card-dot-menu.open").forEach((m) => m.classList.remove("open"));
});

document.getElementById("prevMonth").onclick = () => {
    state.currentMonthDate.setMonth(state.currentMonthDate.getMonth() - 1);
    renderCalendar();
};

document.getElementById("nextMonth").onclick = () => {
    state.currentMonthDate.setMonth(state.currentMonthDate.getMonth() + 1);
    renderCalendar();
};

el.searchInput.oninput = (e) => {
    state.search = e.target.value;
    renderCalendar();
};

el.openSidebar.onclick = openSidebar;
el.sidebarBackdrop.onclick = closeSidebar;
window.addEventListener("resize", closeSidebar);

el.cancelModal.onclick = closeModal;
el.saveModal.onclick = saveActivity;

renderThemeControls();
renderHourLabels();
tickClock();
setInterval(tickClock, 1000);
loadNotes().catch((err) => {
    console.error(err);
    alert("Gagal load data notes: " + err.message);
});
</script>
</body>
</html>
