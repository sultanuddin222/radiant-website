<?php
/**
 * Radiant Healthcare: Global footer
 * Shortcode: [radiant_footer]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Put [radiant_footer] at the bottom of every page: best in an Elementor Pro Theme Builder "Footer" template (Display on: Entire Site), with a Shortcode widget.
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files on every front-end page (this is a global element). If that folder is not
 * writable, they are printed inline instead (still works).
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rhx_footer_render' ) ) :

	define( 'RHX_FOOTER_TAG', 'radiant_footer' );

	/**
	 * EDIT HERE: footer content. Links starting with "/" are relative to your site's home URL,
	 * links starting with "#" jump to a section on the current page (or the homepage if the page doesn't have it).
	 */
	if ( ! function_exists( 'rhx_footer_config' ) ) {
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
	}

	if ( ! function_exists( 'rhx_footer_url' ) ) {
	function rhx_footer_url( $u ) {
		return ( '/' === substr( $u, 0, 1 ) ) ? esc_url( home_url( $u ) ) : esc_url( $u );
	}
	}

	/** WhatsApp button and LinkedIn icon under the contact lines. */
	if ( ! function_exists( 'rhx_footer_social' ) ) {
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
	}

	if ( ! function_exists( 'rhx_footer_tokens' ) ) {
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
	}



	/*
	 * Website forms -> email. radiant-footer.php sends the "Request a consultation" form on every page;
	 * radiant-contact.php sends the Contact Us form. Each snippet has its own function names (no clashes).
	 * EDIT HERE: the address that receives the form messages.
	 * Delivery uses wp_mail(). If messages don't arrive, install an SMTP plugin (e.g. WP Mail SMTP) for this site.
	 */

	if ( ! function_exists( 'rhx_form_to' ) ) {
	function rhx_form_to() {
		return 'info@radconsultgrp.com';
	}
	}

	/** Public settings for the form scripts: where to send, security token, fallback address. */
	if ( ! function_exists( 'rhx_form_attrs' ) ) {
	function rhx_form_attrs() {
		return ' data-ajax="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '" data-nonce="' . esc_attr( wp_create_nonce( 'rhx_form' ) ) . '" data-to="' . antispambot( sanitize_email( rhx_form_to() ) ) . '" data-action="rhx_form"';
	}
	}

	if ( ! function_exists( 'rhx_form_field' ) ) {
	function rhx_form_field( $key, $max = 200 ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return mb_substr( $v, 0, $max );
	}
	}

	if ( ! function_exists( 'rhx_form_reply' ) ) {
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
	}

	/**
	 * Delivery log: the last 30 form submissions and what happened to each (sent, mail error, spam trap...).
	 * Admins can read it at  /wp-admin/admin-ajax.php?action=rhx_form_log  while logged in.
	 */
	if ( ! function_exists( 'rhx_form_log' ) ) {
	function rhx_form_log( $outcome, $detail = '' ) {
		$log = get_option( 'radiant_form_log', array() );
		$log = is_array( $log ) ? $log : array();
		array_unshift( $log, gmdate( 'Y-m-d H:i:s' ) . ' UTC | rhx_form | ' . $outcome . ( '' !== $detail ? ' | ' . $detail : '' ) );
		update_option( 'radiant_form_log', array_slice( $log, 0, 30 ), false );
	}
	}

	if ( ! function_exists( 'rhx_form_log_view' ) ) {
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
	}

	/** Keeps the reason wp_mail() gave when it could not send (e.g. an SMTP error). */
	if ( ! function_exists( 'rhx_form_mail_failed' ) ) {
	function rhx_form_mail_failed( $err ) {
		$GLOBALS['rhx_form_err'] = is_wp_error( $err ) ? $err->get_error_message() : 'unknown error';
	}
	}

	if ( ! function_exists( 'rhx_form_handle' ) ) {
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
	}

	/** Fresh security token, for pages served from a cache older than the token's lifetime. */
	if ( ! function_exists( 'rhx_form_nonce' ) ) {
	function rhx_form_nonce() {
		nocache_headers();
		wp_send_json_success( array( 'nonce' => wp_create_nonce( 'rhx_form' ) ) );
	}
	}

	add_action( 'wp_ajax_rhx_form', 'rhx_form_handle' );
	add_action( 'wp_ajax_nopriv_rhx_form', 'rhx_form_handle' );
	add_action( 'admin_post_rhx_form', 'rhx_form_handle' );
	add_action( 'admin_post_nopriv_rhx_form', 'rhx_form_handle' );
	add_action( 'wp_ajax_rhx_form_log', 'rhx_form_log_view' );
	add_action( 'wp_ajax_rhx_form_nonce', 'rhx_form_nonce' );
	add_action( 'wp_ajax_nopriv_rhx_form_nonce', 'rhx_form_nonce' );

	/** Minified CSS. */
	if ( ! function_exists( 'rhx_footer_css' ) ) {
	function rhx_footer_css() {
		return <<<'RHX_CSS'
#rhx-gf,#rhx-gf *,#rhx-gf *:before,#rhx-gf *:after{box-sizing:border-box}#rhx-gf{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}#rhx-gf h1,#rhx-gf h2,#rhx-gf h3,#rhx-gf h4,#rhx-gf p,#rhx-gf ul,#rhx-gf li,#rhx-gf figure{margin:0;padding:0;font-family:inherit}#rhx-gf ul{list-style:none}#rhx-gf a,#rhx-gf a:hover,#rhx-gf a:focus,#rhx-gf a:visited{color:inherit;text-decoration:none}#rhx-gf img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}#rhx-gf button,#rhx-gf button:hover,#rhx-gf button:focus,#rhx-gf [type=button],#rhx-gf [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}#rhx-gf button:focus-visible,#rhx-gf a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}#rhx-gf svg{display:block;flex:none}#rhx-gf .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}#rhx-gf .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}#rhx-gf .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}#rhx-gf .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}#rhx-gf .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}#rhx-gf .btn:hover:before{transform:scaleX(1);transform-origin:left}#rhx-gf .btn .ico{width:18px;height:18px;transition:transform .35s}#rhx-gf .btn:hover .ico{transform:translate(4px)}#rhx-gf .ft{background:var(--dk);color:#9fb0c1;padding:72px 0 28px;font-size:15px}#rhx-gf .ft-g{display:grid;grid-template-columns:1.4fr .8fr 1fr 1.15fr 1.15fr;gap:36px}#rhx-gf .ft-logo{display:inline-block;background:#fff;border-radius:16px;padding:10px 14px;margin-bottom:18px}#rhx-gf .ft-logo img{height:62px;width:auto}#rhx-gf .ft b.t{display:block;color:#fff;font-size:15px;margin-bottom:16px}#rhx-gf .ft-g a{display:block;padding:4px 0;transition:color .25s,transform .25s}#rhx-gf .ft-g a:hover{color:var(--tlt);transform:translate(4px)}#rhx-gf .ft-b{display:flex;justify-content:space-between;align-items:center;gap:20px;border-top:1px solid rgba(255,255,255,.1);margin-top:48px;padding-top:24px;font-size:13.5px}#rhx-gf button.top{position:relative;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff0f;transition:background .3s}#rhx-gf button.top:hover,#rhx-gf button.top:focus{background:var(--tl);color:#fff}#rhx-gf button.top svg.rg{position:absolute;inset:0;width:52px;height:52px;transform:rotate(-90deg)}#rhx-gf button.top svg.rg circle{fill:none;stroke:var(--tlt);stroke-width:2;stroke-dasharray:150.8;stroke-dashoffset:calc(150.8 - 150.8 * var(--sp, 0))}#rhx-gf button.top .ico{width:20px;height:20px}@media(max-width:960px){#rhx-gf .ft-g{grid-template-columns:1fr 1fr}}@media(max-width:600px){#rhx-gf .ft-g{grid-template-columns:1fr}#rhx-gf .ft-b{flex-direction:column-reverse;align-items:flex-start}}#rhx-gf{background:transparent}#rhx-gf .ft-sv a[aria-current=page]{color:var(--tlt)}#rhx-gf .ft-g a.ft-em{display:inline;padding:0}#rhx-gf .ft-g a.ft-em:hover{transform:none}.rhx .cf-st{margin:14px 0 0;padding:12px 16px;border-radius:14px;background:#eaf3f4;color:#1b6169;font-size:14.5px;line-height:1.5;font-weight:600}.rhx .cf-st.ok{background:#e7f5ec;color:#1e6b3a}.rhx .cf-st.err{background:#fdecec;color:#9b1c1c}.rhx form.sending [type=submit]{opacity:.7;cursor:progress}#rhx-gf .ft-so{display:flex;align-items:center;gap:10px;margin-top:18px}#rhx-gf .ft-g .ft-so a{display:inline-flex;align-items:center;gap:8px;padding:0;transition:background .25s,color .25s,transform .25s}#rhx-gf .ft-g .ft-so a:hover{transform:translateY(-2px)}#rhx-gf .ft-so svg{width:18px;height:18px;fill:currentColor}#rhx-gf .ft-g .ft-so a.ft-wa{height:40px;padding:0 16px;border-radius:999px;background:#ffffff12;color:#fff;font-weight:700;font-size:14px}#rhx-gf .ft-g .ft-so a.ft-wa:hover{background:#25d366;color:#0b1d33}#rhx-gf .ft-g .ft-so a.ft-li{justify-content:center;width:40px;height:40px;border-radius:12px;background:#ffffff12;color:#fff}#rhx-gf .ft-g .ft-so a.ft-li:hover{background:#0a66c2;color:#fff}@media(max-width:1200px)and (min-width:961px){#rhx-gf .ft-g{grid-template-columns:repeat(3,1fr)}#rhx-gf .ft-g>div:first-child{grid-column:1/-1;max-width:560px}}
RHX_CSS;
	}
	}

	/** Minified JS. */
	if ( ! function_exists( 'rhx_footer_js' ) ) {
	function rhx_footer_js() {
		return <<<'RHX_JS'
(function(){var g=Date.now();function y(e,r){if(e.dataset.busy)return;var u=r.getAttribute("data-ajax"),h=r.getAttribute("data-to")||"",f=r.getAttribute("data-action")||"rhx_form",c=e.querySelector("[type=submit]"),o=e.querySelector(".cf-st");o||(o=document.createElement("p"),o.className="cf-st",o.setAttribute("role","status"),o.setAttribute("aria-live","polite"),(c&&c.parentNode===e?c:e.lastElementChild).insertAdjacentElement("afterend",o));function d(n,s){o.className="cf-st"+(s?" "+s:""),o.textContent=n}var l={ok:"Thank you. Your message has been sent and our team will follow up by email.",invalid:"Please enter your name and a valid email address.",limit:"You have sent several messages in a short time. Please try again in a few minutes"+(h?" or email us at "+h+".":"."),fail:"Sorry, your message could not be sent right now. Please try again"+(h?" or email us at "+h+".":".")};if(!u||!window.fetch||!window.FormData){d(l.fail,"err");return}if(e.checkValidity&&!e.checkValidity()){e.reportValidity&&e.reportValidity();return}e.dataset.busy="1",c&&(c.disabled=!0),e.classList.add("sending"),d("Sending your message\u2026");function t(n,s){var a=new FormData(e);return a.set("action",f),a.set("_rhx_nonce",n),a.set("rhx_e",String(Math.round((Date.now()-g)/1e3))),a.set("page_url",location.href.split("#")[0]),fetch(u,{method:"POST",body:a,credentials:"same-origin"}).then(function(i){return i.json().catch(function(){return{success:!1,data:{code:"fail"}}})}).then(function(i){var p=i&&i.data&&i.data.code;return!i.success&&p==="nonce"&&s?fetch(u+"?action="+f+"_nonce",{credentials:"same-origin"}).then(function(m){return m.json()}).then(function(m){return r.setAttribute("data-nonce",m.data.nonce),t(m.data.nonce,!1)}):i})}t(r.getAttribute("data-nonce")||"",!0).then(function(n){var s=n&&n.data&&n.data.code;n&&n.success?(e.reset(),Array.prototype.forEach.call(e.querySelectorAll("select"),function(a){var i=a.querySelector("option[selected]");i&&(a.value=i.value)}),d(l.ok,"ok")):d(l[s]||l.fail,"err")}).catch(function(){d(l.fail,"err")}).then(function(){delete e.dataset.busy,c&&(c.disabled=!1),e.classList.remove("sending")})}document.addEventListener("submit",function(e){var r=e.target,u=document.getElementById("rhx-gf");!u||!r||!r.matches||!r.matches(".rhx form.cf")||r.hasAttribute("data-rhx-own")||(e.preventDefault(),y(r,u))});function v(e){document.readyState!=="loading"?e():document.addEventListener("DOMContentLoaded",e)}v(function(){var e=document.getElementById("rhx-gf");if(!e||e.dataset.ready)return;e.dataset.ready="1";var r=document.documentElement,u=(e.getAttribute("data-home")||"/").replace(/\/?$/,"/"),h=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function f(t){return t.replace(/\/+$/,"")||"/"}var c=f(location.pathname);function o(t){var n=0;if(t){var s=document.getElementById("rhx-hd"),a=document.getElementById("sp-sub"),i=(s?Math.max(0,s.getBoundingClientRect().bottom):0)+(a&&t.id!=="sp-top"?a.offsetHeight:0);n=t.getBoundingClientRect().top+window.pageYOffset-i+1}window.scrollTo({top:n,behavior:h?"auto":"smooth"})}Array.prototype.forEach.call(e.querySelectorAll("a[href]"),function(t){var n=t.getAttribute("href");n.charAt(0)==="#"&&n.length>1&&!document.getElementById(n.slice(1))&&t.setAttribute("href",u+n),!t.hash&&t.origin===location.origin&&f(t.pathname)===c&&t.closest(".ft-sv")&&t.setAttribute("aria-current","page"),t.addEventListener("click",function(s){if(!(t.origin!==location.origin||f(t.pathname)!==c)){var a=t.hash?document.getElementById(t.hash.slice(1)):null;t.hash&&!a||(s.preventDefault(),o(a))}})}),e.querySelector(".top").addEventListener("click",function(){o(null)});var d=!1;function l(){d=!1;var t=r.scrollHeight-window.innerHeight;e.style.setProperty("--sp",(t>0?Math.min(Math.max(window.pageYOffset/t,0),1):0).toFixed(4))}window.addEventListener("scroll",function(){d||(d=!0,requestAnimationFrame(l))},{passive:!0}),l()})})();
RHX_JS;
	}
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	if ( ! function_exists( 'rhx_footer_markup' ) ) {
	function rhx_footer_markup() {
		return <<<'RHX_HTML'
<div class="rhx rhx-gf" id="rhx-gf" data-home="{{RHX_HOME}}"{{RHX_FORM}}>
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><symbol id="rhg-up" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></symbol></defs></svg>
    <footer class="ft" id="rhx-contact">
        <div class="wrap">
            <div class="ft-g">
                <div><span class="ft-logo"><img src="{{RHX_UPLOADS}}2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group" loading="lazy" decoding="async"></span>
                    <p>{{RHX_ABOUT}}</p>
                </div>
                <div><b class="t">Quick Links</b>{{RHX_QUICK}}</div>
                <div class="ft-sv"><b class="t">Services</b>{{RHX_SERVICES}}</div>
                <div class="ft-sv ft-in"><b class="t">Industries</b>{{RHX_INDUSTRIES}}</div>
                <div><b class="t">Contact</b>{{RHX_CONTACT}}{{RHX_SOCIAL}}</div>
            </div>
            <div class="ft-b"><span>{{RHX_COPY}}</span>
                <button type="button" class="top" aria-label="Back to top"><svg class="rg" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><svg class="ico"><use href="#rhg-up"/></svg></button></div>
        </div>
    </footer>
</div>
RHX_HTML;
	}
	}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	if ( ! function_exists( 'rhx_footer_files' ) ) {
	function rhx_footer_files() {
		static $res = null;
		if ( null !== $res ) {
			return $res;
		}
		$res = false;
		$up  = wp_upload_dir();
		if ( ! empty( $up['error'] ) ) {
			return $res;
		}
		$dir  = trailingslashit( $up['basedir'] ) . 'radiant-snippets';
		$url  = trailingslashit( $up['baseurl'] ) . 'radiant-snippets';
		$name = str_replace( '_', '-', RHX_FOOTER_TAG ) . '-' . substr( md5( rhx_footer_css() . rhx_footer_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, rhx_footer_css() ) || false === @file_put_contents( $js, rhx_footer_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}
	}

	if ( ! function_exists( 'rhx_footer_enqueue' ) ) {
	function rhx_footer_enqueue() {
		$f = rhx_footer_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'rhx_footer', $f[0], array( 'rhx-manrope' ), null );
		return true;
	}
	}

	/** Global element: load the CSS in <head> on every front-end page. */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( ! is_admin() ) {
				rhx_footer_enqueue();
			}
		},
		20
	);

	if ( ! function_exists( 'rhx_footer_render' ) ) {
	function rhx_footer_render() {
		$out = '';
		if ( ! wp_style_is( 'rhx_footer', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="rhx_footer-css">' . rhx_footer_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'rhx_footer_tokens' ) ) {
			$tokens = array_merge( $tokens, rhx_footer_tokens() );
		}
		$out .= strtr( rhx_footer_markup(), $tokens );
		$f = rhx_footer_files();
		if ( $f ) {
			wp_enqueue_script( 'rhx_footer', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . rhx_footer_js() . '</script>';
		}
		return $out;
	}
	}

	add_action(
		'init',
		function () {
			add_shortcode( RHX_FOOTER_TAG, 'rhx_footer_render' );
		}
	);

endif;
