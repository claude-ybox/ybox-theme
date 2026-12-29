<?php
/**
 * Home page – built directly into the theme (no page builder needed).
 */
get_header();
$ybox_vid  = ybox_opt( 'video_id' );
$ybox_tick = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>';
?>
<div class="yb-container">

	<section class="yb-row home-intro">
		<div class="yb-col yb-col-1-1">
			<h1>Archive boxes that are ready in one second: no folding, no tape</h1>
			<h2>The pop-up archive box made in South Africa for offices, practices and records centres</h2>
			<p>Making up ordinary archive boxes means folding flaps, taping seams and fixing boxes that never quite hold their shape. With yBox, that job takes one second.</p>
			<p>yBox is a self-folding archive box. Take it out of the pack, pop it open and it is ready to fill, with no tape, tools or instructions.</p>
			<p>It is made from premium-grade corrugated cardboard so it keeps its shape when stacked. Built-in handles make it easy to lift and move, and holes in the lid and base take security seals, so you can tell if a box has been opened.</p>
			<p>Use it for year-end filing, office moves, off-site records storage or paperwork at home.</p>
			<div class="btn-row">
				<?php if ( ybox_opt( 'takealot_url' ) ) : ?>
					<a class="btn btn--primary" href="<?php echo esc_url( ybox_opt( 'takealot_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Buy on Takealot', 'ybox' ); ?></a>
				<?php endif; ?>
				<?php if ( ybox_opt( 'amazon_url' ) ) : ?>
					<a class="btn btn--primary" href="<?php echo esc_url( ybox_opt( 'amazon_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Buy on Amazon', 'ybox' ); ?></a>
				<?php endif; ?>
				<a class="btn btn--outline" href="<?php echo esc_url( ybox_contact_url() ); ?>"><?php esc_html_e( 'Bulk / business orders', 'ybox' ); ?></a>
			</div>
		</div>
	</section>

	<ul class="benefits" aria-label="<?php esc_attr_e( 'Key benefits', 'ybox' ); ?>">
		<li><?php echo $ybox_tick; // phpcs:ignore ?><span><?php esc_html_e( 'Assembles in 1 second', 'ybox' ); ?></span></li>
		<li><?php echo $ybox_tick; // phpcs:ignore ?><span><?php esc_html_e( 'Premium corrugated board', 'ybox' ); ?></span></li>
		<li><?php echo $ybox_tick; // phpcs:ignore ?><span><?php esc_html_e( 'Security-seal ready', 'ybox' ); ?></span></li>
		<li><?php echo $ybox_tick; // phpcs:ignore ?><span><?php esc_html_e( 'Made in South Africa', 'ybox' ); ?></span></li>
	</ul>

	<section class="home-section problems">
		<h2 class="section-title"><?php esc_html_e( 'Sound familiar?', 'ybox' ); ?></h2>
		<div class="problem-cards">
			<div class="problem-card">
				<h3><?php esc_html_e( 'Making up boxes takes forever', 'ybox' ); ?></h3>
				<p><?php esc_html_e( 'Folding and taping a stack of archive boxes can eat up a whole afternoon. yBox pops up ready to fill in one second.', 'ybox' ); ?></p>
			</div>
			<div class="problem-card">
				<h3><?php esc_html_e( 'Boxes sag and collapse in storage', 'ybox' ); ?></h3>
				<p><?php esc_html_e( 'Flimsy boxes crush under the boxes stacked on top, damaging the files inside. yBox is made from premium corrugated board that holds its shape.', 'ybox' ); ?></p>
			</div>
			<div class="problem-card">
				<h3><?php esc_html_e( 'Anyone can open the box', 'ybox' ); ?></h3>
				<p><?php esc_html_e( 'Confidential and personal records need proof that nobody has been inside. Thread a security seal through the holes in the lid and base, and any tampering shows.', 'ybox' ); ?></p>
			</div>
		</div>
	</section>

	<?php if ( $ybox_vid ) : ?>
	<section class="home-section">
		<h2 class="section-title"><?php esc_html_e( 'From flat to ready in one second', 'ybox' ); ?></h2>
		<div class="yb-row">
			<div class="yb-col yb-col-3-4">
				<div class="ybox-video">
					<button type="button" data-yt="<?php echo esc_attr( $ybox_vid ); ?>" aria-label="<?php esc_attr_e( 'Play Video', 'ybox' ); ?>">
						<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $ybox_vid ); ?>/hqdefault.jpg" alt="<?php esc_attr_e( 'Video: a yBox archive box popping up in one second', 'ybox' ); ?>" width="480" height="360" loading="lazy">
						<span class="video__play"><?php echo ybox_icon( 'play' ); // phpcs:ignore ?></span>
					</button>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="yb-row home-section">
		<div class="yb-col yb-col-1-2">
			<p class="text-right label-offset"><b class="label-green">Proudly manufactured in South Africa under:</b></p>
			<div class="img-center">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/proudly-south-african.webp' ); ?>" alt="Proudly South African member" width="220" height="220" loading="lazy" class="psa-logo">
			</div>
		</div>
		<div class="yb-col yb-col-1-2">
			<p><b class="label-green">Design Registration Number: F2020/01179</b></p>
			<div class="img-center">
				<img src="<?php echo esc_url( ybox_upload( '2025/10/Self-Folding-Pop-Up-Archive-Bankers-Filing-Storage-Box.png' ) ); ?>" alt="yBox pop-up archive box with lid, handles and security-seal holes" width="300" height="254" loading="lazy">
			</div>
		</div>
	</section>

	<section class="home-section">
		<h2 class="section-title"><?php esc_html_e( 'Who uses yBox', 'ybox' ); ?></h2>
		<ul class="who-grid">
			<li><strong><?php esc_html_e( 'Law firms', 'ybox' ); ?></strong><span><?php esc_html_e( 'Closed matters and client files, sealed and labelled.', 'ybox' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Medical and dental practices', 'ybox' ); ?></strong><span><?php esc_html_e( 'Patient records kept private and protected.', 'ybox' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Accountants and bookkeepers', 'ybox' ); ?></strong><span><?php esc_html_e( 'Year-end archiving of tax and financial records.', 'ybox' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Schools and universities', 'ybox' ); ?></strong><span><?php esc_html_e( 'Learner, exam and admin records.', 'ybox' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Records centres', 'ybox' ); ?></strong><span><?php esc_html_e( 'Boxes for off-site storage that stack and seal.', 'ybox' ); ?> <a href="<?php echo esc_url( home_url( '/how-to-pack-files-for-off-site-storage/' ) ); ?>"><?php esc_html_e( 'Packing guide', 'ybox' ); ?></a></span></li>
			<li><strong><?php esc_html_e( 'Offices on the move', 'ybox' ); ?></strong><span><?php esc_html_e( 'Pack files fast for a relocation, with handles for carrying.', 'ybox' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Home filing', 'ybox' ); ?></strong><span><?php esc_html_e( 'Tax papers, policies and family documents in one place.', 'ybox' ); ?></span></li>
		</ul>
	</section>

	<section class="home-section specs-wrap" id="specs">
		<h2 class="section-title"><?php esc_html_e( 'yBox at a glance', 'ybox' ); ?></h2>
		<table class="specs">
			<tbody>
				<tr><th scope="row"><?php esc_html_e( 'Size (assembled)', 'ybox' ); ?></th><td><?php esc_html_e( '44 cm long × 33 cm wide × 29.5 cm high', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Capacity', 'ybox' ); ?></th><td><?php esc_html_e( '5–6 lever arch files, depending on how full they are', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Recommended packed weight', 'ybox' ); ?></th><td><?php esc_html_e( 'Up to 15 kg, in line with manual-handling health and safety guidelines', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Material', 'ybox' ); ?></th><td><?php esc_html_e( 'Premium-grade corrugated cardboard', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Assembly', 'ybox' ); ?></th><td><?php esc_html_e( 'Self-folding – pops up in about one second, no tape or tools needed', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Handling', 'ybox' ); ?></th><td><?php esc_html_e( 'Integrated carry handles', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Security', 'ybox' ); ?></th><td><?php esc_html_e( 'Holes in the lid and box base for security seals', 'ybox' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Made in', 'ybox' ); ?></th><td><?php esc_html_e( 'South Africa – Design Reg. No. F2020/01179', 'ybox' ); ?></td></tr>
			</tbody>
		</table>
		<p class="section-intro"><a href="<?php echo esc_url( home_url( '/archive-box/' ) ); ?>"><?php esc_html_e( 'Full specifications and packing tips', 'ybox' ); ?> &rsaquo;</a></p>
	</section>

	<section class="home-section">
		<h2 class="section-title"><?php esc_html_e( 'Where to buy', 'ybox' ); ?></h2>
		<p class="section-intro"><?php esc_html_e( 'Order online from Takealot or Amazon.co.za for delivery in South Africa.', 'ybox' ); ?></p>
		<div class="yb-row marketplaces">
			<?php if ( ybox_opt( 'takealot_url' ) ) : ?>
			<div class="yb-col yb-col-1-4 marketplace mp-1">
				<a href="<?php echo esc_url( ybox_opt( 'takealot_url' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Buy yBox on Takealot', 'ybox' ); ?>">
					<img src="<?php echo esc_url( ybox_upload( '2024/08/Screenshot-2024-08-10-at-15.04.40-300x76.png' ) ); ?>" alt="Takealot" width="300" height="76" loading="lazy">
				</a>
			</div>
			<?php endif; ?>
			<?php if ( ybox_opt( 'amazon_url' ) ) : ?>
			<div class="yb-col yb-col-1-4 marketplace mp-2">
				<a href="<?php echo esc_url( ybox_opt( 'amazon_url' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Buy yBox on Amazon.co.za', 'ybox' ); ?>">
					<img src="<?php echo esc_url( ybox_upload( '2024/08/amazon-300x132.png' ) ); ?>" alt="Amazon.co.za" width="300" height="132" loading="lazy">
				</a>
			</div>
			<?php endif; ?>
		</div>
		<p class="section-intro"><?php esc_html_e( 'Ordering for a business or records centre?', 'ybox' ); ?> <a href="<?php echo esc_url( ybox_contact_url() ); ?>"><?php esc_html_e( 'Contact us for bulk orders.', 'ybox' ); ?></a></p>
	</section>

	<section class="home-section faq">
		<h2 class="section-title"><?php esc_html_e( 'Frequently asked questions', 'ybox' ); ?></h2>
		<?php foreach ( ybox_faqs() as $ybox_i => $ybox_faq ) : ?>
			<details<?php echo 0 === $ybox_i ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $ybox_faq[0] ); ?></summary>
				<p><?php echo esc_html( $ybox_faq[1] ); ?></p>
			</details>
		<?php endforeach; ?>
	</section>

	<?php
	$ybox_posts = new WP_Query( array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( $ybox_posts->have_posts() ) :
		?>
	<section class="home-section">
		<h2 class="section-title"><?php esc_html_e( 'From the yBox blog', 'ybox' ); ?></h2>
		<div class="post-cards">
			<?php
			while ( $ybox_posts->have_posts() ) :
				$ybox_posts->the_post();
				?>
				<article class="post-card">
					<a class="post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) );
						} else {
							echo '<span class="post-card__ph"><img src="' . esc_url( ybox_logo_url() ) . '" alt="yBox" width="57" height="80" loading="lazy"></span>';
						}
						?>
					</a>
					<div class="post-card__body">
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<a class="post-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'ybox' ); ?> &rsaquo;</a>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<p class="section-intro"><a href="<?php echo esc_url( ybox_blog_url() ); ?>"><?php esc_html_e( 'View all articles', 'ybox' ); ?> &rsaquo;</a></p>
	</section>
	<?php endif; ?>

</div>
<?php
get_footer();
