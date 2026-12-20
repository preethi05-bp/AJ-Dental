<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$enable_3d     = aj_mod( 'aj_hero_enable_3d', true ) ? '1' : '0';
$initial_layer = aj_mod( 'aj_hero_initial_layer', 'enamel' );
?>
<div class="tooth-explorer" aria-label="<?php esc_attr_e( 'Interactive 3D Dental Anatomy Explorer', 'aj-dental-premium' ); ?>">
	<div class="tooth-explorer__topbar">
		<span class="tooth-explorer__label"><?php esc_html_e( 'Interactive Molar Anatomy', 'aj-dental-premium' ); ?></span>
		<span class="tooth-explorer__hint" id="aj-tooth-hint"><?php esc_html_e( 'Drag to rotate • Click any tissue layer', 'aj-dental-premium' ); ?></span>
		<button type="button" class="tooth-3d-launch" data-activate-3d hidden><?php esc_html_e( 'Enable Interactive 3D', 'aj-dental-premium' ); ?></button>
	</div>

	<div class="tooth-viewport" id="aj-tooth-viewport" data-enable3d="<?php echo esc_attr( $enable_3d ); ?>" data-initial-layer="<?php echo esc_attr( $initial_layer ); ?>">
		<div class="tooth-svg-fallback">
			<svg viewBox="0 0 280 320" width="250" height="290" role="img" aria-label="<?php esc_attr_e( 'Interactive anatomical molar cross-section diagram', 'aj-dental-premium' ); ?>">
				<defs>
					<linearGradient id="wpSvgEnamel" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#FCF8F0"/><stop offset="100%" stop-color="#DDD5C6"/></linearGradient>
					<linearGradient id="wpSvgDentin" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#EAC98D"/><stop offset="100%" stop-color="#C99C54"/></linearGradient>
				</defs>
				<g data-svg-region="roots" style="cursor:pointer;"><path d="M84 152 C74 198, 66 254, 78 286 C86 300, 99 286, 108 242 C115 212, 125 188, 140 184 C155 188, 165 212, 172 242 C181 286, 194 300, 202 286 C214 254, 206 198, 196 152 Z" fill="#DED1BA" stroke="#C7A36B" stroke-width="1.4"/></g>
				<g data-svg-region="enamel" style="cursor:pointer;"><path d="M60 112 C56 62, 86 38, 114 44 C128 47, 134 54, 140 54 C146 54, 152 47, 166 44 C194 38, 224 62, 220 112 C216 142, 205 154, 196 158 L84 158 C75 154, 64 142, 60 112 Z" fill="url(#wpSvgEnamel)" stroke="#DFC394" stroke-width="2"/></g>
				<g data-svg-region="dentin" style="cursor:pointer;"><path d="M78 114 C75 76, 98 58, 118 63 C130 66, 135 70, 140 70 C145 70, 150 66, 162 63 C182 58, 205 76, 202 114 C199 138, 190 150, 182 154 L98 154 C90 150, 81 138, 78 114 Z" fill="url(#wpSvgDentin)" stroke="#F4D7A3" stroke-width="1.2"/></g>
				<g data-svg-region="pulp" style="cursor:pointer;"><path d="M110 120 C108 98, 118 82, 126 92 C131 98, 135 102, 140 102 C145 102, 149 98, 154 92 C162 82, 172 98, 170 120 C168 136, 158 148, 140 148 C122 148, 112 136, 110 120 Z" fill="#DF6B67" stroke="#FFA39F" stroke-width="1.2"/></g>
				<g data-svg-region="nerves" style="cursor:pointer;"><path d="M126 138 C115 178, 96 226, 86 276 M154 138 C165 178, 184 226, 194 276" fill="none" stroke="#FFB36C" stroke-width="3" stroke-linecap="round"/></g>
			</svg>
		</div>
	</div>

	<div class="tooth-layer-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Tooth anatomical regions', 'aj-dental-premium' ); ?>">
		<?php
		$layers = array(
			array( 'enamel', '01', 'Enamel' ),
			array( 'dentin', '02', 'Dentin' ),
			array( 'pulp', '03', 'Pulp' ),
			array( 'nerves', '04', 'Nerves' ),
			array( 'roots', '05', 'Roots' ),
		);
		foreach ( $layers as $l ) :
		?>
			<button type="button" role="tab" data-tooth-layer="<?php echo esc_attr( $l[0] ); ?>" class="tooth-layer-btn <?php echo $l[0] === $initial_layer ? 'tooth-layer-btn--active' : ''; ?>" aria-selected="<?php echo $l[0] === $initial_layer ? 'true' : 'false'; ?>">
				<span class="tooth-layer-btn__num"><?php echo esc_html( $l[1] ); ?></span>
				<span><?php echo esc_html( $l[2] ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>

	<div class="tooth-info-card" aria-live="polite">
		<div class="tooth-info-card__head">
			<h2 class="tooth-info-card__title" id="aj-tooth-title">01. Enamel</h2>
			<span class="tooth-info-card__tag" id="aj-tooth-sub">Outer Mineralized Shield</span>
		</div>
		<p class="tooth-info-card__desc" id="aj-tooth-desc">
			The hardest mineral tissue in the human body, forming a translucent crystalline shell that protects the crown from daily chewing forces, acids, and thermal changes.
		</p>
		<a id="aj-tooth-link" href="<?php echo esc_url( home_url( '/treatment/cosmetic-dentistry/' ) ); ?>" class="tooth-info-card__link">
			Explore Teeth Whitening &amp; Preventive Sealants →
		</a>
	</div>
</div>
