<?php

add_action('init','client_get_zip');
function client_get_zip() { 
    global $wp; 
    $wp->add_query_var('zip');
    $wp->add_query_var('active-tab'); 
}

function client_theme_add_editor_styles() {
    add_editor_style( 'hcs/assets/css/editor-styles.css' );
}
add_action( 'admin_init', 'client_theme_add_editor_styles' );

if( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title'    => 'HCS',
        'menu_title'    => 'HCS',
        'menu_slug'     => 'hcs-options',
        'capability'    => 'edit_posts',
        'redirect'      => false,
    ));
}

add_filter( 'mce_buttons_2', 'fb_mce_editor_buttons' );
function fb_mce_editor_buttons( $buttons ) {
    
    array_unshift( $buttons, 'styleselect' );
    return $buttons;
}

/**
 * Add styles/classes to the "Styles" drop-down
 */ 
add_filter( 'tiny_mce_before_init', 'fb_mce_before_init' );

function fb_mce_before_init( $settings ) {

    // Set to true to include the default settings.
    $settings['style_formats_merge'] = true;

    $style_formats = array(
        array(
            'title' => 'HCS Styles',
            'items' => array(
                array(
                    'title' => 'Red Button',
                    'selector' => 'a',
                    'classes' => 'btn btn-red'
                ),
                array(
                    'title' => 'Red Text',
                    'inline' => 'span',
                    'styles' => array(
                        'color'         => '#d31245',
                    )
                ),
                array(
                    'title' => 'Red HR',
                    'selector' => 'hr',
                    'classes' => 'hr-red'
                ),
                array(
                    'title' => 'Blue Button',
                    'selector' => 'a',
                    'classes' => 'btn btn-blue'
                ),
                array(
                    'title' => 'Blue Text',
                    'inline' => 'span',
                    'styles' => array(
                        'color'         => '#005596', 
                    )
                ),
                array(
                    'title' => 'Blue HR',
                    'selector' => 'hr',
                    'classes' => 'hr-blue',
                    'styles' => array(
                        'color'         => '#005596',
                    )
                ),
                array(
                    'title' => 'Gray HR',
                    'selector' => 'hr',
                    'classes' => 'hr-gray',
                    'styles' => array(
                        'color'         => '#cccccc',
                    )
                ),
            )
        )
    );
    
    $settings['style_formats'] = json_encode( $style_formats );
    
    return $settings;
}

function hcs_get_agents( $id, $group = null, $certified = null, $location = null ) {

    $group = $group ? "&groupByAddress=$group" : null;
    $certified = $certified ? "&certified=$certified" : null;
    $location = $location ? "&location=$location" : null;
    $query_string = '?id=' . $id . $group . $certified . $location;
    $url = get_field('base_endpoint_url', 'option') . 'Sales/MemberRoleLocations' . $query_string;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt( $ch, CURLOPT_HTTPHEADER, array(
        'Authorization:' . get_field('authorization_key','option')
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $data = curl_exec($ch);
    return $data;
}