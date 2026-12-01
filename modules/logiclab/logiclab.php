<?php
// LogicLab page entry point (modules/logiclab/logiclab.php)
// Standalone test:  cd CoreX && php -S localhost:8000   then open /modules/logiclab/logiclab.php
session_start();

// Integration hook: Member 5's shared auth helper (config/auth.php).
// ASSUMPTION: it may define require_login(). If it doesn't exist yet, the page runs in dev mode.
$auth = __DIR__ . '/../../config/auth.php';
if (is_file($auth)) {
  require_once $auth;
}
if (function_exists('require_login')) {
  require_login();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LogicLab – CoreX</title>
  <link rel="stylesheet" href="logiclab.css">
</head>

<body class="ll">
  <header class="ll-bar">
    <h1>LogicLab</h1>
    <label class="ll-title">Circuit name
      <input id="title" type="text" maxlength="100" value="My first circuit">
    </label>
    <div class="ll-actions">
      <button id="save" class="primary">Save circuit</button>
      <button id="new">New circuit</button>
      <button id="example">Load example</button>
    </div>
  </header>

  <main class="ll-main">
    <aside class="ll-palette" aria-label="Components">
      <h2>View</h2>
      <div class="mode" role="group" aria-label="Component style">
        <button id="modeBlock" type="button" aria-pressed="true">Blocks</button>
        <button id="modeSymbol" type="button" aria-pressed="false">Symbols</button>
      </div>
      <h2>Components</h2>
      <div class="pal-grid" id="palette"></div>
      <button id="remove" class="danger">Remove selected</button>
      <p class="hint">Click an input box to flip it between 0 and 1. Drag to move. To wire: click an output port (right edge), then an input port (left edge). Click a wire to delete it.</p>
    </aside>

    <section class="ll-board" aria-label="Circuit workspace">
      <svg id="workspace" viewBox="0 0 900 520" role="img" aria-label="Circuit workspace">
        <defs>
          <pattern id="dots" width="24" height="24" patternUnits="userSpaceOnUse">
            <circle cx="2" cy="2" r="1.2" class="dot" />
          </pattern>
        </defs>
        <rect width="900" height="520" fill="url(#dots)" class="bg" />
        <g id="wires"></g>
        <g id="nodes"></g>
      </svg>
    </section>

    <aside class="ll-side">
      <h2>Status</h2>
      <ul id="status" aria-live="polite"></ul>
      <p id="msg" class="msg" aria-live="polite"></p>

      <h2>Truth table</h2>
      <button id="ttBtn">Generate truth table</button>
      <div id="table" class="table-wrap"></div>

      <h2>Saved circuits</h2>
      <button id="refresh">Refresh list</button>
      <ul id="saved" class="saved"></ul>
    </aside>
  </main>

  <script>
    window.LOGICLAB_API = 'logiclab_api.php';
  </script>
  <script src="logiclab.js"></script>
</body>

</html>