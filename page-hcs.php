<?php
/*
Template Name: Health Care Services
*/

// Header
$header = get_field( 'hcs_options_header', 'option' );
get_template_part('hcs/header', null, 
	[
		'page_title' => get_the_title(), 
	]
);

// Nav
get_template_part('hcs/nav', null, 
	[
		'top_nav' => $header['top_navigation'],
		'bottom_nav' => $header['bottom_navigation']
	]
);

// Components
$components = get_field('hcs_components');
foreach( $components as $c ) {

	get_template_part( 'hcs/components/' . $c['acf_fc_layout'] , null, 
		[
			'args' => $c
		]
	);
}

// Footer
$footer = get_field( 'hcs_options_footer', 'option' );
get_template_part('hcs/footer', null, 
	[
		'footer' => $footer,
		'top_navigation' => $header['top_navigation'],
		'bottom_navigation' => $header['bottom_navigation']
	]
);
