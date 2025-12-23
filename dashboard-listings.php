<?php
/**
 * Template Name: Dashboard Listings
 */
if ( !is_user_logged_in() ) {
    wp_redirect(  home_url('/') );
}

get_header();

global $current_user, $post;

wp_get_current_user();
$userID         = $current_user->ID;
$user_login     = $current_user->user_login;
$edit_link      = homey_get_template_link('template/dashboard-submission.php');

$no_of_listing   =  '9';
$paged        = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array(
    'post_type'        =>  'listing',
    'author'           =>  $userID,
    'paged'             => $paged,
    'posts_per_page'    => $no_of_listing,
    'post_status'      =>  'publish'
);
if( isset ( $_GET['keyword'] ) ) {
    $keyword = trim( $_GET['keyword'] );
    if ( ! empty( $keyword ) ) {
        $args['s'] = $keyword;
    }
}
if( isset ( $_GET['keyword'] ) ) {
    $keyword = trim( $_GET['keyword'] );
    if ( ! empty( $keyword ) ) {
        $args['s'] = $keyword;
    }
}
$args = homey_listing_sort ( $args );
$listing_qry = new WP_Query($args);


//$user_post_count = count_user_posts( $userID , 'listing' );
//echo $user_post_count.'<br>';

function homey_get_views() {

    $post_type = 'listing';
    $user_post_count = count_user_posts( $userID , $post_type );

    $status_links = array();
    $num_posts    = wp_count_posts( $post_type );
    $total_posts  = array_sum( (array) $num_posts );
    $class        = '';

    $current_user_id = get_current_user_id();
    $all_args        = array( 'post_type' => $post_type );
    $mine            = '';

    // Subtract post types that are not included in the admin all list.
    foreach ( get_post_stati( array( 'show_in_admin_all_list' => false ) ) as $state ) {
        $total_posts -= $num_posts->$state;
    }

    if ( $user_post_count && $user_post_count !== $total_posts ) {
        if ( isset( $_GET['author'] ) && ( $_GET['author'] == $current_user_id ) ) {
            $class = 'current';
        }

        $mine_args = array(
            'post_type' => $post_type,
            'author'    => $current_user_id,
        );

        $mine_inner_html = sprintf(
            _nx(
                'Mine <span class="count">(%s)</span>',
                'Mine <span class="count">(%s)</span>',
                $user_post_count,
                'posts'
            ),
            number_format_i18n( $user_post_count )
        );

        //$mine = $this->get_edit_link( $mine_args, $mine_inner_html, $class );

        $all_args['all_posts'] = 1;
        $class                 = '';
    }

    foreach ( get_post_stati( array( 'show_in_admin_status_list' => true ), 'objects' ) as $status ) {
        $class = '';

        $status_name = $status->name;

        if ( isset( $_REQUEST['post_status'] ) && $status_name === $_REQUEST['post_status'] ) {
            $class = 'current';
        }

        $status_args = array(
            'post_status' => $status_name,
            'post_type'   => $post_type,
        );

        $status_label = sprintf(
            translate_nooped_plural( $status->label_count, $num_posts->$status_name ),
            number_format_i18n( $num_posts->$status_name )
        );

        //echo $status_label;
    }

    echo $total_posts.' = '.$mine_inner_html;

}
//homey_get_views();
?>

    <section id="body-area">

        <div class="dashboard-page-title">
            <h1><?php the_title(); ?></h1>
        </div><!-- .dashboard-page-title -->

        <?php get_template_part('template-parts/dashboard/side-menu'); ?>

        <div class="user-dashboard-right dashboard-without-sidebar">
            <div class="dashboard-content-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
							<p style="text-align:center;font-weight:500;">Rent space faster with iStoreit's Featured Listings. For only $10 a week your listing will receive premium placement for wider exposure. Click the star on the listing to upgrade to featured!</p>
                            <div id="listings_module_section" class="dashboard-area">

                                <?php

                                $current_user = wp_get_current_user();
                                $user_id = $current_user->ID;

                                //echo $user_id;

                                if(count_user_posts($user_id,'listing') > 4)
                                {
                                    echo '<div style="text-align:center; margin-top:0px; color:#e60b0b; font-weight:500;">You reached the listing limit to 5. Delete one of the existing listing to add more!</div>';
                                } else {
                                    //echo 'You still have plenty of space left';
                                }

                                ?>

                                <div class="block">
                                    <div class="block-title">
                                        <div class="block-left">
                                            <h2 class="title"><?php echo esc_attr($homey_local['manage_label']); ?></h2>
                                            <?php ?>
                                        </div>
                                        <div class="block-right">
                                            <div class="dashboard-form-inline">
                                                <form class="form-inline">
                                                    <div class="form-group">
                                                        <input name="keyword" type="text" class="form-control" value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : '';?>" placeholder="<?php echo esc_attr__('Search listing', 'homey'); ?>">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary btn-search-icon"><i class="fa fa-search" aria-hidden="true"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    if($listing_qry->have_posts()): ?>
                                        <div class="table-block dashboard-listing-table dashboard-table">
                                            <table class="table table-hover">
                                                <thead>
                                                <tr>
                                                    <th><?php echo esc_attr($homey_local['thumb_label']); ?></th>
                                                    <th><?php echo esc_attr($homey_local['address']); ?></th>
                                                    <th><?php echo homey_option('sn_type_label'); ?></th>
                                                    <th><?php echo esc_attr($homey_local['price_label']); ?></th>
                                                    <th><?php echo homey_option('glc_bedrooms_label');?></th>
                                                    <th>Size</th>
                                                    <th><?php echo homey_option('sn_id_label');?></th>
                                                    <th><?php echo esc_attr($homey_local['status_label']); ?></th>
                                                    <th><?php echo esc_attr($homey_local['actions_label']); ?></th>
                                                </tr>
                                                </thead>
                                                <tbody id="module_listings">
                                                <?php
                                                while ($listing_qry->have_posts()): $listing_qry->the_post();
                                                    get_template_part('template-parts/dashboard/listing-item');
                                                endwhile;
                                                ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php
                                    else:
                                        echo '<div class="block-body">';
                                        echo esc_attr($homey_local['listing_dont_have']);
                                        echo '</div>';
                                    endif;
                                    ?>
                                </div><!-- .block -->

                                <?php homey_pagination( $listing_qry->max_num_pages, $range = 2 ); ?>

                            </div><!-- .dashboard-area -->
                        </div><!-- col-lg-12 col-md-12 col-sm-12 -->
                    </div>
                </div><!-- .container-fluid -->
            </div><!-- .dashboard-content-area -->
        </div><!-- .user-dashboard-right -->

    </section><!-- #body-area -->


<?php get_footer();?>