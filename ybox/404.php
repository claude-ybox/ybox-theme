<?php
/**
 * Page not found.
 */
get_header();
?>
<div class="yb-container">
	<h1><?php esc_html_e( 'Oops, this page could not be found!', 'ybox' ); ?></h1>
	<p><?php esc_html_e( 'Try searching, or go back to the home page.', 'ybox' ); ?></p>
	<?php get_search_form(); ?>
	<p style="margin-top:20px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:var(--green)"><?php esc_html_e( 'Go to the home page', 'ybox' ); ?></a></p>
</div>
<?php
get_footer();
