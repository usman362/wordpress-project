<?php
/**
 * Per-slug configuration for the service-replacement landing pages.
 * Returned to template-service.php so the same template renders all 6 pages.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function ba_service_config(): array {
	return [
		'car-batteries' => [
			'is_detailed'   => true,
			'title'         => 'Car Battery Replacement Brisbane | 24/7 Mobile Service',
			'h1'            => 'Mobile Car Battery Replacement Brisbane',
			'meta_desc'     => 'Stuck or stranded in Brisbane? Battery Australia is here to help when you need it most. Our mobile battery service comes directly to you, saving you the hassle of towing or waiting at a workshop.',
			'service_type'  => 'car',
			'wc_category'   => 'car-batteries',
			'vehicle_makes' => [ 'Toyota', 'Ford', 'Holden', 'Hyundai', 'Mazda', 'Nissan', 'Honda', 'Kia', 'Subaru', 'BMW', 'Mercedes', 'Audi', 'Volkswagen', 'Mitsubishi' ],
			'image'         => 'https://batteryaustralia.com.au/wp-content/uploads/2025/06/Brisbane-CBD.png',
		],
		'truck-batteries' => [
			'is_detailed'   => false,
			'title'         => 'Truck Battery Replacement Brisbane | Heavy Duty Mobile Service',
			'h1'            => 'Truck Battery Replacement',
			'meta_desc'     => 'Heavy duty truck battery replacement across Brisbane and the Gold Coast. We come to your depot, yard or roadside — 24/7. No call-out fee.',
			'service_type'  => 'truck',
			'wc_category'   => 'truck-batteries',
			'vehicle_makes' => [],
			'image'         => '',
		],
		'motorcycle-batteries' => [
			'is_detailed'   => false,
			'title'         => 'Motorcycle Battery Replacement Brisbane | Mobile Service',
			'h1'            => 'Motorcycle Battery Replacement',
			'meta_desc'     => 'Motorcycle battery replacement across Brisbane and the Gold Coast. Quick on-site fitting, no call-out fee, 3-year warranty.',
			'service_type'  => 'motorcycle',
			'wc_category'   => 'motor-bike-batteries',
			'vehicle_makes' => [],
			'image'         => '',
		],
		'marine-batteries' => [
			'is_detailed'   => false,
			'title'         => 'Marine Battery Replacement Brisbane | Mobile Boat Service',
			'h1'            => 'Marine Battery Replacement',
			'meta_desc'     => 'Marine and boat battery replacement across Brisbane. We come to your marina or trailer — fully equipped for deep cycle and starting batteries.',
			'service_type'  => 'marine',
			'wc_category'   => 'marine-batteries',
			'vehicle_makes' => [],
			'image'         => '',
		],
		'golf-cart-batteries' => [
			'is_detailed'   => false,
			'title'         => 'Golf Cart Battery Replacement Brisbane | Mobile Service',
			'h1'            => 'Golf Cart Battery Replacement',
			'meta_desc'     => 'Golf cart battery replacement across Brisbane and the Gold Coast. On-course fitting available — just give us a call.',
			'service_type'  => 'golf-cart',
			'wc_category'   => 'golf-cart-batteries',
			'vehicle_makes' => [],
			'image'         => '',
		],
		'nbn-batteries' => [
			'is_detailed'   => false,
			'title'         => 'NBN Battery Replacement Brisbane | UPS Backup Service',
			'h1'            => 'NBN Battery Replacement',
			'meta_desc'     => 'NBN backup battery replacement for Brisbane homes and businesses. Quick swap-over with no downtime.',
			'service_type'  => 'nbn',
			'wc_category'   => 'home-office-work',
			'vehicle_makes' => [],
			'image'         => '',
		],
	];
}

function ba_current_service_config(): ?array {
	$slug   = is_singular() ? get_post_field( 'post_name', get_the_ID() ) : '';
	$config = ba_service_config();
	return $config[ $slug ] ?? null;
}
