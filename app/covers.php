<div class="poster <?= h($cover) ?>" aria-hidden="true">
<svg viewBox="0 0 500 350" xmlns="http://www.w3.org/2000/svg">
<?php if ($cover === 'aster'): ?>
    <g fill="#ff522b">
    <?php for ($i=0; $i<12; $i++): ?>
        <ellipse cx="250" cy="90" rx="17" ry="52" transform="rotate(<?= $i*30 ?> 250 141)"/>
    <?php endfor ?>
    </g>
    <circle cx="250" cy="141" r="15" fill="#261d19"/>
    <text x="250" y="301" font-size="62" letter-spacing="-4" font-family="Georgia,serif">Aster Press</text>
<?php elseif ($cover === 'dune'): ?>
    <circle cx="250" cy="141" r="77" fill="#ffca60"/>
    <path fill="#e0783e" d="M0 169 Q90 100 245 169 T500 137 V350 H0Z"/>
    <path fill="#ad4425" d="M0 127 Q195 240 300 170 T500 137 V350 H0Z"/>
    <path fill="#582e28" d="M0 194 Q130 120 300 195 T500 165 V350 H0Z"/>
    <text x="250" y="281" font-size="91" fill="#ffeccc" font-weight="bold" letter-spacing="-5">DUNE</text>
    <text x="255" y="312" fill="#ffeccc" font-size="14" letter-spacing="9">COFFEE</text>
<?php elseif ($cover === 'forma'): ?>
    <g fill="none" stroke="#dcff47" stroke-width="14" transform="rotate(-26 250 142)">
    <?php for ($i=-2; $i<=2; $i++): ?>
        <ellipse cx="<?= 250+$i*32 ?>" cy="142" rx="51" ry="87"/>
    <?php endfor ?>
    </g>
    <text x="250" y="303" fill="#dcff47" font-size="50" font-weight="bold" letter-spacing="-3">forma studio</text>
<?php elseif ($cover === 'tide'): ?>
    <text x="250" y="123" fill="#f7f2eb" font-weight="bold" font-size="94" letter-spacing="-7">TIDE FM</text>
    <?php for ($i=0; $i<8; $i++): ?>
    <path d="M-10 171 Q55 123 120 171 T250 171 T380 171 T510 171" stroke="#a8dcff" stroke-width="10" fill="none" transform="translate(0 <?= $i*18 ?>)"/>
    <?php endfor ?>
<?php elseif ($cover === 'olive'): ?>
    <path d="M244 201 Q125 177 141 67 Q256 78 244 201 M257 175 Q245 68 355 43 Q378 147 257 175" fill="#314e32"/>
    <circle cx="307" cy="211" r="31" fill="#91a354"/>
    <text x="250" y="296" fill="#263a28" font-style="italic" font-size="67" font-family="Georgia,serif" letter-spacing="-3">Olive &amp; Co.</text>
<?php else: ?>
    <?php for ($i=0; $i<6; $i++): ?>
        <ellipse cx="250" cy="140" rx="112" ry="40" transform="rotate(<?= $i*30 ?> 250 140)" stroke="#c2cafe" stroke-width="3" fill="none"/>
    <?php endfor ?>
    <circle cx="250" cy="140" r="19" fill="#ff6d34"/>
    <text x="250" y="304" fill="#fff" font-size="38" letter-spacing="3">ORBIT WORKS</text>
<?php endif ?>
</svg>
</div>
