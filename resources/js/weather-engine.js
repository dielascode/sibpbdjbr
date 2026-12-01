/* Weather atmosphere engine — BPBD Jember.
 * Framework-agnostic, zero dependencies. Satu <canvas> dengan transisi halus antar kondisi.
 * Dipakai oleh React (src) dan Laravel export (resources/js/weather-engine.js) — file ini identik.
 */

/* ---------- Konfigurasi ---------- */
// Ambang efek panas (heat haze). Cerah TIDAK otomatis panas: efek hanya aktif bila suhu >= thresholdC
// dan kondisi bukan hujan/kabut. Ubah nilai di sini.
export const HEAT_CONFIG = { thresholdC: 34 };
// Jam malam (waktu lokal prakiraan) — memengaruhi langit, bulan dan bintang.
export const NIGHT = { from: 18, to: 6 };

export const CONDITIONS = {
    clear: { label: "Cerah" },
    partly: { label: "Cerah Berawan" },
    cloudy: { label: "Berawan" },
    rainLight: { label: "Hujan Ringan" },
    rainMed: { label: "Hujan Sedang" },
    rainHeavy: { label: "Hujan Lebat" },
    thunder: { label: "Hujan Petir" },
    fog: { label: "Kabut" },
    hot: { label: "Panas" },
};

/** Petakan weather_desc BMKG (bahasa Indonesia) + suhu ke kunci kondisi visual. */
export function classifyWeather(desc, tempC, cfg) {
    const t = (desc || "").toLowerCase();
    const th = (cfg || HEAT_CONFIG).thresholdC;
    if (t.includes("petir")) return "thunder";
    if (t.includes("lebat")) return "rainHeavy";
    if (t.includes("sedang")) return "rainMed";
    if (t.includes("hujan")) return "rainLight";
    if (t.includes("kabut") || t.includes("udara kabur") || t.includes("asap")) return "fog";
    let base = "clear";
    if (t.includes("cerah berawan")) base = "partly";
    else if (t.includes("berawan")) base = "cloudy";
    else if (t.includes("cerah")) base = "clear";
    else return "cloudy";
    if (typeof tempC === "number" && tempC >= th && (base === "clear" || base === "partly")) return "hot";
    return base;
}

export function isNightHour(hour) {
    return hour >= NIGHT.from || hour < NIGHT.to;
}

/* Ikon outline (markup dalam <svg viewBox="0 0 48 48">) */
export const ICONS = {
    clear: '<circle cx="24" cy="24" r="8"/><path d="M24 5v5M24 38v5M5 24h5M38 24h5M10.6 10.6l3.5 3.5M33.9 33.9l3.5 3.5M10.6 37.4l3.5-3.5M33.9 14.1l3.5-3.5"/>',
    partly: '<circle cx="17" cy="16" r="6"/><path d="M17 4v3M5 16h3M8.5 7.5l2 2M25.5 7.5l-2 2"/><path d="M16 38h19a7 7 0 0 0 .6-14 10 10 0 0 0-19.2 2A6 6 0 0 0 16 38z"/>',
    cloudy: '<path d="M14 38h22a8 8 0 0 0 .8-16 12 12 0 0 0-23-2.2A9 9 0 0 0 14 38z"/>',
    rain: '<path d="M14 28h21a7 7 0 0 0 .7-14 11 11 0 0 0-21-2A8 8 0 0 0 14 28z"/><path d="M17 33l-2 6M25 33l-2 6M33 33l-2 6"/>',
    thunder: '<path d="M14 26h21a7 7 0 0 0 .7-14 11 11 0 0 0-21-2A8 8 0 0 0 14 26z"/><path d="M25 28l-5 8h6l-3 8"/>',
    fog: '<path d="M12 18h24M8 25h32M12 32h24M16 39h16"/>',
    hot: '<path d="M24 6v22"/><path d="M19 28a7 7 0 1 0 10 0"/><circle cx="24" cy="35" r="3"/><path d="M33 12h6M33 18h4"/>',
};
export function iconKey(cond) {
    return { rainLight: "rain", rainMed: "rain", rainHeavy: "rain" }[cond] || cond;
}
export function iconSvg(cond, cls) {
    return '<svg class="' + (cls || "") + '" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + ICONS[iconKey(cond)] + "</svg>";
}

/* ---------- Target visual per kondisi ---------- */
const T = {
    clear: { top: [34, 108, 190], bot: [133, 196, 238], orb: 1, cloud: 0.05, dark: 0, rain: 0, fog: 0, haze: 0, motes: 1, storm: 0, slant: 0 },
    partly: { top: [40, 112, 190], bot: [140, 195, 236], orb: 0.85, cloud: 0.45, dark: 0.05, rain: 0, fog: 0, haze: 0, motes: 0.5, storm: 0, slant: 0 },
    cloudy: { top: [86, 108, 134], bot: [160, 178, 196], orb: 0.15, cloud: 0.9, dark: 0.25, rain: 0, fog: 0, haze: 0, motes: 0, storm: 0, slant: 0 },
    rainLight: { top: [70, 100, 140], bot: [140, 165, 190], orb: 0, cloud: 0.8, dark: 0.35, rain: 0.28, fog: 0.08, haze: 0, motes: 0, storm: 0, slant: 0.12 },
    rainMed: { top: [44, 68, 108], bot: [100, 128, 160], orb: 0, cloud: 0.95, dark: 0.55, rain: 0.6, fog: 0.1, haze: 0, motes: 0, storm: 0, slant: 0.16 },
    rainHeavy: { top: [24, 38, 70], bot: [64, 86, 118], orb: 0, cloud: 1, dark: 0.8, rain: 1, fog: 0.14, haze: 0, motes: 0, storm: 0, slant: 0.22 },
    thunder: { top: [16, 24, 50], bot: [52, 66, 98], orb: 0, cloud: 1, dark: 0.95, rain: 0.85, fog: 0.1, haze: 0, motes: 0, storm: 1, slant: 0.2 },
    fog: { top: [112, 128, 146], bot: [186, 196, 206], orb: 0.1, cloud: 0.3, dark: 0.1, rain: 0, fog: 1, haze: 0, motes: 0, storm: 0, slant: 0 },
    hot: { top: [58, 120, 196], bot: [255, 214, 150], orb: 1.2, cloud: 0.05, dark: 0, rain: 0, fog: 0, haze: 1, motes: 0.6, storm: 0, slant: 0 },
};
const NIGHT_TOP = [6, 12, 32], NIGHT_BOT = [24, 36, 72];
const KEYS = ["tr", "tg", "tb", "br", "bg", "bb", "orb", "cloud", "dark", "rain", "fog", "haze", "motes", "storm", "slant", "night"];

function targetOf(cond, night) {
    const c = T[cond] || T.cloudy;
    const k = night ? 0.78 : 0;
    const mix = (a, b) => a + (b - a) * k;
    return {
        tr: mix(c.top[0], NIGHT_TOP[0]), tg: mix(c.top[1], NIGHT_TOP[1]), tb: mix(c.top[2], NIGHT_TOP[2]),
        br: mix(c.bot[0], NIGHT_BOT[0]), bg: mix(c.bot[1], NIGHT_BOT[1]), bb: mix(c.bot[2], NIGHT_BOT[2]),
        orb: c.orb, cloud: c.cloud, dark: c.dark, rain: c.rain, fog: c.fog, haze: night ? c.haze * 0.3 : c.haze,
        motes: c.motes, storm: c.storm, slant: c.slant, night: night ? 1 : 0,
    };
}

const rnd = (a, b) => a + Math.random() * (b - a);

/**
 * createWeatherScene(canvas, { lite })
 * lite: partikel & lapisan dikurangi (preview Beranda / mobile).
 * return { set(cond, {night}), destroy() }
 */
export function createWeatherScene(canvas, opts) {
    opts = opts || {};
    const ctx = canvas.getContext("2d");
    const reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const lite = () => !!opts.lite || window.innerWidth < 720;
    let w = 0, h = 0, dpr = 1, raf = 0, last = 0, visible = true, dead = false, firstSet = true;
    const cur = targetOf("clear", false);
    let tgt = targetOf("clear", false);

    const MAXRAIN = 260, MAXCLOUD = 9, MAXMOTE = 40, MAXSTAR = 70;
    const rain = Array.from({ length: MAXRAIN }, () => ({ x: Math.random(), y: Math.random(), l: rnd(0.02, 0.05), v: rnd(0.9, 1.5) }));
    const clouds = Array.from({ length: MAXCLOUD }, (_, i) => ({
        x: Math.random(), y: 0.08 + Math.random() * 0.38, s: rnd(0.16, 0.3), v: rnd(0.004, 0.012) * (i % 2 ? 1 : 0.7), d: 0.5 + (i % 3) * 0.25,
        puffs: Array.from({ length: 5 }, (_, j) => ({ dx: (j - 2) * 0.5 + rnd(-0.1, 0.1), dy: rnd(-0.25, 0.1), r: rnd(0.55, 1) })),
    }));
    const motes = Array.from({ length: MAXMOTE }, () => ({ x: Math.random(), y: Math.random(), r: rnd(0.8, 2.6), p: Math.random() * 6, v: rnd(0.004, 0.012) }));
    const stars = Array.from({ length: MAXSTAR }, () => ({ x: Math.random(), y: Math.random() * 0.6, r: rnd(0.5, 1.5), p: Math.random() * 6 }));
    const bolt = { a: 0, next: 4, t: 0 };

    function resize() {
        const r = canvas.getBoundingClientRect();
        dpr = Math.min(window.devicePixelRatio || 1, lite() ? 1 : 1.5);
        w = Math.max(1, r.width); h = Math.max(1, r.height);
        canvas.width = Math.round(w * dpr); canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        if (reduce) draw(0);
    }
    const rgb = (r, g, b, a) => "rgba(" + (r | 0) + "," + (g | 0) + "," + (b | 0) + "," + a + ")";

    function draw(dt) {
        const c = cur, t = performance.now() / 1000, L = lite();
        const g = ctx.createLinearGradient(0, 0, 0, h);
        g.addColorStop(0, rgb(c.tr, c.tg, c.tb, 1)); g.addColorStop(1, rgb(c.br, c.bg, c.bb, 1));
        ctx.fillStyle = g; ctx.fillRect(0, 0, w, h);

        const clearness = Math.max(0, 1 - c.cloud * 1.1 - c.fog);
        if (c.night > 0.05 && clearness > 0.05) {
            const n = L ? 30 : MAXSTAR;
            for (let i = 0; i < n; i++) {
                const s = stars[i], a = (0.35 + 0.35 * Math.sin(t * 0.8 + s.p)) * clearness * c.night;
                ctx.fillStyle = "rgba(255,255,255," + a.toFixed(3) + ")";
                ctx.beginPath(); ctx.arc(s.x * w, s.y * h, s.r, 0, 6.283); ctx.fill();
            }
        }

        const ox = w * (w < 720 ? 0.74 : 0.78), oy = h * 0.28;
        const orbA = Math.min(1, c.orb) * (1 - c.dark * 0.7) * (1 - c.fog * 0.6);
        if (orbA > 0.01) {
            const R = Math.min(w, h) * 0.5, night = c.night > 0.5;
            const warm = night ? [200, 215, 255] : [255, 226, 150];
            const glow = ctx.createRadialGradient(ox, oy, 0, ox, oy, R * (1 + (c.orb > 1 ? 0.35 : 0)));
            glow.addColorStop(0, rgb(warm[0], warm[1], warm[2], 0.55 * orbA));
            glow.addColorStop(0.35, rgb(warm[0], warm[1], warm[2], 0.16 * orbA));
            glow.addColorStop(1, rgb(warm[0], warm[1], warm[2], 0));
            ctx.fillStyle = glow; ctx.fillRect(0, 0, w, h);
            const dr = Math.min(w, h) * 0.075;
            const disc = ctx.createRadialGradient(ox - dr * 0.3, oy - dr * 0.3, dr * 0.1, ox, oy, dr);
            disc.addColorStop(0, night ? "rgba(255,255,255," + orbA + ")" : "rgba(255,250,225," + orbA + ")");
            disc.addColorStop(1, night ? "rgba(205,218,245," + orbA + ")" : "rgba(255,214,120," + orbA + ")");
            ctx.fillStyle = disc; ctx.beginPath(); ctx.arc(ox, oy, dr, 0, 6.283); ctx.fill();
        }

        if (c.motes > 0.02) {
            const n = Math.round((L ? 14 : MAXMOTE) * Math.min(1, c.motes));
            for (let i = 0; i < n; i++) {
                const m = motes[i], a = (0.2 + 0.25 * Math.sin(t * 0.7 + m.p)) * Math.min(1, c.motes);
                const px = ((m.x + t * m.v) % 1) * w, py = (m.y + Math.sin(t * 0.3 + m.p) * 0.02) * h;
                ctx.fillStyle = c.night > 0.5 ? "rgba(220,230,255," + a.toFixed(3) + ")" : "rgba(255,244,205," + a.toFixed(3) + ")";
                ctx.beginPath(); ctx.arc(px, py, m.r, 0, 6.283); ctx.fill();
            }
        }

        const nc = Math.round((L ? 5 : MAXCLOUD) * Math.min(1, c.cloud));
        const base = c.night > 0.5 ? [120, 134, 168] : [255, 255, 255];
        const dark = c.night > 0.5 ? [28, 36, 62] : [70, 80, 100];
        for (let i = 0; i < nc; i++) {
            const cl = clouds[i];
            cl.x += cl.v * dt * cl.d * 0.6; if (cl.x > 1.3) cl.x = -0.3;
            const cx = cl.x * w, cy = cl.y * h, sz = cl.s * Math.min(w * 0.9, 900);
            const a = Math.min(1, c.cloud) * (0.35 + cl.d * 0.35);
            const col = [base[0] + (dark[0] - base[0]) * c.dark, base[1] + (dark[1] - base[1]) * c.dark, base[2] + (dark[2] - base[2]) * c.dark];
            for (const p of cl.puffs) {
                const px = cx + p.dx * sz * 0.5, py = cy + p.dy * sz * 0.5, r = sz * p.r * 0.55;
                const rg = ctx.createRadialGradient(px, py, 0, px, py, r);
                rg.addColorStop(0, rgb(col[0], col[1], col[2], a * 0.8));
                rg.addColorStop(1, rgb(col[0], col[1], col[2], 0));
                ctx.fillStyle = rg; ctx.fillRect(px - r, py - r, r * 2, r * 2);
            }
        }

        if (c.fog > 0.02) {
            const layers = L ? 2 : 4;
            for (let i = 0; i < layers; i++) {
                const y = h * (0.42 + i * 0.14) + Math.sin(t * 0.2 + i) * 8;
                const off = (t * (8 + i * 4)) % w;
                for (let k = -1; k <= 1; k++) {
                    const gx = k * w + off * (i % 2 ? -1 : 1);
                    const fg = ctx.createLinearGradient(gx, 0, gx + w, 0), al = 0.32 * c.fog;
                    fg.addColorStop(0, "rgba(235,240,245,0)"); fg.addColorStop(0.5, "rgba(235,240,245," + al + ")"); fg.addColorStop(1, "rgba(235,240,245,0)");
                    ctx.fillStyle = fg; ctx.fillRect(gx, y - h * 0.12, w, h * 0.24);
                }
            }
        }

        if (c.rain > 0.01) {
            const n = Math.round((L ? 110 : MAXRAIN) * c.rain);
            ctx.lineWidth = c.rain > 0.7 ? 1.3 : 1; ctx.lineCap = "round";
            ctx.strokeStyle = "rgba(210,226,245," + (0.22 + c.rain * 0.28).toFixed(2) + ")";
            ctx.beginPath();
            for (let i = 0; i < n; i++) {
                const p = rain[i];
                p.y += p.v * dt * (0.55 + c.rain * 0.7); p.x += c.slant * p.v * dt * 0.5;
                if (p.y > 1.05) { p.y = -0.05; p.x = Math.random(); }
                if (p.x > 1.05) p.x = -0.05;
                const x = p.x * w, y = p.y * h, len = p.l * h * (0.6 + c.rain * 0.6);
                ctx.moveTo(x, y); ctx.lineTo(x - c.slant * len, y - len);
            }
            ctx.stroke();
        }

        if (c.haze > 0.02) {
            const hg = ctx.createLinearGradient(0, h * 0.35, 0, h);
            hg.addColorStop(0, "rgba(255,190,110,0)"); hg.addColorStop(1, "rgba(255,170,90," + 0.32 * Math.min(1, c.haze) + ")");
            ctx.fillStyle = hg; ctx.fillRect(0, h * 0.35, w, h * 0.65);
            const bands = L ? 3 : 6;
            ctx.lineWidth = 2;
            for (let i = 0; i < bands; i++) {
                const y0 = h * (0.58 + i * 0.065);
                ctx.strokeStyle = "rgba(255,236,200," + (0.07 * c.haze).toFixed(3) + ")";
                ctx.beginPath();
                for (let x = 0; x <= w; x += 14) {
                    const y = y0 + Math.sin(x * 0.012 + t * 1.1 + i * 1.7) * 5 * (0.6 + i * 0.15);
                    x === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
                }
                ctx.stroke();
            }
        }

        drawHills();

        if (c.storm > 0.5 && !reduce) {
            bolt.t += dt;
            if (bolt.t > bolt.next) { bolt.a = 0.2; bolt.t = 0; bolt.next = rnd(6, 11); }
            if (bolt.a > 0.002) {
                ctx.fillStyle = "rgba(220,230,255," + bolt.a.toFixed(3) + ")"; ctx.fillRect(0, 0, w, h);
                bolt.a *= Math.pow(0.04, dt);
            }
        }
    }

    function drawHills() {
        const col = cur.night > 0.5 ? "rgba(8,14,34," : "rgba(11,19,43,";
        [[0.82, 0.08, 0.5, 0.55], [0.9, 0.06, 0.9, 0.85]].forEach(function (l, i) {
            ctx.fillStyle = col + l[3] + ")";
            ctx.beginPath(); ctx.moveTo(0, h);
            for (let x = 0; x <= w; x += 20) {
                ctx.lineTo(x, h * l[0] + Math.sin((x / w) * 5.2 + l[2] * 4) * h * l[1] * 0.6 + Math.sin((x / w) * 11 + i) * h * 0.012);
            }
            ctx.lineTo(w, h); ctx.closePath(); ctx.fill();
        });
    }

    function step(ts) {
        if (dead) return;
        const dt = Math.min(0.05, (ts - last) / 1000 || 0.016); last = ts;
        const k = 1 - Math.pow(0.0008, dt);
        for (const key of KEYS) cur[key] += (tgt[key] - cur[key]) * k;
        draw(dt);
        raf = visible && !document.hidden ? requestAnimationFrame(step) : 0;
    }
    function start() { if (!raf && !reduce && !dead) { last = performance.now(); raf = requestAnimationFrame(step); } }

    const io = "IntersectionObserver" in window ? new IntersectionObserver(function (e) { visible = e[0].isIntersecting; if (visible) start(); }) : null;
    if (io) io.observe(canvas);
    const ro = "ResizeObserver" in window ? new ResizeObserver(resize) : null;
    if (ro) ro.observe(canvas); else window.addEventListener("resize", resize);
    const onVis = function () { if (!document.hidden) start(); };
    document.addEventListener("visibilitychange", onVis);
    resize(); start();

    return {
        set: function (cond, o) {
            tgt = targetOf(cond, !!(o && o.night));
            if (firstSet || reduce) { for (const key of KEYS) cur[key] = tgt[key]; firstSet = false; if (reduce) draw(0); }
            start();
        },
        destroy: function () { dead = true; cancelAnimationFrame(raf); if (io) io.disconnect(); if (ro) ro.disconnect(); window.removeEventListener("resize", resize); document.removeEventListener("visibilitychange", onVis); },
    };
}
