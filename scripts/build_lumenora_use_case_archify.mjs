import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { writeModelJson } from './lumenora-use-case-model.mjs';

const scriptDir = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(scriptDir, '..');
const docsDir = path.join(root, 'docs');
const modelPath = path.join(docsDir, 'lumenora-use-case-overview-archify.json');
const svgPath = path.join(docsDir, 'lumenora-use-case-overview-archify.svg');
const htmlPath = path.join(docsDir, 'lumenora-use-case-overview-archify.html');

function escapeXml(value) {
  return String(value).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&apos;' }[character]));
}

function normalizeGeneratedText(text) {
  return `${String(text).replace(/\r\n?/g, '\n').replace(/[\t ]+\n/g, '\n').trimEnd()}\n`;
}

function wrapText(value, maxChars = 30) {
  return String(value).split('\n').flatMap(paragraph => {
    const words = paragraph.split(/\s+/).filter(Boolean);
    const lines = [];
    let line = '';
    for (const word of words) {
      const candidate = line ? `${line} ${word}` : word;
      if (line && candidate.length > maxChars) {
        lines.push(line);
        line = word;
      } else {
        line = candidate;
      }
    }
    if (line) lines.push(line);
    return lines.length ? lines : [''];
  });
}

function textElement(text, x, y, options = {}) {
  const lines = wrapText(text, options.maxChars ?? 30);
  const lineHeight = options.lineHeight ?? 26;
  const anchor = options.anchor ?? 'middle';
  const startY = y - ((lines.length - 1) * lineHeight) / 2;
  const tspans = lines.map((line, index) => `<tspan x="${x}" dy="${index === 0 ? 0 : lineHeight}">${escapeXml(line)}</tspan>`).join('');
  return `<text x="${x}" y="${startY}" text-anchor="${anchor}" class="${options.className ?? ''}" font-size="${options.fontSize ?? 22}" font-weight="${options.weight ?? 500}">${tspans}</text>`;
}

function pathData(route) {
  return route.map((point, index) => `${index === 0 ? 'M' : 'L'} ${point.x} ${point.y}`).join(' ');
}

function markerDefs() {
  return `<defs>
    <marker id="arrow-association" viewBox="0 0 12 12" refX="10" refY="6" markerWidth="12" markerHeight="12" orient="auto"><path d="M 0 1 L 11 6 L 0 11 z" fill="var(--ink)"/></marker>
    <marker id="arrow-include" viewBox="0 0 12 12" refX="10" refY="6" markerWidth="12" markerHeight="12" orient="auto"><path d="M 0 1 L 11 6 L 0 11 z" fill="var(--ink)"/></marker>
    <marker id="arrow-extend" viewBox="0 0 12 12" refX="10" refY="6" markerWidth="12" markerHeight="12" orient="auto"><path d="M 0 1 L 11 6 L 0 11 z" fill="var(--ink)"/></marker>
    <marker id="arrow-generalization" viewBox="0 0 16 16" refX="14" refY="8" markerWidth="16" markerHeight="16" orient="auto"><path d="M 1 1 L 15 8 L 1 15 z" fill="var(--canvas)" stroke="var(--ink)" stroke-width="1.5"/></marker>
  </defs>`;
}

function renderSvg(model) {
  const { canvas, boundary, groups, actors, useCases, notes, relationships, palette } = model;
  const useCaseById = new Map(useCases.map(node => [node.id, node]));
  const groupById = new Map(groups.map(group => [group.id, group]));
  const actorById = new Map(actors.map(actor => [actor.id, actor]));
  const relationTarget = id => useCaseById.get(id) ?? actorById.get(id);
  const relationStroke = relation => relation.type === 'include' ? palette.publicStroke : relation.type === 'extend' ? palette.sepayStroke : palette.ink;

  const groupMarkup = groups.map(group => `<g data-group-id="${group.id}">
    <rect class="group-box" x="${group.x}" y="${group.y}" width="${group.width}" height="${group.height}" rx="20" fill="${group.fill}" fill-opacity="0.66" stroke="${group.stroke}" stroke-width="3" stroke-dasharray="14 12"/>
    <rect x="${group.x + 18}" y="${group.y + 18}" width="${Math.min(620, group.width - 36)}" height="58" rx="14" fill="var(--canvas)" fill-opacity="0.82"/>
    ${textElement(group.label, group.x + 42, group.y + 57, { anchor: 'start', fontSize: 30, weight: 700, className: 'group-title', maxChars: 30 })}
  </g>`).join('');

  const relationshipMarkup = relationships.map(relation => {
    const marker = relation.type === 'generalization' ? 'arrow-generalization' : `arrow-${relation.type}`;
    const stroke = relationStroke(relation);
    const dash = relation.type === 'association' ? '' : ' stroke-dasharray="12 10"';
    const width = relation.type === 'association' ? 4 : relation.type === 'generalization' ? 4 : 3;
    const route = relation.route ?? [];
    const label = relation.labelBox && relation.label ? `<g class="relation-label" data-label-for="${relation.id}">
      <rect x="${relation.labelBox.x}" y="${relation.labelBox.y}" width="${relation.labelBox.width}" height="${relation.labelBox.height}" rx="8" fill="var(--canvas)" stroke="${stroke}" stroke-opacity="0.28" stroke-width="1"/>
      ${textElement(relation.label, relation.labelBox.x + relation.labelBox.width / 2, relation.labelBox.y + relation.labelBox.height / 2 + 7, { fontSize: 17, weight: 700, className: 'relation-label-text', maxChars: 20 })}
    </g>` : '';
    return `<g data-relationship-id="${relation.id}" data-type="${relation.type}" class="relationship relationship-${relation.type}">
      <path d="${pathData(route)}" fill="none" stroke="${stroke}" stroke-width="${width}"${dash} marker-end="url(#${marker})"/>
      ${label}
    </g>`;
  }).join('');

  const useCaseMarkup = useCases.map(node => {
    const group = groupById.get(node.group);
    const stroke = group.stroke;
    const fill = group.fill;
    const fontSize = node.kind === 'primary' ? 22 : 19;
    const lines = wrapText(node.label, node.kind === 'primary' ? 30 : 34);
    const lineHeight = node.kind === 'primary' ? 27 : 24;
    const startY = node.y - ((lines.length - 1) * lineHeight) / 2 + 8;
    const labelMarkup = lines.map((line, index) => `<tspan x="${node.x}" dy="${index === 0 ? 0 : lineHeight}">${escapeXml(line)}</tspan>`).join('');
    return `<g data-use-case-id="${node.id}" data-group="${node.group}" data-label="${escapeXml(node.label)}" class="use-case use-case-${node.kind}">
      <ellipse cx="${node.x}" cy="${node.y}" rx="${node.width / 2}" ry="${node.height / 2}" fill="${fill}" stroke="${stroke}" stroke-width="${node.kind === 'primary' ? 4 : 3}"/>
      <text x="${node.x}" y="${startY}" text-anchor="middle" font-size="${fontSize}" font-weight="${node.kind === 'primary' ? 700 : 600}" fill="var(--ink)">${labelMarkup}</text>
    </g>`;
  }).join('');

  const noteMarkup = notes.map(note => {
    const lines = note.text.split('\n').flatMap(line => wrapText(line, 66));
    const startY = note.y + 22;
    const tspans = lines.map((line, index) => `<tspan x="${note.x + 18}" dy="${index === 0 ? 0 : 22}">${escapeXml(line)}</tspan>`).join('');
    return `<g class="note" data-note-id="${note.id}" data-target="${note.target}">
      <rect x="${note.x}" y="${note.y}" width="${note.width}" height="${note.height}" rx="12" fill="var(--canvas)" stroke="var(--muted)" stroke-width="2" stroke-dasharray="6 5"/>
      <text x="${note.x + 18}" y="${startY}" text-anchor="start" font-size="18" font-weight="600" fill="var(--muted)">${tspans}</text>
    </g>`;
  }).join('');

  const actorMarkup = actors.map(actor => `<g data-actor-id="${actor.id}" data-label="${escapeXml(actor.label)}" class="actor actor-${actor.role}">
      <circle cx="${actor.x}" cy="${actor.y}" r="30" fill="var(--canvas)" stroke="var(--ink)" stroke-width="4"/>
      <path d="M ${actor.x} ${actor.y + 30} L ${actor.x} ${actor.y + 118} M ${actor.x - 68} ${actor.y + 72} L ${actor.x + 68} ${actor.y + 72} M ${actor.x} ${actor.y + 118} L ${actor.x - 52} ${actor.y + 190} M ${actor.x} ${actor.y + 118} L ${actor.x + 52} ${actor.y + 190}" fill="none" stroke="var(--ink)" stroke-width="5" stroke-linecap="round"/>
      ${textElement(actor.label, actor.x, actor.y + 235, { fontSize: actor.label.length > 16 ? 22 : 25, weight: 700, maxChars: 18 })}
    </g>`).join('');

  const legend = model.legend;
  const legendMarkup = `<g class="legend" data-legend="true">
    <rect x="${legend.x}" y="${legend.y}" width="${legend.width}" height="${legend.height}" rx="18" fill="var(--canvas)" stroke="var(--boundary)" stroke-width="2"/>
    ${textElement('Legend', legend.x + 24, legend.y + 34, { anchor: 'start', fontSize: 22, weight: 800, className: 'legend-title' })}
    <path d="M ${legend.x + 30} ${legend.y + 72} L ${legend.x + 220} ${legend.y + 72}" stroke="var(--ink)" stroke-width="4"/>
    ${textElement('Association', legend.x + 245, legend.y + 79, { anchor: 'start', fontSize: 17, weight: 600, maxChars: 16 })}
    <path d="M ${legend.x + 620} ${legend.y + 72} L ${legend.x + 810} ${legend.y + 72}" stroke="${palette.publicStroke}" stroke-width="3" stroke-dasharray="12 10"/>
    ${textElement('<<include>>', legend.x + 835, legend.y + 79, { anchor: 'start', fontSize: 17, weight: 600, maxChars: 16 })}
    <path d="M ${legend.x + 1250} ${legend.y + 72} L ${legend.x + 1440} ${legend.y + 72}" stroke="${palette.sepayStroke}" stroke-width="3" stroke-dasharray="12 10"/>
    ${textElement('<<extend>>', legend.x + 1465, legend.y + 79, { anchor: 'start', fontSize: 17, weight: 600, maxChars: 16 })}
    <path d="M ${legend.x + 1830} ${legend.y + 72} L ${legend.x + 2020} ${legend.y + 72}" stroke="var(--ink)" stroke-width="4" stroke-dasharray="12 10" marker-end="url(#arrow-generalization)"/>
    ${textElement('Generalization', legend.x + 2045, legend.y + 79, { anchor: 'start', fontSize: 17, weight: 600, maxChars: 22 })}
  </g>`;

  return `<svg id="lumenora-use-case-diagram" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${canvas.width} ${canvas.height}" width="${canvas.width}" height="${canvas.height}" role="img" aria-labelledby="diagram-title diagram-description" style="--canvas:${palette.canvas};--ink:${palette.ink};--muted:${palette.muted};--boundary:${palette.boundary};">
    <title id="diagram-title">${escapeXml(model.meta.title)}</title>
    <desc id="diagram-description">${escapeXml(model.meta.description)}</desc>
    <style>
      #lumenora-use-case-diagram { background: var(--canvas); font-family: Inter, Manrope, Arial, sans-serif; }
      .boundary-box { fill: none; stroke: var(--boundary); stroke-width: 6; }
      .group-title, .legend-title { fill: var(--ink); letter-spacing: .02em; }
      .relationship path { vector-effect: non-scaling-stroke; }
      .actor text, .use-case text, .note text, .legend text { fill: var(--ink); }
      .use-case { transition: opacity .15s ease, filter .15s ease; }
      .use-case.is-dim { opacity: .18; }
      .use-case.is-match { filter: drop-shadow(0 0 18px rgba(20,125,115,.75)); }
      .note { pointer-events: none; }
    </style>
    ${markerDefs()}
    <rect class="canvas-bg" x="0" y="0" width="${canvas.width}" height="${canvas.height}" fill="var(--canvas)"/>
    <text x="${boundary.x + 36}" y="${boundary.y + 56}" font-size="46" font-weight="800" fill="var(--boundary)">${escapeXml(boundary.title)}</text>
    <text x="${boundary.x + 38}" y="${boundary.y + 100}" font-size="20" font-weight="600" fill="var(--muted)">Repository-grounded functional scope • UML Use Case Overview</text>
    <rect data-system-boundary="true" class="boundary-box" x="${boundary.x}" y="${boundary.y}" width="${boundary.width}" height="${boundary.height}" rx="28"/>
    ${groupMarkup}
    ${relationshipMarkup}
    ${useCaseMarkup}
    ${noteMarkup}
    ${legendMarkup}
    ${actorMarkup}
  </svg>`;
}

function renderHtml(svg, model) {
  return `<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>${escapeXml(model.meta.title)}</title>
  <style>
    :root { color-scheme: light; --shell-bg: #e8edf3; --shell-ink: #15253F; --toolbar-bg: rgba(255,255,255,.94); }
    :root[data-theme="dark"] { color-scheme: dark; --shell-bg: #0f172a; --shell-ink: #e6edf6; --toolbar-bg: rgba(15,23,42,.94); }
    * { box-sizing: border-box; }
    body { margin: 0; min-width: 100%; min-height: 100vh; background: var(--shell-bg); color: var(--shell-ink); font-family: Inter, Manrope, Arial, sans-serif; }
    .toolbar { position: sticky; top: 0; z-index: 10; display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding: 12px 16px; background: var(--toolbar-bg); border-bottom: 1px solid rgba(96,112,134,.28); backdrop-filter: blur(10px); }
    .toolbar strong { margin-right: 12px; }
    .toolbar button, .toolbar input { min-height: 36px; border: 1px solid rgba(96,112,134,.4); border-radius: 8px; background: transparent; color: inherit; padding: 7px 10px; font: inherit; }
    .toolbar button { cursor: pointer; }
    .toolbar input { min-width: 240px; background: rgba(255,255,255,.65); }
    .toolbar .status { margin-left: auto; font-size: 12px; opacity: .72; }
    .diagram-frame { overflow: auto; width: 100vw; height: calc(100vh - 62px); background: #cbd5e1; }
    .diagram-stage { width: ${model.canvas.width}px; height: ${model.canvas.height}px; transform-origin: 0 0; background: ${model.palette.canvas}; }
    .diagram-stage svg { display: block; width: ${model.canvas.width}px; height: ${model.canvas.height}px; }
    :root[data-theme="dark"] .diagram-stage { background: #111827; }
    @media (max-width: 720px) { .toolbar .status { display: none; } .toolbar input { min-width: 160px; flex: 1; } }
  </style>
</head>
<body>
  <div class="toolbar" aria-label="Diagram controls">
    <strong>Lumenora UML Use Case</strong>
    <button type="button" id="zoomIn">Zoom +</button>
    <button type="button" id="zoomOut">Zoom −</button>
    <button type="button" id="resetView">Reset</button>
    <button type="button" id="themeToggle">Dark theme</button>
    <input id="focusSearch" type="search" placeholder="Find a use case…" aria-label="Find a use case">
    <button type="button" id="focusButton">Focus</button>
    <span class="status" id="status">${model.useCases.length} use cases · ${model.relationships.length} relations</span>
  </div>
  <main class="diagram-frame" id="diagramFrame">
    <div class="diagram-stage" id="diagramStage">${svg}</div>
  </main>
  <script>
    (() => {
      const svg = document.getElementById('lumenora-use-case-diagram');
      const frame = document.getElementById('diagramFrame');
      const stage = document.getElementById('diagramStage');
      const search = document.getElementById('focusSearch');
      const status = document.getElementById('status');
      const base = { x: 0, y: 0, w: ${model.canvas.width}, h: ${model.canvas.height} };
      let view = { ...base };
      let dragging = false;
      let last = null;
      const setView = () => svg.setAttribute('viewBox', [view.x, view.y, view.w, view.h].join(' '));
      const zoom = factor => {
        const cx = view.x + view.w / 2;
        const cy = view.y + view.h / 2;
        view.w = Math.max(900, Math.min(base.w, view.w * factor));
        view.h = Math.max(600, Math.min(base.h, view.h * factor));
        view.x = Math.max(0, Math.min(base.w - view.w, cx - view.w / 2));
        view.y = Math.max(0, Math.min(base.h - view.h, cy - view.h / 2));
        setView();
      };
      document.getElementById('zoomIn').addEventListener('click', () => zoom(.82));
      document.getElementById('zoomOut').addEventListener('click', () => zoom(1.22));
      document.getElementById('resetView').addEventListener('click', () => { view = { ...base }; setView(); frame.scrollTo({ left: 0, top: 0 }); });
      document.getElementById('themeToggle').addEventListener('click', event => {
        const dark = document.documentElement.dataset.theme === 'dark';
        document.documentElement.dataset.theme = dark ? 'light' : 'dark';
        svg.style.setProperty('--canvas', dark ? '${model.palette.canvas}' : '#111827');
        svg.style.setProperty('--ink', dark ? '${model.palette.ink}' : '#E6EDF6');
        svg.style.setProperty('--muted', dark ? '${model.palette.muted}' : '#A6B7CC');
        event.currentTarget.textContent = dark ? 'Dark theme' : 'Light theme';
      });
      svg.addEventListener('wheel', event => { event.preventDefault(); zoom(event.deltaY > 0 ? 1.1 : .9); }, { passive: false });
      svg.addEventListener('pointerdown', event => { dragging = true; last = { x: event.clientX, y: event.clientY }; svg.setPointerCapture(event.pointerId); });
      svg.addEventListener('pointermove', event => {
        if (!dragging || !last) return;
        const scaleX = view.w / svg.clientWidth;
        const scaleY = view.h / svg.clientHeight;
        view.x = Math.max(0, Math.min(base.w - view.w, view.x - (event.clientX - last.x) * scaleX));
        view.y = Math.max(0, Math.min(base.h - view.h, view.y - (event.clientY - last.y) * scaleY));
        last = { x: event.clientX, y: event.clientY };
        setView();
      });
      svg.addEventListener('pointerup', event => { dragging = false; last = null; svg.releasePointerCapture(event.pointerId); });
      const updateMatches = () => {
        const query = search.value.trim().toLowerCase();
        const nodes = [...svg.querySelectorAll('[data-use-case-id]')];
        let matches = 0;
        nodes.forEach(node => {
          const hit = !query || (node.dataset.label || '').toLowerCase().includes(query);
          node.classList.toggle('is-match', Boolean(query && hit));
          node.classList.toggle('is-dim', Boolean(query && !hit));
          if (hit) matches++;
        });
        status.textContent = query ? matches + ' matching use cases' : '${model.useCases.length} use cases · ${model.relationships.length} relations';
      };
      search.addEventListener('input', updateMatches);
      document.getElementById('focusButton').addEventListener('click', () => {
        const node = [...svg.querySelectorAll('[data-use-case-id]')].find(item => item.classList.contains('is-match'));
        if (!node) return;
        const box = node.getBBox();
        const padding = 420;
        view.w = Math.min(base.w, box.width + padding);
        view.h = Math.min(base.h, box.height + padding * .7);
        view.x = Math.max(0, Math.min(base.w - view.w, box.x + box.width / 2 - view.w / 2));
        view.y = Math.max(0, Math.min(base.h - view.h, box.y + box.height / 2 - view.h / 2));
        setView();
      });
      setView();
    })();
  </script>
</body>
</html>`;
}

const model = writeModelJson(modelPath);
const svg = renderSvg(model);
fs.writeFileSync(svgPath, normalizeGeneratedText(svg), 'utf8');
fs.writeFileSync(htmlPath, normalizeGeneratedText(renderHtml(svg, model)), 'utf8');
console.log(JSON.stringify({ svg: svgPath, html: htmlPath, json: modelPath, actors: model.actors.length, useCases: model.useCases.length, relationships: model.relationships.length }, null, 2));
