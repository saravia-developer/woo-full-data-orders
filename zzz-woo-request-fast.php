<?php
/**
 * Plugin Name: ZZZ-Woo-request-fast
 * Author: Luis Saravia
 * Author URI: https://luis-saravia.com
 * Version: 1.0.0
 * Description: Saber cual es el 
 */

if (!class_exists('WooCommerce')) {
	return;
}

// add_shortcode('woo_request_order', 'Order_Lime_Stock');

add_action('admin_menu', 'zwrf_register_menu');

function zwrf_register_menu()
{
	add_menu_page(
		'Woo request fast',
		'Woo request fast',
		'manage_options',
		'woo-request-fast',
		'Order_Lime_Stock_Loop',
		'dashicons-welcome-widgets-menus'
	);
}

function Order_Lime_Stock_Loop()
{

	// Dirección sin modificar
//	$order_id = 37027;

	// Dirección modificada
// 	$order_id = 37026;

	foreach ([37027, 37026] as $id) {
		Order_Lime_Stock($id);
		echo "<br />";
		echo "<br />";
		echo "<br />";
		echo "<br />";
	}
}

function Order_Lime_Stock($order_id)
{

	$order = wc_get_order($order_id);

	if (!$order) {
		return;
	}

	$data = $order->get_data();

	// meta data completa
	$data['meta_data'] = [];
	foreach ($order->get_meta_data() as $meta) {
		$data['meta_data'][] = [
			'id' => $meta->id,
			'key' => $meta->key,
			'value' => $meta->value,
		];
	}

	// items (productos)
	$data['line_items'] = [];
	foreach ($order->get_items() as $item) {
		$data['line_items'][] = $item->get_data();
	}

	// shipping
	$data['shipping_lines'] = [];
	foreach ($order->get_items('shipping') as $item) {
		$data['shipping_lines'][] = $item->get_data();
	}

	// taxes
	$data['tax_lines'] = [];
	foreach ($order->get_items('tax') as $item) {
		$data['tax_lines'][] = $item->get_data();
	}

	// fees
	$data['fee_lines'] = [];
	foreach ($order->get_items('fee') as $item) {
		$data['fee_lines'][] = $item->get_data();
	}

	echo "<div style='margin: 60px 20px'>";
	echo "<pre>";
	var_dump($data);
	echo "</pre>";
	echo "</div>";
}