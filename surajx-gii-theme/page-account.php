<?php
/**
 * Template Name: Account
 *
 * @package SurajX_GII
 */

get_header();
?>
<section class="gii-wrapper" style="padding:4rem 0;">
	<h1 style="margin-bottom:1.5rem;"><?php esc_html_e( 'Your Dashboard', 'surajx-gii' ); ?></h1>
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	}
	echo do_shortcode( '[gii_customer_dashboard]' );
	?>
</section>
<?php
get_footer();
