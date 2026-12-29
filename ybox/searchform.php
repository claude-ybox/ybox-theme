<?php
/**
 * Search form.
 */
$ybox_sid = 's-' . wp_unique_id();
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $ybox_sid ); ?>"><?php esc_html_e( 'Search for:', 'ybox' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ybox_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search...', 'ybox' ); ?>">
	<button type="submit"><?php esc_html_e( 'Search', 'ybox' ); ?></button>
</form>
