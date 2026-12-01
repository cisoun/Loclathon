<?php
/**
 * PayPal controller.
 *
 *   Merchant dashboard: https://developer.paypal.com/developer/accounts/
 *   Sandbox dashboard:  https://www.sandbox.paypal.com/mep/dashboard
 *
 *   Documentation:
 *    - https://github.com/paypal/PayPal-PHP-Server-SDK
 *    - https://developer.paypal.com/docs/checkout/reference/server-integration/setup-sdk/
 */
require_once('vendor/autoload.php');

use PaypalServerSdkLib\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdkLib\Environment;
use PaypalServerSdkLib\Http\ApiResponse;
use PaypalServerSdkLib\Models\Builders\AddressBuilder;
use PaypalServerSdkLib\Models\Builders\AmountBreakdownBuilder;
use PaypalServerSdkLib\Models\Builders\AmountWithBreakdownBuilder;
use PaypalServerSdkLib\Models\Builders\ItemRequestBuilder;
use PaypalServerSdkLib\Models\Builders\MoneyBuilder;
use PaypalServerSdkLib\Models\Builders\OrderApplicationContextBuilder;
use PaypalServerSdkLib\Models\Builders\OrderRequestBuilder;
use PaypalServerSdkLib\Models\Builders\PurchaseUnitRequestBuilder;
use PaypalServerSdkLib\Models\Builders\ShippingDetailsBuilder;
use PaypalServerSdkLib\Models\Builders\ShippingNameBuilder;
use PaypalServerSdkLib\Models\Order;
use PaypalServerSdkLib\PaypalServerSdkClientBuilder;

ini_set('error_reporting', E_ALL); // or error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

class PayPal
{
	/**
	 * Returns PayPal HTTP client instance with environment that has access
	 * credentials context. Use this instance to invoke PayPal APIs, provided the
	 * credentials have access.
	 */
	public static function client() {
		$environment = env('debug') ? Environment::SANDBOX : Environment::PRODUCTION;

		return PaypalServerSdkClientBuilder::init()
			->clientCredentialsAuthCredentials(
				ClientCredentialsAuthCredentialsBuilder::init(
					env('paypal_id'),
					env('paypal_secret')
				)
			)
			->environment($environment)
			->build();
	}

	/**
	 * Format a monetary value for PayPal's currency amount fields.
	 */
	private static function format_amount($amount) {
		return number_format((float) $amount, 2, '.', '');
	}

	public static function get_approve_url($response) {
		foreach ($response->getLinks() as $link)
			if ($link->getRel() == 'approve')
				return $link->getHref();
	}

	public static function get_order_id($response) {
		return $response->getId();
	}

	public static function get_taxes_amount($response) {
		return $response->getPurchaseUnits()[0]
						->getAmount()
						->getBreakdown()
						->getTaxTotal()
						->getValue();
	}

	public static function get_total_amount($response) {
		return $response->getPurchaseUnits()[0]
						->getAmount()
						->getValue();
	}

	/**
	 * Capture the order.
	 *
	 * Summary: The seller accepts the payment.
	 *
	 * Requests PayPal to capture the order specified by the order ID provided
	 * by self::order().
	 *
	 * WARNING: Turn "Payment review" to "OFF" in the seller settings!
	 */
	public static function capture($order_id) {
		$client = self::client();
		$response = $client->getOrdersController()->captureOrder([
			'id'     => $order_id,
			'prefer' => 'return=representation',
		]);

		return self::order_result($response);
	}

	/**
	 * Create the order.
	 *
	 * Summary: The customer creates the order.
	 *
	 * Requests PayPal to create the order. The response will provide the
	 * link to call to approve the payment (use self::capture() for that).
	 */
	public static function order($params) {
		$request = self::order_request($params);
		$client = self::client();
		$response = $client->getOrdersController()->createOrder([
			'body'   => $request,
			'prefer' => 'return=representation',
		]);

		return self::order_result($response);
	}

	private static function order_request($params) {
		$scheme    = $_SERVER["REQUEST_SCHEME"] ?? 'http';
		$host      = $_SERVER['HTTP_HOST'];
		$lang      = $params['lang'];
		$full_name = "{$params['first_name']} {$params['last_name']}";
		$items     = array_map(function ($article) {
			return ItemRequestBuilder::init(
				$article['title'],
				MoneyBuilder::init(
					'CHF',
					self::format_amount($article['price'] / $article['units'])
				)->build(),
				(string) $article['units']
			)->build();
		}, $params['articles']);

		$breakdown = AmountBreakdownBuilder::init()
			->itemTotal(MoneyBuilder::init('CHF', self::format_amount($params['total_articles']))->build())
			->shipping(MoneyBuilder::init('CHF', self::format_amount($params['shipping_fees']))->build())
			->taxTotal(MoneyBuilder::init('CHF', self::format_amount($params['payment_fees']))->build())
			->build();

		$shipping = ShippingDetailsBuilder::init()
			->name(ShippingNameBuilder::init()->fullName($full_name)->build())
			->address(
				AddressBuilder::init($params['country'])
					->addressLine1($params['street'])
					->adminArea2($params['city'])
					->postalCode((string) $params['npa'])
					->build()
			)
			->build();

		$purchaseUnit = PurchaseUnitRequestBuilder::init(
			AmountWithBreakdownBuilder::init('CHF', self::format_amount($params['total']))
				->breakdown($breakdown)
				->build()
		)
			->description('Sporting Goods')
			->items($items)
			->shipping($shipping)
			->build();

		return OrderRequestBuilder::init('CAPTURE', [$purchaseUnit])
			->applicationContext(
				OrderApplicationContextBuilder::init()
					->brandName('Le Loclathon')
					->landingPage('BILLING')
					->shippingPreference('SET_PROVIDED_ADDRESS')
					->userAction('CONTINUE')
					->cancelUrl("$scheme://$host/$lang/shop/review")
					->returnUrl("$scheme://$host/$lang/shop/confirm")
					->build()
			)
			->build();
	}

	private static function order_result(ApiResponse $response) {
		$result = $response->getResult();
		if (!$response->isSuccess()) {
			$message = 'PayPal request failed (HTTP ' . $response->getStatusCode() . ')';
			if (is_array($result)) {
				foreach (['name', 'debug_id'] as $key) {
					if (isset($result[$key]) && is_string($result[$key]))
						$message .= " $key: " . $result[$key];
				}
				if (isset($result['details']) && is_array($result['details'])) {
					foreach ($result['details'] as $detail) {
						$detail = (array) $detail;
						if (isset($detail['issue']) && is_string($detail['issue']))
							$message .= ' issue: ' . $detail['issue'];
					}
				}
			}
			throw new RuntimeException($message);
		}
		if (!$result instanceof Order)
			throw new RuntimeException('PayPal returned an unexpected order response.');

		return $result;
	}
}
