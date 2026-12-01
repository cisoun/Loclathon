<?php

// STATES:
//   0: NORMAL
//   1: PREORDER
//   2: SOLD OUT
//   3: UNAVAILABLE (hidden)

return [
	[
		'id'           => 1,
		'url'          => 'la-locloise',
		'title'        => 'La Locloise',
		'price'        => 38,
		'state'        => 0,
		'description'  => "L'absinthe officielle du Loclathon. Goût mentholé et doux.<br>54% vol. d'alcool.",
		'pictures'     => ['1.png', '1a.jpg', '1b.jpg', '1c.jpg'],
		'restrictions' => ['SWISS_POST_NO_INT'],
		'parent_id'    => NULL,
	], [
		'id'           => 2,
		'url'          => 'la-locloise-05l',
		'title'        => '0.5L',
		'price'        => 38,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 1,
	], [
		'id'           => 3,
		'url'          => 'absinthe-des-anysetiers-07l',
		'title'        => 'Absinthe des Anysetiers 0.7L',
		'price'        => 55,
		'state'        => 3,
		'description'  => "L'absinthe de la Commanderie des Anysetiers du canton de Neuchâtel.",
		'pictures'     => ['3.png', '3a.jpg', '3b.jpg', '3c.jpg'],
		'restrictions' => [],
		'parent_id'    => NULL,
	], [
		'id'           => 4,
		'url'          => 'hoodie-mathieu',
		'title'        => 'Hoodie Mathieu',
		'price'        => 89,
		'state'        => 3,
		'description'  => "<b>Livraison estimée à début mai.</b> <p>
			Pull réalisé en partenariat avec Pzt Tact pour soutenir Mathieu Rubi dans sa participation aux championnats du monde de semi-ironman aux États-unis.
			Tient chaud et se porte agréablement.
			</p>
			<b>Informations</b>
			<ul>
			<li>Unisex</li>
			<li>Lavage à 30 °, ne pas mettre au séchoir</li>
			<li>100% polyester</li>
			</ul>",
		'pictures'     => ['4.png', '4a.jpg', '4b.jpg', '4c.jpg'],
		'restrictions' => [],
		'parent_id'    => NULL,
	], [
		'id'           => 5,
		'url'          => 'hoodie-mathieu-s',
		'title'        => 'S',
		'price'        => 89,
		'state'        => 3,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 4,
	], [
		'id'           => 6,
		'url'          => 'hoodie-mathieu-m',
		'title'        => 'M',
		'price'        => 89,
		'state'        => 3,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 4,
	], [
		'id'           => 7,
		'url'          => 'hoodie-mathieu-l',
		'title'        => 'L',
		'price'        => 89,
		'state'        => 3,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 4,
	], [
		'id'           => 8,
		'url'          => 'hoodie-mathieu-xl',
		'title'        => 'XL',
		'price'        => 89,
		'state'        => 3,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 4,
	], [
		'id'           => 9,
		'url'          => 'hoodie-mathieu-xxl',
		'title'        => 'XXL',
		'price'        => 89,
		'state'        => 3,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 4,
	], [
		'id'           => 10,
		'url'          => 'trucker-hat-mathieu',
		'title'        => 'Casquette Mathieu',
		'price'        => 39,
		'state'        => 3,
		'description'  => "<b>Livraison estimée à début mai.</b><p>Soutenez Mathieu Rubi dans sa participation aux championnats du monde de semi-ironman aux États-unis grâce à cette casquette.</p>",
		'pictures'     => ['10.png'],
		'restrictions' => [],
		'parent_id'    => NULL
	], [
		'id'           => 11,
		'url'          => 'shirt-tournee',
		'title'        => 'T-shirt "Tournée"',
		'price'        => 24,
		'state'        => 0,
		'description'  => "
			<p>
				Le t-shirt à l'effigie de la tournée du Loclathon.<br>
				Léger et clair, idéal pour les journées ensoleillées.
			</p>
			<b>Informations</b>
			<ul>
				<li>Blanc</li>
				<li>Unisex</li>
				<li>Lavage à 30 °</li>
				<li>Impression en sérigraphie effectuée avec partenaire local</li>
			</ul>",
		'pictures'     => ['11a.jpg', '11a.jpg', '11b.jpg', '11c.jpg', '11d.jpg', '11.jpg'],
		'restrictions' => [],
		'parent_id'    => NULL,
	], [
		'id'           => 12,
		'url'          => 'shirt-tournee-xs',
		'title'        => 'XS',
		'price'        => 24,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 11
	], [
		'id'           => 13,
		'url'          => 'shirt-tournee-s',
		'title'        => 'S',
		'price'        => 24,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 11
	], [
		'id'           => 14,
		'url'          => 'shirt-tournee-m',
		'title'        => 'M',
		'price'        => 24,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 11
	], [
		'id'           => 15,
		'url'          => 'shirt-tournee-l',
		'title'        => 'L',
		'price'        => 24,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 11
	], [
		'id'           => 16,
		'url'          => 'shirt-tournee-xl',
		'title'        => 'XL',
		'price'        => 24,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 11
	], [
		'id'           => 17,
		'url'          => 'shirt-tournee-xxl',
		'title'        => 'XXL',
		'price'        => 24,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 11
	], [
		'id'           => 18,
		'url'          => 'porte-gobelet-verre-tournee',
		'title'        => 'Porte-gobelet & verre "Tournée"',
		'price'        => 5,
		'state'        => 0,
		'description'  => "<p>Le verre de la tournée du Loclathon avec son porte-gobelet. Idéal pour emporter avec soi lors de la marche.</p><b>Informations verre</b><ul><li>Volume: 33 cl</li><li>Avec graduations</li></ul>",
		'pictures'     => ['18.png', '19a.jpg', '19b.jpg'],
		'restrictions' => [],
		'parent_id'    => NULL
	], [
		'id'           => 19,
		'url'          => 'bundle-tournee',
		'title'        => 'Bundle "Tournée"',
		'price'        => 27,
		'state'        => 0,
		'description'  => "
			<p>
				Le t-shirt à l'effigie de la tournée du Loclathon avec le porte-gobelet et le gobelet gradué.<br>
			</p>
			<b>Informations</b>
			<ul>
				<li>Blanc</li>
				<li>Unisex</li>
				<li>Lavage à 30 °</li>
				<li>Impression en sérigraphie effectuée avec partenaire local</li>
			</ul>",
		'pictures'     => ['19.png', '19a.jpg', '19b.jpg', '11b.jpg'],
		'restrictions' => [],
		'parent_id'    => NULL,
	], [
		'id'           => 20,
		'url'          => 'bundle-tournee-xs',
		'title'        => 'XS',
		'price'        => 27,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 19
	], [
		'id'           => 21,
		'url'          => 'bundle-tournee-s',
		'title'        => 'S',
		'price'        => 27,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 19
	], [
		'id'           => 22,
		'url'          => 'bundle-tournee-m',
		'title'        => 'M',
		'price'        => 27,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 19
	], [
		'id'           => 23,
		'url'          => 'bundle-tournee-l',
		'title'        => 'L',
		'price'        => 27,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 19
	], [
		'id'           => 24,
		'url'          => 'bundle-tournee-xl',
		'title'        => 'XL',
		'price'        => 27,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 19
	], [
		'id'           => 25,
		'url'          => 'bundle-tournee-xxl',
		'title'        => 'XXL',
		'price'        => 27,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 19
	], [
		'id'           => 26,
		'url'          => 'la-vaillante',
		'title'        => 'La Vaillante',
		'price'        => 42,
		'state'        => 0,
		'description'  => "La petite soeur blanche de La Locloise.<br>72% vol. d'alcool.",
		'pictures'     => ["26.png", "26a.jpg", "26b.jpg"],
		'restrictions' => ['SWISS_POST_NO_INT'],
		'parent_id'    => NULL
	], [
		'id'           => 27,
		'url'          => 'la-locloise-05l',
		'title'        => '0.5L',
		'price'        => 42,
		'state'        => 0,
		'description'  => NULL,
		'pictures'     => [],
		'restrictions' => [],
		'parent_id'    => 26,
	],
];

?>
