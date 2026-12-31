<?php
/*
 * Menu Builder Extended plugin
 * @package menu_builder_extended
 */

use MenuBuilderExtended\Elgg\Bootstrap;

return [
    'plugin' => [
        'name' => 'Menu Builder Extended',
		'version' => '6.3.1',
		'dependencies' => [
			'menu_builder' => [],
		],
	],	
    'bootstrap' => Bootstrap::class,
];
