<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Madrid');

/* ---------- Ruta segura: nunca se sale de la carpeta donde está este index ---------- */
$base   = realpath(__DIR__);
$pedido = isset($_GET['dir']) ? trim(str_replace('\\', '/', (string)$_GET['dir']), '/') : '';
$target = realpath($base . DIRECTORY_SEPARATOR . $pedido);

if ($target === false || !is_dir($target) ||
    strpos($target . DIRECTORY_SEPARATOR, $base . DIRECTORY_SEPARATOR) !== 0) {
    $target = $base;
}
$rel = ltrim(str_replace('\\', '/', substr($target, strlen($base))), '/');

/* ---------- Utilidades ---------- */
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function urlPath(string $p): string {
    return implode('/', array_map('rawurlencode', explode('/', $p)));
}

function tam(int $b): string {
    $u = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    while ($b >= 1024 && $i < count($u) - 1) { $b /= 1024; $i++; }
    return ($i ? number_format($b, 1, ',', '.') : $b) . ' ' . $u[$i];
}

function contar(string $dir): int {
    $n = 0;
    foreach (@scandir($dir) ?: [] as $f) { if ($f[0] !== '.') $n++; }
    return $n;
}

$tipos = [
    'php'  => ['PHP',  '#8b93ff'], 'html' => ['HTML', '#ff7a59'], 'htm' => ['HTML', '#ff7a59'],
    'css'  => ['CSS',  '#3fb6ff'], 'js'   => ['JS',   '#f5c84c'], 'json' => ['JSON', '#9aa3b5'],
    'sql'  => ['SQL',  '#4fd1a5'], 'pdf'  => ['PDF',  '#ff5c7a'], 'md'  => ['MD',   '#c3c8d4'],
    'txt'  => ['TXT',  '#c3c8d4'], 'xml'  => ['XML',  '#e48bff'], 'py'  => ['PY',   '#5aa9ff'],
    'png'  => ['IMG',  '#b68cff'], 'jpg'  => ['IMG',  '#b68cff'], 'jpeg' => ['IMG', '#b68cff'],
    'gif'  => ['IMG',  '#b68cff'], 'svg'  => ['SVG',  '#b68cff'], 'webp' => ['IMG', '#b68cff'],
    'zip'  => ['ZIP',  '#d9a05b'],
];

/* ---------- Lectura de la carpeta ---------- */
$items = [];
foreach (scandir($target) ?: [] as $nombre) {
    if ($nombre === '.' || $nombre === '..' || $nombre[0] === '.') continue;
    if ($rel === '' && $nombre === basename(__FILE__)) continue;

    $ruta  = $target . DIRECTORY_SEPARATOR . $nombre;
    $esDir = is_dir($ruta);
    $relI  = ltrim($rel . '/' . $nombre, '/');
    $ext   = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));

    $items[] = [
        'nombre' => $nombre,
        'dir'    => $esDir,
        'rel'    => $relI,
        'fecha'  => @filemtime($ruta) ?: 0,
        'tam'    => $esDir ? 0 : (int)@filesize($ruta),
        'n'      => $esDir ? contar($ruta) : 0,
        'index'  => $esDir && (is_file("$ruta/index.php") || is_file("$ruta/index.html")),
        'tipo'   => $tipos[$ext] ?? [strtoupper($ext !== '' ? substr($ext, 0, 4) : 'FILE'), '#9aa3b5'],
    ];
}

usort($items, fn($a, $b) => [$b['dir'], 0] <=> [$a['dir'], 0] ?: strnatcasecmp($a['nombre'], $b['nombre']));

$nDirs  = count(array_filter($items, fn($i) => $i['dir']));
$nFiles = count($items) - $nDirs;
$migas  = $rel === '' ? [] : explode('/', $rel);
$titulo = $rel === '' ? 'Mis proyectos' : end($migas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($titulo) ?> · Servidor local</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%237c8cff'/><path d='M9 11h14M9 16h10M9 21h12' stroke='white' stroke-width='2.4' stroke-linecap='round'/></svg>">
<style>
:root{
  --bg:#0b0d12; --bg2:#10131b; --card:#141823; --card-h:#191e2c; --line:#232a3b; --line-h:#34405c;
  --text:#e8eaf0; --muted:#8a92a6; --soft:#5d6579; --accent:#7c8cff; --accent2:#4fd1c5;
  --shadow:0 1px 0 rgba(255,255,255,.03) inset, 0 10px 30px -12px rgba(0,0,0,.6);
  --radius:14px;
  --font:"Inter","Segoe UI",system-ui,-apple-system,Roboto,"Helvetica Neue",Arial,sans-serif;
  --mono:"JetBrains Mono","Fira Code","Cascadia Code",ui-monospace,Consolas,monospace;
}
@media (prefers-color-scheme: light){
  :root{
    --bg:#f5f6f9; --bg2:#eef0f5; --card:#ffffff; --card-h:#fbfbfd; --line:#e3e6ee; --line-h:#c9cfdd;
    --text:#151824; --muted:#646c80; --soft:#9aa1b2; --accent:#5664f0; --accent2:#159a8c;
    --shadow:0 1px 2px rgba(20,24,36,.04), 0 8px 24px -14px rgba(20,24,36,.18);
  }
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{min-height:100%}
body{
  font-family:var(--font); color:var(--text); background:var(--bg);
  background-image:
    radial-gradient(900px 500px at 10% -10%, color-mix(in srgb, var(--accent) 14%, transparent), transparent 60%),
    radial-gradient(700px 400px at 100% 0%, color-mix(in srgb, var(--accent2) 9%, transparent), transparent 60%);
  background-attachment:fixed;
  -webkit-font-smoothing:antialiased; line-height:1.5;
}
a{color:inherit;text-decoration:none}
.wrap{max-width:1180px;margin:0 auto;padding:48px 28px 64px}

/* Cabecera */
.top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:40px}
.brand{display:flex;align-items:center;gap:12px;font-weight:600;letter-spacing:-.01em}
.logo{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;
  background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 6px 20px -6px var(--accent)}
.logo svg{width:20px;height:20px}
.brand small{display:block;font-weight:500;font-size:12px;color:var(--muted);letter-spacing:.02em}
.status{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--muted);
  padding:7px 12px;border:1px solid var(--line);border-radius:999px;background:var(--bg2)}
.dot{width:7px;height:7px;border-radius:50%;background:#3ddc97;box-shadow:0 0 0 4px rgba(61,220,151,.15)}

/* Título y migas */
.crumbs{display:flex;flex-wrap:wrap;align-items:center;gap:6px;font-size:13px;color:var(--muted);margin-bottom:10px;font-family:var(--mono)}
.crumbs a{padding:2px 6px;border-radius:6px;transition:.15s}
.crumbs a:hover{color:var(--text);background:var(--bg2)}
.crumbs .sep{color:var(--soft)}
.crumbs .cur{color:var(--text);padding:2px 6px}
h1{font-size:clamp(28px,4vw,40px);font-weight:700;letter-spacing:-.03em;line-height:1.15;word-break:break-word}
.sub{color:var(--muted);margin-top:8px;font-size:15px}

/* Barra de herramientas */
.bar{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin:32px 0 20px}
.search{position:relative;flex:1;min-width:240px;max-width:420px}
.search svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:var(--soft)}
.search input{width:100%;font:inherit;font-size:14px;color:var(--text);background:var(--card);
  border:1px solid var(--line);border-radius:11px;padding:11px 44px 11px 40px;outline:none;transition:.15s}
.search input:focus{border-color:var(--accent);box-shadow:0 0 0 4px color-mix(in srgb,var(--accent) 18%,transparent)}
.search kbd{position:absolute;right:10px;top:50%;transform:translateY(-50%);font-family:var(--mono);font-size:11px;
  color:var(--muted);border:1px solid var(--line);border-radius:6px;padding:1px 7px;background:var(--bg2)}
.stats{display:flex;gap:8px}
.chip{font-size:12.5px;color:var(--muted);border:1px solid var(--line);background:var(--card);border-radius:999px;padding:6px 12px}
.chip b{color:var(--text);font-weight:600}
.views{display:flex;border:1px solid var(--line);border-radius:10px;overflow:hidden;background:var(--card)}
.views button{all:unset;cursor:pointer;padding:8px 10px;color:var(--soft);display:grid;place-items:center}
.views button.on{color:var(--text);background:var(--bg2)}
.views svg{width:16px;height:16px}

/* Rejilla */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:14px}
.item{position:relative;display:flex;flex-direction:column;gap:18px;padding:18px;background:var(--card);
  border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);
  transition:transform .18s ease,border-color .18s ease,background .18s ease;overflow:hidden}
.item::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;opacity:0;transition:.2s;
  background:radial-gradient(400px 120px at 0% 0%, color-mix(in srgb,var(--accent) 12%,transparent), transparent 70%)}
.item:hover{transform:translateY(-2px);border-color:var(--line-h);background:var(--card-h)}
.item:hover::after{opacity:1}
.head{display:flex;align-items:flex-start;gap:14px;min-width:0}
.ico{flex:none;width:44px;height:44px;border-radius:12px;display:grid;place-items:center}
.ico.folder{background:color-mix(in srgb,var(--accent) 14%,transparent);color:var(--accent)}
.ico.folder svg{width:22px;height:22px}
.ico.file{font-family:var(--mono);font-size:10.5px;font-weight:700;letter-spacing:.03em}
.name{min-width:0;flex:1}
.name strong{display:block;font-weight:600;font-size:15px;letter-spacing:-.01em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.name span{font-size:12.5px;color:var(--muted)}
.foot{display:flex;align-items:center;justify-content:space-between;gap:10px;font-size:12px;color:var(--soft);
  padding-top:14px;border-top:1px solid var(--line)}
.run{position:relative;z-index:2;display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:var(--accent);
  padding:5px 10px;border-radius:8px;background:color-mix(in srgb,var(--accent) 12%,transparent);transition:.15s}
.run:hover{background:color-mix(in srgb,var(--accent) 22%,transparent)}
.run svg{width:12px;height:12px}
.cover{position:absolute;inset:0;z-index:1}
.arrow{width:16px;height:16px;color:var(--soft);transition:.18s;flex:none;margin-top:4px}
.item:hover .arrow{color:var(--text);transform:translateX(2px)}

/* Vista lista */
.grid.list{grid-template-columns:1fr;gap:0;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;background:var(--card);box-shadow:var(--shadow)}
.grid.list .item{flex-direction:row;align-items:center;justify-content:space-between;gap:16px;padding:12px 18px;border:0;border-radius:0;box-shadow:none;border-bottom:1px solid var(--line)}
.grid.list .item:last-child{border-bottom:0}
.grid.list .item:hover{transform:none}
.grid.list .ico{width:36px;height:36px;border-radius:10px}
.grid.list .head{align-items:center;flex:1}
.grid.list .foot{border:0;padding:0;gap:18px}
.grid.list .arrow{display:none}

.empty{display:none;text-align:center;padding:60px 20px;color:var(--muted);border:1px dashed var(--line);border-radius:var(--radius)}
.empty.show{display:block}
.back{display:inline-flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);margin-bottom:22px;transition:.15s}
.back:hover{color:var(--text)}
.back svg{width:14px;height:14px}

footer{margin-top:56px;padding-top:22px;border-top:1px solid var(--line);display:flex;flex-wrap:wrap;gap:10px;
  justify-content:space-between;font-size:12px;color:var(--soft);font-family:var(--mono)}

@media (max-width:640px){
  .wrap{padding:28px 18px 48px}
  .status{display:none}
  .grid.list .foot .date{display:none}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<div class="wrap">

  <header class="top">
    <a class="brand" href="?">
      <span class="logo"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 9l-4 3 4 3M16 9l4 3-4 3M13.5 6l-3 12"/></svg></span>
      <span>Entorno de desarrollo<small>2º DAW · Servidor local</small></span>
    </a>
    <div class="status"><span class="dot"></span><?= h($_SERVER['HTTP_HOST'] ?? 'localhost') ?></div>
  </header>

  <?php if ($rel !== ''): ?>
    <a class="back" href="?dir=<?= h(urlPath(implode('/', array_slice($migas, 0, -1)))) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
      Volver
    </a>
  <?php endif; ?>

  <nav class="crumbs">
    <?php if ($rel === ''): ?>
      <span class="cur">www</span>
    <?php else: ?>
      <a href="?">www</a>
      <?php $acc = ''; foreach ($migas as $i => $m): $acc = ltrim("$acc/$m", '/'); ?>
        <span class="sep">/</span>
        <?php if ($i === count($migas) - 1): ?>
          <span class="cur"><?= h($m) ?></span>
        <?php else: ?>
          <a href="?dir=<?= h(urlPath($acc)) ?>"><?= h($m) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </nav>

  <h1><?= h($titulo) ?></h1>
  <p class="sub"><?= $rel === '' ? 'Ejercicios, prácticas y proyectos organizados por apartado.' : 'Contenido de la carpeta.' ?></p>

  <div class="bar">
    <label class="search">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      <input id="q" type="search" placeholder="Buscar en esta carpeta" autocomplete="off">
      <kbd>/</kbd>
    </label>
    <div class="stats">
      <span class="chip"><b><?= $nDirs ?></b> carpeta<?= $nDirs === 1 ? '' : 's' ?></span>
      <span class="chip"><b><?= $nFiles ?></b> archivo<?= $nFiles === 1 ? '' : 's' ?></span>
      <div class="views">
        <button type="button" data-v="grid" title="Cuadrícula"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></svg></button>
        <button type="button" data-v="list" title="Lista"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg></button>
      </div>
    </div>
  </div>

  <main class="grid" id="grid">
    <?php foreach ($items as $it):
      $href = $it['dir'] ? '?dir=' . urlPath($it['rel']) : urlPath($it['rel']); ?>
      <article class="item" data-name="<?= h(mb_strtolower($it['nombre'])) ?>">
        <a class="cover" href="<?= h($href) ?>" <?= $it['dir'] ? '' : 'target="_blank" rel="noopener"' ?> aria-label="<?= h($it['nombre']) ?>"></a>
        <div class="head">
          <?php if ($it['dir']): ?>
            <div class="ico folder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 7.5A1.5 1.5 0 0 1 4.5 6h4.6l2 2.2h8.4A1.5 1.5 0 0 1 21 9.7v8.8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5z"/></svg></div>
          <?php else: [$lab, $col] = $it['tipo']; ?>
            <div class="ico file" style="color:<?= $col ?>;background:color-mix(in srgb,<?= $col ?> 14%,transparent)"><?= h($lab) ?></div>
          <?php endif; ?>
          <div class="name">
            <strong title="<?= h($it['nombre']) ?>"><?= h($it['nombre']) ?></strong>
            <span><?= $it['dir'] ? $it['n'] . ' elemento' . ($it['n'] === 1 ? '' : 's') : tam($it['tam']) ?></span>
          </div>
          <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
        </div>
        <div class="foot">
          <span class="date"><?= $it['fecha'] ? date('d/m/Y · H:i', $it['fecha']) : '—' ?></span>
          <?php if ($it['index']): ?>
            <a class="run" href="<?= h(urlPath($it['rel'])) ?>/" target="_blank" rel="noopener">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 5v14l12-7z"/></svg>Ejecutar
            </a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </main>

  <div class="empty <?= $items ? '' : 'show' ?>" id="empty">
    <?= $items ? 'No hay resultados para esa búsqueda.' : 'Esta carpeta está vacía.' ?>
  </div>

  <footer>
    <span>PHP <?= h(PHP_VERSION) ?> · <?= h(explode(' ', $_SERVER['SERVER_SOFTWARE'] ?? 'Servidor')[0]) ?></span>
    <span><?= date('d/m/Y H:i') ?></span>
  </footer>
</div>

<script>
const q = document.getElementById('q'),
      grid = document.getElementById('grid'),
      items = [...grid.querySelectorAll('.item')],
      empty = document.getElementById('empty');

q.addEventListener('input', () => {
  const t = q.value.trim().toLowerCase();
  let vis = 0;
  items.forEach(el => { const ok = el.dataset.name.includes(t); el.style.display = ok ? '' : 'none'; vis += ok; });
  if (items.length) empty.classList.toggle('show', vis === 0);
});

document.addEventListener('keydown', e => {
  if (e.key === '/' && document.activeElement !== q) { e.preventDefault(); q.focus(); }
  if (e.key === 'Escape') { q.value = ''; q.dispatchEvent(new Event('input')); q.blur(); }
});

const btns = document.querySelectorAll('.views button');
function setView(v){
  grid.classList.toggle('list', v === 'list');
  btns.forEach(b => b.classList.toggle('on', b.dataset.v === v));
  try { localStorage.setItem('vista', v); } catch(_) {}
}
btns.forEach(b => b.addEventListener('click', () => setView(b.dataset.v)));
let v = 'grid'; try { v = localStorage.getItem('vista') || 'grid'; } catch(_) {}
setView(v);
</script>
</body>
</html>
