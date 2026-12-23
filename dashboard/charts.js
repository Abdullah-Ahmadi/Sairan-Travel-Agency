const PALETTE = ["var(--color-primary)", "var(--color-success)", "var(--color-warning)", "var(--color-danger)", "#5ad1e6", "#a78bfa"];
const faNum = (n) => Number(n).toLocaleString("fa-IR");
const isRTL = () => document.documentElement.getAttribute("dir") === "rtl";

function niceMax(v) {
  // سقف «گرد» که بر ۴ بخش‌پذیر باشد تا برچسب‌های محور خوانا بمانند
  const p = Math.pow(10, Math.floor(Math.log10(v || 1)));
  const n = v / p;
  const step = [1, 1.2, 1.6, 2, 2.4, 3.2, 4, 4.8, 6, 8, 10].find((s) => n <= s) || 10;
  return step * p;
}

function legendHTML(items) {
  return `<div class="chart-legend">${items.map((t, i) =>
    `<span><i style="background:${PALETTE[i % PALETTE.length]}"></i>${t}</span>`).join("")}</div>`;
}

function chartBar(c) {
  const W = 520, H = 250, L = 46, R = 10, T = 14, B = 34;
  const n = c.labels.length, S = c.series.length;
  const max = niceMax(Math.max(1, ...c.series.flatMap((s) => s.values)));
  const iw = W - L - R, ih = H - T - B, gw = iw / n;
  const bw = Math.min(34, (gw * 0.64) / S);
  const gx = (i) => L + (isRTL() ? n - 1 - i : i) * gw;
  let g = "";
  for (let k = 0; k <= 4; k++) {
    const y = T + ih - (ih * k) / 4;
    g += `<line x1="${L}" x2="${W - R}" y1="${y}" y2="${y}" class="grid"/><text x="${L - 8}" y="${y + 4}" text-anchor="end">${faNum((max * k) / 4)}</text>`;
  }
  const bars = c.series.map((s, si) => s.values.map((v, i) => {
    const h = (v / max) * ih;
    const x = gx(i) + gw / 2 - (bw * S) / 2 + si * bw;
    return `<rect x="${x}" y="${T + ih - h}" width="${bw - 3}" height="${h}" rx="5" fill="${PALETTE[si % 6]}"><title>${s.name ? s.name + ": " : ""}${faNum(v)}</title></rect>`;
  }).join("")).join("");
  const lab = c.labels.map((l, i) => `<text x="${gx(i) + gw / 2}" y="${H - 12}" text-anchor="middle">${l}</text>`).join("");
  return `<svg viewBox="0 0 ${W} ${H}" direction="ltr">${g}${bars}${lab}</svg>` + (S > 1 ? legendHTML(c.series.map((s) => s.name)) : "");
}

function chartLine(c) {
  const W = 520, H = 250, L = 46, R = 14, T = 14, B = 34;
  const n = c.labels.length;
  const max = niceMax(Math.max(1, ...c.series.flatMap((s) => s.values)));
  const iw = W - L - R, ih = H - T - B;
  const px = (i) => L + (n === 1 ? iw / 2 : ((isRTL() ? n - 1 - i : i) * iw) / (n - 1));
  const py = (v) => T + ih - (v / max) * ih;
  let g = "";
  for (let k = 0; k <= 4; k++) {
    const y = T + ih - (ih * k) / 4;
    g += `<line x1="${L}" x2="${W - R}" y1="${y}" y2="${y}" class="grid"/><text x="${L - 8}" y="${y + 4}" text-anchor="end">${faNum((max * k) / 4)}</text>`;
  }
  const id = "g" + Math.random().toString(36).slice(2, 7);
  const lines = c.series.map((s, si) => {
    const pts = s.values.map((v, i) => [px(i), py(v)]);
    const sorted = [...pts].sort((a, b) => a[0] - b[0]);
    const d = sorted.map((p, i) => (i ? "L" : "M") + p[0].toFixed(1) + " " + p[1].toFixed(1)).join(" ");
    const area = si === 0 ? `<path d="${d} L${sorted[sorted.length - 1][0]} ${T + ih} L${sorted[0][0]} ${T + ih} Z" fill="url(#${id})"/>` : "";
    const dots = s.values.map((v, i) => `<circle cx="${px(i)}" cy="${py(v)}" r="4" fill="var(--color-white)" stroke="${PALETTE[si % 6]}" stroke-width="2.5"><title>${s.name ? s.name + ": " : ""}${faNum(v)}</title></circle>`).join("");
    return `${area}<path d="${d}" fill="none" stroke="${PALETTE[si % 6]}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>${dots}`;
  }).join("");
  const lab = c.labels.map((l, i) => `<text x="${px(i)}" y="${H - 12}" text-anchor="middle">${l}</text>`).join("");
  return `<svg viewBox="0 0 ${W} ${H}" direction="ltr"><defs><linearGradient id="${id}" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="var(--color-primary)" stop-opacity=".28"/><stop offset="1" stop-color="var(--color-primary)" stop-opacity="0"/></linearGradient></defs>${g}${lines}${lab}</svg>` + (c.series.length > 1 ? legendHTML(c.series.map((s) => s.name)) : "");
}

function chartDonut(c) {
  const vals = c.series[0].values, total = vals.reduce((a, b) => a + b, 0);
  const r = 62, C = 2 * Math.PI * r;
  let off = 0;
  const arcs = vals.map((v, i) => {
    const len = (v / (total || 1)) * C;
    const el = `<circle cx="90" cy="90" r="${r}" fill="none" stroke="${PALETTE[i % 6]}" stroke-width="22" stroke-dasharray="${Math.max(len - 3, 0)} ${C - Math.max(len - 3, 0)}" stroke-dashoffset="${-off}" transform="rotate(-90 90 90)"><title>${c.labels[i]}: ${faNum(v)}</title></circle>`;
    off += len;
    return el;
  }).join("");
  return `<div class="donut-wrap"><svg viewBox="0 0 180 180" class="donut">${arcs}
    <text x="90" y="88" text-anchor="middle" class="donut-n">${faNum(total)}</text>
    <text x="90" y="108" text-anchor="middle" class="donut-s">مجموع</text></svg>
    <ul class="donut-legend">${c.labels.map((l, i) => `<li><i style="background:${PALETTE[i % 6]}"></i><span>${l}</span><b>${faNum(Math.round((vals[i] / (total || 1)) * 100))}٪</b></li>`).join("")}</ul></div>`;
}

function renderCharts() {
  document.querySelectorAll("[data-chart]").forEach((el) => {
    try {
      const c = JSON.parse(el.dataset.chart);
      el.innerHTML = c.type === "donut" ? chartDonut(c) : c.type === "line" ? chartLine(c) : chartBar(c);
    } catch (e) { console.error("chart error", e); }
  });
}


renderCharts();
