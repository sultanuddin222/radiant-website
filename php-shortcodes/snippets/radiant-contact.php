<?php
/**
 * Radiant Healthcare: Contact Us page
 * Shortcode: [radiant_contact]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Then put [radiant_contact] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files, only on pages that use this shortcode. If that folder is not writable, they are
 * printed inline instead (still works). Images below the first screen lazy-load.
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'radiant_contact_render' ) ) :

	define( 'RADIANT_CONTACT_TAG', 'radiant_contact' );

	/*
	 * Website forms -> email. radiant-footer.php sends the "Request a consultation" form on every page;
	 * radiant-contact.php sends the Contact Us form. Each snippet has its own function names (no clashes).
	 * EDIT HERE: the address that receives the form messages.
	 * Delivery uses wp_mail(). If messages don't arrive, install an SMTP plugin (e.g. WP Mail SMTP) for this site.
	 */

	if ( ! function_exists( 'radiant_contact_form_to' ) ) {
	function radiant_contact_form_to() {
		return 'info@radconsultgrp.com';
	}
	}

	/** Public settings for the form scripts: where to send, security token, fallback address. */
	if ( ! function_exists( 'radiant_contact_form_attrs' ) ) {
	function radiant_contact_form_attrs() {
		return ' data-ajax="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '" data-nonce="' . esc_attr( wp_create_nonce( 'radiant_contact_form' ) ) . '" data-to="' . antispambot( sanitize_email( radiant_contact_form_to() ) ) . '" data-action="radiant_contact_form"';
	}
	}

	if ( ! function_exists( 'radiant_contact_form_field' ) ) {
	function radiant_contact_form_field( $key, $max = 200 ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return mb_substr( $v, 0, $max );
	}
	}

	if ( ! function_exists( 'radiant_contact_form_reply' ) ) {
	function radiant_contact_form_reply( $ok, $code ) {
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
	 * Admins can read it at  /wp-admin/admin-ajax.php?action=radiant_contact_form_log  while logged in.
	 */
	if ( ! function_exists( 'radiant_contact_form_log' ) ) {
	function radiant_contact_form_log( $outcome, $detail = '' ) {
		$log = get_option( 'radiant_form_log', array() );
		$log = is_array( $log ) ? $log : array();
		array_unshift( $log, gmdate( 'Y-m-d H:i:s' ) . ' UTC | radiant_contact_form | ' . $outcome . ( '' !== $detail ? ' | ' . $detail : '' ) );
		update_option( 'radiant_form_log', array_slice( $log, 0, 30 ), false );
	}
	}

	if ( ! function_exists( 'radiant_contact_form_log_view' ) ) {
	function radiant_contact_form_log_view() {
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
	if ( ! function_exists( 'radiant_contact_form_mail_failed' ) ) {
	function radiant_contact_form_mail_failed( $err ) {
		$GLOBALS['radiant_contact_form_err'] = is_wp_error( $err ) ? $err->get_error_message() : 'unknown error';
	}
	}

	if ( ! function_exists( 'radiant_contact_form_handle' ) ) {
	function radiant_contact_form_handle() {
		if ( ! isset( $_POST['_rhx_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_rhx_nonce'] ) ), 'radiant_contact_form' ) ) {
			radiant_contact_form_log( 'refused', 'security token expired' );
			radiant_contact_form_reply( false, 'nonce' );
		}
		// Spam traps: hidden "website" field must stay empty; humans take a few seconds to fill in the form.
		$trap = '' !== radiant_contact_form_field( 'website' ) ? 'hidden website field was filled (browser autofill or bot)' : '';
		if ( '' === $trap && isset( $_POST['rhx_e'] ) && (int) $_POST['rhx_e'] < 3 ) {
			$trap = 'form sent in under 3 seconds';
		}
		if ( '' !== $trap ) {
			radiant_contact_form_log( 'NOT SENT (spam trap)', $trap . ' | ' . radiant_contact_form_field( 'email', 160 ) );
			if ( current_user_can( 'manage_options' ) ) {
				radiant_contact_form_reply( false, 'mail' ); // admins see that it was blocked; visitors don't
			}
			radiant_contact_form_reply( true, 'ok' ); // pretend success, send nothing
		}
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'rhx_form_' . md5( $ip ); // shared limit for all site forms
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			radiant_contact_form_log( 'NOT SENT (limit)', '5 messages in 10 minutes from one visitor' );
			radiant_contact_form_reply( false, 'limit' ); // max 5 messages per 10 minutes per visitor
		}
		$name  = radiant_contact_form_field( 'name', 120 );
		$email = sanitize_email( radiant_contact_form_field( 'email', 160 ) );
		if ( '' === $name || ! is_email( $email ) ) {
			radiant_contact_form_reply( false, 'invalid' );
		}
		$msg = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$msg = mb_substr( $msg, 0, 5000 );
		$rows = array(
			'Name'          => $name,
			'Organization'  => radiant_contact_form_field( 'organization' ),
			'Job title'     => radiant_contact_form_field( 'title' ),
			'Email'         => $email,
			'Phone'         => radiant_contact_form_field( 'phone', 60 ),
			'Country'       => radiant_contact_form_field( 'country', 80 ),
			'Enquiry type'  => radiant_contact_form_field( 'type' ),
			'Service area'  => radiant_contact_form_field( 'interest' ),
			'Consent'       => '' !== radiant_contact_form_field( 'consent' ) ? 'Yes' : '',
			'Sent from'     => esc_url_raw( radiant_contact_form_field( 'page_url', 500 ) ),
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
		$GLOBALS['radiant_contact_form_err'] = '';
		add_action( 'wp_mail_failed', 'radiant_contact_form_mail_failed' );
		$sent = wp_mail( radiant_contact_form_to(), wp_specialchars_decode( $subject ), $body, $headers );
		remove_action( 'wp_mail_failed', 'radiant_contact_form_mail_failed' );
		radiant_contact_form_log( $sent ? 'handed to mail server' : 'MAIL ERROR', ( $sent ? '' : $GLOBALS['radiant_contact_form_err'] . ' | ' ) . 'to ' . radiant_contact_form_to() . ' | from visitor ' . $email );
		radiant_contact_form_reply( (bool) $sent, $sent ? 'ok' : 'mail' );
	}
	}

	/** Fresh security token, for pages served from a cache older than the token's lifetime. */
	if ( ! function_exists( 'radiant_contact_form_nonce' ) ) {
	function radiant_contact_form_nonce() {
		nocache_headers();
		wp_send_json_success( array( 'nonce' => wp_create_nonce( 'radiant_contact_form' ) ) );
	}
	}

	add_action( 'wp_ajax_radiant_contact_form', 'radiant_contact_form_handle' );
	add_action( 'wp_ajax_nopriv_radiant_contact_form', 'radiant_contact_form_handle' );
	add_action( 'admin_post_radiant_contact_form', 'radiant_contact_form_handle' );
	add_action( 'admin_post_nopriv_radiant_contact_form', 'radiant_contact_form_handle' );
	add_action( 'wp_ajax_radiant_contact_form_log', 'radiant_contact_form_log_view' );
	add_action( 'wp_ajax_radiant_contact_form_nonce', 'radiant_contact_form_nonce' );
	add_action( 'wp_ajax_nopriv_radiant_contact_form_nonce', 'radiant_contact_form_nonce' );

	/** Values for this page: email (from radiant_contact_form_to() above), form address, security token, no-JavaScript status message. */
	/** EDIT HERE: phone (also WhatsApp) and LinkedIn shown on the Contact Us page. The email comes from radiant_contact_form_to() above. */
	if ( ! function_exists( 'radiant_contact_config' ) ) {
	function radiant_contact_config() {
		return array(
			'phone'    => '+1 (609) 787-6450',
			'whatsapp' => '+1 (609) 787-6450',
			'linkedin' => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/',
		);
	}
	}

	if ( ! function_exists( 'radiant_contact_tokens' ) ) {
	function radiant_contact_tokens() {
		$e  = antispambot( sanitize_email( radiant_contact_form_to() ) );
		$c  = radiant_contact_config();
		$st = '';
		if ( isset( $_GET['rhx_sent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$st = '<p class="cf-st ok" role="status">Thank you. Your message has been sent and our team will follow up by email.</p>';
		} elseif ( isset( $_GET['rhx_err'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$st = '<p class="cf-st err" role="status">Sorry, your message could not be sent. Please check the form and try again, or email us at ' . $e . '.</p>';
		}
		return array(
			'{{RHX_EMAIL}}'  => $e,
			'{{RHX_PHONE}}'  => esc_html( $c['phone'] ),
			'{{RHX_TEL}}'    => esc_attr( preg_replace( '/[^0-9+]/', '', $c['phone'] ) ),
			'{{RHX_WA}}'     => esc_attr( preg_replace( '/[^0-9]/', '', $c['whatsapp'] ) ),
			'{{RHX_LI}}'     => esc_url( $c['linkedin'] ),
			'{{RHX_POST}}'   => esc_url( admin_url( 'admin-post.php' ) ),
			'{{RHX_NONCE}}'  => esc_attr( wp_create_nonce( 'radiant_contact_form' ) ),
			'{{RHX_FORM}}'   => radiant_contact_form_attrs(),
			'{{RHX_STATUS}}' => $st,
		);
	}
	}

	/** Minified CSS. */
	if ( ! function_exists( 'radiant_contact_css' ) ) {
	function radiant_contact_css() {
		return <<<'RHX_CSS'
.rhx,.rhx *,.rhx *:before,.rhx *:after{box-sizing:border-box}.rhx{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}.rhx h1,.rhx h2,.rhx h3,.rhx h4,.rhx p,.rhx ul,.rhx li,.rhx figure{margin:0;padding:0;font-family:inherit}.rhx ul{list-style:none}.rhx a,.rhx a:hover,.rhx a:focus,.rhx a:visited{color:inherit;text-decoration:none}.rhx img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}.rhx button,.rhx button:hover,.rhx button:focus,.rhx [type=button],.rhx [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}.rhx button:focus-visible,.rhx a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}.rhx svg{display:block;flex:none}.rhx .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.rhx .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}.rhx .sec{padding:clamp(72px,9vw,120px) 0;position:relative}.rhx .eye{display:inline-flex;align-items:center;gap:10px;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:18px}.rhx .eye:before{content:"";width:28px;height:2px;background:currentColor;border-radius:2px}.rhx .eye.lt{color:var(--tlt)}.rhx .h2{font-size:clamp(30px,3.8vw,48px);line-height:1.1;font-weight:800;color:var(--nv);letter-spacing:-.025em;margin:0 0 18px}.rhx .h2 em{font-style:normal;color:var(--tl)}.rhx .on-dk .h2{color:#fff}.rhx .on-dk .h2 em{color:var(--tlt)}.rhx .h3{font-size:21px;line-height:1.3;font-weight:800;color:var(--nv);margin:0 0 10px;letter-spacing:-.01em}.rhx .lead{font-size:17px;line-height:1.7;max-width:640px}.rhx .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}.rhx .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}.rhx .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}.rhx .btn:hover:before{transform:scaleX(1);transform-origin:left}.rhx .btn .ico{width:18px;height:18px;transition:transform .35s}.rhx .btn:hover .ico{transform:translate(4px)}.rhx .btn.gh{background:transparent;box-shadow:inset 0 0 0 1.5px #ffffff73}.rhx .btn.gh:before{background:#fff}.rhx .btn.gh:hover{color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx .btn.ol:before{background:var(--nv)}.rhx .btn.ol:hover{color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .lnk{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;color:var(--tl)}.rhx .lnk .ico{width:17px;height:17px;transition:transform .3s}.rhx .lnk:hover{color:var(--td)}.rhx .lnk:hover .ico{transform:translate(5px)}.rhx.js [data-r]{opacity:0;transition:opacity .9s cubic-bezier(.2,.7,.2,1),transform .9s cubic-bezier(.2,.7,.2,1),clip-path 1.1s cubic-bezier(.7,0,.2,1);transition-delay:var(--d, 0s)}.rhx.js [data-r=up]{transform:translateY(36px)}.rhx.js [data-r=left]{transform:translate(-40px)}.rhx.js [data-r=right]{transform:translate(40px)}.rhx.js [data-r=zoom]{transform:scale(.94)}.rhx.js [data-r=mask]{opacity:1;clip-path:inset(0 100% 0 0 round 24px)}.rhx.js [data-r=maskup]{opacity:1;clip-path:inset(100% 0 0 0 round 24px)}.rhx.js [data-r].in{opacity:1;transform:none}.rhx.js [data-r^=mask].in{clip-path:inset(0 0 0 0 round 24px)}.rhx .hx{position:sticky;top:0;z-index:60;background:#fff;transition:box-shadow .3s}.rhx .hx.sc{box-shadow:0 10px 30px -18px #0b1d3359}.rhx .util{background:var(--dk);color:#b9c6d3;font-size:13px;overflow:hidden;max-height:44px;transition:max-height .35s}.rhx .hx.sc .util{max-height:0}.rhx .util .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;height:40px}.rhx .util b{color:#fff;font-weight:600}.rhx .util a{color:var(--tlt);font-weight:700}.rhx .util a:hover{color:#fff}.rhx .util .u-r{display:flex;gap:22px;align-items:center}.rhx .bar .wrap{display:flex;align-items:center;gap:28px;height:86px;transition:height .35s}.rhx .hx.sc .bar .wrap{height:70px}.rhx .logo img{height:64px;width:auto;transition:height .35s}.rhx .hx.sc .logo img{height:52px}.rhx .nav{display:flex;align-items:center;gap:4px;margin-left:auto}.rhx .nav>a,.rhx .nav .dd>button.ddb{position:relative;display:inline-flex;align-items:center;gap:6px;padding:10px 13px;font-size:15px;font-weight:600;color:var(--nv);border-radius:10px}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{content:"";position:absolute;left:13px;right:13px;bottom:4px;height:2px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .35s}.rhx .nav>a:hover,.rhx .nav .dd>button.ddb:hover{color:var(--tl)}.rhx .nav>a:hover:after,.rhx .nav .dd:hover>button.ddb:after{transform:scaleX(1)}.rhx .nav .ddb .ico{width:14px;height:14px;transition:transform .3s}.rhx .dd{position:relative}.rhx .dd:hover .ddb .ico,.rhx .dd.op .ddb .ico{transform:rotate(180deg)}.rhx .mm{position:absolute;top:100%;left:50%;width:560px;padding:12px;background:#fff;border-radius:20px;box-shadow:0 30px 60px -20px #0b1d334d;border:1px solid var(--ln);display:grid;grid-template-columns:1fr 1fr;gap:4px;opacity:0;visibility:hidden;transform:translate(-50%,10px);transition:.3s}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{opacity:1;visibility:visible;transform:translate(-50%)}.rhx .mm a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;font-size:14px;font-weight:600;color:var(--nv);line-height:1.35;transition:background .25s}.rhx .mm a span.mi{width:36px;height:36px;border-radius:10px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:.25s}.rhx .mm a span.mi .ico{width:18px;height:18px}.rhx .mm a:hover{background:var(--gr)}.rhx .mm a:hover span.mi{background:var(--tl);color:#fff}.rhx .nav>a.hcta{margin-left:10px;padding:13px 24px;color:#fff;border-radius:999px;font-weight:700}.rhx .nav>a.hcta:after{display:none}.rhx .nav>a.hcta:hover{color:#fff}.rhx button.burger{display:none;width:46px;height:46px;border-radius:12px;background:var(--gr);margin-left:auto;position:relative}.rhx button.burger span{position:absolute;left:13px;right:13px;height:2px;background:var(--nv);border-radius:2px;transition:.3s}.rhx button.burger span:nth-child(1){top:16px}.rhx button.burger span:nth-child(2){top:22px}.rhx button.burger span:nth-child(3){top:28px}.rhx .hx.open button.burger span:nth-child(1){top:22px;transform:rotate(45deg)}.rhx .hx.open button.burger span:nth-child(2){opacity:0}.rhx .hx.open button.burger span:nth-child(3){top:22px;transform:rotate(-45deg)}.rhx .prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:var(--tl);transform-origin:left;transform:scaleX(var(--sp, 0))}.rhx .tag{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:24px;justify-self:start}.rhx .tag i{width:8px;height:8px;border-radius:50%;background:var(--tlt);box-shadow:0 0 #6fc3cc99;animation:rhxPulse 2.2s infinite}.rhx .ht{font-size:clamp(36px,4.6vw,62px);line-height:1.05;font-weight:800;color:#fff;letter-spacing:-.03em;margin:0 0 22px}.rhx .ht em{font-style:normal;color:var(--tlt)}.rhx .hp{font-size:clamp(16px,1.3vw,18px);line-height:1.7;max-width:520px;margin:0 0 32px}.rhx .hbtns{display:flex;flex-wrap:wrap;gap:14px}.rhx .ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:600;color:#e2eaf1}.rhx .ticks span{display:inline-flex;align-items:center;gap:8px}.rhx .ticks .ico{width:16px;height:16px;color:var(--tlt);stroke-width:2.4}.rhx .ap-hd{text-align:center;max-width:760px;margin:0 auto 64px}.rhx .ap-hd .eye{justify-content:center}.rhx .ap{position:relative;display:grid;grid-template-columns:repeat(5,1fr);gap:20px}.rhx .ap-line{position:absolute;left:10%;right:10%;top:31px;height:2px;background:var(--ln)}.rhx .ap-fill{position:absolute;inset:0;background:var(--tl);transform-origin:left;transform:scaleX(var(--p, 0))}.rhx .ap-s{position:relative;text-align:center;padding:0 6px}.rhx .ap-dot{width:64px;height:64px;border-radius:50%;margin:0 auto 26px;background:#fff;border:2px solid var(--ln);display:grid;place-items:center;font-weight:800;color:#a3b1be;font-size:16px;position:relative;z-index:1;transition:background .5s,border-color .5s,color .5s,transform .5s,box-shadow .5s}.rhx .ap-s.on .ap-dot{background:var(--tl);border-color:var(--tl);color:#fff;transform:scale(1.08);box-shadow:0 0 0 8px #247c871f}.rhx .ap-s .h3{transition:color .4s}.rhx .ap-s p{font-size:15px;opacity:.55;transition:opacity .5s}.rhx .ap-s.on p{opacity:1}.rhx .ap-s:hover .ap-dot{transform:scale(1.12)}.rhx .cta{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .cta:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.25) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(120deg,#000,transparent 50%);mask-image:linear-gradient(120deg,#000,transparent 50%)}.rhx .cta-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .cta .lead{margin-bottom:32px}.rhx .cta .hbtns{margin-bottom:10px}.rhx .cf{background:#fff;border-radius:28px;padding:clamp(24px,3vw,40px);box-shadow:0 40px 80px -40px #0009;color:var(--tx)}.rhx .cf .h3{font-size:24px;margin-bottom:6px}.rhx .cf .sub{font-size:14.5px;margin:0 0 24px;color:#5b6878}.rhx .cf-g{display:grid;grid-template-columns:1fr 1fr;gap:16px}.rhx .ff{position:relative;display:block}.rhx .ff.w{grid-column:1/-1}.rhx .ff input,.rhx .ff select,.rhx .ff textarea{display:block;width:100%;font:inherit;font-size:15px;color:var(--nv);background:#fff;border:1.5px solid #D7E0E7;border-radius:14px;padding:24px 16px 10px;height:auto;min-height:58px;line-height:1.4;box-shadow:none;outline:0;transition:border-color .25s,box-shadow .25s;-webkit-appearance:none;appearance:none;margin:0}.rhx .ff textarea{resize:vertical;min-height:110px}.rhx .ff select{padding-right:40px;cursor:pointer}.rhx .ff.sel:after{content:"";position:absolute;right:18px;top:26px;width:8px;height:8px;border-right:2px solid var(--tl);border-bottom:2px solid var(--tl);transform:rotate(45deg);pointer-events:none}.rhx .ff input:focus,.rhx .ff select:focus,.rhx .ff textarea:focus{border-color:var(--tl);box-shadow:0 0 0 4px #247c871f}.rhx .ff .fl{position:absolute;left:17px;top:18px;font-size:15px;color:#7a8796;pointer-events:none;transition:top .2s,font-size .2s,color .2s;font-weight:500}.rhx .ff .fl i{font-style:normal;color:var(--tl)}.rhx .ff input:focus+.fl,.rhx .ff input:not(:placeholder-shown)+.fl,.rhx .ff textarea:focus+.fl,.rhx .ff textarea:not(:placeholder-shown)+.fl,.rhx .ff select+.fl{top:8px;font-size:11.5px;font-weight:700;color:var(--tl);letter-spacing:.04em}.rhx button.cf-btn{margin-top:20px;width:100%;justify-content:center;display:flex;align-items:center;gap:12px;padding:18px 24px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:16px;transition:background .3s,transform .3s}.rhx button.cf-btn:hover,.rhx button.cf-btn:focus{background:var(--td);color:#fff;transform:translateY(-2px)}.rhx button.cf-btn .ico{width:18px;height:18px;transition:transform .3s}.rhx button.cf-btn:hover .ico{transform:translate(5px)}.rhx .cf-note{font-size:12.5px;color:#7a8796;margin-top:12px;text-align:center}.rhx .ft{background:var(--dk);color:#9fb0c1;padding:72px 0 28px;font-size:15px}.rhx .ft-g{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px}.rhx .ft-logo{display:inline-block;background:#fff;border-radius:16px;padding:10px 14px;margin-bottom:18px}.rhx .ft-logo img{height:62px;width:auto}.rhx .ft b.t{display:block;color:#fff;font-size:15px;margin-bottom:16px}.rhx .ft-g a{display:block;padding:4px 0;transition:color .25s,transform .25s}.rhx .ft-g a:hover{color:var(--tlt);transform:translate(4px)}.rhx .ft-b{display:flex;justify-content:space-between;align-items:center;gap:20px;border-top:1px solid rgba(255,255,255,.1);margin-top:48px;padding-top:24px;font-size:13.5px}.rhx button.top{position:relative;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff0f;transition:background .3s}.rhx button.top:hover,.rhx button.top:focus{background:var(--tl);color:#fff}.rhx button.top svg.rg{position:absolute;inset:0;width:52px;height:52px;transform:rotate(-90deg)}.rhx button.top svg.rg circle{fill:none;stroke:var(--tlt);stroke-width:2;stroke-dasharray:150.8;stroke-dashoffset:calc(150.8 - 150.8 * var(--sp, 0))}.rhx button.top .ico{width:20px;height:20px}@keyframes rhxFill{to{transform:scaleX(1)}}@keyframes rhxMq{to{transform:translate(-50%)}}@keyframes rhxBob{0%,to{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes rhxSpin{to{transform:rotate(360deg)}}@keyframes rhxPulse{0%{box-shadow:0 0 #6fc3cc99}80%,to{box-shadow:0 0 0 10px #6fc3cc00}}@keyframes rhxRing{0%{transform:scale(1);opacity:.9}to{transform:scale(1.9);opacity:0}}@keyframes rhxDrift{to{transform:translate(26px,26px)}}@media(max-width:1100px){.rhx .nav>a,.rhx .nav .dd>button.ddb{padding:10px 9px;font-size:14px}.rhx .nav>a.hcta{display:none}}@media(max-width:960px){.rhx .util .u-r span{display:none}.rhx button.burger{display:block}.rhx .bar .wrap{height:74px}.rhx .logo img{height:54px}.rhx .nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 22px;box-shadow:0 24px 40px -20px #0b1d3359;border-top:1px solid var(--ln);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transition:max-height .45s,opacity .3s,visibility 0s .45s;margin:0}.rhx .hx.open .nav{max-height:calc(100vh - 80px);overflow-y:auto;opacity:1;visibility:visible;transition:max-height .45s,opacity .3s}.rhx .nav>a,.rhx .nav .dd>button.ddb{width:100%;padding:15px 4px;font-size:16px;border-bottom:1px solid var(--ln);border-radius:0;justify-content:space-between}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{display:none}.rhx .mm{position:static;width:auto;transform:none;opacity:1;visibility:visible;box-shadow:none;border:0;grid-template-columns:1fr;padding:0;max-height:0;overflow:hidden;transition:max-height .4s;border-radius:0}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{transform:none}.rhx .dd.op .mm{max-height:520px;padding:6px 0}.rhx .dd:not(.op):hover .ddb .ico{transform:none}.rhx .nav>a.hcta{display:inline-flex;justify-content:center;margin:18px 0 0;border-bottom:0;padding:15px 24px}.rhx .hero-in{grid-template-columns:1fr;gap:34px}.rhx .h-media{order:-1;aspect-ratio:16/11;min-height:0}.rhx .fc1{left:12px;bottom:14px}.rhx .fc2,.rhx .h-ring{display:none}.rhx .ab,.rhx .why-g,.rhx .ld,.rhx .cta-g,.rhx .fac-g,.rhx .ww-hd{grid-template-columns:1fr}.rhx .ld-ph{order:-1;max-width:360px}.rhx .sv{grid-template-columns:1fr}.rhx .sv-tabs{flex-direction:row;overflow-x:auto;border-left:0;gap:8px;scrollbar-width:none;padding-bottom:4px;margin:0 -20px;padding-left:20px;padding-right:20px}.rhx .sv-tabs::-webkit-scrollbar{display:none}.rhx .sv-ind{display:none}.rhx button.sv-tab{flex:none;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln);white-space:nowrap}.rhx button.sv-tab.on{padding-left:18px;background:var(--nv);color:#fff;border-color:var(--nv)}.rhx button.sv-tab.on .nm{color:var(--tlt)}.rhx button.sv-tab .ico{display:none}.rhx .ex{flex-direction:column;height:auto}.rhx .ex-p,.rhx .ex-p.on{flex:none;height:200px}.rhx .ex-p img{opacity:1}.rhx .ex-p .ex-c .go{opacity:1;transform:none;width:40px;height:40px}.rhx .ex-p:not(.on) .ex-c b{font-size:18px}.rhx .wf{grid-template-columns:1fr 1fr}.rhx .ap{grid-template-columns:1fr;gap:0;padding-left:0}.rhx .ap-line{inset:10px auto 10px 31px;width:2px;height:auto}.rhx .ap-fill{transform-origin:top;transform:scaleY(var(--p, 0))}.rhx .ap-s{display:grid;grid-template-columns:64px 1fr;column-gap:20px;text-align:left;padding:0 0 28px}.rhx .ap-dot{grid-row:1/3;margin:0}.rhx .ap-s .h3{align-self:end;margin-top:6px}.rhx .gm-g{grid-template-columns:1fr}.rhx .gmc{min-height:0}.rhx .bl-top{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr 1fr}.rhx .ac-hd{grid-template-columns:1fr;gap:14px}.rhx .ac-tabs{display:flex;overflow-x:auto;scrollbar-width:none;margin:0 -20px 18px;padding:4px 20px 12px;scroll-padding-inline:20px;scroll-snap-type:x proximity}.rhx .ac-tabs::-webkit-scrollbar{display:none}.rhx button.ac-tab{flex:none;min-width:220px;scroll-snap-align:start}.rhx button.ac-tab.on{transform:none}.rhx button.ac-tab.on:after{display:none}.rhx .ac-p{grid-template-columns:1fr}.rhx .ac-im{min-height:0;aspect-ratio:16/9}.rhx .stats{grid-template-columns:1fr 1fr}.rhx .st:nth-child(2){border-right:0}.rhx .st:nth-child(-n+2){border-bottom:1px solid var(--ln)}.rhx .ft-g{grid-template-columns:1fr 1fr}}@media(max-width:600px){.rhx .util{display:none}.rhx .ht{font-size:34px}.rhx .h-tabs{gap:10px}.rhx button.h-tab span{display:none}.rhx .h-ctrl{gap:16px}.rhx .h-arr .cnt{display:none}.rhx button.ar{width:46px;height:46px}.rhx .fcard{max-width:240px;padding:10px 14px 10px 10px}.rhx .fcard .fi{width:38px;height:38px}.rhx .hbtns .btn{flex:1 1 100%;justify-content:center}.rhx .st{padding:28px 18px}.rhx .sti{width:48px;height:48px;margin-bottom:16px}.rhx .sti .ico{width:22px;height:22px}.rhx .ab-media{padding-bottom:60px}.rhx .ab-badge{left:12px;bottom:12px;max-width:200px}.rhx .wf{grid-template-columns:1fr}.rhx .ld-tag{left:8px;bottom:16px}.rhx .ld-fr{transform:translate(12px,12px)}.rhx .fbox{padding:22px}.rhx .fx li{flex-direction:column;align-items:flex-start;gap:8px}.rhx .cf-g{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr;gap:0}.rhx .bc{display:grid;grid-template-columns:120px minmax(0,1fr);gap:16px;align-items:center;border:0;border-bottom:1px solid var(--ln);border-radius:0;padding:16px 0;background:none}.rhx .bc:hover{transform:none;box-shadow:none}.rhx .bc .im{border-radius:10px}.rhx .bc .tx{padding:0}.rhx .bc .h3,.rhx .br .h3{font-size:15px;margin:4px 0 0}.rhx .bc .lnk{display:none}.rhx .br{grid-template-columns:120px minmax(0,1fr);gap:16px;padding:16px 0}.rhx .br .im{border-radius:10px}.rhx .lc{font-size:11px}.rhx button.ac-tab{min-width:200px;padding:12px 14px}.rhx button.ac-tab b{font-size:17px}.rhx .ac-tb{width:40px;height:40px}.rhx .ac-b ul{grid-template-columns:1fr}.rhx .ac-b .btn{width:100%;justify-content:center}.rhx .ac-bd{left:16px;bottom:14px;width:96px}.rhx .sv-b{padding:42px 22px 26px}.rhx .ft-g{grid-template-columns:1fr}.rhx .ft-b{flex-direction:column-reverse;align-items:flex-start}}@media(prefers-reduced-motion:reduce){.rhx *,.rhx *:before,.rhx *:after{animation:none!important;transition-duration:.01s!important;transition-delay:0s!important}.rhx.js [data-r]{opacity:1;transform:none;clip-path:none}.rhx.js .words .w{color:var(--nv)}.rhx.js .chips li{opacity:1;transform:none}}.rhx .sp-hero{position:relative;background:var(--dk);color:#c3d0dc;padding:clamp(40px,5vw,64px) 0 clamp(64px,8vw,110px);overflow:hidden}.rhx .sp-hero:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.22) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(115deg,#000,transparent 55%);mask-image:linear-gradient(115deg,#000,transparent 55%)}.rhx .sp-crumb{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:10px;font-size:13.5px;font-weight:600;color:#8fa3b7;margin-bottom:clamp(28px,4vw,48px)}.rhx .sp-crumb a:hover{color:var(--tlt)}.rhx .sp-crumb .ico{width:14px;height:14px;opacity:.6}.rhx .sp-crumb span[aria-current]{color:#fff}.rhx .sp-hero-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.02fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .sp-hero .ht{font-size:clamp(36px,4.4vw,58px)}.rhx .sp-media{position:relative;padding:0 0 56px 56px}.rhx .sp-m1{border-radius:28px;overflow:hidden;aspect-ratio:5/4;box-shadow:0 40px 80px -40px #000000b3}.rhx .sp-m1 img,.rhx .sp-m2 img{width:100%;height:100%;object-fit:cover}.rhx .sp-m1 img{transform:scale(1.06);transition:transform 1.6s cubic-bezier(.2,.7,.2,1)}.rhx .sp-m1.in img,.rhx:not(.js) .sp-m1 img{transform:scale(1)}.rhx .sp-m2{position:absolute;left:0;bottom:0;width:42%;aspect-ratio:1/1;border-radius:22px;overflow:hidden;border:6px solid var(--dk);box-shadow:0 30px 60px -30px #000000b3}.rhx .sp-fc{position:absolute;right:-14px;top:34px;display:flex;align-items:center;gap:12px;background:#fff;color:var(--tx);border-radius:18px;padding:12px 18px 12px 12px;font-size:13px;line-height:1.4;max-width:250px;box-shadow:0 24px 50px -20px #00000080;animation:rhxBob 6s ease-in-out infinite}.rhx .sp-fc b{display:block;color:var(--nv);font-size:14px}.rhx .sp-fc .fi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none}.rhx .sp-sub{position:sticky;top:var(--hh, 70px);z-index:50;background:#fffffff5;-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid var(--ln)}.rhx .sp-sub .wrap{display:flex;align-items:center;gap:18px}.rhx .sp-sub-l{display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;flex:1;min-width:0}.rhx .sp-sub-l::-webkit-scrollbar{display:none}.rhx .sp-sub-l a{position:relative;flex:none;padding:18px 14px;font-size:14px;font-weight:700;color:#6b7a8a;white-space:nowrap;transition:color .25s}.rhx .sp-sub-l a:after{content:"";position:absolute;left:14px;right:14px;bottom:-1px;height:3px;border-radius:3px 3px 0 0;background:var(--tl);transform:scaleX(0);transition:transform .35s}.rhx .sp-sub-l a:hover,.rhx .sp-sub-l a.on{color:var(--nv)}.rhx .sp-sub-l a.on:after{transform:scaleX(1)}.rhx .sp-sub .btn{padding:11px 20px;font-size:14px;flex:none}.rhx .sp-ov{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .sp-ov-im{position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/4.4}.rhx .sp-ov-im img{width:100%;height:115%;object-fit:cover;margin-top:-7%}.rhx .sp-ov-q{position:absolute;left:20px;right:20px;bottom:20px;background:#0b1d33db;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);color:#e2eaf1;border-radius:20px;padding:20px 22px;font-size:15px;line-height:1.55}.rhx .sp-ov-q b{display:block;color:#fff;font-size:16px;margin-bottom:4px}.rhx .sp-ov p.sm{margin-bottom:18px}.rhx .sp-pts{display:grid;gap:14px;margin:30px 0 34px}.rhx .sp-pt{display:flex;gap:16px;align-items:flex-start;padding:18px 20px;border:1px solid var(--ln);border-radius:18px;background:#fff;transition:border-color .3s,box-shadow .3s,transform .3s}.rhx .sp-pt:hover{border-color:#247c8759;box-shadow:0 20px 40px -26px #0b1d3359;transform:translate(4px)}.rhx .sp-pt .pi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:background .3s,color .3s}.rhx .sp-pt:hover .pi{background:var(--tl);color:#fff}.rhx .sp-pt b{display:block;color:var(--nv);font-size:16px;margin-bottom:2px}.rhx .sp-pt span.t{font-size:14.5px;line-height:1.55}.rhx .sp-gr{background:var(--gr)}.rhx .sp-hd{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px 60px;align-items:end;margin-bottom:52px}.rhx .sp-hd .h2{margin:0}.rhx .sp-x{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.5fr);gap:28px;align-items:start}.rhx .sp-xl{display:flex;flex-direction:column;gap:6px;position:sticky;top:calc(var(--hh, 70px) + 80px)}.rhx button.sp-xt{display:flex;align-items:center;gap:14px;width:100%;padding:16px 18px;border-radius:16px;font-size:15.5px;font-weight:700;color:var(--nv);line-height:1.35;transition:background .3s,color .3s,box-shadow .3s}.rhx button.sp-xt .nm{font-size:12px;font-weight:800;color:#a3b1be;letter-spacing:.06em;width:22px;flex:none;transition:color .3s}.rhx button.sp-xt .ico{width:18px;height:18px;margin-left:auto;opacity:0;transform:translate(-8px);transition:.3s}.rhx button.sp-xt:hover{background:#fff}.rhx button.sp-xt.on{background:var(--nv);color:#fff;box-shadow:0 20px 40px -22px #0b1d3399}.rhx button.sp-xt.on .nm{color:var(--tlt)}.rhx button.sp-xt.on .ico,.rhx button.sp-xt:hover .ico{opacity:1;transform:none}.rhx .sp-xps{position:relative;display:grid}.rhx .sp-xp{grid-area:1/1;background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 30px 60px -40px #0b1d3359;opacity:0;visibility:hidden;transform:translateY(14px);transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1),visibility 0s .45s}.rhx .sp-xp:not(.on){position:absolute;left:0;right:0;top:0}.rhx .sp-xp.on{opacity:1;visibility:visible;transform:none;transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xim{position:relative;aspect-ratio:16/8;overflow:hidden}.rhx .sp-xim img{width:100%;height:100%;object-fit:cover;transform:scale(1.08);transition:transform 1.4s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xp.on .sp-xim img{transform:scale(1)}.rhx .sp-xim .k{position:absolute;left:20px;top:20px;background:#0b1d33cc;color:#fff;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:8px 14px;border-radius:999px}.rhx .sp-xb{padding:clamp(24px,3vw,40px)}.rhx .sp-xb>p{margin-bottom:22px}.rhx .sp-xb ul{display:grid;grid-template-columns:1fr 1fr;gap:12px 26px;margin-bottom:8px}.rhx .sp-xb li,.rhx .sp-for li{display:flex;gap:10px;font-size:15px;line-height:1.5}.rhx .sp-xb li .ico,.rhx .sp-for li .ico{width:18px;height:18px;color:var(--tl);stroke-width:2.4;margin-top:2px}.rhx .sp-std{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .sp-std .lead{color:#c3d0dc}.rhx .sp-std-g{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:stretch}.rhx .sp-grp+.sp-grp{margin-top:30px}.rhx .sp-grp h3{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:14px}.rhx .sp-chips{display:flex;flex-wrap:wrap;gap:10px}.rhx button.sp-sc{display:inline-flex;align-items:center;gap:10px;padding:10px 16px 10px 10px;border-radius:999px;background:#ffffff0d;border:1px solid rgba(255,255,255,.14);color:#e2eaf1;font-size:14px;font-weight:600;transition:background .3s,border-color .3s,transform .3s}.rhx button.sp-sc b{display:inline-grid;place-items:center;min-width:46px;height:28px;padding:0 8px;border-radius:999px;background:#6fc3cc24;color:var(--tlt);font-size:12px;letter-spacing:.06em}.rhx button.sp-sc:hover{border-color:#6fc3cc99;transform:translateY(-2px)}.rhx button.sp-sc.on{background:var(--tl);border-color:var(--tl);color:#fff}.rhx button.sp-sc.on b{background:#fff3;color:#fff}.rhx .sp-sd{position:relative;background:#ffffff0a;border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:clamp(26px,3vw,40px);display:flex;flex-direction:column}.rhx .sp-sd .code{font-size:clamp(54px,6vw,84px);font-weight:800;line-height:1;letter-spacing:-.03em;color:transparent;-webkit-text-stroke:1.5px var(--tlt);margin-bottom:18px}.rhx .sp-sd .h3{color:#fff;font-size:24px}.rhx .sp-sd p{font-size:15.5px;margin-bottom:22px}.rhx .sp-sd .fx-in{animation:spIn .5s cubic-bezier(.2,.7,.2,1)}.rhx .sp-sd small{margin-top:auto;display:block;font-size:12.5px;line-height:1.55;color:#8fa3b7;border-top:1px solid rgba(255,255,255,.1);padding-top:16px}.rhx .sp-ck{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:start}.rhx .sp-ckl{display:grid;grid-template-columns:1fr 1fr;gap:12px}.rhx label.sp-ci{position:relative;display:flex;gap:14px;align-items:flex-start;padding:18px;background:#fff;border:1px solid var(--ln);border-radius:18px;cursor:pointer;font-size:14.5px;line-height:1.5;transition:border-color .3s,box-shadow .3s,background .3s}.rhx label.sp-ci:hover{border-color:#247c8766}.rhx label.sp-ci input{position:absolute;opacity:0;pointer-events:none}.rhx label.sp-ci .bx{width:24px;height:24px;border-radius:8px;border:2px solid #C9D5DD;display:grid;place-items:center;flex:none;color:#fff;transition:background .25s,border-color .25s}.rhx label.sp-ci .bx .ico{width:14px;height:14px;stroke-width:3;transform:scale(0);transition:transform .25s cubic-bezier(.3,1.6,.5,1)}.rhx label.sp-ci b{display:block;color:var(--nv);font-size:15px}.rhx label.sp-ci input:checked~.bx{background:var(--tl);border-color:var(--tl)}.rhx label.sp-ci input:checked~.bx .ico{transform:scale(1)}.rhx label.sp-ci:has(input:checked){border-color:var(--tl);box-shadow:0 16px 34px -24px #247c87b3}.rhx label.sp-ci input:focus-visible~.bx{outline:2px solid var(--tl);outline-offset:3px}.rhx .sp-res{position:sticky;top:calc(var(--hh, 70px) + 80px);background:var(--nv);color:#c3d0dc;border-radius:28px;padding:clamp(26px,3vw,38px);text-align:center}.rhx .sp-ring{position:relative;width:150px;height:150px;margin:0 auto 22px}.rhx .sp-ring svg{width:150px;height:150px;transform:rotate(-90deg)}.rhx .sp-ring circle{fill:none;stroke-width:8}.rhx .sp-ring .bg{stroke:#ffffff1a}.rhx .sp-ring .fg{stroke:var(--tlt);stroke-linecap:round;stroke-dasharray:402.1;stroke-dashoffset:calc(402.1 - 402.1 * var(--ck, 0));transition:stroke-dashoffset .7s cubic-bezier(.2,.7,.2,1)}.rhx .sp-ring .v{position:absolute;inset:0;display:grid;place-content:center;color:#fff;font-size:40px;font-weight:800;line-height:1}.rhx .sp-ring .v small{display:block;font-size:13px;font-weight:600;color:#8fa3b7;margin-top:6px}.rhx .sp-res .h3{color:#fff}.rhx .sp-res p{font-size:15px;margin-bottom:24px;min-height:4.6em}.rhx .sp-res .btn{width:100%;justify-content:center}.rhx .sp-res small{display:block;margin-top:16px;font-size:12px;color:#8fa3b7}.rhx .sp-for{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx .sp-fcd{position:relative;border:1px solid var(--ln);border-radius:24px;padding:28px 24px;background:#fff;overflow:hidden;transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s,border-color .4s}.rhx .sp-fcd:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .5s cubic-bezier(.7,0,.2,1)}.rhx .sp-fcd:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366;border-color:transparent}.rhx .sp-fcd:hover:before{transform:scaleX(1)}.rhx .sp-fcd .pi{width:52px;height:52px;border-radius:14px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;margin-bottom:20px;transition:background .3s,color .3s}.rhx .sp-fcd:hover .pi{background:var(--nv);color:#fff}.rhx .sp-fcd .h3{font-size:18px}.rhx .sp-fcd p{font-size:14.5px;line-height:1.6}.rhx .sp-rel{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx a.sp-rc{display:flex;flex-direction:column;background:#fff;border-radius:24px;padding:26px 24px 24px;border:1px solid var(--ln);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}.rhx a.sp-rc:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366}.rhx .sp-rc .bd{width:76px;height:76px;border-radius:50%;background:var(--gr);display:grid;place-items:center;margin-bottom:20px;transition:transform .5s cubic-bezier(.3,1.4,.5,1)}.rhx a.sp-rc:hover .bd{transform:rotate(-8deg) scale(1.06)}.rhx .sp-rc .bd img{width:58px;height:58px;object-fit:contain}.rhx .sp-rc b.k{font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:6px}.rhx .sp-rc .h3{font-size:18px}.rhx .sp-rc p{font-size:14.5px;line-height:1.6;margin-bottom:18px}.rhx .sp-rc .lnk{margin-top:auto;font-size:14px}.rhx a.sp-rc:hover .lnk .ico{transform:translate(5px)}.rhx .sp-faq-g{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.4fr);gap:clamp(32px,5vw,80px);align-items:start}.rhx .sp-faq details{border-bottom:1px solid var(--ln)}.rhx .sp-faq details:first-child{border-top:1px solid var(--ln)}.rhx .sp-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 0;cursor:pointer;font-size:17px;font-weight:700;color:var(--nv);transition:color .25s}.rhx .sp-faq summary::-webkit-details-marker{display:none}.rhx .sp-faq summary:hover{color:var(--tl)}.rhx .sp-faq summary .pm{position:relative;width:34px;height:34px;border-radius:50%;background:var(--gr);flex:none;transition:background .3s,transform .4s}.rhx .sp-faq summary .pm:before,.rhx .sp-faq summary .pm:after{content:"";position:absolute;left:50%;top:50%;width:12px;height:2px;margin:-1px 0 0 -6px;background:var(--nv);border-radius:2px;transition:transform .35s,background .3s}.rhx .sp-faq summary .pm:after{transform:rotate(90deg)}.rhx .sp-faq details[open] summary .pm{background:var(--tl);transform:rotate(180deg)}.rhx .sp-faq details[open] summary .pm:before,.rhx .sp-faq details[open] summary .pm:after{background:#fff}.rhx .sp-faq details[open] summary .pm:after{transform:rotate(0)}.rhx .sp-faq .ans{padding:0 54px 24px 0;font-size:15.5px;animation:spIn .45s cubic-bezier(.2,.7,.2,1)}.rhx .sp-note{margin-top:28px;font-size:13px;line-height:1.6;color:#6b7a8a;padding:16px 20px;background:var(--gr);border-radius:14px}.rhx .mm a.cur{background:var(--gr)}.rhx .mm a.cur span.mi{background:var(--tl);color:#fff}@keyframes spIn{0%{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}@media(max-width:1100px){.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr 1fr}}@media(max-width:960px){.rhx .sp-hero-g,.rhx .sp-ov,.rhx .sp-hd,.rhx .sp-x,.rhx .sp-std-g,.rhx .sp-ck,.rhx .sp-faq-g{grid-template-columns:1fr}.rhx .sp-media{padding:0 0 40px 40px;max-width:640px}.rhx .sp-fc{right:8px;top:18px}.rhx .sp-ov-im{aspect-ratio:4/3}.rhx .sp-xl{position:static;flex-direction:row;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:0 20px 4px;gap:8px}.rhx .sp-xl::-webkit-scrollbar{display:none}.rhx button.sp-xt{width:auto;flex:none;white-space:nowrap;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln)}.rhx button.sp-xt.on{border-color:var(--nv)}.rhx button.sp-xt .ico{display:none}.rhx button.sp-xt .nm{width:auto}.rhx .sp-res{position:static}}@media(max-width:600px){.rhx .sp-hero .ht{font-size:34px}.rhx .sp-media{padding:0 0 34px 28px}.rhx .sp-fc{display:none}.rhx .sp-xim{aspect-ratio:16/10}.rhx .sp-xb ul,.rhx .sp-ckl,.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr}.rhx .sp-faq summary{font-size:16px}.rhx .sp-chips{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:2px 20px 6px}.rhx .sp-chips::-webkit-scrollbar{display:none}.rhx button.sp-sc{flex:none;white-space:nowrap}.rhx .sp-sd .code{font-size:54px}.rhx .sp-faq .ans{padding-right:0}.rhx .sp-ov-q{left:12px;right:12px;bottom:12px;padding:16px}}.rhx .sp-std-ph{position:relative;isolation:isolate}.rhx .sp-std-ph .sp-bgim{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.12;z-index:-1;filter:grayscale(.4)}.rhx .sp-std-ph .wrap{position:relative}.rhx .sp-rc .bd .ico{width:30px;height:30px;color:var(--tl)}.rhx a.sp-rc:hover .bd{background:#eaf3f4}.rhx .cf-st{margin:14px 0 0;padding:12px 16px;border-radius:14px;background:#eaf3f4;color:#1b6169;font-size:14.5px;line-height:1.5;font-weight:600}.rhx .cf-st.ok{background:#e7f5ec;color:#1e6b3a}.rhx .cf-st.err{background:#fdecec;color:#9b1c1c}.rhx form.sending [type=submit]{opacity:.7;cursor:progress}.rhx .ab-f{margin:0;width:100%;height:100%}.rhx .ab-wf{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.rhx .ab-wi{display:flex;flex-direction:column;gap:14px;padding:26px 24px;border-radius:22px;background:#ffffff0d;border:1px solid rgba(255,255,255,.12);font-size:15px;line-height:1.6;color:#c3d0dc}.rhx .ab-wi b{display:block;color:#fff;font-size:17px;line-height:1.3;margin-bottom:6px}.rhx .ab-wi .pi{display:grid;place-items:center;width:50px;height:50px;border-radius:16px;background:#6fc3cc24;color:var(--tlt)}.rhx .ab-wi .pi .ico{width:24px;height:24px}.rhx .ab-ld{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .ab-ldp{position:relative}.rhx .ab-ldi{margin:0;border-radius:30px;aspect-ratio:1077/1461;max-height:640px;width:100%}.rhx .ab-ldt{position:absolute;right:-18px;bottom:32px;padding:16px 20px;border-radius:18px;background:#fff;box-shadow:0 24px 50px -24px #0b1d3373;font-size:13px;color:var(--tx)}.rhx .ab-ldt b{display:block;color:var(--nv);font-size:15px}.rhx .ab-ldn{margin:6px 0 18px;padding-left:16px;border-left:3px solid var(--tl)}.rhx .ab-ldn b{display:block;font-size:19px;color:var(--nv)}.rhx .ab-ldn em{font-style:normal;font-size:14px;color:var(--tl);font-weight:700}.rhx .ab-cr{display:flex;gap:8px;margin:22px 0 30px}.rhx .ab-cr span{padding:7px 16px;border-radius:999px;background:#eaf3f4;color:var(--td);font-weight:800;font-size:13px;letter-spacing:.06em}.rhx .ab-mks{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.rhx .ab-mk{position:relative;padding:30px 28px;border-radius:24px;background:#fff;border:1px solid var(--ln)}.rhx .ab-mk .no{display:block;font-size:44px;font-weight:800;line-height:1;color:transparent;-webkit-text-stroke:1.4px var(--tl);margin-bottom:18px}.rhx .ab-wws{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:28px}.rhx .ab-wws b{color:var(--nv);margin-right:6px}.rhx .ab-ww{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border-radius:999px;background:#fff;border:1px solid var(--ln);font-size:14px;font-weight:600;color:var(--nv)}.rhx .ab-ww .ico{width:17px;height:17px;color:var(--tl)}.rhx .ab-svs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.rhx a.ab-sv{display:flex;align-items:center;gap:14px;padding:16px 20px 16px 16px;border-radius:18px;border:1px solid var(--ln);background:#fff;color:var(--nv);font-size:16px;transition:border-color .3s,transform .3s,box-shadow .3s}.rhx a.ab-sv .pi{flex:none;display:grid;place-items:center;width:46px;height:46px;border-radius:14px;background:#eaf3f4;color:var(--tl)}.rhx a.ab-sv .pi .ico{width:22px;height:22px}.rhx a.ab-sv .k{font-size:12px;font-weight:800;color:var(--tl);letter-spacing:.08em}.rhx a.ab-sv b{flex:1;line-height:1.35}.rhx a.ab-sv>.ico{width:18px;height:18px;color:var(--tl);transition:transform .3s}.rhx a.ab-sv:hover{border-color:var(--tl);transform:translateY(-3px);box-shadow:0 18px 40px -26px #0b1d3380}.rhx a.ab-sv:hover>.ico{transform:translate(4px)}@media(max-width:1100px){.rhx .ab-wf{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:960px){.rhx .ab-ld,.rhx .ab-mks,.rhx .ab-svs{grid-template-columns:1fr}.rhx .ab-ldp{max-width:460px}.rhx .ab-ldt{right:12px}}@media(max-width:600px){.rhx .ab-wf{grid-template-columns:1fr}}.rhx .ph-c{position:relative;overflow:hidden;isolation:isolate;background:var(--nv)}.rhx .ph-c:before{content:"";position:absolute;inset:-24px;background:var(--bgi) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .ph-c img{position:relative;width:100%;height:100%;object-fit:contain!important;object-position:center!important;transform:none!important}.rhx .in-lt{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:14px}.rhx .in-mks{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.rhx .in-mk{position:relative;padding:30px 28px;border-radius:24px;background:#fff;border:1px solid var(--ln);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}.rhx .in-mk:hover{transform:translateY(-5px);box-shadow:0 30px 50px -30px #0b1d3366}.rhx .in-mk .no{display:block;font-size:44px;font-weight:800;line-height:1;color:transparent;-webkit-text-stroke:1.4px var(--tl);margin-bottom:18px}.rhx .in-mk p{font-size:15px;line-height:1.6}@media(max-width:960px){.rhx .in-mks{grid-template-columns:1fr}}.rhx .ct-cards{display:grid;gap:12px;align-self:center}.rhx .ct-c{display:flex;align-items:center;gap:16px;padding:18px 20px;border-radius:20px;background:#ffffff0d;border:1px solid rgba(255,255,255,.12);color:#fff;font-size:16px;line-height:1.35;transition:background .3s,border-color .3s,transform .35s cubic-bezier(.2,.7,.2,1)}.rhx .ct-c>span:nth-child(2){flex:1;min-width:0}.rhx .ct-c small{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tlt);margin-bottom:4px}.rhx .ct-c b{font-weight:700}.rhx .ct-c .pi{flex:none;display:grid;place-items:center;width:50px;height:50px;border-radius:16px;background:#6fc3cc24;color:var(--tlt)}.rhx .ct-c:hover{background:#ffffff14;border-color:#6fc3cc66}.rhx a.ct-em{font-size:clamp(17px,1.6vw,20px);font-weight:800;color:#fff;overflow-wrap:anywhere}.rhx a.ct-em:hover{color:var(--tlt)}.rhx button.ct-cp{display:inline-flex;align-items:center;gap:6px;padding:9px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.22);font-size:13px;font-weight:700;color:#dce5ee;transition:background .3s,color .3s,border-color .3s}.rhx button.ct-cp em{font-style:normal}.rhx button.ct-cp .ico{width:16px;height:16px}.rhx button.ct-cp:hover,.rhx button.ct-cp.ok{background:var(--tl);border-color:var(--tl);color:#fff}.rhx .ct-c svg.brand{width:18px;height:18px;fill:currentColor;flex:none}.rhx a.ct-wa,.rhx a.ct-li{flex:none;display:inline-flex;align-items:center;gap:8px;height:40px;padding:0 14px;border-radius:999px;border:1px solid rgba(255,255,255,.22);color:#fff;font-size:13.5px;font-weight:700;transition:background .3s,border-color .3s,color .3s}.rhx a.ct-wa em{font-style:normal}.rhx a.ct-wa:hover{background:#25d366;border-color:#25d366;color:#0b1d33}.rhx a.ct-li{width:40px;padding:0;justify-content:center;border-radius:12px}.rhx a.ct-li:hover{background:#0a66c2;border-color:#0a66c2;color:#fff}.rhx a.ct-go{color:#fff}.rhx a.ct-go>.ico{width:20px;height:20px;color:var(--tlt);transition:transform .3s}.rhx a.ct-go:hover{color:#fff;transform:translateY(-2px)}.rhx a.ct-go:hover>.ico{transform:translate(4px)}.rhx .ct-g{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.2fr);gap:clamp(36px,5vw,80px);align-items:start}.rhx .ct-side{position:sticky;top:calc(var(--hh, 70px) + 30px)}.rhx .ct-ph{margin:28px 0 0;border-radius:24px;aspect-ratio:4/3}.rhx .ct-steps{list-style:none;margin:0 0 30px;padding:0;display:grid;gap:4px}.rhx .ct-steps li{position:relative;display:flex;gap:16px;padding:0 0 18px;font-size:15px;line-height:1.55}.rhx .ct-steps li:not(:last-child):before{content:"";position:absolute;left:21px;top:46px;bottom:2px;width:2px;background:var(--ln)}.rhx .ct-steps .n{flex:none;display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:#eaf3f4;color:var(--tl);font-weight:800;font-size:14px}.rhx .ct-steps b{display:block;color:var(--nv);font-size:16px}.rhx .ct-dir{display:flex;align-items:center;gap:14px;padding:18px 20px;border-radius:20px;background:var(--gr);font-size:15px;line-height:1.5}.rhx .ct-dir .pi{flex:none;display:grid;place-items:center;width:46px;height:46px;border-radius:14px;background:#fff;color:var(--tl)}.rhx .ct-dir a{color:var(--tl);font-weight:800;white-space:nowrap}.rhx .ct-dir a:hover{color:var(--nv)}.rhx .cf.ct-f{border:1px solid var(--ln);box-shadow:0 40px 80px -50px #0b1d3373}.rhx .ct-f .sub i{font-style:normal;color:var(--tl)}.rhx .ct-hp{position:absolute!important;left:-9999px;width:1px;height:1px;overflow:hidden}.rhx .ct-ok{grid-column:1/-1;display:flex;align-items:flex-start;gap:12px;font-size:14px;line-height:1.5;color:#5b6878;cursor:pointer}.rhx .ct-ok i{font-style:normal;color:var(--tl)}.rhx .ct-ok input{position:absolute;opacity:0;width:1px;height:1px}.rhx .ct-ok .bx{flex:none;display:grid;place-items:center;width:24px;height:24px;border-radius:8px;border:1.5px solid #C9D5DD;color:transparent;margin-top:1px;transition:background .25s,border-color .25s,color .25s}.rhx .ct-ok .bx .ico{width:15px;height:15px;stroke-width:3}.rhx .ct-ok input:checked+.bx{background:var(--tl);border-color:var(--tl);color:#fff}.rhx .ct-ok input:focus-visible+.bx{box-shadow:0 0 0 4px #247c8733}.rhx .ct-f .cf-st{margin:0 0 18px}.rhx .ct-f .cf-btn+.cf-st{margin:14px 0 0}@media(max-width:960px){.rhx .ct-g{grid-template-columns:1fr}.rhx .ct-side{position:static}}@media(max-width:600px){.rhx a.ct-em{font-size:16px}.rhx button.ct-cp{padding:9px}.rhx button.ct-cp em,.rhx a.ct-wa em{display:none}.rhx a.ct-wa{width:40px;padding:0;justify-content:center}.rhx .ct-c{padding:14px 16px;gap:12px}.rhx .ct-c .pi{width:42px;height:42px}}
RHX_CSS;
	}
	}

	/** Minified JS. */
	if ( ! function_exists( 'radiant_contact_js' ) ) {
	function radiant_contact_js() {
		return <<<'RHX_JS'
var rhxT0=Date.now();function rhxSend(n,h){if(n.dataset.busy)return;var i=h.getAttribute("data-ajax"),o=h.getAttribute("data-to")||"",p=h.getAttribute("data-action")||"rhx_form",u=n.querySelector("[type=submit]"),d=n.querySelector(".cf-st");d||(d=document.createElement("p"),d.className="cf-st",d.setAttribute("role","status"),d.setAttribute("aria-live","polite"),(u&&u.parentNode===n?u:n.lastElementChild).insertAdjacentElement("afterend",d));function y(l,w){d.className="cf-st"+(w?" "+w:""),d.textContent=l}var x={ok:"Thank you. Your message has been sent and our team will follow up by email.",invalid:"Please enter your name and a valid email address.",limit:"You have sent several messages in a short time. Please try again in a few minutes"+(o?" or email us at "+o+".":"."),fail:"Sorry, your message could not be sent right now. Please try again"+(o?" or email us at "+o+".":".")};if(!i||!window.fetch||!window.FormData){y(x.fail,"err");return}if(n.checkValidity&&!n.checkValidity()){n.reportValidity&&n.reportValidity();return}n.dataset.busy="1",u&&(u.disabled=!0),n.classList.add("sending"),y("Sending your message\u2026");function S(l,w){var v=new FormData(n);return v.set("action",p),v.set("_rhx_nonce",l),v.set("rhx_e",String(Math.round((Date.now()-rhxT0)/1e3))),v.set("page_url",location.href.split("#")[0]),fetch(i,{method:"POST",body:v,credentials:"same-origin"}).then(function(a){return a.json().catch(function(){return{success:!1,data:{code:"fail"}}})}).then(function(a){var C=a&&a.data&&a.data.code;return!a.success&&C==="nonce"&&w?fetch(i+"?action="+p+"_nonce",{credentials:"same-origin"}).then(function(m){return m.json()}).then(function(m){return h.setAttribute("data-nonce",m.data.nonce),S(m.data.nonce,!1)}):a})}S(h.getAttribute("data-nonce")||"",!0).then(function(l){var w=l&&l.data&&l.data.code;l&&l.success?(n.reset(),Array.prototype.forEach.call(n.querySelectorAll("select"),function(v){var a=v.querySelector("option[selected]");a&&(v.value=a.value)}),y(x.ok,"ok")):y(x[w]||x.fail,"err")}).catch(function(){y(x.fail,"err")}).then(function(){delete n.dataset.busy,u&&(u.disabled=!1),n.classList.remove("sending")})}(function(){var n=document.getElementById("rhx");if(!n||n.dataset.ready)return;n.dataset.ready="1",n.classList.add("js");var h=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function i(e,t){return(t||n).querySelector(e)}function o(e,t){return Array.prototype.slice.call((t||n).querySelectorAll(e))}var p=document.getElementById("rhx-hd"),u=i("#sp-sub");function d(){return p?Math.max(0,p.getBoundingClientRect().bottom):0}function y(){n.style.setProperty("--hh",(p?Math.round(d()):70)+"px")}function x(e){var t=d()+(u&&e!==n&&e.id!=="sp-top"?u.offsetHeight:0),r=e.getBoundingClientRect().top+window.pageYOffset-t+1;window.scrollTo({top:r,behavior:h?"auto":"smooth"})}o('a[href^="#"]').forEach(function(e){e.addEventListener("click",function(t){var r=e.getAttribute("href");if(r==="#"){t.preventDefault(),S(),(e.closest(".nav")||e.closest(".ft"))&&x(n);return}var s=document.querySelector(r);s&&(t.preventDefault(),S(),x(s))})});function S(){if(p){p.classList.remove("open");var e=p.querySelector(".burger");e&&e.setAttribute("aria-expanded","false")}}function l(e){e.classList.add("in");var t=parseFloat(getComputedStyle(e).getPropertyValue("--d"))||0;setTimeout(function(){e.removeAttribute("data-r")},1300+t*1e3)}var w=o("[data-r]");if("IntersectionObserver"in window){var v=new IntersectionObserver(function(e){e.forEach(function(t){t.isIntersecting&&((t.target._rx||[t.target]).forEach(l),v.unobserve(t.target))})},{threshold:.14,rootMargin:"0px 0px -6% 0px"});w.forEach(function(e){var t=/^mask/.test(e.dataset.r||"")?e.parentNode:e;t._rx=t._rx||[],t._rx.push(e),v.observe(t)})}else w.forEach(l);var a=o(".sp-xt"),C=o(".sp-xp"),m=0,P;function R(e){if(e!==m){a[m].classList.remove("on"),a[m].setAttribute("aria-selected","false"),a[m].tabIndex=-1,C[m].classList.remove("on"),m=e,a[e].classList.add("on"),a[e].setAttribute("aria-selected","true"),a[e].tabIndex=0,C[e].classList.add("on");var t=a[e].parentNode;t.scrollWidth>t.clientWidth&&t.scrollTo({left:a[e].offsetLeft-20,behavior:h?"auto":"smooth"})}}a.forEach(function(e,t){e.addEventListener("click",function(){R(t)}),e.addEventListener("mouseenter",function(){window.innerWidth>960&&(clearTimeout(P),P=setTimeout(function(){R(t)},140))}),e.addEventListener("mouseleave",function(){clearTimeout(P)}),e.addEventListener("keydown",function(r){var s=r.key,c=null;(s==="ArrowDown"||s==="ArrowRight")&&(c=(t+1)%a.length),(s==="ArrowUp"||s==="ArrowLeft")&&(c=(t-1+a.length)%a.length),s==="Home"&&(c=0),s==="End"&&(c=a.length-1),c!==null&&(r.preventDefault(),R(c),a[c].focus())})});var O=o(".sp-sc"),A=i(".sp-sdi");O.forEach(function(e){function t(){e.classList.contains("on")||(O.forEach(function(r){r.classList.toggle("on",r===e),r.setAttribute("aria-pressed",r===e?"true":"false")}),i(".code",A).textContent=e.querySelector("b").textContent,i(".h3",A).textContent=e.dataset.n,i("p",A).textContent=e.dataset.t,A.classList.remove("fx-in"),A.offsetWidth,A.classList.add("fx-in"))}e.setAttribute("aria-pressed",e.classList.contains("on")?"true":"false"),e.addEventListener("click",t),e.addEventListener("mouseenter",function(){window.innerWidth>960&&t()})});var q=o(".sp-ci input"),b=i("#sp-res"),I=[["Getting started","A baseline gap assessment is usually the most practical first step. It shows where you stand and what to prioritize."],["Building foundations","Some foundations are in place. A structured gap assessment and roadmap can help focus the next phase of work."],["Gaining momentum","Good progress. Tracers and a focused mock survey can confirm readiness and highlight the remaining gaps."],["Approaching survey","Most areas are in place. Final readiness reviews, survey-day preparation and sustainment planning are the natural next steps."]];try{b&&b.dataset.m&&(I=JSON.parse(b.dataset.m))}catch{}function z(){var e=q.filter(function(r){return r.checked}).length;b.style.setProperty("--ck",(e/q.length).toFixed(3)),i(".sp-n",b).textContent=e;var t=I[e===0?0:e<=3?1:e<=6?2:3];i(".sp-rt",b).textContent=t[0],i(".sp-rp",b).textContent=t[1]}q.forEach(function(e){e.addEventListener("change",z)});var N=o(".sp-faq details");N.forEach(function(e){e.addEventListener("toggle",function(){e.open&&N.forEach(function(t){t!==e&&(t.open=!1)})})}),o(".ct-cp").forEach(function(e){e.addEventListener("click",function(){var t=e.getAttribute("data-copy"),r=e.querySelector("em");function s(){e.classList.add("ok"),r&&(r.textContent="Copied"),setTimeout(function(){e.classList.remove("ok"),r&&(r.textContent="Copy")},2e3)}if(navigator.clipboard&&navigator.clipboard.writeText)navigator.clipboard.writeText(t).then(s,function(){});else{var c=document.createElement("textarea");c.value=t,document.body.appendChild(c),c.select();try{document.execCommand("copy"),s()}catch{}c.remove()}})});var L=i("#rhx-form");try{var k=new URLSearchParams(location.search).get("service");k&&L&&(k=k.toLowerCase().replace(/[-_]+/g," "),Array.prototype.some.call(L.interest.options,function(e){if(e.value&&e.text.toLowerCase().indexOf(k)>-1)return L.interest.value=e.value,!0}))}catch{}L&&L.addEventListener("submit",function(e){e.preventDefault(),rhxSend(L,L)});var D=i("#rhx-ap"),W=o(".ap-s"),X=o("[data-px]"),T=o(".sp-sub-l a"),Y=T.map(function(e){return n.querySelector(e.getAttribute("href"))}),H=-1,F=!1;function G(){F=!1,y();var e=window.innerHeight,t=window.pageYOffset,r=n.getBoundingClientRect().top+t,s=n.offsetHeight,c=Math.min(Math.max((t-r)/(s-e),0),1);if(n.style.setProperty("--sp",c.toFixed(4)),D){var M=D.getBoundingClientRect(),_=Math.min(Math.max((e*.78-M.top)/(M.height*.9),0),1);h&&(_=M.top<e?1:0),D.style.setProperty("--p",_.toFixed(3)),W.forEach(function(f,g){f.classList.toggle("on",_>=g/(W.length-1)-.02)})}var U=d()+(u?u.offsetHeight:0)+e*.25,E=0;if(Y.forEach(function(f,g){f&&f.getBoundingClientRect().top<=U&&(E=g)}),E!==H){H=E,T.forEach(function(f,g){f.classList.toggle("on",g===E),g===E?f.setAttribute("aria-current","true"):f.removeAttribute("aria-current")});var B=T[E].parentNode;B.scrollWidth>B.clientWidth&&B.scrollTo({left:T[E].offsetLeft-20,behavior:h?"auto":"smooth"})}!h&&window.innerWidth>960&&X.forEach(function(f){var g=f.parentNode.getBoundingClientRect();if(!(g.bottom<0||g.top>e)){var $=g.top+g.height/2-e/2;f.style.transform="translate3d(0,"+($*-+f.dataset.px).toFixed(1)+"px,0)"}})}function V(){F||(F=!0,requestAnimationFrame(G))}window.addEventListener("scroll",V,{passive:!0}),window.addEventListener("resize",function(){y(),V()}),p&&"ResizeObserver"in window&&new ResizeObserver(y).observe(p),y(),G()})();
RHX_JS;
	}
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	if ( ! function_exists( 'radiant_contact_markup' ) ) {
	function radiant_contact_markup() {
		return <<<'RHX_HTML'
<div class="rhx" id="rhx">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="rx-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
<symbol id="rx-right" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>
<symbol id="rx-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
<symbol id="rx-up" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></symbol>
<symbol id="rx-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
<symbol id="rx-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></symbol>
<symbol id="rx-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></symbol>
<symbol id="rx-micro" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4.5"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/></symbol>
<symbol id="rx-heart" viewBox="0 0 24 24"><path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M7 11h3l1-2 2 4 1-2h3"/></symbol>
<symbol id="rx-build" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-5h6v5M9 10h.01M15 10h.01M12 10h.01"/></symbol>
<symbol id="rx-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></symbol>
<symbol id="rx-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/></symbol>
<symbol id="rx-award" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/></symbol>
<symbol id="rx-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></symbol>
<symbol id="rx-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/></symbol>
<symbol id="rx-steps" viewBox="0 0 24 24"><path d="M4 20h5v-5h5v-5h6"/><path d="M16 6l4 4-4 4"/></symbol>
<symbol id="rx-screen" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/><path d="M10.5 8.5l3.5 1.5-3.5 1.5z"/></symbol>
<symbol id="rx-brief" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 11v5M9.5 13.5h5"/></symbol>
<symbol id="rx-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol>
<symbol id="rx-doc" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></symbol>
<symbol id="rx-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></symbol>
<symbol id="rx-refresh" viewBox="0 0 24 24"><path d="M20 11a8 8 0 0 0-14.6-4.5L4 8"/><path d="M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16"/><path d="M20 20v-4h-4"/></symbol>
<symbol id="rx-flag" viewBox="0 0 24 24"><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></symbol>
<symbol id="rx-phone" viewBox="0 0 24 24"><path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5L16 14l4 1.5V19a1.5 1.5 0 0 1-1.6 1.5A16.5 16.5 0 0 1 3.5 5.6 1.5 1.5 0 0 1 5 4z"/></symbol>
<symbol id="rx-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/></symbol>
<symbol id="rx-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
<symbol id="rx-copy" viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></symbol>
<symbol id="rx-plane" viewBox="0 0 24 24"><path d="M21 15.5l-8-4.5V5a1.5 1.5 0 0 0-3 0v6l-8 4.5v2l8-2.5v4l-2.5 1.8V22l4-1 4 1v-1.2L13 19v-4l8 2.5z"/></symbol>
<symbol id="rx-lab" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5.5 9.5A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-2.5L14 9V3"/><path d="M7.5 15h9"/></symbol>
<symbol id="rx-gov" viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18"/></symbol>
<symbol id="rx-clinic" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 7v6M9 10h6M9 21v-4h6v4"/></symbol>
<symbol id="rx-chat" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01"/></symbol>
</defs></svg>

    <!-- HEADER (same as homepage; Services menu lists all 10 service pages) -->

    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">Contact Us</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Contact Us</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">Let’s Talk About Your <em>Healthcare Goals</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">Tell us where your organization is today and what you want to achieve. Our team will follow up to arrange a time to talk.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-form">Send a Message <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="mailto:{{RHX_EMAIL}}">Email Our Team</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span><svg class="ico"><use href="#rx-check"/></svg>Hospitals, clinics and laboratories</span><span><svg class="ico"><use href="#rx-check"/></svg>Investors and governments</span><span><svg class="ico"><use href="#rx-check"/></svg>US and international</span></div>
                </div>
                <div class="ct-cards">
                    <div class="ct-c" data-r="right"><span class="pi"><svg class="ico"><use href="#rx-mail"/></svg></span><span><small>Email us</small><a class="ct-em" href="mailto:{{RHX_EMAIL}}">{{RHX_EMAIL}}</a></span><button type="button" class="ct-cp" data-copy="{{RHX_EMAIL}}" aria-label="Copy email address"><svg class="ico"><use href="#rx-copy"/></svg><em>Copy</em></button></div>
                    <div class="ct-c" data-r="right" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-phone"/></svg></span><span><small>Call or WhatsApp</small><a class="ct-em" href="tel:{{RHX_TEL}}">{{RHX_PHONE}}</a></span><a class="ct-wa" href="https://wa.me/{{RHX_WA}}" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp (opens in a new tab)"><svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.95c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.82 11.82 0 0 0 5.75 1.47h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.48-8.39z"/></svg><em>WhatsApp</em></a></div>
                    <div class="ct-c" data-r="right" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-pin"/></svg></span><span><small>Based in</small><b>Florida, United States</b></span><a class="ct-li" href="{{RHX_LI}}" target="_blank" rel="noopener noreferrer" aria-label="Radiant Healthcare on LinkedIn (opens in a new tab)"><svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg></a></div>
                    <div class="ct-c" data-r="right" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-globe"/></svg></span><span><small>Priority markets</small><b>United States · GCC Countries · Southeast Asia</b></span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                <a href="#rhx-cta" class="on">Send a Message</a><a href="#ct-services">Our Services</a><a href="#sp-faq">FAQ</a>
            </nav>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <section class="sec" id="rhx-cta">
        <div class="wrap ct-g">
            <div class="ct-side">
                <span class="eye" data-r="up">Send a Message</span>
                <h2 class="h2" data-r="up" style="--d:.08s">How Can We <em>Help?</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Whether you are preparing for accreditation, improving quality and safety, opening a new facility or planning training for your teams, we are happy to talk it through.</p>
                <figure class="ct-ph ph-c" style="--bgi:url({{RHX_UPLOADS}}2026/12/1a.png)"><img src="{{RHX_UPLOADS}}2026/12/1a.png" alt="Working session with clinicians around a meeting table" loading="lazy" decoding="async"></figure>
                <b class="in-lt" data-r="up" style="margin-top:34px">What happens next</b>
                <ol class="ct-steps">
                    <li data-r="up"><span class="n">01</span><span><b>Send your message</b>Use the form or email us directly. A few lines about your organization and goals is enough.</span></li>
                    <li data-r="up" style="--d:.1s"><span class="n">02</span><span><b>We review it</b>The right member of our team reads your message and prepares for the conversation.</span></li>
                    <li data-r="up" style="--d:.2s"><span class="n">03</span><span><b>We follow up</b>We reply by email to arrange a time to talk about your priorities and next steps.</span></li>
                </ol>
                <div class="ct-dir" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-mail"/></svg></span><span>Prefer email or phone? Write to <a href="mailto:{{RHX_EMAIL}}">{{RHX_EMAIL}}</a> or call <a href="tel:{{RHX_TEL}}">{{RHX_PHONE}}</a>, also on <a href="https://wa.me/{{RHX_WA}}" target="_blank" rel="noopener noreferrer">WhatsApp</a>.</span></div>
            </div>
            <form class="cf ct-f" id="rhx-form" action="{{RHX_POST}}" method="post" data-rhx-own{{RHX_FORM}} data-r="right" style="--d:.15s">
                <h3 class="h3">Send us a message</h3>
                <p class="sub">Fields marked <i>*</i> are required.</p>
                {{RHX_STATUS}}
                <input type="hidden" name="action" value="radiant_contact_form"><input type="hidden" name="_rhx_nonce" value="{{RHX_NONCE}}">
                <div class="ct-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="cf-g">
                    <label class="ff"><input type="text" name="name" placeholder=" " autocomplete="name" maxlength="120" required><span class="fl">Full name <i>*</i></span></label>
                    <label class="ff"><input type="text" name="organization" placeholder=" " autocomplete="organization" maxlength="200" required><span class="fl">Organization <i>*</i></span></label>
                    <label class="ff"><input type="text" name="title" placeholder=" " autocomplete="organization-title" maxlength="200"><span class="fl">Job title</span></label>
                    <label class="ff"><input type="email" name="email" placeholder=" " autocomplete="email" maxlength="160" required><span class="fl">Work email <i>*</i></span></label>
                    <label class="ff"><input type="tel" name="phone" placeholder=" " autocomplete="tel" maxlength="60"><span class="fl">Phone</span></label>
                    <label class="ff"><input type="text" name="country" placeholder=" " autocomplete="country-name" maxlength="80"><span class="fl">Country</span></label>
                    <label class="ff sel"><select name="type"><option>Schedule a consultation</option><option>Question about a service</option><option>Webinars, seminars or training</option><option>Speaking or media request</option><option>Other</option></select><span class="fl">I would like to</span></label>
                    <label class="ff sel"><select name="interest"><option value="" selected>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Occupational Medicine &amp; Employee Health</option><option>Not sure yet</option></select><span class="fl">Area of interest</span></label>
                    <label class="ff w"><textarea name="message" rows="5" placeholder=" " maxlength="5000" required></textarea><span class="fl">How can we help? <i>*</i></span></label>
                    <label class="ct-ok w"><input type="checkbox" name="consent" value="yes" required><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span>I agree that Radiant Healthcare Consultancy Group may use these details to respond to my enquiry. <i>*</i></span></label>
                </div>
                <button type="submit" class="cf-btn">Send Message <svg class="ico"><use href="#rx-arrow"/></svg></button>
                <p class="cf-note">Your details are used only to respond to your enquiry.</p>
            </form>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="sec sp-gr" id="ct-services">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Our Services</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Ten Service Areas, <em>One Partner</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Not sure which service fits? Browse the service areas below, or simply describe your goals in the form and we will guide you.</p>
            </div>
            <div class="ab-svs">
                <a class="ab-sv" href="/services/jci-accreditation-readiness/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><span class="k">01</span><b>JCI Accreditation &amp; Readiness</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/clinical-quality-improvement/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-chart"/></svg></span><span class="k">02</span><b>Clinical Quality Improvement</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/epidemiology-infection-prevention/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-micro"/></svg></span><span class="k">03</span><b>Healthcare Epidemiology &amp; Infection Prevention</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/patient-safety-clinical-governance/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-heart"/></svg></span><span class="k">04</span><b>Patient Safety &amp; Clinical Governance</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/hospital-commissioning-operations/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-build"/></svg></span><span class="k">05</span><b>Hospital Commissioning &amp; Operations</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/medical-tourism/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-globe"/></svg></span><span class="k">06</span><b>Medical Tourism &amp; International Healthcare</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/healthcare-capacity-building/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-users"/></svg></span><span class="k">07</span><b>Healthcare Capacity Building</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/aesthetic-medicine-plastic-surgery/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-spark"/></svg></span><span class="k">08</span><b>Aesthetic Medicine &amp; Plastic Surgery</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/webinars-seminars/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-screen"/></svg></span><span class="k">09</span><b>Webinars &amp; Seminars</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
                <a class="ab-sv" href="/services/occupational-medicine-employee-health/" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-brief"/></svg></span><span class="k">10</span><b>Occupational Medicine &amp; Employee Health</b><svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="sec" id="sp-faq">
        <div class="wrap sp-faq-g">
            <div>
                <span class="eye" data-r="up">FAQ</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Common <em>Questions</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Have a question that isn't covered here? We're happy to talk it through.</p>
                <a class="btn ol" href="#rhx-form" data-r="up" style="--d:.24s;margin-top:24px">Ask Our Team <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sp-faq" data-r="up" style="--d:.15s">
                <details open><summary>Can I contact you as a patient?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Radiant Healthcare works with healthcare organizations, not individual patients, and does not provide medical advice or arrange treatment. For medical questions, please contact your doctor or healthcare provider.</div></details>
                <details><summary>What should I include in my message?<span class="pm" aria-hidden="true"></span></summary><div class="ans">A few lines about your organization, what you want to achieve and any timelines is enough. Please do not include patient-identifiable or other sensitive information.</div></details>
                <details><summary>Do you work outside the United States?<span class="pm" aria-hidden="true"></span></summary><div class="ans">We are a USA-based consultancy serving clients in the United States, the GCC and Southeast Asia. We are expanding to other parts of the world in the near future.</div></details>
                <details><summary>Can you deliver training or speak at our event?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. Choose “Webinars, seminars or training” or “Speaking or media request” in the form and tell us about your audience and dates.</div></details>
            </div>
        </div>
    </section>


</div>
RHX_HTML;
	}
	}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	if ( ! function_exists( 'radiant_contact_files' ) ) {
	function radiant_contact_files() {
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
		$name = str_replace( '_', '-', RADIANT_CONTACT_TAG ) . '-' . substr( md5( radiant_contact_css() . radiant_contact_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, radiant_contact_css() ) || false === @file_put_contents( $js, radiant_contact_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}
	}

	if ( ! function_exists( 'radiant_contact_enqueue' ) ) {
	function radiant_contact_enqueue() {
		$f = radiant_contact_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'radiant_contact', $f[0], array( 'rhx-manrope' ), null );
		return true;
	}
	}

	/** Load the CSS in <head> on pages whose content or Elementor data contains the shortcode. */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( ! is_singular() ) {
				return;
			}
			$id  = get_queried_object_id();
			$hay = (string) get_post_field( 'post_content', $id );
			$el  = get_post_meta( $id, '_elementor_data', true );
			if ( is_string( $el ) ) {
				$hay .= $el;
			}
			if ( preg_match( '/\[' . RADIANT_CONTACT_TAG . '[\s\]\/]/', $hay ) ) {
				radiant_contact_enqueue();
			}
		},
		20
	);

	if ( ! function_exists( 'radiant_contact_render' ) ) {
	function radiant_contact_render() {
		$out = '';
		if ( ! wp_style_is( 'radiant_contact', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="radiant_contact-css">' . radiant_contact_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'radiant_contact_tokens' ) ) {
			$tokens = array_merge( $tokens, radiant_contact_tokens() );
		}
		$out .= strtr( radiant_contact_markup(), $tokens );
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = radiant_contact_files();
		if ( $f ) {
			wp_enqueue_script( 'radiant_contact', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . radiant_contact_js() . '</script>';
		}
		return $out;
	}
	}

	add_action(
		'init',
		function () {
			add_shortcode( RADIANT_CONTACT_TAG, 'radiant_contact_render' );
		}
	);

endif;
