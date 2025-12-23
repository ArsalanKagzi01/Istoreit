<?php
$copy_rights = homey_option('copy_rights');
global $homey_local;    

$footer_cols = homey_option('footer_cols');
?>
	<div class="above-footer">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-sm-12">
					<div class="enews-form">
						<h2>sign up for our newsletter</h2>
			<?php gravity_form(4, false, false); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<footer class="footer-wrap footer">
	<?php
	if ( is_active_sidebar( 'footer-sidebar-1' )
    || is_active_sidebar( 'footer-sidebar-2' )
    || is_active_sidebar( 'footer-sidebar-3' )
    || is_active_sidebar( 'footer-sidebar-4' ) ) { ?>

	<div class="footer-top-wrap">
		<div class="container">
			<div class="row">
				<?php
	            if( $footer_cols === 'one_col' ) {
	                if ( is_active_sidebar( 'footer-sidebar-1' ) ) {
	                    echo '<div class="col-md-12 col-sm-12">';
	                        dynamic_sidebar( 'footer-sidebar-1' );
	                    echo '</div>';
	                }
	            } elseif( $footer_cols === 'two_col' ) {
	                if ( is_active_sidebar( 'footer-sidebar-1' ) ) {
	                    echo '<div class="col-md-6 col-sm-12">';
	                        dynamic_sidebar( 'footer-sidebar-1' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-2' ) ) {
	                    echo '<div class="col-md-6 col-sm-12">';
	                        dynamic_sidebar( 'footer-sidebar-2' );
	                    echo '</div>';
	                }
	            } elseif( $footer_cols === 'three_cols_middle' ) {
	                if ( is_active_sidebar( 'footer-sidebar-1' ) ) {
	                    echo '<div class="col-md-4 col-sm-12 col-xs-12">';
	                        dynamic_sidebar( 'footer-sidebar-1' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-2' ) ) {
	                    echo '<div class="col-md-4 col-sm-12 col-xs-12">';
	                        dynamic_sidebar( 'footer-sidebar-2' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-3' ) ) {
	                    echo '<div class="col-md-4 col-sm-12 col-xs-12">';
	                        dynamic_sidebar( 'footer-sidebar-3' );
	                    echo '</div>';
	                }
	            } elseif( $footer_cols === 'three_cols' ) {
	                if ( is_active_sidebar( 'footer-sidebar-1' ) ) {
	                    echo '<div class="col-md-3 col-sm-12 col-xs-12">';
	                        dynamic_sidebar( 'footer-sidebar-1' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-2' ) ) {
	                    echo '<div class="col-md-3 col-sm-12 col-xs-12">';
	                        dynamic_sidebar( 'footer-sidebar-2' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-3' ) ) {
	                    echo '<div class="col-md-6 col-sm-12 col-xs-12">';
	                        dynamic_sidebar( 'footer-sidebar-3' );
	                    echo '</div>';
	                }
	            } elseif( $footer_cols === 'four_cols' ) {
	                if ( is_active_sidebar( 'footer-sidebar-1' ) ) {
	                    echo '<div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">';
	                        dynamic_sidebar( 'footer-sidebar-1' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-2' ) ) {
	                    echo '<div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">';
	                        dynamic_sidebar( 'footer-sidebar-2' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-3' ) ) {
	                    echo '<div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">';
	                        dynamic_sidebar( 'footer-sidebar-3' );
	                    echo '</div>';
	                }
	                if ( is_active_sidebar( 'footer-sidebar-4' ) ) {
	                    echo '<div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">';
	                        dynamic_sidebar( 'footer-sidebar-4' );
	                    echo '</div>';
	                }
	            }
	            ?>
			</div><!-- row -->
		</div><!-- container -->
	</div><!-- footer-top-wrap -->
	<?php } ?>
	
	<div class="footer-bottom-wrap">
		<div class="container">
			<div class="row">
				<?php if( homey_option('social-footer') != '0' ) { ?>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                <?php } else { ?>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?php } ?>
					<div class="footer-copyright">
						<?php echo $copy_rights; ?> 
					</div>
                    <div class="thrive-credits"><span>Digital Marketing by</span><a href="https://thriveagency.com" target="_blank"><img src="<?php echo get_stylesheet_directory_uri() .'/images/thrive-logo.png' ?>" alt="Web Design by Thrive Internet Marketing Agency" /></a></div>
				</div><!-- col-xs-12 col-sm-6 col-md-6 col-lg-6 -->
				<?php if( homey_option('social-footer') != '0' ) { ?>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="social-footer">
                        <?php get_template_part('template-parts/footer/social');?>
                    </div>
                </div><!-- col-xs-12 col-sm-6 col-md-6 col-lg-6 -->
                <?php } ?>
			</div><!-- row -->
		</div><!-- container -->
	</div><!-- footer-bottom-wrap -->
</footer><!-- footer-wrap -->