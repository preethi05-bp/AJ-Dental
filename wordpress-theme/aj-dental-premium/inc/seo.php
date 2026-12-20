<?php
/**
 * Comprehensive SEO Metadata, Single Canonical Authority, Open Graph, Twitter Cards,
 * Robots/Sitemap Controls & Verified Structured Data (@graph) for AJ Multispeciality Dental Clinic.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Prevent duplicate <link rel="canonical"> from WordPress core alongside theme SEO output.
remove_action( 'wp_head', 'rel_canonical' );

/**
 * Resolve page-specific search-intent title & meta description without duplication.
 */
function aj_seo_get_page_meta() {
	$cfg = aj_clinic_config();

	if ( is_front_page() ) {
		return array(
			'title' => 'Best Dental Clinic in West Tambaram, Chennai | AJ Multispeciality Dental Clinic',
			'desc'  => 'Looking for a trusted dental clinic in West Tambaram? Visit AJ Multispeciality Dental Clinic on Mudichur Road for implants, root canals, clear aligners, Riya\'s Pedo Care, and family dentistry.',
		);
	}

	if ( aj_is_about_page() ) {
		return array(
			'title' => 'About Us & Dr. Mercy Sakthivel | AJ Multispeciality Dental Clinic Tambaram',
			'desc'  => 'Meet Managing Director Dr. Mercy Sakthivel and the AJ Multispeciality Dental Clinic team in West Tambaram, committed to ethical care and Class-B autoclave sterilization.',
		);
	}

	if ( is_post_type_archive( 'aj_treatment' ) || is_tax( 'aj_treatment_category' ) ) {
		return array(
			'title' => 'Dental Treatments in West Tambaram, Chennai | AJ Multispeciality Dental Clinic',
			'desc'  => 'Explore 12 dental treatments in West Tambaram: dental implants, root canal therapy, braces, clear aligners, zirconia crowns, dentures, gum flap surgery, and kids dentistry.',
		);
	}

	if ( is_singular( 'aj_treatment' ) ) {
		$tr_title = get_the_title();
		$tagline  = get_post_meta( get_the_ID(), '_aj_tr_tagline', true );
		$involves = get_post_meta( get_the_ID(), '_aj_tr_involves', true );
		$desc     = $tagline ? $tagline . ' Available at AJ Multispeciality Dental Clinic, West Tambaram, Chennai.' : wp_strip_all_tags( $involves ?: get_the_excerpt() );
		return array(
			'title' => $tr_title . ' in West Tambaram, Tambaram | AJ Multispeciality Dental Clinic',
			'desc'  => $desc,
		);
	}

	if ( is_post_type_archive( 'aj_visiting_dentist' ) || is_tax( 'aj_dentist_specialty' ) ) {
		return array(
			'title' => 'Visiting Dental Specialists Directory | AJ Multispeciality Dental Clinic Tambaram',
			'desc'  => 'Explore visiting dental specialists collaborating with AJ Multispeciality Dental Clinic in West Tambaram, Chennai across orthodontics, endodontics, prosthodontics, and periodontics.',
		);
	}

	if ( is_singular( 'aj_visiting_dentist' ) ) {
		$spec = get_post_meta( get_the_ID(), '_aj_dentist_specialization', true );
		return array(
			'title' => get_the_title() . ( $spec ? ' — ' . $spec : '' ) . ' | AJ Dental West Tambaram',
			'desc'  => 'Visiting specialist consultation details and schedule at AJ Multispeciality Dental Clinic, Mudichur Road, West Tambaram, Chennai.',
		);
	}

	if ( is_page( 'riyas-pedo-care' ) ) {
		return array(
			'title' => "Pediatric Dentist in West Tambaram | Riya's Pedo Care — AJ Dental Clinic",
			'desc'  => "Gentle children's dentist in West Tambaram at Riya's Pedo Care. Tell-Show-Do first visits, pit and fissure sealants, fluoride therapy, oral habit guidance, and kids dental care.",
		);
	}

	if ( is_page( 'dental-tourism' ) ) {
		return array(
			'title' => 'Dental Tourism in Chennai Near Airport (MAA) | AJ Multispeciality Dental Clinic',
			'desc'  => 'Plan dental implants, zirconia crowns, and aligners in Chennai 15–20 minutes from MAA Airport. Remote review with Dr. Mercy Sakthivel and coordinated care in West Tambaram.',
		);
	}

	if ( is_page( 'gallery' ) || is_post_type_archive( 'aj_gallery_item' ) ) {
		return array(
			'title' => 'Clinic Gallery & Clinical Documentation | AJ Multispeciality Dental Clinic',
			'desc'  => "Tour AJ Multispeciality Dental Clinic operatories, Riya's Pedo Care bay, reception, and authorized dental case records on Mudichur Road, West Tambaram, Chennai.",
		);
	}

	if ( is_page( 'contact' ) ) {
		return array(
			'title' => 'Contact AJ Dental West Tambaram | Address, Phone, Hours & Map',
			'desc'  => 'Visit AJ Multispeciality Dental Clinic at #54, First Floor, Mudichur Road, West Tambaram, Chennai 600045. Call +91 99766 75353, WhatsApp, or book an appointment online.',
		);
	}

	if ( is_page( 'faq' ) ) {
		return array(
			'title' => 'Dental Clinic FAQs — West Tambaram, Chennai | AJ Multispeciality Dental Clinic',
			'desc'  => 'Answers on booking appointments, first visits, dental implants, braces, root canals, sterilization, visiting specialists, and pediatric dental care at AJ Dental Tambaram.',
		);
	}

	if ( is_page( 'privacy-policy' ) ) {
		return array(
			'title' => 'Privacy Policy | AJ Multispeciality Dental Clinic West Tambaram',
			'desc'  => 'How AJ Multispeciality Dental Clinic protects patient appointment and contact enquiry information submitted on this website.',
		);
	}

	if ( is_page( 'terms-of-service' ) ) {
		return array(
			'title' => 'Terms of Service & Medical Disclaimer | AJ Multispeciality Dental Clinic',
			'desc'  => 'Clinical education disclaimer, appointment confirmation terms, and urgent dental emergency guidance for AJ Multispeciality Dental Clinic, Chennai.',
		);
	}

	if ( is_page( 'sitemap' ) ) {
		return array(
			'title' => 'Website Sitemap | AJ Multispeciality Dental Clinic West Tambaram',
			'desc'  => 'Complete HTML directory of dental clinic pages, 12 treatments, visiting dental specialists, and patient resources in West Tambaram, Chennai.',
		);
	}

	if ( is_404() ) {
		return array(
			'title' => 'Page Not Found | ' . $cfg['name'],
			'desc'  => 'The requested page could not be found. Browse dental treatments or contact AJ Multispeciality Dental Clinic in West Tambaram, Chennai.',
		);
	}

	$excerpt = is_singular() && has_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : '';
	return array(
		'title' => wp_strip_all_tags( get_the_title() ) . ' | ' . $cfg['name'],
		'desc'  => $excerpt ?: 'Patient-centered multispeciality dental care in West Tambaram, Chennai at AJ Multispeciality Dental Clinic.',
	);
}

function aj_seo_document_title( $title ) {
	if ( is_admin() ) {
		return $title;
	}
	$meta = aj_seo_get_page_meta();
	return ! empty( $meta['title'] ) ? $meta['title'] : $title;
}
add_filter( 'pre_get_document_title', 'aj_seo_document_title', 20 );

/**
 * Resolve clean canonical URL with trailing slash consistency.
 */
function aj_seo_get_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_post_type_archive() ) {
		$link = get_post_type_archive_link( get_queried_object()->name ?? 'aj_treatment' );
		if ( $link ) {
			return $link;
		}
	}
	if ( is_tax() ) {
		$term_link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $term_link ) ) {
			return $term_link;
		}
	}
	$req = isset( $GLOBALS['wp']->request ) ? trim( (string) $GLOBALS['wp']->request, '/' ) : '';
	return $req ? home_url( '/' . $req . '/' ) : home_url( '/' );
}

/**
 * Render Meta Description, Canonical, Robots, Open Graph, Twitter Cards & Schema.org @graph.
 */
function aj_dental_render_seo_head() {
	$cfg       = aj_clinic_config();
	$meta      = aj_seo_get_page_meta();
	$title     = $meta['title'];
	$desc      = wp_trim_words( $meta['desc'], 28, '' );
	$canonical = aj_seo_get_canonical_url();
	$og_image  = is_singular() && has_post_thumbnail()
		? get_the_post_thumbnail_url( get_the_ID(), 'large' )
		: AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp';

	$is_noindex = is_404() || is_search() || ( is_page( 'sample-page' ) );
	$robots_val = $is_noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1';
	?>
	<meta name="description" content="<?php echo esc_attr( $desc ); ?>" />
	<meta name="robots" content="<?php echo esc_attr( $robots_val ); ?>" />
	<link rel="canonical" href="<?php echo esc_url( $canonical ); ?>" />
	<meta property="og:locale" content="en_IN" />
	<meta property="og:site_name" content="<?php echo esc_attr( $cfg['name'] ); ?>" />
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>" />
	<meta property="og:type" content="<?php echo is_front_page() ? 'website' : 'article'; ?>" />
	<meta property="og:url" content="<?php echo esc_url( $canonical ); ?>" />
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>" />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>" />
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>" />
	<?php
	if ( $is_noindex ) {
		return;
	}

	$home_url    = home_url( '/' );
	$clinic_id   = $home_url . '#clinic';
	$website_id  = $home_url . '#website';
	$org_id      = $home_url . '#organization';
	$webpage_id  = $canonical . '#webpage';

	$graph = array();

	$graph[] = array(
		'@type'  => 'Organization',
		'@id'    => $org_id,
		'name'   => $cfg['name'],
		'url'    => $home_url,
		'logo'   => AJ_THEME_URI . '/assets/images/clinic-logo-original.webp',
		'sameAs' => array( $cfg['instagram_url'] ),
	);

	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => $website_id,
		'url'       => $home_url,
		'name'      => $cfg['name'],
		'publisher' => array( '@id' => $org_id ),
	);

	// Verified Dentist / LocalBusiness node (NO fabricated ratings, review counts, coordinates, awards, or prices)
	$graph[] = array(
		'@type'           => array( 'Dentist', 'MedicalBusiness' ),
		'@id'             => $clinic_id,
		'name'            => $cfg['name'],
		'url'             => $home_url,
		'image'           => AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp',
		'telephone'       => array( $cfg['primary_phone'], $cfg['secondary_phone'] ),
		'email'           => $cfg['primary_email'],
		'founder'         => array(
			'@type'    => 'Person',
			'name'     => $cfg['director'],
			'jobTitle' => $cfg['director_role'],
		),
		'address'         => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '#54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram',
			'addressLocality' => 'Chennai',
			'addressRegion'   => 'Tamil Nadu',
			'postalCode'      => '600045',
			'addressCountry'  => 'IN',
		),
		'areaServed'      => array( 'West Tambaram', 'Tambaram', 'Mudichur', 'Perungalathur', 'Selaiyur', 'Chromepet', 'Chennai' ),
		'medicalSpecialty' => array( 'Dentistry', 'PediatricDentistry', 'Endodontics', 'Orthodontics', 'Periodontics', 'Prosthodontics' ),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '09:00',
				'closes'    => '13:30',
			),
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '16:30',
				'closes'    => '21:00',
			),
		),
		'sameAs'          => array( $cfg['instagram_url'] ),
	);

	// Breadcrumbs matching current route cleanly
	$crumbs = array(
		array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => 'Home',
			'item'     => $home_url,
		),
	);
	if ( is_singular( 'aj_treatment' ) ) {
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => 'Treatments',
			'item'     => get_post_type_archive_link( 'aj_treatment' ),
		);
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 3,
			'name'     => get_the_title(),
			'item'     => $canonical,
		);
	} elseif ( is_singular( 'aj_visiting_dentist' ) ) {
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => 'Visiting Dentists',
			'item'     => get_post_type_archive_link( 'aj_visiting_dentist' ),
		);
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 3,
			'name'     => get_the_title(),
			'item'     => $canonical,
		);
	} elseif ( ! is_front_page() ) {
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => is_post_type_archive() ? post_type_archive_title( '', false ) : get_the_title(),
			'item'     => $canonical,
		);
	}

	$breadcrumb_id = $canonical . '#breadcrumb';
	$graph[]       = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $breadcrumb_id,
		'itemListElement' => $crumbs,
	);

	$graph[] = array(
		'@type'       => is_page( 'about' ) || is_page( 'about-us' ) ? 'AboutPage' : ( is_page( 'contact' ) ? 'ContactPage' : 'WebPage' ),
		'@id'         => $webpage_id,
		'url'         => $canonical,
		'name'        => $title,
		'description' => $desc,
		'isPartOf'    => array( '@id' => $website_id ),
		'about'       => array( '@id' => $clinic_id ),
		'breadcrumb'  => array( '@id' => $breadcrumb_id ),
		'inLanguage'  => 'en-IN',
	);

	if ( is_singular( 'aj_treatment' ) ) {
		$graph[] = array(
			'@type'       => 'MedicalProcedure',
			'name'        => get_the_title(),
			'description' => wp_trim_words( $desc, 32, '' ),
			'url'         => $canonical,
			'provider'    => array( '@id' => $clinic_id ),
		);
	}

	// Authoritative FAQPage schema strictly paired with visibly rendered FAQs
	$faq_items = array();
	if ( is_front_page() && aj_mod( 'aj_show_faqs', true ) ) {
		$faq_items = aj_get_faqs_data( 'home' );
	} elseif ( is_page( 'faq' ) ) {
		$faq_items = aj_get_faqs_data( 'all' );
	} elseif ( is_page( 'riyas-pedo-care' ) ) {
		$faq_items = aj_get_faqs_data( 'pedo' );
	} elseif ( is_page( 'dental-tourism' ) ) {
		$faq_items = array(
			array(
				'q' => 'Can I consult before traveling to India?',
				'a' => 'Yes. Share symptoms and digital radiographs via our form or WhatsApp for preliminary review prior to booking travel.',
			),
			array(
				'q' => 'How long should I plan my stay in Chennai?',
				'a' => 'Cleanings and fillings finish in 1–2 visits. Crowns and bridges typically take 3–7 business days. Implants generally heal 3–4 months before permanent crown attachment unless immediate loading applies.',
			),
		);
	} elseif ( is_singular( 'aj_treatment' ) ) {
		$seen_q   = array();
		$raw_faqs = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( get_the_ID(), '_aj_tr_faqs', true ) ) ) );
		foreach ( $raw_faqs as $fline ) {
			$fp = explode( '|', $fline, 2 );
			if ( ! empty( $fp[0] ) && ! empty( $fp[1] ) ) {
				$q_clean = trim( $fp[0] );
				$seen_q[ strtolower( $q_clean ) ] = true;
				$faq_items[] = array( 'q' => $q_clean, 'a' => trim( $fp[1] ) );
			}
		}
		foreach ( aj_get_treatment_extra_qna( get_post_field( 'post_name', get_the_ID() ) ) as $extra ) {
			if ( ! isset( $seen_q[ strtolower( $extra['q'] ) ] ) ) {
				$faq_items[] = $extra;
			}
		}
	}

	if ( ! empty( $faq_items ) ) {
		$entities = array();
		foreach ( $faq_items as $fq ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => $fq['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $fq['a'],
				),
			);
		}
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $canonical . '#faq',
			'mainEntity' => $entities,
		);
	}
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php
}
add_action( 'wp_head', 'aj_dental_render_seo_head', 5 );

/**
 * Clean robots.txt output pointing search crawlers cleanly to WordPress XML sitemaps.
 */
function aj_dental_robots_txt( $output, $public ) {
	if ( '0' === (string) $public ) {
		return $output;
	}
	$sitemap = home_url( '/wp-sitemap.xml' );
	return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\nSitemap: " . esc_url_raw( $sitemap ) . "\n";
}
add_filter( 'robots_txt', 'aj_dental_robots_txt', 10, 2 );

/**
 * Exclude placeholder WP default sample-page from XML Sitemap without deleting user data.
 */
function aj_dental_sitemap_exclude_sample( $args, $post_type ) {
	if ( 'page' === $post_type ) {
		$sample = get_page_by_path( 'sample-page' );
		if ( $sample ) {
			$args['post__not_in']   = isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array();
			$args['post__not_in'][] = (int) $sample->ID;
		}
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'aj_dental_sitemap_exclude_sample', 10, 2 );
