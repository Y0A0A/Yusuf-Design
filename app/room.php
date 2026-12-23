<?php
$r = $this->projects->details($ref);
$stage = $r['stage'];
?>
<section class="desk">
<p class="eyebrow"><b></b> <?= $admin ? 'Designer' : 'Client' ?> / <?= h($ref) ?></p>
<div class="row"><h1><?= h($r['service']) ?><span>.</span></h1><em><?= h($stage) ?></em></div>
<?php if (isset($_SESSION['new_key'])): ?>
<aside class="key">
<h3>Save these details now</h3>
<p>The private key is shown only once. Use it with this reference to return.</p>
Reference <strong><?= h($ref) ?></strong> · Private key <strong><?= h($_SESSION['new_key']) ?></strong>
</aside>
<?php unset($_SESSION['new_key']); endif ?>
<div class="split">
<div>
<section class="panel">
<h2><?= h($r['name']) ?></h2><small><?= h($r['email']) ?></small>
<p dir="auto"><?= nl2br(h($r['brief'])) ?></p>
<?php if ($r['title']): ?><p>Inspiration · <?= h($r['title']) ?></p><?php endif ?>
<?php if ($r['deposit_cents']): ?><hr><h3>Deposit · $<?= number_format($r['deposit_cents']/100,2) ?></h3>
<small><?= $r['receipt'] ? 'Demo receipt · '.h($r['receipt']) : 'Simulation only · No real payment' ?></small>
<?php endif ?>
</section>
<?php if ($r['ink']): ?>
<section class="panel"><h2>Brand kit</h2>
<div class="swatches">
<?php foreach (['ink','paper'] as $colour): ?>
<div><div style="background:<?= h($r[$colour]) ?>"></div><?= h($r[$colour]) ?></div>
<?php endforeach ?></div>
<p>Typeface · <?= h($r['typeface']) ?></p>
</section>
<?php endif ?>
<?php if ($stage==='Delivered'): ?><a class="btn" href="?p=download&amp;ref=<?= h($ref) ?>">Download final ZIP ↓</a><?php endif ?>
</div>
<div>
<?php if ($admin && $stage==='Requested'): ?>
<section class="panel"><h2>Send a quote</h2>
<?php $this->form('quote'); ?>
<label>Deposit in USD<input type="number" name="amount" min=".01" max="99999.99" step=".01" required></label>
<label>Full fee, scope and timeline<textarea name="note" maxlength="1200" required></textarea></label>
<button>Send quote</button></form></section>
<?php elseif (!$admin && $stage==='Quoted'): ?>
<section class="panel"><h2>Simulate deposit</h2>
<p>No card details or money are involved.</p>
<?php $this->form('pay'); ?>
<button name="outcome" value="accept">Approve demo deposit</button>
<button class="secondary" name="outcome" value="decline">Try decline</button>
</form></section>
<?php elseif ($admin && $stage==='Active'): ?>
<section class="panel"><h2>Edit brand kit</h2>
<?php $this->form('kit'); ?>
<div class="row"><label>Ink<input type="color" name="ink" value="<?= h($r['ink'] ?: '#252823') ?>"></label>
<label>Paper<input type="color" name="paper" value="<?= h($r['paper'] ?: '#ecedce') ?>"></label></div>
<label>Typeface<input name="typeface" maxlength="80" required value="<?= h($r['typeface']) ?>"></label>
<button>Save kit</button></form>
<?php if ($r['ink']): ?><hr>
<?php $this->form('review'); ?>
<label>Review note<textarea name="note" maxlength="1500" required></textarea></label>
<button>Send for review</button></form>
<?php endif ?></section>
<?php elseif (!$admin && $stage==='Review'): ?>
<section class="panel"><h2>Review the kit</h2>
<?php $this->form('approve'); ?><button>Approve for delivery</button></form><hr>
<?php $this->form('revise'); ?>
<label>Change requested<textarea name="note" maxlength="1500" required></textarea></label>
<button class="secondary">Request revision</button></form></section>
<?php elseif ($admin && $stage==='Approved'): ?>
<section class="panel"><h2>Deliver files</h2>
<?php $this->form('deliver', true); ?>
<label>Final ZIP · up to 1 MiB<input type="file" accept=".zip" name="archive" required></label>
<button>Deliver archive</button></form></section>
<?php elseif ($stage!=='Delivered'): ?>
<section class="panel"><h2>Next step</h2>
<p><?= match($stage) {
    'Requested'=>'The designer will review your brief and send a quote.',
    'Quoted'=>'Waiting for the client to simulate a deposit.',
    'Active'=>'The designer is preparing your kit for review.',
    'Review'=>'The client can approve the kit or request a revision.',
    'Approved'=>'The designer will attach the final archive.'
} ?></p>
<a class="line" href="?p=project&amp;ref=<?= h($ref) ?>">Refresh project</a></section>
<?php endif ?>
<section class="history"><h2>Activity</h2>
<?php foreach ($r['history'] as $entry): ?><article>
<small><?= h($entry['author']) ?> · <?= h(substr($entry['created_at'],0,16)) ?> UTC</small>
<p dir="auto"><?= nl2br(h($entry['note'])) ?></p></article><?php endforeach ?>
<?php if (!$r['history']): ?><p>Your request has been received.</p><?php endif ?>
</section></div></div></section>
