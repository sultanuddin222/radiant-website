
	/**
	 * EDIT HERE: footer content. Links starting with "/" are relative to your site's home URL,
	 * links starting with "#" jump to a section on the current page (or the homepage if the page doesn't have it).
	 */
	function rhx_footer_config() {
		return array(
			'about'    => 'Radiant Healthcare Consultancy Group supports healthcare organizations in strengthening clinical quality, patient safety, accreditation readiness and sustainable healthcare performance.',
			'quick'    => array(
				array( 'Home', '/' ),
				array( 'About Us', '/about-us/' ),
				array( 'Industries', '/industries/' ),
				array( 'Medical Tourism', '/medical-tourism/' ),
				array( 'Blogs', '/blogs/' ),
				array( 'Contact Us', '/contact-us/' ),
			),
			'services' => array(
				array( 'JCI Accreditation', '/services/jci-accreditation-readiness/' ),
				array( 'Clinical Quality', '/services/clinical-quality-improvement/' ),
				array( 'Infection Prevention', '/services/epidemiology-infection-prevention/' ),
				array( 'Patient Safety', '/services/patient-safety-clinical-governance/' ),
				array( 'Occupational Medicine', '/services/occupational-medicine-employee-health/' ),
				array( 'Aesthetic Medicine', '/services/aesthetic-medicine-plastic-surgery/' ),
			),
			'industries' => array(
				array( 'Hospitals & Health Systems', '/industries/hospitals-healthcare-systems-industry/' ),
				array( 'Clinics & Surgical Centers', '/industries/clinics-surgical-centers-industry/' ),
				array( 'Medical Laboratories', '/industries/medical-laboratories-industry/' ),
				array( 'Investors & Developers', '/industries/healthcare-investors-developers-industry/' ),
				array( 'Government & Public Health', '/industries/government-public-health-industry/' ),
				array( 'Medical Tourism Providers', '/industries/international-medical-tourism-providers-industry/' ),
				array( 'Aesthetic & Plastic Surgery', '/industries/aesthetic-medicine-plastic-surgery-industry/' ),
				array( 'Employers & Corporate Health', '/industries/employers-corporate-health-industry/' ),
			),
			// One line each. An email address or a phone number starting with + becomes a link. Leave a line out (or '') to hide it.
			'contact'  => array( 'Florida, United States', '+1 (609) 787-6450', 'info@radconsultgrp.com' ),
			'whatsapp' => '+1 (609) 787-6450', // WhatsApp link under the contact lines; '' to hide
			'linkedin' => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/', // the only social icon; '' to hide
			'company'  => 'Radiant Healthcare Consultancy Group',
		);
	}

	function rhx_footer_url( $u ) {
		return ( '/' === substr( $u, 0, 1 ) ) ? esc_url( home_url( $u ) ) : esc_url( $u );
	}

	/** WhatsApp button and LinkedIn icon under the contact lines. */
	function rhx_footer_social( $c ) {
		$h = '';
		if ( ! empty( $c['whatsapp'] ) ) {
			$h .= '<a class="ft-wa" href="https://wa.me/' . esc_attr( preg_replace( '/[^0-9]/', '', $c['whatsapp'] ) ) . '" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp (opens in a new tab)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.95c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.82 11.82 0 0 0 5.75 1.47h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.48-8.39z"/></svg>WhatsApp</a>';
		}
		if ( ! empty( $c['linkedin'] ) ) {
			$h .= '<a class="ft-li" href="' . esc_url( $c['linkedin'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="Radiant Healthcare on LinkedIn (opens in a new tab)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg></a>';
		}
		return $h ? '<div class="ft-so">' . $h . '</div>' : '';
	}

	function rhx_footer_tokens() {
		$c     = rhx_footer_config();
		$links = function ( $list ) {
			$h = '';
			foreach ( $list as $l ) {
				$h .= '<a href="' . rhx_footer_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
			}
			return $h;
		};
		return array(
			'{{RHX_HOME}}'     => esc_url( home_url( '/' ) ),
			'{{RHX_ABOUT}}'    => esc_html( $c['about'] ),
			'{{RHX_QUICK}}'    => $links( $c['quick'] ),
			'{{RHX_SERVICES}}' => $links( $c['services'] ),
			'{{RHX_INDUSTRIES}}' => $links( $c['industries'] ),
			'{{RHX_CONTACT}}'  => implode(
				'<br>',
				array_map(
					function ( $l ) {
						if ( is_email( $l ) ) {
							return '<a class="ft-em" href="mailto:' . antispambot( sanitize_email( $l ) ) . '">' . antispambot( sanitize_email( $l ) ) . '</a>';
						}
						if ( '+' === substr( $l, 0, 1 ) ) {
							return '<a class="ft-em" href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $l ) ) . '">' . esc_html( $l ) . '</a>';
						}
						return esc_html( $l );
					},
					array_filter( $c['contact'], 'strlen' )
				)
			),
			'{{RHX_FORM}}'     => rhx_form_attrs(),
			'{{RHX_SOCIAL}}'   => rhx_footer_social( $c ),
			'{{RHX_COPY}}'     => '© ' . esc_html( gmdate( 'Y' ) . ' ' . $c['company'] ) . '. All rights reserved.',
		);
	}



	/*
	 * Website forms -> email. radiant-footer.php sends the "Request a consultation" form on every page;
	 * radiant-contact.php sends the Contact Us form. Each snippet has its own function names (no clashes).
	 * EDIT HERE: the address that receives the form messages.
	 * Delivery uses wp_mail(). If messages don't arrive, install an SMTP plugin (e.g. WP Mail SMTP) for this site.
	 */

	function rhx_form_to() {
		return 'info@radconsultgrp.com';
	}

	/** Public settings for the form scripts: where to send, security token, fallback address. */
	function rhx_form_attrs() {
		return ' data-ajax="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '" data-nonce="' . esc_attr( wp_create_nonce( 'rhx_form' ) ) . '" data-to="' . antispambot( sanitize_email( rhx_form_to() ) ) . '" data-action="rhx_form"';
	}

	function rhx_form_field( $key, $max = 200 ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return mb_substr( $v, 0, $max );
	}

	function rhx_form_reply( $ok, $code ) {
		if ( wp_doing_ajax() ) {
			if ( $ok ) {
				wp_send_json_success( array( 'code' => $code ) );
			}
			wp_send_json_error( array( 'code' => $code ), 'nonce' === $code ? 403 : 400 );
		}
		// No JavaScript: go back to the page with a status flag.
		$back = wp_get_referer();
		$back = $back ? $back : home_url( '/' );
		$back = remove_query_arg( array( 'rhx_sent', 'rhx_err' ), $back );
		$back = $ok ? add_query_arg( 'rhx_sent', '1', $back ) : add_query_arg( 'rhx_err', $code, $back );
		wp_safe_redirect( $back . '#rhx-form' );
		exit;
	}

	/**
	 * Delivery log: the last 30 form submissions and what happened to each (sent, mail error, spam trap...).
	 * Admins can read it at  /wp-admin/admin-ajax.php?action=rhx_form_log  while logged in.
	 */
	function rhx_form_log( $outcome, $detail = '' ) {
		$log = get_option( 'radiant_form_log', array() );
		$log = is_array( $log ) ? $log : array();
		array_unshift( $log, gmdate( 'Y-m-d H:i:s' ) . ' UTC | rhx_form | ' . $outcome . ( '' !== $detail ? ' | ' . $detail : '' ) );
		update_option( 'radiant_form_log', array_slice( $log, 0, 30 ), false );
	}

	function rhx_form_log_view() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Log in as an administrator first.', 403 );
		}
		nocache_headers();
		header( 'Content-Type: text/plain; charset=UTF-8' );
		$log = get_option( 'radiant_form_log', array() );
		echo "Radiant website forms: last submissions (newest first)\n\n";
		echo $log ? esc_html( implode( "\n", (array) $log ) ) : 'No form submissions logged yet.';
		exit;
	}

	/** Keeps the reason wp_mail() gave when it could not send (e.g. an SMTP error). */
	function rhx_form_mail_failed( $err ) {
		$GLOBALS['rhx_form_err'] = is_wp_error( $err ) ? $err->get_error_message() : 'unknown error';
	}

	function rhx_form_handle() {
		if ( ! isset( $_POST['_rhx_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_rhx_nonce'] ) ), 'rhx_form' ) ) {
			rhx_form_log( 'refused', 'security token expired' );
			rhx_form_reply( false, 'nonce' );
		}
		// Spam traps: hidden "website" field must stay empty; humans take a few seconds to fill in the form.
		$trap = '' !== rhx_form_field( 'website' ) ? 'hidden website field was filled (browser autofill or bot)' : '';
		if ( '' === $trap && isset( $_POST['rhx_e'] ) && (int) $_POST['rhx_e'] < 3 ) {
			$trap = 'form sent in under 3 seconds';
		}
		if ( '' !== $trap ) {
			rhx_form_log( 'NOT SENT (spam trap)', $trap . ' | ' . rhx_form_field( 'email', 160 ) );
			if ( current_user_can( 'manage_options' ) ) {
				rhx_form_reply( false, 'mail' ); // admins see that it was blocked; visitors don't
			}
			rhx_form_reply( true, 'ok' ); // pretend success, send nothing
		}
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'rhx_form_' . md5( $ip ); // shared limit for all site forms
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			rhx_form_log( 'NOT SENT (limit)', '5 messages in 10 minutes from one visitor' );
			rhx_form_reply( false, 'limit' ); // max 5 messages per 10 minutes per visitor
		}
		$name  = rhx_form_field( 'name', 120 );
		$email = sanitize_email( rhx_form_field( 'email', 160 ) );
		if ( '' === $name || ! is_email( $email ) ) {
			rhx_form_reply( false, 'invalid' );
		}
		$msg = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$msg = mb_substr( $msg, 0, 5000 );
		$rows = array(
			'Name'          => $name,
			'Organization'  => rhx_form_field( 'organization' ),
			'Job title'     => rhx_form_field( 'title' ),
			'Email'         => $email,
			'Phone'         => rhx_form_field( 'phone', 60 ),
			'Country'       => rhx_form_field( 'country', 80 ),
			'Enquiry type'  => rhx_form_field( 'type' ),
			'Service area'  => rhx_form_field( 'interest' ),
			'Consent'       => '' !== rhx_form_field( 'consent' ) ? 'Yes' : '',
			'Sent from'     => esc_url_raw( rhx_form_field( 'page_url', 500 ) ),
		);
		$body = '';
		foreach ( $rows as $k => $v ) {
			if ( '' !== $v ) {
				$body .= $k . ': ' . $v . "\n";
			}
		}
		$body .= "\nMessage:\n" . ( '' !== $msg ? $msg : '(none)' ) . "\n";
		$topic   = $rows['Service area'] ? $rows['Service area'] : $rows['Enquiry type'];
		$subject = 'Website enquiry' . ( $topic ? ': ' . $topic : '' ) . ' (' . $name . ')';
		$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . str_replace( array( '"', '<', '>' ), '', $name ) . ' <' . $email . '>' );
		set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );
		$GLOBALS['rhx_form_err'] = '';
		add_action( 'wp_mail_failed', 'rhx_form_mail_failed' );
		$sent = wp_mail( rhx_form_to(), wp_specialchars_decode( $subject ), $body, $headers );
		remove_action( 'wp_mail_failed', 'rhx_form_mail_failed' );
		rhx_form_log( $sent ? 'handed to mail server' : 'MAIL ERROR', ( $sent ? '' : $GLOBALS['rhx_form_err'] . ' | ' ) . 'to ' . rhx_form_to() . ' | from visitor ' . $email );
		rhx_form_reply( (bool) $sent, $sent ? 'ok' : 'mail' );
	}

	/** Fresh security token, for pages served from a cache older than the token's lifetime. */
	function rhx_form_nonce() {
		nocache_headers();
		wp_send_json_success( array( 'nonce' => wp_create_nonce( 'rhx_form' ) ) );
	}

	add_action( 'wp_ajax_rhx_form', 'rhx_form_handle' );
	add_action( 'wp_ajax_nopriv_rhx_form', 'rhx_form_handle' );
	add_action( 'admin_post_rhx_form', 'rhx_form_handle' );
	add_action( 'admin_post_nopriv_rhx_form', 'rhx_form_handle' );
	add_action( 'wp_ajax_rhx_form_log', 'rhx_form_log_view' );
	add_action( 'wp_ajax_rhx_form_nonce', 'rhx_form_nonce' );
	add_action( 'wp_ajax_nopriv_rhx_form_nonce', 'rhx_form_nonce' );
