/* Fixture SIMULASI UI untuk pratinjau desain. BUKAN data aktual BMKG.
 * Dipakai hanya bila mode data = "simulation". File yang sama disalin ke laravel-export (public-data-simulation.js).
 * Semua nama lokasi/angka di sini adalah contoh; jangan dipakai sebagai informasi kebencanaan.
 */
export const SIM_LABEL = "SIMULASI UI — BUKAN DATA AKTUAL BMKG";

const pad = (n) => String(n).padStart(2, "0");
const fmt = (d) => d.getFullYear() + "-" + pad(d.getMonth() + 1) + "-" + pad(d.getDate()) + " " + pad(d.getHours()) + ":" + pad(d.getMinutes()) + ":00";
const DIRS = ["N", "NE", "E", "SE", "S", "SW", "W", "NW"];

// [weather_desc, t, hu, ws, wd, tcc, vs_text] — tiga hari × delapan periode (00,03,...,21)
const PLAN = [
    [["Berawan", 24, 88, 5, "S", 70, "> 10 km"], ["Berawan", 23, 90, 4, "S", 75, "> 10 km"], ["Cerah Berawan", 25, 84, 6, "SE", 40, "> 10 km"], ["Cerah", 31, 66, 8, "E", 10, "> 10 km"],
    ["Cerah", 35, 52, 10, "E", 8, "> 10 km"], ["Cerah Berawan", 34, 56, 11, "SE", 35, "> 10 km"], ["Hujan Petir", 27, 86, 18, "SW", 95, "5 km"], ["Hujan Sedang", 25, 92, 9, "S", 90, "6 km"]],
    [["Kabut", 21, 96, 2, "S", 60, "1 km"], ["Kabut", 21, 97, 2, "S", 55, "1 km"], ["Berawan", 23, 92, 4, "SE", 80, "8 km"], ["Berawan", 28, 76, 7, "E", 85, "> 10 km"],
    ["Hujan Ringan", 29, 78, 9, "E", 88, "8 km"], ["Hujan Lebat", 26, 90, 15, "NE", 98, "3 km"], ["Hujan Sedang", 25, 91, 11, "N", 92, "5 km"], ["Berawan", 24, 89, 6, "S", 80, "9 km"]],
    [["Cerah Berawan", 23, 87, 4, "S", 35, "> 10 km"], ["Cerah Berawan", 22, 88, 4, "S", 30, "> 10 km"], ["Cerah", 25, 80, 6, "SE", 15, "> 10 km"], ["Cerah", 32, 62, 9, "E", 8, "> 10 km"],
    ["Cerah", 36, 48, 12, "E", 5, "> 10 km"], ["Cerah Berawan", 33, 58, 10, "SE", 30, "> 10 km"], ["Berawan", 28, 74, 8, "S", 75, "> 10 km"], ["Hujan Ringan", 25, 88, 7, "S", 85, "8 km"]],
];

export function simForecast(now) {
    now = now || new Date();
    const start = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 0, 0, 0);
    const analysis = new Date(now.getFullYear(), now.getMonth(), now.getDate(), now.getHours() < 12 ? 0 : 12, 0, 0);
    const days = PLAN.map(function (day, di) {
        return day.map(function (r, i) {
            const d = new Date(start.getTime() + (di * 24 + i * 3) * 3600e3);
            const u = new Date(d.getTime() - 7 * 3600e3);
            return {
                local_datetime: fmt(d), utc_datetime: fmt(u).replace(/^(.{10}) (.*)$/, "$1 $2"),
                analysis_date: fmt(analysis), weather_desc: r[0], t: r[1], hu: r[2], ws: r[3], wd: r[4], tcc: r[5], vs_text: r[6],
            };
        });
    });
    return {
        lokasi: { provinsi: "Jawa Timur", kotkab: "Kabupaten Jember", kecamatan: "Wilayah contoh", desa: "Lokasi simulasi", adm4: "SIMULASI" },
        analysis_date: fmt(analysis), cuaca: days,
    };
}

export function simAlerts(state) {
    if (state === "empty") return { updated_at: null, items: [] };
    const now = new Date();
    const end = new Date(now.getTime() + 3 * 3600e3);
    return {
        updated_at: fmt(now),
        items: [{
            id: "sim-1", event: "Hujan Lebat disertai Petir", severity: "Moderate", headline: "Contoh peringatan dini untuk pratinjau desain",
            areas: ["Kecamatan Contoh A", "Kecamatan Contoh B", "Kecamatan Contoh C"],
            effective: fmt(now), expires: fmt(end),
            description: "Teks contoh. Pada data sebenarnya, ringkasan, wilayah terdampak, dan masa berlaku diambil dari CAP BMKG.",
            infographic: null,
        }],
    };
}

function quake(i, minM, spread) {
    const d = new Date(Date.now() - (i * 7 + 2) * 3600e3 * 5);
    const m = Math.round((minM + ((i * 37) % spread) / 10) * 10) / 10;
    return {
        Tanggal: pad(d.getDate()) + "-" + pad(d.getMonth() + 1) + "-" + d.getFullYear(), Jam: pad(d.getHours()) + ":" + pad(d.getMinutes()) + ":00 WIB",
        DateTime: d.toISOString(), Coordinates: "-0.00,0.00", Lintang: "0.00 LS", Bujur: "0.00 BT",
        Magnitude: m.toFixed(1), Kedalaman: (10 + ((i * 53) % 190)) + " km", Wilayah: "Contoh lokasi " + String.fromCharCode(65 + (i % 26)) + " (simulasi)",
        Potensi: m >= 7 ? "Contoh: berpotensi tsunami" : "Tidak berpotensi tsunami", Dirasakan: "", Shakemap: "",
    };
}
export function simQuakesLatest() { return { updated_at: new Date().toISOString(), item: quake(0, 5.2, 8) }; }
export function simQuakesM5() { return { updated_at: new Date().toISOString(), items: Array.from({ length: 15 }, (_, i) => quake(i, 5.0, 14)) }; }
export function simQuakesFelt() {
    return { updated_at: new Date().toISOString(), items: Array.from({ length: 15 }, (_, i) => Object.assign(quake(i + 1, 2.8, 22), { Dirasakan: "II–III contoh wilayah " + String.fromCharCode(65 + (i % 26)) })) };
}
