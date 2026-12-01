<?php
require_once __DIR__ . '/../app/controllers/paypal.php';

use PaypalServerSdkLib\Http\ApiResponse;
use PaypalServerSdkLib\Models\AmountBreakdown;
use PaypalServerSdkLib\Models\AmountWithBreakdown;
use PaypalServerSdkLib\Models\LinkDescription;
use PaypalServerSdkLib\Models\Money;
use PaypalServerSdkLib\Models\Order;
use PaypalServerSdkLib\Models\PurchaseUnit;

function check($condition, $message) {
	if (!$condition)
		throw new RuntimeException($message);
}

$order = new Order();
$order->setId('ORDER123');
$order->setLinks([new LinkDescription('https://example.test/approve', 'approve')]);
$breakdown = new AmountBreakdown();
$breakdown->setTaxTotal(new Money('CHF', '1.50'));
$amount = new AmountWithBreakdown('CHF', '42.50');
$amount->setBreakdown($breakdown);
$unit = new PurchaseUnit();
$unit->setAmount($amount);
$order->setPurchaseUnits([$unit]);

$extract = new ReflectionMethod(PayPal::class, 'order_result');
if (PHP_VERSION_ID < 80100)
	$extract->setAccessible(true);
$success = new ApiResponse(null, 201, null, [], $order, '');
$result = $extract->invoke(null, $success);
check(PayPal::get_order_id($result) === 'ORDER123', 'Order ID was not read.');
check(PayPal::get_approve_url($result) === 'https://example.test/approve', 'Approval URL was not read.');
check(PayPal::get_taxes_amount($result) === '1.50', 'Tax amount was not read.');
check(PayPal::get_total_amount($result) === '42.50', 'Total amount was not read.');

$buildRequest = new ReflectionMethod(PayPal::class, 'order_request');
if (PHP_VERSION_ID < 80100)
	$buildRequest->setAccessible(true);
$_SERVER['REQUEST_SCHEME'] = 'https';
$_SERVER['HTTP_HOST'] = 'example.test';
foreach (['post' => 5, 'local' => 2, 'pickup' => 0] as $shipping => $fee) {
	$request = $buildRequest->invoke(null, [
		'lang' => 'en',
		'first_name' => 'Test',
		'last_name' => 'Customer',
		'articles' => [['title' => 'Bottle', 'price' => 35, 'units' => 2]],
		'total_articles' => 35,
		'shipping_fees' => $fee,
		'payment_fees' => 1.5,
		'total' => 36.5 + $fee,
		'shipping' => $shipping,
		'street' => 'Main Street',
		'city' => 'Le Locle',
		'npa' => '2400',
		'country' => 'CH',
	]);
	$payload = json_decode(json_encode($request), true);
	$unit = $payload['purchase_units'][0];
	check(!isset($unit['shipping']['options']), 'Shipping options are incompatible with the provided address.');
	check($payload['application_context']['shipping_preference'] === 'SET_PROVIDED_ADDRESS', 'Shipping preference changed.');
	check($unit['shipping']['address']['postal_code'] === '2400', 'Shipping address was not included.');
	check($unit['amount']['breakdown']['shipping']['value'] === number_format($fee, 2, '.', ''), 'Shipping fee changed.');
}

$failure = new ApiResponse(null, 422, null, [], [
	'name' => 'UNPROCESSABLE_ENTITY',
	'debug_id' => 'debug123',
	'details' => [(object) ['issue' => 'INVALID_PARAMETER_VALUE']],
], '');
try {
	$extract->invoke(null, $failure);
	throw new RuntimeException('An error response was accepted.');
} catch (RuntimeException $exception) {
	check(strpos($exception->getMessage(), 'HTTP 422') !== false, 'Missing HTTP status.');
	check(strpos($exception->getMessage(), 'UNPROCESSABLE_ENTITY') !== false, 'Missing error name.');
	check(strpos($exception->getMessage(), 'debug123') !== false, 'Missing debug ID.');
	check(strpos($exception->getMessage(), 'INVALID_PARAMETER_VALUE') !== false, 'Missing error issue.');
}

$unexpected = new ApiResponse(null, 200, null, [], ['id' => 'ORDER123'], '');
try {
	$extract->invoke(null, $unexpected);
	throw new RuntimeException('An unexpected response was accepted.');
} catch (RuntimeException $exception) {
	check(strpos($exception->getMessage(), 'unexpected order response') !== false, 'Unexpected response not reported.');
}

echo "PayPal response tests passed.\n";
