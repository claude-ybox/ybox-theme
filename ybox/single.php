<?php
/**
 * Single blog post – Previous/Next, featured image, title, content.
 */
get_header();
?>
<div class="yb-container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<nav class="single-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'ybox' ); ?>">
			<?php previous_post_link( '%link', '&lsaquo; ' . __( 'Previous', 'ybox' ) ); ?>
			<?php next_post_link( '%link', __( 'Next', 'ybox' ) . ' &rsaquo;' ); ?>
		</nav>

		<article <?php post_class(); ?>>
			<h1 class="entry-title"><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="featured-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<div class="entry-meta"><?php ybox_post_meta(); ?></div>

			<aside class="shop-box">
				<div>
					<h2><?php esc_html_e( 'Need archive boxes that assemble in one second?', 'ybox' ); ?></h2>
					<p><?php esc_html_e( 'yBox self-folding filing boxes are made in South Africa from premium corrugated cardboard, with handles and security-seal holes.', 'ybox' ); ?></p>
				</div>
				<div class="btn-row">
					<?php if ( ybox_opt( 'takealot_url' ) ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( ybox_opt( 'takealot_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Buy on Takealot', 'ybox' ); ?></a>
					<?php endif; ?>
					<?php if ( ybox_opt( 'amazon_url' ) ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( ybox_opt( 'amazon_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Buy on Amazon', 'ybox' ); ?></a>
					<?php endif; ?>
					<a class="btn btn--outline" href="<?php echo esc_url( ybox_contact_url() ); ?>"><?php esc_html_e( 'Bulk / business orders', 'ybox' ); ?></a>
				</div>
			</aside>
		</article>

		<?php
		$ybox_cats = wp_get_post_categories( get_the_ID() );
		$ybox_rel  = new WP_Query( array(
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'category__in'        => $ybox_cats,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) );
		if ( $ybox_rel->have_posts() ) :
			?>
			<section class="related">
				<h2><?php esc_html_e( 'Related reading', 'ybox' ); ?></h2>
				<ul>
					<?php
					while ( $ybox_rel->have_posts() ) :
						$ybox_rel->the_post();
						?>
						<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
