<?php
require('config.php');

$date = $CONFIG['date'];

$bubbles    = __('loclathon.bubbles');
$next       = __('loclathon.next');
$highlights = __('loclathon.highlights');
?>

<extend layouts/main>

<block title>La tournée des fontaines</block>

<block preload>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
</block>

<block css>
.bigger { font-size: 1.2rem; }
#tour_warning { font-weight: bold; }
#subscribe {
	color: white;
	display: block;
}
#marche {
	aspect-ratio: 0.7;
	background-image: url('<?= img('marchenoel.png') ?>');
	background-size: contain;
}
#vaillante {
	aspect-ratio: 1;
	background-image: url('<?= img('vaillante.jpg') ?>');
	background-size: cover;
}
#vaillante h1 {
	font-size: 7vw;
	line-height: 1;
	text-shadow: 0 1rem 1rem var(--background);
}
.modal {
	display: none;
	text-align: center;
}
.modal div {
	display: flex;
	gap: 1rem;
	justify-content: space-between;
}
.modal div a { width: 100%; }
:root {
	--highlights-gap: 0.5rem;
}
@media only screen and (max-width: 992px) {
	#vaillante h1 { font-size: 16vw; }
	.modal div { flex-wrap: wrap; }
	#highlights { margin-top: -6vw; }
	#highlights > div { flex-direction: column; }
	#highlights span { font-size: 1.6rem; padding: 1rem 2rem; }
	#highlights div:last-child span { font-size: 3rem; line-height: 3rem; }
}
</block>

<block js>
const now = new Date().toISOString();
if (now > '<?= $date ?>T07:15' && now < '<?= $date ?>T19:30') {
	const modal = document.getElementById('modal');
	modal.style.display = 'unset';
	modal.querySelector('[data-dismiss]').addEventListener('click', e => {
		modal.style.display = 'none';
	});
}
</block>

<block content>
<div id="modal" class="modal">
	<h1><?= __('loclathon.modal.title') ?></h1>
	<div>
		<a href="/{{lang}}/tracker" class="button"><?= __('loclathon.modal.see') ?></a>
		<a href="#" class="button white" data-dismiss><?= __('loclathon.modal.hide') ?></a>
	</div>
</div>
<section class="flex">
	<div id="marche" class="card" alt="Marché de Noël à l'Ancienne Poste au Locle, le 12 et 13 décembre 2026."></div>
	<div id="vaillante" class="card">
		<h1><?= __('loclathon.vaillante') ?></h1>
		<a id="buy" class="button big responsive white" href="/{{lang}}/shop/product/la-vaillante">
			<svg class="outline dark"><use xlink:href="<?= img("icons.svg#cart") ?>"/></svg>
			<?= __('order') ?>
		</a>
	</div>
</section>
<section id="about" class="flex">
	<!-- Next tour -->
	<div class="card">
		<h1><?= __('loclathon.next.title') ?></h1>
		<p class="bigger">
			<?= $next[0] ?><br>
			<?= $next[1] ?>
		</p>
		<h1><?= __('loclathon.about.title') ?></h1>
		<?php foreach (__('loclathon.about') as $line): ?>
		<p><?= $line ?></p>
		<?php endforeach; ?>
	</div>
	<!-- FAQ -->
	<div class="card">
		<h1>F.A.Q</h1>
		<div id="faq">
			<div class="left"><span class="bubble"><?= $bubbles[0] ?></span></div>
			<div class="right"><span class="bubble"><?= $bubbles[1] ?></span><span class="logo"></span></div>
			<div class="left"><span class="bubble"><?= $bubbles[2] ?></span></div>
			<div class="right"><span class="bubble"><?= $bubbles[3] ?></span><span class="logo"></span></div>
			<div class="left"><span class="bubble"><?= $bubbles[4] ?></span></div>
			<div class="right"><span class="bubble"><?= $bubbles[5] ?></span><span class="logo"></span></div>
			<div class="left"><span class="bubble"><?= $bubbles[6] ?></span></div>
			<div class="right"><span class="bubble"><?= $bubbles[7] ?></span><span class="logo"></span></div>
			<div class="left"><span class="bubble"><?= $bubbles[8] ?></span></div>
			<div class="right"><span class="bubble"><?= $bubbles[9] ?></span><span class="logo"></span></div>
			<div class="left"><span class="bubble"><?= $bubbles[10] ?></span></div>
			<div class="right"><span class="bubble"><?= $bubbles[11] ?></span><span class="logo"></span></div>
		</div>
	</div>
</section>
</block>
