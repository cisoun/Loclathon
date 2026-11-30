<?php
$description = __('locloise.description');
$details = __('locloise.details');
?>

<extend layouts/main>

<block title>La Locloise</block>

<block content>
<main id="locloise" class="flex dark">
	<div>
		<picture>
			<!-- <source srcset="/static/img/locloise.webp" type="image/webp"> -->
			<source srcset="<?= img("locloisenew.jpg") ?>" type="image/jpeg">
			<img src="<?= img("locloisenew.jpg") ?>" alt="La Locloise" class="rounded">
		</picture>
	</div>
	<div id="description" class="flex vertical">
		<div class="card">
			<h1>La Locloise</h1>
			<div id="status"><span id="price">38</span> CHF</div>
			<p><?= $description[0] ?></p>
			<p><?= $description[1] ?></p>
			<p><?= $description[2] ?></p>
			<p>
				<ul class="breadcrumb">
					<li><?= $details[0] ?></li>
					<li><?= $details[1] ?></li>
					<li><?= $details[2] ?></li>
				</ul>
			</p>
			<a id="buy" class="button big responsive white" href="/{{lang}}/shop/product/la-locloise-05l">
				<?= __('locloise.buy') ?>
				<svg class="outline dark"><use xlink:href="<?= img("icons.svg#cart") ?>"/></svg>
				<?= __('order') ?>
			</a>
		</div>
		<div class="card">
			<h1><?= __('resellers') ?></h1>
			<h3>Le Locle</h3>
			<ul>
				<li><a href="https://www.facebook.com/profile.php?id=100063500294476" target="_blank">L'épicerie de Marie</a></li>
			</ul>
			<h3>Peseux</h3>
			<ul>
				<li><a href="https://linsolite.ch" target="_blank">L'INSOLITE</a></li>
			</ul>
			<h3>Fleurier</h3>
			<ul>
				<li><a href="https://shop.stillerie.ch/products/la-locloise" target="_blank">Distillerie Stillerie</a></li>
			</ul>
		</div>
	</div>
</main>
</block>
