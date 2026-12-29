<?php
/**
 * Blog page, categories, search results – grey title bar + large post list.
 */
get_header();

if ( is_home() ) {
	$ybox_title = single_post_title( '', false );
} elseif ( is_search() ) {
	/* translators: %s: search term */
	$ybox_title = sprintf( __( 'Search results for: %s', 'ybox' ), get_search_query() );
} elseif ( is_archive() ) {
	$ybox_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$ybox_title = __( 'Blog', 'ybox' );
}
?>
<section class="page-title-bar">
	<div class="yb-container">
		<h1><?php echo esc_html( $ybox_title ? $ybox_title : __( 'yBox Blog', 'ybox' ) ); ?></h1>
		<?php ybox_breadcrumbs(); ?>
	</div>
</section>

<div class="yb-container" style="padding-top:60px">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			$ybox_thumb = has_post_thumbnail();
			?>
			<article <?php post_class( 'post-list-item' . ( $ybox_thumb ? ' has-thumb' : '' ) ); ?>>
				<?php if ( $ybox_thumb ) : ?>
					<a class="thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
				<?php endif; ?>
				<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="entry-summary"><?php the_excerpt(); ?></div>
				<div class="entry-meta">
					<?php ybox_post_meta(); ?>
					<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'ybox' ); ?><span class="screen-reader-text"> – <?php the_title(); ?></span></a>
				</div>
			</article>
		<?php endwhile; ?>

		<div class="pagination">
			<?php
			echo paginate_links( array( // phpcs:ignore
				'prev_text' => __( '&lsaquo; Previous', 'ybox' ),
				'next_text' => __( 'Next &rsaquo;', 'ybox' ),
			) );
			?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found. Please try a different search.', 'ybox' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
