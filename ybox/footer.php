<?php
/**
 * Footer: three columns (about, quick links, contact) and a copyright bar.
 */
?>
</main>

<footer class="site-footer">
	<div class="yb-container footer__cols">
		<div class="footer__col">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer__logo"><img src="<?php echo esc_url( ybox_logo_url() ); ?>" alt="yBox" width="43" height="60" loading="lazy"></a>
			<p><?php echo esc_html( ybox_opt( 'about' ) ); ?></p>
		</div>
		<div class="footer__col">
			<h2><?php esc_html_e( 'Quick links', 'ybox' ); ?></h2>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'main_navigation',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'depth'          => 2,
				'fallback_cb'    => 'ybox_menu_fallback',
			) );
			?>
		</div>
		<div class="footer__col">
			<h2><?php esc_html_e( 'Contact', 'ybox' ); ?></h2>
			<ul class="footer-menu">
				<?php if ( ybox_opt( 'email' ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( ybox_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( ybox_opt( 'email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( ybox_opt( 'phone' ) ) : ?>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', ybox_opt( 'phone' ) ) ); ?>"><?php echo esc_html( ybox_opt( 'phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( ybox_opt( 'address' ) ) : ?>
					<li class="footer-address"><?php echo esc_html( ybox_opt( 'address' ) ); ?>, South Africa</li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( ybox_contact_url() ); ?>"><?php esc_html_e( 'Send us a message', 'ybox' ); ?></a></li>
				<li><a href="<?php echo esc_url( ybox_contact_url() ); ?>"><?php esc_html_e( 'Bulk / business orders', 'ybox' ); ?></a></li>
			</ul>
			<?php ybox_social_links(); ?>
		</div>
	</div>
	<div class="footer__bottom">
		<div class="yb-container">
			<p>
				<?php
				printf(
					/* translators: 1: current year, 2: name */
					esc_html__( 'Copyright 2012 - %1$s | %2$s | All Rights Reserved', 'ybox' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( ybox_opt( 'copyright' ) )
				);
				?>
				| <a href="#" class="ybox-cookie-settings"><?php esc_html_e( 'Cookie settings', 'ybox' ); ?></a>
			</p>
		</div>
	</div>
</footer>

<a class="to-top" href="#" aria-label="<?php esc_attr_e( 'Go to Top', 'ybox' ); ?>"><?php echo ybox_icon( 'up' ); // phpcs:ignore ?></a>

<script>
(function () {
	var s = document.querySelector('.search-toggle'), box = document.getElementById('header-search');
	if (s && box) {
		s.addEventListener('click', function () {
			var open = box.hasAttribute('hidden');
			if (open) { box.removeAttribute('hidden'); var f = box.querySelector('input[type="search"]'); if (f) { f.focus(); } } else { box.setAttribute('hidden', ''); }
			s.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
	var m = document.querySelector('.mobile-nav'), t = document.querySelector('.mobile-nav__toggle');
	if (m && t) {
		t.addEventListener('click', function () {
			var open = m.classList.toggle('is-open');
			t.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
	document.querySelectorAll('.ybox-video [data-yt]').forEach(function (b) {
		b.addEventListener('click', function () {
			var f = document.createElement('iframe');
			f.src = 'https://www.youtube-nocookie.com/embed/' + b.getAttribute('data-yt') + '?autoplay=1&rel=0';
			f.title = 'YouTube video player';
			f.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
			f.allowFullscreen = true;
			b.replaceWith(f);
		});
	});
	var top = document.querySelector('.to-top');
	if (top) {
		window.addEventListener('scroll', function () { top.classList.toggle('is-visible', window.scrollY > 400); }, { passive: true });
		top.addEventListener('click', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
	}
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
