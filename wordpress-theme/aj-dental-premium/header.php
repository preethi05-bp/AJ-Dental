<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cfg        = aj_clinic_config();
$treatments = get_posts(
	array(
		'post_type'      => 'aj_treatment',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
$current_url = home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php if ( ! has_site_icon() ) : ?>
		<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( AJ_THEME_URI . '/assets/images/favicon.svg' ); ?>" />
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="aj-preloader" aria-hidden="true">
	<div class="aj-preloader__inner">
		<svg width="68" height="68" viewBox="0 0 48 48" fill="none">
			<path class="aj-preloader__path" d="M15.5 11.5C11 11.5 8 15.8 8 21.2C8 26.2 10.6 30.8 12.7 36C13.7 38.6 15 40.5 16.6 40.5C18.3 40.5 19.2 38 20.3 34.4C21.3 31.3 22.5 29.8 24 29.8C25.5 29.8 26.7 31.3 27.7 34.4C28.8 38 29.7 40.5 31.4 40.5C33 40.5 34.3 38.6 35.3 36C37.4 30.8 40 26.2 40 21.2C40 15.8 37 11.5 32.5 11.5C29.4 11.5 27.2 13 24 13C20.8 13 18.6 11.5 15.5 11.5Z" stroke="#DFC394" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
		<span style="font-family:var(--font-display);font-size:1.35rem;letter-spacing:0.06em;"><?php echo esc_html( $cfg['name'] ); ?></span>
	</div>
</div>

<a href="#main-content" class="skip-link"><?php esc_html_e( 'Skip to main content', 'aj-dental-premium' ); ?></a>

<div class="top-utility">
	<div class="container top-utility__inner">
		<div class="top-utility__group">
			<span class="top-utility__item">Mudichur Road, West Tambaram, Chennai - 600045</span>
			<span class="top-utility__item"><?php echo esc_html( $cfg['hours_mon_sat'] ); ?></span>
		</div>
		<div class="top-utility__group">
			<span class="top-utility__item">
				<a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>"><?php echo esc_html( $cfg['primary_phone'] ); ?></a>
			</span>
			<button type="button" class="calm-toggle" data-calm-toggle aria-pressed="false" title="Toggle reduced motion mode">
				<span data-calm-label><?php esc_html_e( 'Calm Mode', 'aj-dental-premium' ); ?></span>
			</button>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="container site-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup" aria-label="<?php echo esc_attr( $cfg['name'] ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="brand-lockup__mark">
					<svg width="26" height="26" viewBox="0 0 48 48" fill="none" aria-hidden="true">
						<path d="M15.5 11.5C11 11.5 8 15.8 8 21.2C8 26.2 10.6 30.8 12.7 36C13.7 38.6 15 40.5 16.6 40.5C18.3 40.5 19.2 38 20.3 34.4C21.3 31.3 22.5 29.8 24 29.8C25.5 29.8 26.7 31.3 27.7 34.4C28.8 38 29.7 40.5 31.4 40.5C33 40.5 34.3 38.6 35.3 36C37.4 30.8 40 26.2 40 21.2C40 15.8 37 11.5 32.5 11.5C29.4 11.5 27.2 13 24 13C20.8 13 18.6 11.5 15.5 11.5Z" stroke="#E2C799" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M16.5 18.8C19 20.4 21.5 21.1 24 21.1C26.5 21.1 29 20.4 31.5 18.8" stroke="#76B6C7" stroke-width="1.8" stroke-linecap="round"/>
					</svg>
				</span>
			<?php endif; ?>
			<span class="brand-lockup__text">
				<span class="brand-lockup__name">AJ Multispeciality</span>
				<span class="brand-lockup__sub">Dental Clinic • West Tambaram</span>
			</span>
		</a>

		<nav class="nav-desktop" aria-label="<?php esc_attr_e( 'Primary Navigation', 'aj-dental-premium' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link <?php echo is_front_page() ? 'nav-link--active' : ''; ?>">Home</a>
			<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'about', '/about/' ) ); ?>" class="nav-link <?php echo aj_is_about_page() ? 'nav-link--active' : ''; ?>">About</a>

			<div class="nav-dropdown-wrap" data-nav-dropdown-wrap>
				<button type="button" class="nav-link <?php echo ( is_post_type_archive( 'aj_treatment' ) || is_singular( 'aj_treatment' ) ) ? 'nav-link--active' : ''; ?>" aria-expanded="false" aria-haspopup="true">
					Treatments ▾
				</button>
				<div class="nav-dropdown" role="menu" hidden>
					<?php foreach ( $treatments as $tr ) :
						$terms = wp_get_post_terms( $tr->ID, 'aj_treatment_category', array( 'fields' => 'names' ) );
						$cat   = ! is_wp_error( $terms ) && ! empty( $terms ) ? $terms[0] : 'Clinical Care';
					?>
						<a href="<?php echo esc_url( get_permalink( $tr->ID ) ); ?>" class="nav-dropdown__item" role="menuitem">
							<span class="nav-dropdown__title"><?php echo esc_html( $tr->post_title ); ?></span>
							<span class="nav-dropdown__meta"><?php echo esc_html( $cat ); ?></span>
						</a>
					<?php endforeach; ?>
					<div class="nav-dropdown__footer">
						<span><?php esc_html_e( '12 Specialized Clinical Departments', 'aj-dental-premium' ); ?></span>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>"><?php esc_html_e( 'View Complete Directory →', 'aj-dental-premium' ); ?></a>
					</div>
				</div>
			</div>

			<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_visiting_dentist' ) ); ?>" class="nav-link <?php echo ( is_post_type_archive( 'aj_visiting_dentist' ) || is_singular( 'aj_visiting_dentist' ) ) ? 'nav-link--active' : ''; ?>">Visiting Dentists</a>
			<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>" class="nav-link <?php echo is_page( 'riyas-pedo-care' ) ? 'nav-link--active' : ''; ?>">Riya&apos;s Pedo Care</a>
			<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'dental-tourism', '/dental-tourism/' ) ); ?>" class="nav-link <?php echo is_page( 'dental-tourism' ) ? 'nav-link--active' : ''; ?>">Dental Tourism</a>
			<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'gallery', '/gallery/' ) ); ?>" class="nav-link <?php echo is_page( 'gallery' ) ? 'nav-link--active' : ''; ?>">Gallery</a>
			<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>" class="nav-link <?php echo is_page( 'contact' ) ? 'nav-link--active' : ''; ?>">Contact</a>
		</nav>

		<div class="header-actions">
			<button type="button" class="btn btn--obsidian btn--sm btn--book-desktop" data-open-booking>
				<?php esc_html_e( 'Book Appointment', 'aj-dental-premium' ); ?>
			</button>
			<button type="button" id="aj-open-mobile-menu" class="mobile-menu-btn" aria-label="<?php esc_attr_e( 'Open menu', 'aj-dental-premium' ); ?>" aria-expanded="false">
				☰
			</button>
		</div>
	</div>
</header>

<div id="aj-mobile-drawer" class="mobile-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'aj-dental-premium' ); ?>" hidden>
	<div class="mobile-drawer__head">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup">
			<span class="brand-lockup__text">
				<span class="brand-lockup__name" style="color:#F7F3EC;">AJ Multispeciality</span>
				<span class="brand-lockup__sub" style="color:#E2C799;">West Tambaram, Chennai</span>
			</span>
		</a>
		<button type="button" id="aj-close-mobile-menu" class="mobile-drawer__close" aria-label="<?php esc_attr_e( 'Close navigation menu', 'aj-dental-premium' ); ?>">✕</button>
	</div>
	<nav class="mobile-drawer__links" aria-label="<?php esc_attr_e( 'Mobile Navigation Links', 'aj-dental-premium' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-drawer__link"><span>Home</span><span>→</span></a>
		<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'about', '/about/' ) ); ?>" class="mobile-drawer__link <?php echo aj_is_about_page() ? 'mobile-drawer__link--active' : ''; ?>"><span>About</span><span>→</span></a>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>" class="mobile-drawer__link"><span>Treatments</span><span>→</span></a>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_visiting_dentist' ) ); ?>" class="mobile-drawer__link"><span>Visiting Dentists</span><span>→</span></a>
		<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>" class="mobile-drawer__link"><span>Riya&apos;s Pedo Care</span><span>→</span></a>
		<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'dental-tourism', '/dental-tourism/' ) ); ?>" class="mobile-drawer__link"><span>Dental Tourism</span><span>→</span></a>
		<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'gallery', '/gallery/' ) ); ?>" class="mobile-drawer__link"><span>Gallery</span><span>→</span></a>
		<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'faq', '/faq/' ) ); ?>" class="mobile-drawer__link"><span>FAQs</span><span>→</span></a>
		<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>" class="mobile-drawer__link"><span>Contact</span><span>→</span></a>
	</nav>
	<div class="mobile-drawer__cta">
		<button type="button" class="calm-toggle" data-calm-toggle aria-pressed="false" style="align-self:flex-start;padding:0.45rem 0.9rem;">
			<span data-calm-label><?php esc_html_e( 'Calm Mode', 'aj-dental-premium' ); ?></span>
		</button>
		<a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>" class="btn btn--outline-dark">Call <?php echo esc_html( $cfg['primary_phone'] ); ?></a>
		<button type="button" class="btn btn--primary" data-open-booking><?php esc_html_e( 'Book an Appointment', 'aj-dental-premium' ); ?></button>
	</div>
</div>

<main id="main-content" tabindex="-1">
<?php
