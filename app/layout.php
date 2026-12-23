<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> · Yusuf Design</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="wrap top">
<a href="?p=work" class="logo"><i>Y</i>YUSUF DESIGN</a>
<nav>
<a href="?p=work">Portfolio</a>
<?php if ($admin): ?>
<a href="?p=desk">Designer desk</a>
<?php elseif ($mine): ?>
<a href="?p=project&amp;ref=<?= h($mine) ?>">My project</a>
<?php elseif ($page !== 'setup'): ?>
<a href="?p=track">Track project</a>
<a class="btn" href="?p=quote">Get a quote</a>
<?php endif ?>
<?php if ($admin || $mine): $this->form('logout'); ?><button class="plain">Sign out</button></form><?php endif ?>
</nav>
</header>
<main class="wrap">
<?php if ($error): ?><p class="alert" role="alert"><?= h($error) ?></p><?php endif ?>
<?php if ($page === 'work'):
    $cat = is_string($_GET['cat'] ?? null) ? $_GET['cat'] : '';
    $designs = $this->portfolio->browse($cat); ?>
<section class="hero">
<div><p class="eyebrow"><b></b> Independent design studio</p>
<h1>Brands with<br>character<span>.</span></h1></div>
<div class="intro">
<p>I’m Yusuf, a freelance designer working across brand identity, packaging and digital design.</p>
<?php if (!$admin): ?><a class="line" href="?p=quote">Start a project</a><?php endif ?>
</div>
</section>
<section id="gallery">
<div class="row"><h2>Selected work <sup><?= sprintf('%02d', count($designs)) ?></sup></h2>
<div class="filters">
<?php foreach (array_merge([''], Design::CATEGORIES) as $filter): ?>
<a href="?p=work&amp;cat=<?= h($filter) ?>#gallery" class="<?= $cat===$filter ? 'chosen' : '' ?>"><?= h($filter ?: 'All') ?></a>
<?php endforeach ?>
</div></div>
<div class="grid">
<?php foreach ($designs as $design): ?>
<a class="tile" href="?p=detail&amp;id=<?= $design['id'] ?>">
<?php $this->artwork($design['cover']); ?>
<div class="row"><div><h3><?= h($design['title']) ?></h3><small><?= h($design['category']) ?></small></div><span class="arrow" aria-hidden="true"></span></div>
</a>
<?php endforeach ?>
</div>
<?php if (!$designs): ?><p>No designs found. <a class="line" href="?p=work">Clear filters</a></p><?php endif ?>
</section>
<?php elseif ($page === 'detail'): $design = $this->portfolio->find($id); ?>
<section class="split detail">
<?php $this->artwork($design['cover']); ?>
<div><a href="?p=work#gallery">← All work</a>
<p class="eyebrow"><?= h($design['category']) ?></p>
<h1><?= h($design['title']) ?></h1><p><?= h($design['summary']) ?></p>
<?php if (!$admin): ?><a class="btn" href="?p=quote&amp;id=<?= $id ?>">Use as inspiration</a><?php endif ?>
</div></section>
<?php elseif (in_array($page, ['setup','login','track','quote','edit'], true)):
    $value = static fn($field) => h(is_string($_POST[$field] ?? null) ? $_POST[$field] : ''); ?>
<section class="split formpage">
<div><p class="eyebrow"><b></b> Yusuf Design</p><h1><?= h($title) ?><span>.</span></h1>
<?php if ($page==='setup'): ?>
<p>Create the only designer account. The gallery will open with six sample projects.</p>
<?php elseif ($page==='login'): ?>
<p><?= isset($_GET['ready']) ? 'Studio ready. ' : '' ?>Sign in to manage incoming briefs, brand kits and portfolio entries.</p>
<?php elseif ($page==='track'): ?>
<p>Use the reference and private key saved when you sent your brief.</p>
<?php elseif ($page==='quote'): ?>
<p>Tell me what you need. Save your reference and private key on the next screen to follow my reply.</p>
<?php if ($mine): ?><p class="alert">This will switch projects. Save your current key first.</p><?php endif ?>
<?php else: $d = $id ? $this->portfolio->find($id,true) : []; ?>
<p>Choose a cover, describe the work and decide if visitors should see it.</p><a href="?p=desk#portfolio" class="line">← Back to desk</a>
<?php endif ?>
</div>
<div class="panel">
<?php $this->form($page); ?>
<?php if ($page==='quote'): ?>
<label>Your name<input name="name" required maxlength="80" value="<?= $value('name') ?>"></label>
<label>Email<input type="email" name="email" maxlength="180" required value="<?= $value('email') ?>"></label>
<label>Service<select name="service"><?php $this->options(ProjectManager::SERVICES, $value('service')); ?></select></label>
<label>Inspiration<select name="design"><option value="0">No reference</option>
<?php foreach ($this->portfolio->browse() as $item): ?>
<option value="<?= $item['id'] ?>" <?= (int)($_POST['design'] ?? $id)===$item['id'] ? 'selected' : '' ?>><?= h($item['title']) ?></option>
<?php endforeach ?></select></label>
<label>Project brief<textarea name="brief" minlength="10" maxlength="1500" rows="4" placeholder="Audience, deliverables and target date" required><?= $value('brief') ?></textarea></label>
<button>Send request</button>
<?php elseif ($page==='track'): ?>
<label>Reference<input name="ref" maxlength="11" placeholder="YD-XXXXXXXX" required value="<?= $value('ref') ?>"></label>
<label>Private key<input name="key" required type="password" autocomplete="current-password"></label>
<button>Open project</button>
<?php elseif ($page==='edit'): ?>
<input type="hidden" name="id" value="<?= $id ?>">
<label>Title<input name="title" required maxlength="70" value="<?= h($d['title'] ?? '') ?>"></label>
<label>Category<select name="category"><?php $this->options(Design::CATEGORIES, $d['category'] ?? ''); ?></select></label>
<label>Cover<select name="cover"><?php $this->options(Design::COVERS, $d['cover'] ?? ''); ?></select></label>
<label>Summary<textarea name="summary" rows="4" required maxlength="500"><?= h($d['summary'] ?? '') ?></textarea></label>
<label><input type="checkbox" name="published" <?= ($d['published'] ?? 1) ? 'checked' : '' ?>> Published</label>
<button>Save design</button>
<?php else: ?>
<label>Designer email<input name="email" type="email" autocomplete="username" required maxlength="180" value="<?= $value('email') ?>"></label>
<label>Password<input name="password" type="password" autocomplete="<?= $page==='setup' ? 'new' : 'current' ?>-password" minlength="10" required></label>
<?php if ($page==='setup'): ?><small>Use 10–72 bytes. Save your credentials locally.</small><?php endif ?>
<button><?= $page==='setup' ? 'Create studio' : 'Sign in' ?></button>
<?php endif ?>
</form></div></section>
<?php elseif ($page === 'desk'): $rows=$this->projects->inbox(); ?>
<section class="desk"><p class="eyebrow"><b></b> Private workspace</p><h1>Designer desk<span>.</span></h1>
<h2>Client projects <sup><?= count($rows) ?></sup></h2>
<?php if (!$rows): ?><p>No requests yet.</p><?php endif ?>
<?php foreach ($rows as $r): ?>
<a class="item" href="?p=project&amp;ref=<?= h($r['ref']) ?>"><strong><?= h($r['name']) ?></strong><small><?= h($r['ref']) ?></small><span><?= h($r['service']) ?></span><em><?= h($r['stage']) ?></em></a>
<?php endforeach ?>
<div class="row" id="portfolio"><h2>Portfolio</h2><a class="btn" href="?p=edit">Add design +</a></div>
<?php foreach ($this->portfolio->browse('', true) as $d): ?>
<a class="item" href="?p=edit&amp;id=<?= $d['id'] ?>"><strong><?= h($d['title']) ?></strong><small><?= h($d['category']) ?></small><span><?= $d['published'] ? 'Published' : 'Hidden' ?></span><i>Edit</i></a>
<?php endforeach ?></section>
<?php elseif ($page === 'project'): require __DIR__.'/room.php'; endif ?>
</main>
<footer class="wrap row"><small>© Yusuf Design · Studio portfolio</small>
<?php if (!$admin && $page !== 'setup'): ?><a href="?p=login">Designer sign in</a><?php endif ?></footer>
</body></html>
