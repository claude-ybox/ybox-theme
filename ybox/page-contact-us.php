<?php
/**
 * Contact Us page – used automatically for the page with the slug "contact-us".
 */
get_header();
?>
<div class="yb-container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<p class="page-intro"><?php esc_html_e( 'Questions about yBox, or ordering for your business or records centre? Send us a message and we will get back to you as soon as possible.', 'ybox' ); ?></p>
			<div class="contact-grid">
				<div><?php echo ybox_contact_form(); // phpcs:ignore -- escaped inside. ?></div>
				<aside class="contact-panel">
					<h2><?php esc_html_e( 'Get in touch', 'ybox' ); ?></h2>
					<ul>
						<?php if ( ybox_opt( 'email' ) ) : ?>
							<li><strong><?php esc_html_e( 'Email', 'ybox' ); ?></strong><a href="mailto:<?php echo esc_attr( antispambot( ybox_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( ybox_opt( 'email' ) ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( ybox_opt( 'phone' ) ) : ?>
							<li><strong><?php esc_html_e( 'Phone', 'ybox' ); ?></strong><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', ybox_opt( 'phone' ) ) ); ?>"><?php echo esc_html( ybox_opt( 'phone' ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( ybox_opt( 'address' ) ) : ?>
							<li><strong><?php esc_html_e( 'Based in', 'ybox' ); ?></strong><?php echo esc_html( ybox_opt( 'address' ) ); ?>, South Africa</li>
						<?php endif; ?>
						<li><strong><?php esc_html_e( 'Bulk orders', 'ybox' ); ?></strong><?php esc_html_e( 'Tell us the quantity you need and your delivery area, and we will send a quote.', 'ybox' ); ?></li>
						<li><strong><?php esc_html_e( 'Buy online', 'ybox' ); ?></strong><?php esc_html_e( 'Takealot and Amazon.co.za.', 'ybox' ); ?></li>
					</ul>
				</aside>
			</div>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
