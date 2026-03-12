<?php

if (!defined('ABSPATH')) {
    exit;
}

function smd_member_list_shortcode() {

$team = isset($_GET['team']) ? sanitize_text_field($_GET['team']) : '';
$search = isset($_GET['member_search']) ? sanitize_text_field($_GET['member_search']) : '';

$output = '<form method="GET" class="member-search-form">';
$output .= '<input type="text" name="member_search" placeholder="Search member..." value="'.esc_attr($search).'">';
$output .= '<button type="submit">Search</button>';
$output .= '</form>';

$args = array(
'post_type'=>'member',
'posts_per_page'=>-1,
's' => $search
);

if($team){
$args['tax_query'] = array(
array(
'taxonomy'=>'member_team',
'field'=>'slug',
'terms'=>$team
)
);
}
$query = new WP_Query($args);

$output .= '<div class="member-directory">';

if($query->have_posts()) {

while($query->have_posts()) {

$query->the_post();

$email = get_post_meta(get_the_ID(),'smd_email',true);
$phone = get_post_meta(get_the_ID(),'smd_phone',true);
$position = get_post_meta(get_the_ID(),'smd_position',true);

$output .= '<div class="member-item">';

if(has_post_thumbnail()){
$output .= get_the_post_thumbnail(get_the_ID(),'medium');
}

$output .= '<h3>' . get_the_title() . '</h3>';
$output .= '<p><strong>Position:</strong> '.$position.'</p>';
$output .= '<p><strong>Email:</strong> '.$email.'</p>';
$output .= '<p><strong>Phone:</strong> '.$phone.'</p>';
$output .= '<a href="'.get_permalink().'">View Profile</a>';
$output .= '</div>';

}

} else {
$output .= '<p>No members found.</p>';
}

$output .= '</div>';

wp_reset_postdata();

return $output;

}

add_shortcode('member_directory', 'smd_member_list_shortcode');


function smd_member_profile_content($content) {

if(get_post_type() == 'member' && is_single()) {

$email = get_post_meta(get_the_ID(),'smd_email',true);
$phone = get_post_meta(get_the_ID(),'smd_phone',true);
$position = get_post_meta(get_the_ID(),'smd_position',true);

$details  = '<div class="member-profile">';
$details .= '<p><strong>Position:</strong> '.$position.'</p>';
$details .= '<p><strong>Email:</strong> '.$email.'</p>';
$details .= '<p><strong>Phone:</strong> '.$phone.'</p>';
$details .= '</div>';

$content .= $details;

}

return $content;

}

add_filter('the_content','smd_member_profile_content');