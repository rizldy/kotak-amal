/**
 * ==========================================================================
 * AJAX POLLING & REAL-TIME CONNECTION WATCHER - ESP32 SENSOR
 * ==========================================================================
 */

let lastDataTimestamp = Date.now();
const connectionTimeout = 4000; // Toleransi 4 detik
let isPolling = false;

function formatRupiahJs(angka) {
  const num = Number(angka) || 0;
  return "Rp" + num.toLocaleString("id-ID");
}

function styleKategoriBox(el, kategori) {
  if (!el) return;
  if (kategori === "SISTEM GAGAL" || kategori === "TIDAK TERDAFTAR") {
    el.className =
      "bg-red-50 border border-red-200 rounded-2xl px-5 py-5 text-center text-xl md:text-3xl font-extrabold text-red-700 shadow-inner";
  } else if (kategori === "KOSONG" || kategori === "---") {
    el.className =
      "bg-gray-100 border border-gray-200 rounded-2xl px-5 py-5 text-center text-xl md:text-3xl font-extrabold text-gray-600 shadow-inner";
  } else {
    el.className =
      "bg-emerald-50 border border-emerald-200 rounded-2xl px-5 py-5 text-center text-xl md:text-3xl font-extrabold text-emerald-900 shadow-inner";
  }
}

async function ambilDataLive() {
  if (isPolling) return;
  isPolling = true;

  try {
    const apiUrl = window.LIVE_API_URL || "/api/get-live";
    const response = await fetch(apiUrl, {
      method: "GET",
      cache: "no-store",
    });

    if (!response.ok) throw new Error("Server error");

    const data = await response.json();

    if (
      data.status_perangkat === "OFFLINE" ||
      data.status_perangkat === "ESP32 DOWN / OFFLINE"
    ) {
      setDisconnectedUI(data.status_perangkat);
      updateDeviceCard("OFFLINE", "TIDAK TERHUBUNG");
      return;
    }

    lastDataTimestamp = Date.now();
    setConnectedUI();
    updateDeviceCard("CONNECTED", data.status_sensor || "NORMAL (OK)");

    const lblKategori = document.getElementById("lblKategori");
    const kategoriVal = data.kategori ?? "Tidak Terdeteksi";
    if (lblKategori) {
      lblKategori.innerText = kategoriVal;
      styleKategoriBox(lblKategori, kategoriVal);
    }

    const elSaldo = document.getElementById("valTotalSaldo");
    if (elSaldo) {
      elSaldo.innerText = formatRupiahJs(data.total_saldo ?? 0);
    }

    document.getElementById("valC").innerText = data.c ?? 0;
    document.getElementById("valWaktu").innerText = data.waktu ?? "-";

    const r = Math.max(0, Math.min(100, Number(data.r_pct) || 0));
    const g = Math.max(0, Math.min(100, Number(data.g_pct) || 0));
    const b = Math.max(0, Math.min(100, Number(data.b_pct) || 0));

    document.getElementById("valR").innerText = r + "%";
    document.getElementById("valG").innerText = g + "%";
    document.getElementById("valB").innerText = b + "%";

    document.getElementById("barR").style.width = r + "%";
    document.getElementById("barG").style.width = g + "%";
    document.getElementById("barB").style.width = b + "%";
  } catch (error) {
    console.error("Koneksi terputus:", error);
    setDisconnectedUI("SERVER / JARINGAN DOWN");
    updateDeviceCard("DISCONNECTED", "GAGAL MEMUAT DATA");
  } finally {
    isPolling = false;
  }
}

function setConnectedUI() {
  const container = document.getElementById("connectionStatus");
  const dot = document.getElementById("statusDot");
  const text = document.getElementById("statusText");

  if (container && dot && text) {
    container.className =
      "flex items-center gap-2 bg-emerald-100 text-emerald-800 px-4 py-2 rounded-full border border-emerald-200 text-xs md:text-sm font-bold transition-all duration-300";
    dot.className = "w-2.5 h-2.5 rounded-full bg-emerald-500 pulse-dot";
    text.innerText = "LIVE CONNECTED";
  }
}

function setDisconnectedUI(reason) {
  const container = document.getElementById("connectionStatus");
  const dot = document.getElementById("statusDot");
  const text = document.getElementById("statusText");

  if (container && dot && text) {
    container.className =
      "flex items-center gap-2 bg-red-100 text-red-800 px-4 py-2 rounded-full border border-red-200 text-xs md:text-sm font-bold transition-all duration-300";
    dot.className = "w-2.5 h-2.5 rounded-full bg-red-500";
    text.innerText = reason;
  }
}

function updateDeviceCard(statusEsp, statusSens) {
  const badgeEsp = document.getElementById("badgeEspStatus");
  const badgeSens = document.getElementById("badgeSensorStatus");

  if (badgeEsp) {
    if (statusEsp === "CONNECTED") {
      badgeEsp.innerText = "ONLINE (AKTIF)";
      badgeEsp.className =
        "text-sm font-extrabold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-200";
    } else {
      badgeEsp.innerText = "OFFLINE (DOWN)";
      badgeEsp.className =
        "text-sm font-extrabold text-red-600 bg-red-50 px-3 py-1 rounded-lg border border-red-200 animate-pulse";
    }
  }

  if (badgeSens) {
    if (statusSens.includes("NORMAL")) {
      badgeSens.innerText = statusSens;
      badgeSens.className =
        "text-sm font-extrabold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-200";
    } else {
      badgeSens.innerText = "CRASH / TIDAK MERESPONS";
      badgeSens.className =
        "text-sm font-extrabold text-amber-600 bg-amber-50 px-3 py-1 rounded-lg border border-amber-200 animate-pulse";
    }
  }
}

setInterval(() => {
  if (Date.now() - lastDataTimestamp > connectionTimeout) {
    setDisconnectedUI("ESP32 DOWN / OFFLINE");
    updateDeviceCard("OFFLINE", "TIDAK TERDETEKSI");
  }
}, 1000);

setInterval(ambilDataLive, 400);

document.addEventListener("DOMContentLoaded", () => {
  ambilDataLive();
});
