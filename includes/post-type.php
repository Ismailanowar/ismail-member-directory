<?php

if (!defined('ABSPATH')) {
    exit;
}

function smd_register_member_post_type() {

    $args = array(
        'label' => 'Members',
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail'),
        'menu_icon' => 'dashicons-groups'
    );

    register_post_type('member', $args);

}

add_action('init', 'smd_register_member_post_type');


function smd_register_member_taxonomy() {

    register_taxonomy(
        'member_team',
        'member',
        array(
            'label' => 'Teams',
            'hierarchical' => true,
            'public' => true
        )
    );

}

add_action('init','smd_register_member_taxonomy');