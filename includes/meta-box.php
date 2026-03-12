<?php

if (!defined('ABSPATH')) {
    exit;
}

function smd_add_member_meta_box() {

    add_meta_box(
        'smd_member_details',
        'Member Details',
        'smd_member_meta_box_callback',
        'member',
        'normal',
        'default'
    );

}

add_action('add_meta_boxes', 'smd_add_member_meta_box');


function smd_member_meta_box_callback($post) {
wp_nonce_field('smd_member_nonce','smd_member_nonce_field');
$email = get_post_meta($post->ID,'smd_email',true);
$phone = get_post_meta($post->ID,'smd_phone',true);
$position = get_post_meta($post->ID,'smd_position',true);

?>

<p>
<label>Email</label><br>
<input type="text" name="smd_email" value="<?php echo esc_attr($email); ?>" style="width:100%;">
</p>

<p>
<label>Phone</label><br>
<input type="text" name="smd_phone" value="<?php echo esc_attr($phone); ?>" style="width:100%;">
</p>

<p>
<label>Position</label><br>
<input type="text" name="smd_position" value="<?php echo esc_attr($position); ?>" style="width:100%;">
</p>

<?php
}


function smd_save_member_meta($post_id) {
if(!isset($_POST['smd_member_nonce_field']) ||
!wp_verify_nonce($_POST['smd_member_nonce_field'],'smd_member_nonce')){
return;
}

if(isset($_POST['smd_email']))
update_post_meta($post_id,'smd_email',sanitize_text_field($_POST['smd_email']));

if(isset($_POST['smd_phone']))
update_post_meta($post_id,'smd_phone',sanitize_text_field($_POST['smd_phone']));

if(isset($_POST['smd_position']))
update_post_meta($post_id,'smd_position',sanitize_text_field($_POST['smd_position']));

}

add_action('save_post','smd_save_member_meta');