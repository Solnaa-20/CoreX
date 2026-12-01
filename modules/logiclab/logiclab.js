/* LogicLab: circuit builder, simulator, truth table and save/load.
   Saved format (experiment_data):
   { components:[{id,type,x,y}], connections:[{from_id,to_id,to_port}],
     input_values:{<inputId>:0|1}, output_values:{<outputId>:0|1} }       */
(() => {
  'use strict';

  const API = window.LOGICLAB_API || 'logiclab_api.php';
  const VW = 900, VH = 520, NS = 'http://www.w3.org/2000/svg';
  const ARITY = { INPUT: 0, OUTPUT: 1, NOT: 1, AND: 2, OR: 2, NAND: 2, NOR: 2, XOR: 2 };
  const GATES = {
    AND: i => +(i[0] && i[1]), OR: i => +(i[0] || i[1]), NOT: i => +!i[0],
    NAND: i => +!(i[0] && i[1]), NOR: i => +!(i[0] || i[1]), XOR: i => +(i[0] !== i[1]),
    OUTPUT: i => i[0],
  };
  const isIO = t => t === 'INPUT' || t === 'OUTPUT';
  const sizeOf = t => (isIO(t) ? { w: 64, h: 44 } : { w: 96, h: 56 });

  const state = { components: [], connections: [], inputValues: {}, selected: null, pending: null, currentId: null, mode: 'block' };
  let drag = null;

  const $ = s => document.querySelector(s);
  const svg = $('#workspace'), wiresG = $('#wires'), nodesG = $('#nodes');
  const byId = id => state.components.find(c => c.id === id);

  function el(tag, attrs, parent) {
    const n = document.createElementNS(NS, tag);
    for (const k in attrs) n.setAttribute(k, attrs[k]);
    if (parent) parent.appendChild(n);
    return n;
  }
  const say = t => { $('#msg').textContent = t || ''; };

  /* ---------- naming and geometry ---------- */
  function name(c) {
    const n = state.components.filter(x => x.type === c.type).indexOf(c);
    if (c.type === 'INPUT') return String.fromCharCode(65 + (n % 26));
    if (c.type === 'OUTPUT') return 'Q' + (n + 1);
    return c.type + ' ' + (n + 1);
  }
  function portPos(c, kind, p = 0) {
    const s = sizeOf(c.type);
    if (kind === 'out') return { x: c.x + s.w, y: c.y + s.h / 2 };
    const y = ARITY[c.type] === 2 ? c.y + s.h * (p ? 0.7 : 0.3) : c.y + s.h / 2;
    return { x: c.x, y };
  }
  function svgPoint(e) {
    const pt = svg.createSVGPoint(); pt.x = e.clientX; pt.y = e.clientY;
    return pt.matrixTransform(svg.getScreenCTM().inverse());
  }
  function newId(type) {
    const prefix = type.toLowerCase(); let n = 1;
    while (byId(prefix + n)) n++;
    return prefix + n;
  }

  /* ---------- simulation ---------- */
  function evaluate(inputMap) {
    const incoming = {};
    state.connections.forEach(k => { (incoming[k.to_id] = incoming[k.to_id] || [])[k.to_port] = k.from_id; });
    const memo = {}, errors = [], visiting = new Set();
    function val(id) {
      if (id in memo) return memo[id];
      const c = byId(id);
      if (c.type === 'INPUT') return (memo[id] = inputMap[id] ? 1 : 0);
      if (visiting.has(id)) { errors.push('Loop detected at ' + name(c) + '. Remove the wire that feeds back.'); return null; }
      visiting.add(id);
      const ins = [];
      for (let p = 0; p < ARITY[c.type]; p++) {
        const src = (incoming[id] || [])[p];
        if (!src) { errors.push(name(c) + ' has an unconnected input.'); ins.push(null); } else ins.push(val(src));
      }
      visiting.delete(id);
      return (memo[id] = ins.some(v => v === null) ? null : GATES[c.type](ins));
    }
    state.components.forEach(c => val(c.id));
    return { values: memo, errors: [...new Set(errors)] };
  }

  /* ---------- rendering ---------- */
  function render() {
    const { values, errors } = evaluate(state.inputValues);
    wiresG.replaceChildren(); nodesG.replaceChildren();

    state.connections.forEach(k => {
      const a = byId(k.from_id), b = byId(k.to_id);
      const p1 = portPos(a, 'out'), p2 = portPos(b, 'in', k.to_port);
      const d = `M${p1.x},${p1.y} C${p1.x + 50},${p1.y} ${p2.x - 50},${p2.y} ${p2.x},${p2.y}`;
      const v = values[k.from_id];
      el('path', { d, class: 'wire ' + (v === 1 ? 'hi' : v === 0 ? 'lo' : 'nil') }, wiresG);
      const hit = el('path', { d, class: 'wire-hit' }, wiresG);
      hit.addEventListener('click', () => {
        state.connections = state.connections.filter(x => x !== k);
        render(); say('Wire removed.');
      });
    });

    state.components.forEach(c => drawNode(c, values));
    showStatus(errors);
  }

  function drawNode(c, values) {
    const s = sizeOf(c.type), v = values[c.id];
    const g = el('g', { class: 'node' + (state.selected === c.id ? ' sel' : ''), transform: `translate(${c.x},${c.y})` }, nodesG);
    if (state.mode === 'symbol') {
      drawSymbol(g, c, v);
    } else {
      const state01 = isIO(c.type) ? (v === 1 ? ' on' : ' off') : '';
      el('rect', { width: s.w, height: s.h, rx: isIO(c.type) ? 22 : 8, class: 'body' + state01 }, g);
      const t = el('text', { x: s.w / 2, y: s.h / 2 + 5, 'text-anchor': 'middle', class: 'label' }, g);
      t.textContent = isIO(c.type) ? `${name(c)} = ${v === null || v === undefined ? '?' : v}` : c.type;
    }

    const port = (kind, p) => {
      const pos = portPos(c, kind, p);
      const armed = kind === 'out' && state.pending === c.id;
      const circ = el('circle', { cx: pos.x - c.x, cy: pos.y - c.y, r: 7, class: 'port' + (armed ? ' armed' : '') }, g);
      circ.addEventListener('pointerdown', e => { e.stopPropagation(); onPort(c, kind, p); });
    };
    for (let p = 0; p < ARITY[c.type]; p++) port('in', p);
    if (c.type !== 'OUTPUT') port('out', 0);

    g.addEventListener('pointerdown', e => {
      const pt = svgPoint(e);
      drag = { id: c.id, dx: pt.x - c.x, dy: pt.y - c.y, sx: e.clientX, sy: e.clientY, moved: false };
    });
  }

  /* Textbook-style symbols. Port positions match block mode, so wiring works the same. */
  function drawSymbol(g, c, v) {
    const s = sizeOf(c.type), mid = s.h / 2, t = c.type;
    const val = v === 0 || v === 1 ? v : '?';
    const lit = v === 1 ? ' on' : ' off';
    const lead = (x1, x2, y = mid) => el('line', { x1, y1: y, x2, y2: y, class: 'lead' }, g);
    const body = (d, cls, tf) => el('path', { d, class: 'body' + (cls || ''), transform: tf || '' }, g);
    const bubble = x => el('circle', { cx: x, cy: mid, r: 5, class: 'body' }, g);
    const text = (str, x, y, cls) => { const n = el('text', { x, y, 'text-anchor': 'middle', class: cls }, g); n.textContent = str; };
    el('rect', { width: s.w, height: s.h, fill: 'transparent' }, g);   // easy-to-grab area

    if (t === 'INPUT') {
      lead(52, 64);
      el('circle', { cx: 32, cy: mid, r: 20, class: 'body' + lit }, g);
      text(val, 32, mid + 6, 'label'); text(name(c), 32, -6, 'caption');
    } else if (t === 'OUTPUT') {                                        // lamp symbol
      lead(0, 22);
      el('circle', { cx: 40, cy: mid, r: 18, class: 'body' + lit }, g);
      el('line', { x1: 27, y1: mid - 13, x2: 53, y2: mid + 13, class: 'cross' }, g);
      el('line', { x1: 27, y1: mid + 13, x2: 53, y2: mid - 13, class: 'cross' }, g);
      text(`${name(c)} = ${val}`, 40, -6, 'caption');
    } else {
      const AND = 'M0,0 H44 A28,28 0 0 1 44,56 H0 Z';
      const OR = 'M0,0 C22,0 52,6 72,28 C52,50 22,56 0,56 C13,40 13,16 0,0 Z';
      if (t === 'OR' || t === 'NOR' || t === 'XOR') {                    // input leads reach the curved back
        const x = t === 'XOR' ? 22 : 14;
        lead(0, x, s.h * 0.3); lead(0, x, s.h * 0.7);
      }
      if (t === 'AND' || t === 'NAND') body(AND);
      else if (t === 'NOT') body('M0,8 L62,28 L0,48 Z');
      else if (t === 'XOR') { body(OR, '', 'translate(9,0)'); body('M0,0 C13,16 13,40 0,56', ' arc'); }
      else body(OR);
      const tip = t === 'NOT' ? 62 : t === 'XOR' ? 81 : 72;
      if (t === 'NAND' || t === 'NOR' || t === 'NOT') { bubble(tip + 5); lead(tip + 10, s.w); }
      else lead(tip, s.w);
      text(t, s.w / 2, s.h + 14, 'caption');
    }
  }

  function showStatus(errors) {
    const ul = $('#status'); ul.replaceChildren();
    const add = (text, cls) => { const li = document.createElement('li'); li.className = cls; li.textContent = text; ul.appendChild(li); };
    if (!state.components.length) return add('Add components to start building.', '');
    if (!state.components.some(c => c.type === 'OUTPUT')) add('Add an output to see a result.', '');
    errors.forEach(e => add(e, 'err'));
    if (!errors.length && state.components.some(c => c.type === 'OUTPUT')) add('Circuit is complete.', 'ok');
  }

  /* ---------- interactions ---------- */
  function onPort(c, kind, p) {
    if (kind === 'out') {
      state.pending = state.pending === c.id ? null : c.id;
      say(state.pending ? 'Now click an input port to finish the wire.' : 'Wire cancelled.');
      return render();
    }
    if (!state.pending) return say('Start from an output port on the right edge of a component.');
    if (state.pending === c.id) return say('A component cannot feed itself.');
    state.connections = state.connections.filter(k => !(k.to_id === c.id && k.to_port === p));
    state.connections.push({ from_id: state.pending, to_id: c.id, to_port: p });
    state.pending = null; say('Wire added.'); render();
  }

  window.addEventListener('pointermove', e => {
    if (!drag) return;
    if (!drag.moved && Math.hypot(e.clientX - drag.sx, e.clientY - drag.sy) < 4) return;
    drag.moved = true;
    const c = byId(drag.id), s = sizeOf(c.type), pt = svgPoint(e);
    c.x = Math.round(Math.min(Math.max(pt.x - drag.dx, 0), VW - s.w));
    c.y = Math.round(Math.min(Math.max(pt.y - drag.dy, 0), VH - s.h));
    render();
  });
  window.addEventListener('pointerup', () => {
    if (!drag) return;
    const c = byId(drag.id);
    state.selected = drag.id;
    if (!drag.moved && c.type === 'INPUT') state.inputValues[c.id] = state.inputValues[c.id] ? 0 : 1;
    drag = null; render();
  });
  svg.addEventListener('pointerdown', e => {
    if (e.target.closest('.node, .wire-hit')) return;
    state.selected = null; state.pending = null; render();
  });

  function addComponent(type) {
    const count = state.components.filter(c => c.type === type).length;
    const x = type === 'INPUT' ? 40 : type === 'OUTPUT' ? 780 : 300 + (count % 3) * 40;
    const y = 30 + (count % 6) * 80;
    const c = { id: newId(type), type, x, y };
    state.components.push(c);
    if (type === 'INPUT') state.inputValues[c.id] = 0;
    state.selected = c.id; render();
  }
  function removeSelected() {
    const id = state.selected;
    if (!id) return say('Select a component first.');
    state.components = state.components.filter(c => c.id !== id);
    state.connections = state.connections.filter(k => k.from_id !== id && k.to_id !== id);
    delete state.inputValues[id];
    state.selected = null; state.pending = null; render(); say('Component removed.');
  }
  window.addEventListener('keydown', e => {
    if ((e.key === 'Delete' || e.key === 'Backspace') && !/INPUT|TEXTAREA/.test(document.activeElement.tagName)) removeSelected();
  });

  /* ---------- truth table ---------- */
  function truthTable() {
    const box = $('#table'); box.replaceChildren();
    const ins = state.components.filter(c => c.type === 'INPUT');
    const outs = state.components.filter(c => c.type === 'OUTPUT');
    if (!ins.length || !outs.length) return (box.textContent = 'Add at least one input and one output first.');
    if (ins.length > 6) return (box.textContent = 'Truth tables support up to 6 inputs.');
    const { errors } = evaluate({});
    if (errors.length) return (box.textContent = 'Fix the circuit first: ' + errors[0]);

    const table = document.createElement('table');
    const row = (cells, tag, classes) => {
      const tr = document.createElement('tr');
      cells.forEach((v, i) => { const c = document.createElement(tag); c.textContent = v; if (classes && classes[i]) c.className = classes[i]; tr.appendChild(c); });
      table.appendChild(tr);
    };
    row([...ins.map(name), ...outs.map(name)], 'th');
    const n = ins.length;
    for (let i = 0; i < (1 << n); i++) {
      const map = {};
      ins.forEach((c, j) => { map[c.id] = (i >> (n - 1 - j)) & 1; });
      const { values } = evaluate(map);
      const cells = [...ins.map(c => map[c.id]), ...outs.map(c => values[c.id])];
      row(cells, 'td', cells.map(v => (v === 1 ? 'one' : '')));
    }
    box.appendChild(table);
  }

  /* ---------- save / load ---------- */
  function exportData() {
    const { values, errors } = evaluate(state.inputValues);
    const input_values = {}, output_values = {};
    state.components.forEach(c => {
      if (c.type === 'INPUT') input_values[c.id] = state.inputValues[c.id] ? 1 : 0;
      if (c.type === 'OUTPUT' && !errors.length && (values[c.id] === 0 || values[c.id] === 1)) output_values[c.id] = values[c.id];
    });
    return {
      components: state.components.map(({ id, type, x, y }) => ({ id, type, x, y })),
      connections: state.connections.map(({ from_id, to_id, to_port }) => ({ from_id, to_id, to_port })),
      input_values, output_values,
    };
  }
  function importData(d) {
    state.components = (d.components || []).map(c => ({ id: c.id, type: c.type, x: +c.x, y: +c.y }));
    state.connections = (d.connections || []).map(k => ({ from_id: k.from_id, to_id: k.to_id, to_port: +k.to_port }));
    state.inputValues = {};
    state.components.filter(c => c.type === 'INPUT').forEach(c => { state.inputValues[c.id] = (d.input_values || {})[c.id] ? 1 : 0; });
    state.selected = null; state.pending = null; $('#table').replaceChildren(); render();
  }
  async function call(url, opts) {
    try { return await (await fetch(url, opts)).json(); }
    catch (e) { return { success: false, message: 'Could not reach the server. Open this page through PHP (php -S localhost:8000).' }; }
  }
  async function save() {
    const title = $('#title').value.trim();
    if (!title) return say('Enter a circuit name before saving.');
    if (!state.components.length) return say('Build a circuit before saving.');
    const j = await call(API, {
      method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'save', lab_type: 'logic', title, experiment_id: state.currentId, experiment_data: exportData() }),
    });
    say(j.message);
    if (j.success) { state.currentId = j.data.experiment_id; list(); }
  }
  async function list() {
    const ul = $('#saved'); ul.replaceChildren();
    const j = await call(API + '?action=list');
    if (!j.success) return say(j.message);
    if (!j.data.length) { ul.textContent = 'No saved circuits yet.'; return; }
    j.data.forEach(r => {
      const li = document.createElement('li');
      const n = document.createElement('span'); n.className = 'name'; n.textContent = r.title;
      const open = document.createElement('button'); open.textContent = 'Open';
      open.onclick = () => openOne(r.experiment_id);
      const del = document.createElement('button'); del.textContent = 'Delete';
      del.onclick = () => delOne(r.experiment_id);
      li.append(n, open, del); ul.appendChild(li);
    });
  }
  async function openOne(id) {
    const j = await call(`${API}?action=load&id=${encodeURIComponent(id)}`);
    if (!j.success) return say(j.message);
    state.currentId = j.data.experiment_id; $('#title').value = j.data.title;
    importData(j.data.experiment_data); say('Circuit opened.');
  }
  async function delOne(id) {
    if (!confirm('Delete this saved circuit?')) return;
    const j = await call(API, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'delete', experiment_id: id }) });
    say(j.message);
    if (j.success) { if (state.currentId === id) state.currentId = null; list(); }
  }

  function loadExample() {
    importData({
      components: [
        { id: 'input1', type: 'INPUT', x: 60, y: 120 }, { id: 'input2', type: 'INPUT', x: 60, y: 260 },
        { id: 'and1', type: 'AND', x: 350, y: 180 }, { id: 'output1', type: 'OUTPUT', x: 640, y: 190 },
      ],
      connections: [
        { from_id: 'input1', to_id: 'and1', to_port: 0 }, { from_id: 'input2', to_id: 'and1', to_port: 1 },
        { from_id: 'and1', to_id: 'output1', to_port: 0 },
      ],
      input_values: { input1: 1, input2: 0 },
    });
    state.currentId = null; $('#title').value = 'AND gate example'; say('Example loaded. Click an input to flip it.');
  }
  function newCircuit() {
    importData({}); state.currentId = null; $('#title').value = 'My first circuit'; say('');
  }

  /* ---------- start-up ---------- */
  const pal = $('#palette');
  ['INPUT', 'OUTPUT', 'AND', 'OR', 'NOT', 'NAND', 'NOR', 'XOR'].forEach(t => {
    const b = document.createElement('button'); b.textContent = t;
    b.addEventListener('click', () => addComponent(t)); pal.appendChild(b);
  });
  $('#remove').addEventListener('click', removeSelected);
  $('#ttBtn').addEventListener('click', truthTable);
  $('#save').addEventListener('click', save);
  $('#refresh').addEventListener('click', list);
  $('#example').addEventListener('click', loadExample);
  $('#new').addEventListener('click', newCircuit);
  function setMode(m) {
    state.mode = m;
    try { localStorage.setItem('logiclab_mode', m); } catch (e) { /* storage unavailable: ignore */ }
    $('#modeBlock').setAttribute('aria-pressed', String(m === 'block'));
    $('#modeSymbol').setAttribute('aria-pressed', String(m === 'symbol'));
    render();
  }
  $('#modeBlock').addEventListener('click', () => setMode('block'));
  $('#modeSymbol').addEventListener('click', () => setMode('symbol'));
  try { if (localStorage.getItem('logiclab_mode') === 'symbol') state.mode = 'symbol'; } catch (e) { /* ignore */ }
  $('#modeBlock').setAttribute('aria-pressed', String(state.mode === 'block'));
  $('#modeSymbol').setAttribute('aria-pressed', String(state.mode === 'symbol'));
  render(); list();
})();