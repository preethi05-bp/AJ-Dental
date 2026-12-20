<?php
/**
 * Root slug fallback template for /about-us/.
 * Reuses templates/page-about.php directly so markup is never duplicated.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

locate_template( 'templates/page-about.php', true, true );
