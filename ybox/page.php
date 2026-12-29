<?php
/**
 * Standard page (Privacy Policy, Cookie Policy, Legal) – title plus a comfortable reading column.
 */
get_header();
?>
<div class="yb-container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'page-narrow' ); ?>>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
