
	/**
	 * EDIT HERE: header content. Links starting with "/" are relative to your site's home URL,
	 * links starting with "#" jump to a section on the current page (or the homepage if the page doesn't have it).
	 * Icons: shield, chart, micro, heart, build, globe, users, spark, screen, brief, clinic, lab, gov, grid.
	 * 'industries' is the Industries dropdown: the first item is the overview page, the rest are the 8 industry pages.
	 */
	function rhx_header_config() {
		return array(
			'email'    => 'info@radconsultgrp.com',
			'phone'    => '+1 (609) 787-6450', // leave empty ('') to hide
			'linkedin' => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/', // LinkedIn icon; '' to hide
			'cta'      => array( 'Schedule a Consultation', '/contact-us/' ),
			'before'   => array(
				array( 'Home', '/' ),
				array( 'About Us', '/about-us/' ),
			),
			'services' => array(
				array( 'JCI Accreditation & Readiness', '/services/jci-accreditation-readiness/', 'shield' ),
				array( 'Clinical Quality Improvement', '/services/clinical-quality-improvement/', 'chart' ),
				array( 'Epidemiology & Infection Prevention', '/services/epidemiology-infection-prevention/', 'micro' ),
				array( 'Patient Safety & Clinical Governance', '/services/patient-safety-clinical-governance/', 'heart' ),
				array( 'Hospital Commissioning & Operations', '/services/hospital-commissioning-operations/', 'build' ),
				array( 'Medical Tourism & International Healthcare', '/services/medical-tourism/', 'globe' ),
				array( 'Healthcare Capacity Building', '/services/healthcare-capacity-building/', 'users' ),
				array( 'Aesthetic Medicine & Plastic Surgery', '/services/aesthetic-medicine-plastic-surgery/', 'spark' ),
				array( 'Webinars & Seminars', '/services/webinars-seminars/', 'screen' ),
				array( 'Occupational Medicine & Employee Health', '/services/occupational-medicine-employee-health/', 'brief' ),
			),
			'industries' => array(
				array( 'All Industries', '/industries/', 'grid' ),
				array( 'Hospitals & Healthcare Systems', '/industries/hospitals-healthcare-systems-industry/', 'build' ),
				array( 'Clinics & Surgical Centers', '/industries/clinics-surgical-centers-industry/', 'clinic' ),
				array( 'Medical Laboratories', '/industries/medical-laboratories-industry/', 'lab' ),
				array( 'Healthcare Investors & Developers', '/industries/healthcare-investors-developers-industry/', 'brief' ),
				array( 'Government & Public Health', '/industries/government-public-health-industry/', 'gov' ),
				array( 'International & Medical Tourism Providers', '/industries/international-medical-tourism-providers-industry/', 'globe' ),
				array( 'Aesthetic Medicine & Plastic Surgery', '/industries/aesthetic-medicine-plastic-surgery-industry/', 'spark' ),
				array( 'Employers & Corporate Health', '/industries/employers-corporate-health-industry/', 'users' ),
			),
			'after'    => array(
				array( 'Medical Tourism', '/medical-tourism/' ),
				array( 'Blogs', '/blogs/' ),
				array( 'Contact', '/contact-us/' ),
			),
		);
	}

	function rhx_header_url( $u ) {
		return ( '/' === substr( $u, 0, 1 ) ) ? esc_url( home_url( $u ) ) : esc_url( $u );
	}

	function rhx_header_tokens() {
		$c     = rhx_header_config();
		$links = function ( $list ) {
			$h = '';
			foreach ( $list as $l ) {
				$h .= '<a href="' . rhx_header_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
			}
			return $h;
		};
		$svc = '';
		foreach ( $c['services'] as $s ) {
			$svc .= '                            <a href="' . rhx_header_url( $s[1] ) . '"><span class="mi"><svg class="ico"><use href="#rhg-' . esc_attr( $s[2] ) . '"/></svg></span>' . esc_html( $s[0] ) . "</a>\n";
		}
		$ind = '';
		foreach ( $c['industries'] as $i => $s ) {
			$ind .= '                            <a' . ( 0 === $i ? ' class="mm-all"' : '' ) . ' href="' . rhx_header_url( $s[1] ) . '"><span class="mi"><svg class="ico"><use href="#rhg-' . esc_attr( $s[2] ) . '"/></svg></span>' . esc_html( $s[0] ) . ( 0 === $i ? '<svg class="ico mm-go"><use href="#rhg-arrow"/></svg>' : '' ) . "</a>\n";
		}
		$ind = $ind ? '<div class="dd dd-in"><button type="button" class="ddb" aria-expanded="false">Industries <svg class="ico"><use href="#rhg-down"/></svg></button>' . "\n" . '                        <div class="mm">' . "\n" . rtrim( $ind ) . "\n" . '                        </div>' . "\n" . '                    </div>' : '';
		return array(
			'{{RHX_INDUSTRIES}}' => $ind,
			'{{RHX_HOME}}'       => esc_url( home_url( '/' ) ),
			'{{RHX_EMAIL}}'      => $c['email'] ? '<span><a href="mailto:' . antispambot( sanitize_email( $c['email'] ) ) . '">' . antispambot( sanitize_email( $c['email'] ) ) . '</a></span>' : '', // antispambot(): encoded against email harvesters
			'{{RHX_PHONE}}'      => ( $c['phone'] ? '<span><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $c['phone'] ) ) . '">' . esc_html( $c['phone'] ) . '</a></span>' : '' )
				. ( ! empty( $c['linkedin'] ) ? '<a class="u-li" href="' . esc_url( $c['linkedin'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="Radiant Healthcare on LinkedIn (opens in a new tab)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg></a>' : '' ),
			'{{RHX_CTA_LABEL}}'  => esc_html( $c['cta'][0] ),
			'{{RHX_CTA_URL}}'    => rhx_header_url( $c['cta'][1] ),
			'{{RHX_NAV_BEFORE}}' => $links( $c['before'] ),
			'{{RHX_SERVICES}}'   => rtrim( $svc ),
			'{{RHX_NAV_AFTER}}'  => $links( $c['after'] ),
		);
	}
