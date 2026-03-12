<?php

if (!defined('ABSPATH')) {
    exit;
}

/* FRONTEND FORM */

function smd_member_submission_form() {

ob_start();
?>
<form method="post" enctype="multipart/form-data" class="smd-member-form">

<p>
<label>Member Photo</label><br>
<input type="file" name="smd_photo">
</p>
<form method="post" class="smd-member-form">

<p>
<label>Name</label><br>
<input type="text" name="smd_name" required>
</p>

<p>
<label>Email</label><br>
<input type="email" name="smd_email" required>
</p>

<p>
<label>Phone</label><br>
<input type="text" name="smd_phone">
</p>

<p>
<label>Position</label><br>
<input type="text" name="smd_position">
</p>

<p>
<input type="submit" name="smd_submit_member" value="Submit Member">
</p>

</form>

<?php

return ob_get_clean();

}

add_shortcode('member_submission','smd_member_submission_form');


/* SAVE MEMBER */

function smd_handle_member_submission(){

if(isset($_POST['smd_submit_member'])){

$name = sanitize_text_field($_POST['smd_name']);
$email = sanitize_text_field($_POST['smd_email']);
$phone = sanitize_text_field($_POST['smd_phone']);
$position = sanitize_text_field($_POST['smd_position']);

$post_id = wp_insert_post(array(
'post_title'=>$name,
'post_type'=>'member',
'post_status'=>'publish'
));

if($post_id){

update_post_meta($post_id,'smd_email',$email);
update_post_meta($post_id,'smd_phone',$phone);
update_post_meta($post_id,'smd_position',$position);

/* PHOTO UPLOAD */

if(!empty($_FILES['smd_photo']['name'])){

require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/media.php');
require_once(ABSPATH . 'wp-admin/includes/image.php');

$attachment_id = media_handle_upload('smd_photo',$post_id);

if(!is_wp_error($attachment_id)){
set_post_thumbnail($post_id,$attachment_id);
}

}

}

}

}
add_action('init','smd_handle_member_submission');