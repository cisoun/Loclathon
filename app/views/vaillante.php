<?php
$description = __('vaillante.description');
$details = __('vaillante.details');
?>

<extend layouts/main>

<block title>La Locloise</block>

<block content>
<main id="vaillante" class="flex dark">
	<div>
		<img src="<?= img("vaillante.jpg") ?>" alt="La Vaillante" class="rounded responsive">
	</div>
	<div id="description" class="flex vertical">
		<div class="card">
		<h1>La Vaillante</h1>
		<div id="status"><span id="price">42</span> CHF</div>
			<?php foreach ($description as $d): ?>
			<p><?= $d ?></p>
			<?php endforeach; ?>
			<p>
				<ul class="breadcrumb">
					<?php foreach ($details as $d): ?>
					<li><?= $d ?></li>
					<?php endforeach; ?>
				</ul>
			</p>
			<a id="buy" class="button big responsive white" href="/{{lang}}/shop/product/la-vaillante">
				<svg class="outline dark"><use xlink:href="<?= img("icons.svg#cart") ?>"/></svg>
				<?= __('order') ?>
			</a>
		</div>
	</div>
</main>
</block>
