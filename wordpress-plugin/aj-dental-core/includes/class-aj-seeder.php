<?php
/**
 * Idempotent Clinic Content & Demo Visiting Dentists Seeder.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AJ_Seeder {

	const REPAIR_VERSION = '1.1.0';

	public static function seed_defaults( $force = false ) {
		if ( ! $force && get_option( 'aj_dental_seeded_v1' ) ) {
			self::maybe_migrate();
			return;
		}

		self::seed_treatments();
		self::seed_demo_dentists();
		self::seed_gallery();
		self::seed_pages();

		update_option( 'aj_dental_seeded_v1', '1' );
		update_option( 'aj_dental_repair_version', self::REPAIR_VERSION, false );
	}

	/**
	 * Safe, idempotent migration routine for already-active installations.
	 */
	public static function maybe_migrate( $force = false ) {
		if ( wp_installing() ) {
			return;
		}
		if ( ! $force && self::REPAIR_VERSION === get_option( 'aj_dental_repair_version' ) ) {
			return;
		}

		self::repair_core_page_templates();
		update_option( 'aj_dental_repair_version', self::REPAIR_VERSION, false );
	}

	private static function find_existing_post( $post_type, $slugs ) {
		foreach ( (array) $slugs as $candidate ) {
			$found = get_page_by_path( $candidate, OBJECT, $post_type );
			if ( $found && 'trash' !== $found->post_status ) {
				return $found;
			}
		}
		return null;
	}

	private static function ensure_page_template_if_unset( $post_id, $template ) {
		if ( ! $post_id || ! $template ) {
			return;
		}
		$current = get_post_meta( $post_id, '_wp_page_template', true );
		if ( empty( $current ) || 'default' === $current ) {
			update_post_meta( $post_id, '_wp_page_template', $template );
		}
	}

	private static function ensure_post_by_slug( $post_type, $slug, $data, $taxonomy = '', $term_name = '', $meta = array(), $alt_slugs = array() ) {
		$candidates = array_values( array_unique( array_merge( array( $slug ), (array) $alt_slugs ) ) );
		$existing   = self::find_existing_post( $post_type, $candidates );

		if ( $existing ) {
			if ( 'page' === $post_type ) {
				if ( 'publish' !== $existing->post_status && ! trim( (string) $existing->post_title ) ) {
					wp_update_post(
						array(
							'ID'         => $existing->ID,
							'post_title' => $data['post_title'],
						)
					);
				}
				foreach ( $meta as $k => $v ) {
					if ( '_wp_page_template' === $k ) {
						self::ensure_page_template_if_unset( $existing->ID, $v );
					}
				}
			}
			return $existing->ID;
		}

		$post_id = wp_insert_post(
			array_merge(
				array(
					'post_type'   => $post_type,
					'post_name'   => $slug,
					'post_status' => 'publish',
				),
				$data
			)
		);

		if ( ! is_wp_error( $post_id ) && $post_id ) {
			if ( $taxonomy && $term_name ) {
				wp_set_object_terms( $post_id, $term_name, $taxonomy );
			}
			foreach ( $meta as $k => $v ) {
				update_post_meta( $post_id, $k, $v );
			}
		}
		return $post_id;
	}

	private static function seed_treatments() {
		$items = array(
			array(
				'slug'     => 'dental-implants',
				'title'    => 'Dental Implants',
				'category' => 'Surgical & Implants',
				'content'  => 'Missing teeth affect chewing efficiency, reduce jawbone density, and allow adjacent teeth to drift. A dental implant acts as an artificial titanium root anchored comfortably in the jawbone to support a custom ceramic or zirconia crown without grinding healthy neighboring teeth.',
				'tagline'  => 'Biocompatible titanium tooth root replacements engineered for lasting stability and jawbone preservation.',
				'image'    => 'treatment-dental-implants.webp',
				'involves' => 'A titanium fixture is placed beneath the gumline under sterile local anesthesia. Following natural bone integration (osseointegration), an abutment and custom-shaded ceramic or zirconia crown complete your restoration.',
				'reasons'  => "Replacement of a single missing tooth without altering neighboring teeth\nFixed implant-supported dental bridges across wider spans\nStabilization of loose complete or partial dentures\nPrevention of progressive jawbone shrinkage after extraction",
				'steps'    => "Clinical & 3D Assessment | Oral exam and radiographic bone evaluation to confirm candidate suitability.\nImplant Placement | Gentle sterile surgical positioning of the biocompatible titanium fixture.\nOsseointegration Healing | 8–16 weeks allowing natural bone cells to integrate firmly with the implant surface.\nCustom Crown Restoration | Attachment of a natural-shaded monolithic zirconia or all-ceramic crown.",
				'options'  => "Single-Tooth Titanium Implant\nImplant-Supported Bridge\nImplant-Retained Overdentures\nBone Grafting (when clinically indicated)",
				'benefits' => "Preserves adjacent healthy teeth compared to traditional bridges\nHelps stimulate jawbone during chewing\nFixed non-removable biting stability",
				'limits'   => "Requires adequate jawbone volume or preparatory bone grafting\nHealing depends on systemic health, diabetes control, and avoiding tobacco",
				'aftercare'=> "Follow soft-diet guidance and gentle rinses during initial healing.\nAvoid smoking, which impairs osseointegration.\nBrush, floss, and attend regular 6-month clinical reviews.",
				'faqs'     => "Is dental implant placement painful? | Performed under local anesthesia, placement is comfortable with mild manageable post-op soreness.\nHow long does the full implant process take? | Placement takes roughly 30–60 minutes per implant; osseointegration generally spans 8–16 weeks prior to final crown placement.",
				'whatsapp' => 'Hello AJ Dental, I am inquiring about Dental Implants consultation.',
				'related'  => 'crowns-bridges,gum-care,dental-tourism',
			),
			array(
				'slug'     => 'aligners-braces',
				'title'    => 'Clear Aligners & Braces',
				'category' => 'Cosmetic & Aligners',
				'content'  => 'Orthodontic care corrects crooked teeth, gaps, and bite imbalances gently for teenagers and adults alike using either discreet removable clear aligners or low-profile metal and ceramic braces.',
				'tagline'  => 'Discreet removable aligner trays and low-profile braces tailored to harmonize bite and smile alignment.',
				'image'    => 'treatment-aligners-braces.webp',
				'involves' => 'Sequential transparent aligner trays or bonded orthodontic brackets gradually reposition teeth based on mapped digital arch models.',
				'reasons'  => "Crowded, overlapping, or rotated teeth\nMidline spacing gaps (diastema)\nOverbite, underbite, or crossbite correction",
				'steps'    => "Digital Assessment | Oral exam, dental photographs, and precision impressions/scans.\nMovement Mapping | Sequenced tooth alignment plan reviewed clearly before starting.\nActive Appliance Visits | Wearing sequential trays (20–22 hrs/day) or periodic bracket reviews.\nRetention Phase | Custom retainers preserve newly aligned positions.",
				'options'  => "Transparent Removable Clear Aligners\nLow-Profile Metal Braces\nTooth-Colored Ceramic Braces\nCustom Retainers",
				'benefits' => "Clear aligners are removable for comfortable meals and thorough brushing\nFixed braces provide versatile control for complex bite movements",
				'limits'   => "Aligner progress depends strictly on wearing trays consistently\nPost-treatment retainers must be worn as advised to prevent shifting",
				'aftercare'=> "Clean clear aligners in cool water only.\nBrush diligently around brackets or before reinserting trays.",
				'faqs'     => "How long does alignment take? | Mild cases may take 6–10 months, while full bite correction commonly spans 12–24 months.",
				'whatsapp' => 'Hello AJ Dental, I am inquiring about Clear Aligners and Braces.',
				'related'  => 'cosmetic-dentistry,scaling-polishing,crowns-bridges',
			),
			array(
				'slug'     => 'root-canal',
				'title'    => 'Root Canal Treatment',
				'category' => 'Restorative',
				'content'  => 'When deep decay or trauma reaches the inner pulp chamber, Root Canal Treatment eliminates infected nerve tissue, disinfects delicate internal canals with rotary endodontics, and preserves your natural tooth.',
				'tagline'  => 'Gentle rotary endodontic therapy to relieve toothache, clear deep bacterial infection, and preserve your natural tooth.',
				'image'    => 'treatment-root-canal.webp',
				'involves' => 'Under thorough local anesthesia, inflamed pulp is removed, canals are cleaned and disinfected, and sealed hermetically with biocompatible gutta-percha.',
				'reasons'  => "Throbbing toothache or biting pain\nLingering hot/cold sensitivity\nDeep decay approaching nerve tissue\nLocalized gum swelling near a tooth root",
				'steps'    => "Digital Radiograph & Numbing | Confirming root canal anatomy and complete patient comfort.\nRotary Cleaning | Removing infected tissue and irrigating internal canals cleanly.\nGutta-Percha Sealing | Hermetically sealing canals against bacterial re-entry.\nCrown Protection | Placing a protective crown to prevent post-RCT fracture.",
				'options'  => "Rotary Endodontic RCT\nMulti-Visit Medicated RCT\nPost-and-Core Reinforcement\nZirconia / All-Ceramic Crown",
				'benefits' => "Relieves pain quickly while retaining your biological tooth root\nPrevents adjacent tooth shifting associated with extraction",
				'limits'   => "Teeth with vertical root fractures or insufficient remaining structure may not be restorable\nMolars usually require timely crown placement afterward",
				'aftercare'=> "Avoid biting hard foods on the treated side until your final crown is cemented.\nAttend your crown placement appointment promptly.",
				'faqs'     => "Is root canal treatment painful? | Modern anesthesia and rotary systems make RCT typically feel no different from a routine dental filling.",
				'whatsapp' => 'Hello AJ Dental, I am experiencing toothache and would like a Root Canal consultation.',
				'related'  => 'crowns-bridges,dental-trauma,dental-implants',
			),
			array(
				'slug'     => 'crowns-bridges',
				'title'    => 'Crowns & Fixed Bridges',
				'category' => 'Restorative',
				'content'  => 'Custom-fabricated monolithic Zirconia and E-max all-ceramic crowns reinforce fractured or root-canal-treated teeth, while fixed bridges replace missing teeth seamlessly.',
				'tagline'  => 'Custom monolithic Zirconia and E-max all-ceramic restorations engineered for lifelike translucency and bite strength.',
				'image'    => 'treatment-crowns-bridges.webp',
				'involves' => 'Conservative shaping of compromised or anchor teeth, accurate impressions, provisional protection, and final bonding of natural-shaded ceramic prosthetics.',
				'reasons'  => "Reinforcing teeth after Root Canal Treatment\nRestoring severely broken or decayed crowns\nBridging one or more missing tooth gaps without removable plates",
				'steps'    => "Preparation & Shade Match | Conservative tooth shaping and custom shade selection.\nPrecision Impressions | Recording fine gumline margins for tight sealing.\nProvisional Cap | Protecting prepared teeth during lab fabrication.\nFinal Bonding | Bite calibration and permanent cementation.",
				'options'  => "Monolithic Zirconia Crowns\nE-max All-Ceramic Crowns\nPorcelain-Fused-to-Metal (PFM)\nMulti-Unit Fixed Bridges",
				'benefits' => "Metal-free ceramics avoid dark lines along gums\nEngineered for heavy posterior chewing loads",
				'limits'   => "Fixed bridges require shaping adjacent anchor teeth\nBruxism (clenching) patients may require protective nightguards",
				'aftercare'=> "Avoid cracking ice or hard shells with restored teeth.\nFloss carefully around margins and beneath bridge pontics.",
				'faqs'     => "How long do crowns take? | Custom lab fabrication typically takes 3–7 business days between impression and bonding.",
				'whatsapp' => 'Hello AJ Dental, I would like to inquire about Crowns and Bridges.',
				'related'  => 'root-canal,dental-implants,cosmetic-dentistry',
			),
			array(
				'slug'     => 'cosmetic-dentistry',
				'title'    => 'Teeth Whitening & Cosmetic Dentistry',
				'category' => 'Cosmetic & Aligners',
				'content'  => 'Clinically supervised enamel brightening and invisible tooth-colored composite restorations rejuvenate stained, chipped, or gapped smiles safely without harming tooth structure.',
				'tagline'  => 'Enamel-safe in-clinic whitening and tooth-colored composite bonding to restore natural smile brightness.',
				'image'    => 'treatment-cosmetic-dentistry.webp',
				'involves' => 'Soft-tissue gum barrier isolation followed by buffered whitening gels or layered sculpted composite resin artistry.',
				'reasons'  => "Tea, coffee, turmeric, and age-related enamel stains\nMinor edge chips and small front-tooth gaps\nReplacing dark metallic fillings with tooth-colored composites",
				'steps'    => "Assessment & Pre-Polish | Verifying healthy gums and plaque-free surfaces.\nGum Isolation | Shielding soft tissue gently.\nBrightening or Composite Sculpting | Single-visit clinical brightening or shade-matched resin bonding.\nMineral Desensitizing Finish | Soothing polish for smooth luster.",
				'options'  => "In-Clinic Enamel Whitening\nAesthetic Composite Bonding\nTooth-Colored Composite Fillings\nMidline Diastema Closure",
				'benefits' => "Noticeable single-visit brightening\nMinimally invasive bonding preserves natural tooth structure",
				'limits'   => "Whitening does not lighten existing crowns or fillings\nMild transient sensitivity can occur for 24–48 hours",
				'aftercare'=> "Avoid strongly staining foods/beverages for 48 hours after whitening.",
				'faqs'     => "Does clinical whitening erode enamel? | No, buffered professional formulations under gum protection safely lift stains without thinning enamel.",
				'whatsapp' => 'Hello AJ Dental, I would like to inquire about Teeth Whitening and Cosmetic Dentistry.',
				'related'  => 'scaling-polishing,aligners-braces,crowns-bridges',
			),
			array(
				'slug'     => 'pediatric-dentistry',
				'title'    => 'Pediatric Dentistry',
				'category' => 'Pediatric',
				'content'  => "Delivered inside our dedicated Riya's Pedo Care wing, child dental visits emphasize calm Tell-Show-Do guidance, preventive pit sealants, fluoride therapy, habit correction, and biocompatible baby-tooth restorations.",
				'tagline'  => "Gentle, fear-free child dental care at Riya's Pedo Care nurturing confident cavity-free habits from infancy through teens.",
				'image'    => 'clinic-pedocare-lounge.webp',
				'involves' => 'Fear-free pacing with child-friendly metaphors ("counting teeth", "tooth shower"), preventive enamel protection, and gentle restorations.',
				'reasons'  => "First dental visits around age 1\nPreventive molar sealants and topical fluoride\nBaby tooth cavities and gentle restorations\nThumb-sucking, mouth breathing, and tongue-thrusting guidance",
				'steps'    => "Happy Visit Orientation | Calm Tell-Show-Do introduction.\nGrowth & Eruption Check | Monitoring milk teeth and jaw space.\nPreventive / Restorative Care | Sealants, fluoride, fillings, or baby crowns.\nParent Coaching | Practical brushing and nutrition guidance.",
				'options'  => "Exploratory Happy Visits\nPit & Fissure Sealants\nTopical Fluoride Therapy\nPulpotomy & Pediatric Crowns\nOral Habit Guidance",
				'benefits' => "Eliminates lifelong dental fear early\nProtects baby teeth guiding adult tooth eruption",
				'limits'   => "Consistent parent-supervised home brushing remains essential between 6-month check-ups",
				'aftercare'=> "Supervise twice-daily brushing with age-appropriate fluoride toothpaste and maintain 6-month checks.",
				'faqs'     => "When should my child start visiting? | By age 1 or within 6 months of the first baby tooth appearing.",
				'whatsapp' => "Hello AJ Dental, I would like to book a child visit at Riya's Pedo Care.",
				'related'  => 'scaling-polishing,aligners-braces,dental-trauma',
			),
			array(
				'slug'     => 'gum-care',
				'title'    => 'Gum Treatments & Flap Surgery',
				'category' => 'Surgical & Implants',
				'content'  => 'Healthy gums never bleed during brushing. Our periodontal care halts gingivitis and progressive bone loss through root planing, deep subgingival curettage, biocompatible bone grafting, and open flap surgery.',
				'tagline'  => 'Specialized periodontal curettage, root planing, and bone-preserving flap procedures to restore firm, healthy gums.',
				'image'    => 'treatment-gum-care.webp',
				'involves' => 'Clearing subgingival bacterial pockets and inflamed tissue under local anesthesia to allow firm gum reattachment.',
				'reasons'  => "Bleeding or swollen gums\nPersistent bad breath\nReceding gums or loose teeth\nDeep periodontal pockets requiring bone stabilization",
				'steps'    => "Pocket Mapping & X-Rays | Evaluating gum pockets and alveolar bone levels.\nRoot Planing & Curettage | Clearing deep calculus and inflamed lining.\nOpen Flap / Bone Grafting | Direct deep root cleaning and regenerative grafts when needed.\nPeriodontal Maintenance | 3–6 month supportive reviews.",
				'options'  => "Subgingival Root Planing\nPeriodontal Curettage\nOpen Flap Surgery\nRegenerative Bone Grafting",
				'benefits' => "Halts gum bleeding and protects teeth from mobility loss",
				'limits'   => "Long-term stability depends on daily flossing/brushing and controlling smoking or blood sugar",
				'aftercare'=> "Follow soft-brush hygiene and prescribed antimicrobial rinses carefully.",
				'faqs'     => "Is gum flap surgery painful? | Local anesthesia keeps the visit comfortable with fine gentle sutures afterward.",
				'whatsapp' => 'Hello AJ Dental, I would like to consult regarding bleeding gums or periodontal treatment.',
				'related'  => 'scaling-polishing,dental-implants,oral-surgery',
			),
			array(
				'slug'     => 'oral-surgery',
				'title'    => 'Oral Surgery & Wisdom Teeth',
				'category' => 'Surgical & Implants',
				'content'  => 'Impacted wisdom teeth and non-restorable roots are managed gently using atraumatic surgical sectioning, strict Class-B autoclaved surgical instruments, and thorough post-operative guidance.',
				'tagline'  => 'Atraumatic surgical wisdom tooth removal and minor oral surgery performed under strict sterile protocols.',
				'image'    => 'treatment-oral-surgery.webp',
				'involves' => 'Radiographic nerve-proximity mapping followed by painless local numbing and careful atraumatic tooth elevation.',
				'reasons'  => "Recurrent pericoronitis pain around erupting wisdom teeth\nImpacted molars pressing on second molars\nDeeply fractured non-restorable roots",
				'steps'    => "Radiographic Nerve Check | Assessing root curvature and canal proximity.\nSterile Anesthesia | Fresh single-use disposables and full numbing.\nAtraumatic Removal | Sectioning impacted roots cleanly to preserve bone.\nSocket Closure & Recovery Care | Suturing if needed and clear written guidance.",
				'options'  => "Simple & Surgical Extractions\nImpacted Wisdom Tooth Removal\nMinor Cyst Enucleation",
				'benefits' => "Relieves recurring jaw/ear discomfort and protects neighboring molars",
				'limits'   => "Mild cheek swelling for 2–4 days is normal after impacted third molar surgery",
				'aftercare'=> "Avoid straws, smoking, and vigorous rinsing for 48 hours to protect the healing blood clot.",
				'faqs'     => "Must all wisdom teeth come out? | Straight, healthy, easy-to-clean wisdom teeth often simply need routine monitoring.",
				'whatsapp' => 'Hello AJ Dental, I am having wisdom tooth pain and need a consultation.',
				'related'  => 'dental-implants,gum-care,dental-trauma',
			),
			array(
				'slug'     => 'dental-trauma',
				'title'    => 'Dental Trauma Care',
				'category' => 'Surgical & Implants',
				'content'  => 'Urgent dental trauma management stabilizes loosened, fractured, or knocked-out teeth following sports injuries or falls, pairing emergency splinting with vitality monitoring.',
				'tagline'  => 'Prompt clinical intervention for chipped, loosened, displaced, or knocked-out teeth following accidents or sports injuries.',
				'image'    => '',
				'involves' => 'Flexible splinting of displaced/avulsed teeth, composite repair of enamel fractures, vital pulp therapy, and soft-tissue care.',
				'reasons'  => "Chipped or fractured front teeth\nLoosened or pushed teeth\nKnocked-out (avulsed) adult tooth needing urgent re-implantation",
				'steps'    => "Urgent Evaluation | Checking tooth mobility, nerve exposure, and jaw occlusion.\nReposition & Splinting | Stabilizing displaced or re-implanted teeth.\nEnamel & Nerve Sealing | Protecting exposed dentin or pulp.\nVitality Follow-Up | Monitoring healing over subsequent weeks.",
				'options'  => "Emergency Tooth Splinting\nAvulsed Adult Tooth Re-Implantation\nComposite Fracture Repair\nVital Pulp Therapy",
				'benefits' => "Maximizes chances of retaining natural traumatized teeth",
				'limits'   => "Knocked-out adult teeth require prompt care ideally within 30–60 minutes stored moist in cold milk/saline",
				'aftercare'=> "Hold knocked-out adult teeth ONLY by the white crown, store in cold milk, and call +91 99766 75353 immediately.",
				'faqs'     => "What do I store a knocked-out tooth in? | Cold milk or clean saline—never dry tissue or scrubbed under tap water.",
				'whatsapp' => 'EMERGENCY: I need urgent assistance for a damaged / knocked out tooth.',
				'related'  => 'root-canal,pediatric-dentistry,oral-surgery',
			),
			array(
				'slug'     => 'dentures',
				'title'    => 'Complete & Partial Dentures',
				'category' => 'Restorative',
				'content'  => 'Custom-crafted removable complete dentures, partial acrylic or cast dentures, and metal-free lightweight flexible nylon dentures restore chewing ability, speech clarity, and facial profile support.',
				'tagline'  => 'Custom-crafted acrylic, flexible nylon, and cast-metal removable prostheses restoring comfortable chewing and facial harmony.',
				'image'    => 'treatment-dentures.webp',
				'involves' => 'Multi-stage border-molded ridge impressions, jaw relation measurement, wax aesthetic try-in, and comfort delivery adjustments.',
				'reasons'  => "Full-arch tooth replacement\nMultiple missing teeth alongside sound natural teeth\nUpgrading loose older dentures",
				'steps'    => "Custom Ridge Impressions | Capturing accurate tissue contours for retention.\nBite & Shade Trial | Aligning natural tooth shades and vertical height.\nWax Try-In | Checking speech and smile harmony before processing.\nDelivery & Fine Tuning | Eliminating pressure points during initial wear.",
				'options'  => "Complete Acrylic Dentures\nPartial Acrylic & Cast Dentures\nFlexible Nylon Partial Dentures\nImplant-Retained Overdentures",
				'benefits' => "Non-surgical restoration of speech, facial support, and eating comfort",
				'limits'   => "Requires brief 2–3 week muscle adaptation and periodic check-ups as gums remodel",
				'aftercare'=> "Remove dentures overnight, soak cleanly, and brush softly over a water-filled basin.",
				'faqs'     => "What are flexible dentures? | Thin, lightweight nylon partial dentures eliminating visible metal clasps.",
				'whatsapp' => 'Hello AJ Dental, I would like to inquire about Dentures.',
				'related'  => 'dental-implants,crowns-bridges,gum-care',
			),
			array(
				'slug'     => 'scaling-polishing',
				'title'    => 'Scaling & Polishing',
				'category' => 'Preventive',
				'content'  => 'Ultrasonic scaling uses high-frequency micro-vibrations and cool water mist to clear hardened calculus and stubborn tea/coffee stains safely without scratching tooth enamel, followed by smooth prophylaxis polishing.',
				'tagline'  => 'Gentle ultrasonic removal of hardened calculus, plaque, and daily food stains to keep gums firm and breath fresh.',
				'image'    => 'treatment-scaling-polishing.webp',
				'involves' => 'Ultrasonic tartar dislodgement along and gently beneath the gumline followed by paste polishing.',
				'reasons'  => "Hardened tartar behind lower front teeth\nEarly gum bleeding on brushing\nCoffee, tea, or spice surface stains\n6-month preventive check-ups",
				'steps'    => "Oral Exam | Checking gums and enamel.\nUltrasonic Scaling | Dislodging hardened calculus gently with water spray.\nProphylaxis Polishing | Buffing enamel smooth so plaque adheres less.\nHome Care Tips | Tailored brushing and flossing advice.",
				'options'  => "Ultrasonic Scaling & Polishing\nStain Removal Buffing\n6-Month Family Recall",
				'benefits' => "Prevents simple gingivitis from advancing to bone loss and refreshes breath",
				'limits'   => "Lifts surface stains and tartar; intrinsic discoloration requires separate whitening",
				'aftercare'=> "Brush gently twice daily with a soft brush and floss daily.",
				'faqs'     => "Does scaling scratch or loosen teeth? | No—ultrasonic tips do not cut enamel. Removing tartar protects gums from real bone loss.",
				'whatsapp' => 'Hello AJ Dental, I would like to book a Scaling and Polishing session.',
				'related'  => 'gum-care,cosmetic-dentistry,pediatric-dentistry',
			),
			array(
				'slug'     => 'dental-tourism',
				'title'    => 'Dental Tourism Desk',
				'category' => 'International',
				'content'  => 'Coordinated remote pre-travel assessments with Dr. Mercy Sakthivel and streamlined West Tambaram appointments located 15–20 minutes from Chennai International Airport (MAA).',
				'tagline'  => 'Coordinated pre-travel remote case reviews and streamlined clinical scheduling for NRI and international visitors in Chennai.',
				'image'    => 'clinic-dr-mercy-reception.webp',
				'involves' => 'Five-stage journey: Initial Enquiry -> Preliminary Review -> Virtual Consultation -> In-Person Care -> Post-Op Follow-Up.',
				'reasons'  => "NRIs and overseas guests planning implants, zirconia crowns, or aligners in Chennai\nCombining family travel with coordinated clinical visits",
				'steps'    => "Initial Remote Enquiry | Share dental history and proposed Chennai travel window.\nPreliminary Review | Dr. Mercy outlines tentative pathways.\nVirtual Discussion | WhatsApp/video review before booking tickets.\nCoordinated Care & Follow-Up | Streamlined visits near Chennai Airport + departure records.",
				'options'  => "Pre-Travel Digital Assessment\nImplant & Zirconia Coordination\nClear Aligner Fitting & Remote Monitoring",
				'benefits' => "Direct pre-travel dialogue and 15–20 min proximity to Chennai Airport (MAA)",
				'limits'   => "Final treatment plans and costs confirm only after in-person clinical exam and radiographs",
				'aftercare'=> "Plan flight recovery buffers after extractions/implants and keep provided clinical documentation.",
				'faqs'     => "How close is the clinic to Chennai Airport? | Roughly 9–10 km (15–20 minutes) via GST Road.",
				'whatsapp' => 'Hello AJ Dental, I am inquiring from overseas regarding dental treatment in Chennai.',
				'related'  => 'dental-implants,crowns-bridges,aligners-braces',
			),
		);

		foreach ( $items as $order => $item ) {
			self::ensure_post_by_slug(
				'aj_treatment',
				$item['slug'],
				array(
					'post_title'   => $item['title'],
					'post_content' => $item['content'],
					'post_excerpt' => $item['tagline'],
					'menu_order'   => $order + 1,
				),
				'aj_treatment_category',
				$item['category'],
				array(
					'_aj_tr_tagline'       => $item['tagline'],
					'_aj_tr_default_image' => $item['image'],
					'_aj_tr_involves'      => $item['involves'],
					'_aj_tr_reasons'       => $item['reasons'],
					'_aj_tr_steps'         => $item['steps'],
					'_aj_tr_options'       => $item['options'],
					'_aj_tr_benefits'      => $item['benefits'],
					'_aj_tr_limitations'   => $item['limits'],
					'_aj_tr_aftercare'     => $item['aftercare'],
					'_aj_tr_faqs'          => $item['faqs'],
					'_aj_tr_whatsapp'      => $item['whatsapp'],
					'_aj_tr_related'       => $item['related'],
				)
			);
		}
	}

	private static function seed_demo_dentists() {
		$demos = array(
			array(
				'slug'      => 'demo-visiting-endodontist',
				'title'     => 'Dr. Sample Endodontist',
				'specialty' => 'Endodontics',
				'bio'       => 'DEMO / SAMPLE CONTENT: Placeholder specialist profile demonstrating visiting endodontic consultant listings in WordPress Admin. Replace with verified clinician details before going live.',
				'meta'      => array(
					'_aj_dentist_is_demo'        => '1',
					'_aj_dentist_featured'       => '1',
					'_aj_dentist_qualifications' => 'BDS, MDS (Conservative Dentistry & Endodontics) — Demo Entry',
					'_aj_dentist_specialization' => 'Microscopic Endodontics & Complex Root Canals',
					'_aj_dentist_experience'     => 'Sample Profile (Replace with verified years)',
					'_aj_dentist_reg_number'     => 'DEMO-REG-001 — Replace via WordPress Admin',
					'_aj_dentist_visiting_days'  => 'Tuesdays & Fridays (Demo Schedule)',
					'_aj_dentist_timings'        => '5:00 PM – 8:30 PM (By Appointment)',
					'_aj_dentist_expertise'      => "Complex Multi-Canaled Molar Root Canals\nEndodontic Re-Treatment Cases\nVital Pulp & Trauma Care",
				),
			),
			array(
				'slug'      => 'demo-visiting-orthodontist',
				'title'     => 'Dr. Sample Orthodontist',
				'specialty' => 'Orthodontics',
				'bio'       => 'DEMO / SAMPLE CONTENT: Placeholder visiting orthodontist profile ready for editing or replacement in WordPress Admin -> Visiting Dentists.',
				'meta'      => array(
					'_aj_dentist_is_demo'        => '1',
					'_aj_dentist_featured'       => '1',
					'_aj_dentist_qualifications' => 'BDS, MDS (Orthodontics & Dentofacial Orthopedics) — Demo Entry',
					'_aj_dentist_specialization' => 'Clear Aligners & Growth-Guided Braces',
					'_aj_dentist_experience'     => 'Sample Profile (Replace with verified years)',
					'_aj_dentist_reg_number'     => 'DEMO-REG-002 — Replace via WordPress Admin',
					'_aj_dentist_visiting_days'  => 'Wednesdays & Saturdays (Demo Schedule)',
					'_aj_dentist_timings'        => '10:00 AM – 1:30 PM (By Appointment)',
					'_aj_dentist_expertise'      => "Digital Clear Aligner Planning\nCeramic & Self-Ligating Braces\nEarly Pediatric Arch Guidance",
				),
			),
			array(
				'slug'      => 'demo-visiting-periodontist',
				'title'     => 'Dr. Sample Periodontist',
				'specialty' => 'Periodontology',
				'bio'       => 'DEMO / SAMPLE CONTENT: Placeholder visiting periodontist entry showcasing admin scheduling, registration badges, and draft/publish controls.',
				'meta'      => array(
					'_aj_dentist_is_demo'        => '1',
					'_aj_dentist_featured'       => '0',
					'_aj_dentist_qualifications' => 'BDS, MDS (Periodontology & Implantology) — Demo Entry',
					'_aj_dentist_specialization' => 'Periodontal Flap Surgery & Site Regeneration',
					'_aj_dentist_experience'     => 'Sample Profile (Replace with verified years)',
					'_aj_dentist_reg_number'     => 'DEMO-REG-003 — Replace via WordPress Admin',
					'_aj_dentist_visiting_days'  => 'Thursdays (Demo Schedule)',
					'_aj_dentist_timings'        => '4:30 PM – 8:00 PM (By Appointment)',
					'_aj_dentist_expertise'      => "Periodontal Open Flap Surgery\nGuided Bone Regeneration\nGum Contouring & Stabilization",
				),
			),
			array(
				'slug'      => 'demo-visiting-prosthodontist',
				'title'     => 'Dr. Sample Prosthodontist',
				'specialty' => 'Prosthodontics',
				'bio'       => 'DEMO / SAMPLE CONTENT: Placeholder visiting prosthodontist record prepared for WordPress management testing.',
				'meta'      => array(
					'_aj_dentist_is_demo'        => '1',
					'_aj_dentist_featured'       => '0',
					'_aj_dentist_qualifications' => 'BDS, MDS (Prosthodontics & Crown & Bridge) — Demo Entry',
					'_aj_dentist_specialization' => 'Full-Mouth Rehabilitation & Precision Prosthetics',
					'_aj_dentist_experience'     => 'Sample Profile (Replace with verified years)',
					'_aj_dentist_reg_number'     => 'DEMO-REG-004 — Replace via WordPress Admin',
					'_aj_dentist_visiting_days'  => 'Mondays & Saturdays (Demo Schedule)',
					'_aj_dentist_timings'        => '5:00 PM – 8:30 PM (By Appointment)',
					'_aj_dentist_expertise'      => "Full-Arch Implant Prosthetics\nMonolithic Zirconia Restorations\nCast & Flexible Partial Dentures",
				),
			),
		);

		foreach ( $demos as $idx => $doc ) {
			self::ensure_post_by_slug(
				'aj_visiting_dentist',
				$doc['slug'],
				array(
					'post_title'   => $doc['title'],
					'post_content' => $doc['bio'],
					'menu_order'   => $idx + 1,
				),
				'aj_dentist_specialty',
				$doc['specialty'],
				$doc['meta']
			);
		}
	}

	private static function seed_gallery() {
		$items = array(
			array( 'case-1', 'Orthodontic Alignment Correction', 'Clinical Cases', '1', '1', 'case-orthodontic-alignment.webp', 'Authorized before-and-after intraoral alignment case.' ),
			array( 'case-2', 'Crown & Bridge Rehabilitation', 'Clinical Cases', '1', '1', 'case-crown-bridge-rehab.webp', 'Authorized pre-op and post-op fixed prosthetic restoration.' ),
			array( 'case-3', 'Anterior Aesthetic Restoration', 'Clinical Cases', '1', '1', 'case-anterior-restoration.webp', 'Authorized midline gap closure and anterior bonding.' ),
			array( 'case-4', 'Cosmetic Smile Makeover', 'Clinical Cases', '1', '1', 'case-smile-makeover.webp', 'Authorized clinical aesthetic finishing documentation.' ),
			array( 'clinic-1', 'Main Treatment Suite & Monitor', 'Operatories & Equipment', '0', '1', 'clinic-operatory-teal.webp', 'Main operatory equipped for digital diagnostics and restorative care.' ),
			array( 'clinic-2', 'Secondary Operatory Chair & Unit', 'Operatories & Equipment', '0', '1', 'clinic-operatory-green.webp', 'Clean clinical bay prepared with barrier protection and ultrasonic unit.' ),
			array( 'clinic-3', 'Sterile Clinical Procedure Team', 'Operatories & Equipment', '0', '1', 'clinic-clinical-care.webp', 'Four-handed dental care under strict PPE and sterile disposable protocols.' ),
			array( 'pedo-1', "Riya's Pedo Care Lounge", "Riya's Pedo Care", '0', '1', 'clinic-pedocare-lounge.webp', 'Dedicated child dental sanctuary designed for comfortable visits.' ),
			array( 'pedo-2', 'Gentle Pediatric Consultation', "Riya's Pedo Care", '0', '1', 'clinic-pedocare-session.webp', 'Dr. Mercy Sakthivel conducting a calm Tell-Show-Do pediatric visit.' ),
			array( 'team-1', 'AJ Multispeciality Dental Team', 'Team & Reception', '0', '1', 'clinic-team-group.webp', 'Managing Director Dr. Mercy Sakthivel alongside our West Tambaram staff.' ),
			array( 'team-2', 'Clinic Reception Desk', 'Team & Reception', '0', '1', 'clinic-reception-front.webp', 'Welcoming front desk at #54 Mudichur Road, West Tambaram.' ),
			array( 'team-3', 'Patient Waiting Lounge', 'Team & Reception', '0', '1', 'clinic-waiting-lounge.webp', 'Air-conditioned patient waiting lounge before scheduled sessions.' ),
		);

		foreach ( $items as $idx => $g ) {
			self::ensure_post_by_slug(
				'aj_gallery_item',
				'gallery-' . $g[0],
				array(
					'post_title' => $g[1],
					'menu_order' => $idx + 1,
				),
				'aj_gallery_category',
				$g[2],
				array(
					'_aj_gallery_is_case'      => $g[3],
					'_aj_gallery_consent'      => $g[4],
					'_aj_gallery_default_file' => $g[5],
					'_aj_gallery_caption'      => $g[6],
				)
			);
		}
	}

	private static function core_pages_definition() {
		return array(
			array( 'home', 'Home', '', '', array() ),
			array( 'about', 'About Us', 'templates/page-about.php', '', array( 'about-us' ) ),
			array( 'riyas-pedo-care', "Riya's Pedo Care", 'templates/page-pedocare.php', '', array() ),
			array( 'dental-tourism', 'Dental Tourism', 'templates/page-dental-tourism.php', '', array() ),
			array( 'gallery', 'Gallery & Clinical Results', 'templates/page-gallery.php', '', array() ),
			array( 'contact', 'Contact Us', 'templates/page-contact.php', '', array() ),
			array( 'faq', 'Frequently Asked Questions', 'templates/page-faq.php', '', array() ),
			array( 'privacy-policy', 'Privacy Policy', 'templates/page-legal.php', '', array() ),
			array( 'terms-of-service', 'Terms of Service & Medical Disclaimer', 'templates/page-legal.php', '', array() ),
			array( 'sitemap', 'Sitemap', 'templates/page-sitemap.php', '', array() ),
		);
	}

	private static function repair_core_page_templates() {
		foreach ( self::core_pages_definition() as $p ) {
			$slug      = $p[0];
			$template  = $p[2];
			$alt_slugs = $p[4];
			$slugs     = array_values( array_unique( array_merge( array( $slug ), $alt_slugs ) ) );
			$matched   = 0;

			foreach ( $slugs as $candidate ) {
				$page = get_page_by_path( $candidate, OBJECT, 'page' );
				if ( $page && 'trash' !== $page->post_status ) {
					$matched++;
					if ( $template ) {
						self::ensure_page_template_if_unset( $page->ID, $template );
					}
				}
			}

			if ( 0 === $matched && get_option( 'aj_dental_seeded_v1' ) ) {
				self::ensure_post_by_slug(
					'page',
					$slug,
					array(
						'post_title'   => $p[1],
						'post_content' => $p[3],
					),
					'',
					'',
					$template ? array( '_wp_page_template' => $template ) : array(),
					$alt_slugs
				);
			}
		}
	}

	private static function seed_pages() {
		$pages   = self::core_pages_definition();
		$home_id = 0;
		foreach ( $pages as $p ) {
			$pid = self::ensure_post_by_slug(
				'page',
				$p[0],
				array(
					'post_title'   => $p[1],
					'post_content' => $p[3],
				),
				'',
				'',
				$p[2] ? array( '_wp_page_template' => $p[2] ) : array(),
				$p[4]
			);
			if ( 'home' === $p[0] ) {
				$home_id = $pid;
			}
		}

		if ( $home_id && 'posts' === get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
		}
	}
}
