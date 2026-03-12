<?php
/*
Plugin Name: Simple Member Directory
Description: A plugin to manage and display members.
Version: 1.0
Author: Md Ismail Hossain
*/

if (!defined('ABSPATH')) {
    exit;
}

define('SMD_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('SMD_PLUGIN_URL', plugin_dir_url(__FILE__));

/* INCLUDE FILES */

require_once SMD_PLUGIN_PATH . 'includes/post-type.php';
require_once SMD_PLUGIN_PATH . 'includes/meta-box.php';
require_once SMD_PLUGIN_PATH . 'includes/shortcode.php';
require_once SMD_PLUGIN_PATH . 'includes/frontend-submission.php';

/* LOAD CSS */

function smd_load_assets(){

    wp_enqueue_style(
        'smd-style',
        SMD_PLUGIN_URL . 'assets/css/style.css'
    );

}

add_action('wp_enqueue_scripts','smd_load_assets');