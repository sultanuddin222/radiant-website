
	/*
	 * Website forms -> email. radiant-footer.php sends the "Request a consultation" form on every page;
	 * radiant-contact.php sends the Contact Us form. Each snippet has its own function names (no clashes).
	 * EDIT HERE: the address that receives the form messages.
	 * Delivery uses wp_mail(). If messages don't arrive, install an SMTP plugin (e.g. WP Mail SMTP) for this site.
	 */

	function PFX_to() {
		return 'info@radconsultgrp.com';
	}

	/** Public settings for the form scripts: where to send, security token, fallback address. */
	function PFX_attrs() {
		return ' data-ajax="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '" data-nonce="' . esc_attr( wp_create_nonce( 'ACT' ) ) . '" data-to="' . antispambot( sanitize_email( PFX_to() ) ) . '" data-action="ACT"';
	}

	function PFX_field( $key, $max = 200 ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return mb_substr( $v, 0, $max );
	}

	function PFX_reply( $ok, $code ) {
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
	 * Admins can read it at  /wp-admin/admin-ajax.php?action=ACT_log  while logged in.
	 */
	function PFX_log( $outcome, $detail = '' ) {
		$log = get_option( 'radiant_form_log', array() );
		$log = is_array( $log ) ? $log : array();
		array_unshift( $log, gmdate( 'Y-m-d H:i:s' ) . ' UTC | ACT | ' . $outcome . ( '' !== $detail ? ' | ' . $detail : '' ) );
		update_option( 'radiant_form_log', array_slice( $log, 0, 30 ), false );
	}

	function PFX_log_view() {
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
	function PFX_mail_failed( $err ) {
		$GLOBALS['PFX_err'] = is_wp_error( $err ) ? $err->get_error_message() : 'unknown error';
	}

	function PFX_handle() {
		if ( ! isset( $_POST['_rhx_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_rhx_nonce'] ) ), 'ACT' ) ) {
			PFX_log( 'refused', 'security token expired' );
			PFX_reply( false, 'nonce' );
		}
		// Spam traps: hidden "website" field must stay empty; humans take a few seconds to fill in the form.
		$trap = '' !== PFX_field( 'website' ) ? 'hidden website field was filled (browser autofill or bot)' : '';
		if ( '' === $trap && isset( $_POST['rhx_e'] ) && (int) $_POST['rhx_e'] < 3 ) {
			$trap = 'form sent in under 3 seconds';
		}
		if ( '' !== $trap ) {
			PFX_log( 'NOT SENT (spam trap)', $trap . ' | ' . PFX_field( 'email', 160 ) );
			if ( current_user_can( 'manage_options' ) ) {
				PFX_reply( false, 'mail' ); // admins see that it was blocked; visitors don't
			}
			PFX_reply( true, 'ok' ); // pretend success, send nothing
		}
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'rhx_form_' . md5( $ip ); // shared limit for all site forms
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			PFX_log( 'NOT SENT (limit)', '5 messages in 10 minutes from one visitor' );
			PFX_reply( false, 'limit' ); // max 5 messages per 10 minutes per visitor
		}
		$name  = PFX_field( 'name', 120 );
		$email = sanitize_email( PFX_field( 'email', 160 ) );
		if ( '' === $name || ! is_email( $email ) ) {
			PFX_reply( false, 'invalid' );
		}
		$msg = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$msg = mb_substr( $msg, 0, 5000 );
		$rows = array(
			'Name'          => $name,
			'Organization'  => PFX_field( 'organization' ),
			'Job title'     => PFX_field( 'title' ),
			'Email'         => $email,
			'Phone'         => PFX_field( 'phone', 60 ),
			'Country'       => PFX_field( 'country', 80 ),
			'Enquiry type'  => PFX_field( 'type' ),
			'Service area'  => PFX_field( 'interest' ),
			'Consent'       => '' !== PFX_field( 'consent' ) ? 'Yes' : '',
			'Sent from'     => esc_url_raw( PFX_field( 'page_url', 500 ) ),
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
		$GLOBALS['PFX_err'] = '';
		add_action( 'wp_mail_failed', 'PFX_mail_failed' );
		$sent = wp_mail( PFX_to(), wp_specialchars_decode( $subject ), $body, $headers );
		remove_action( 'wp_mail_failed', 'PFX_mail_failed' );
		PFX_log( $sent ? 'handed to mail server' : 'MAIL ERROR', ( $sent ? '' : $GLOBALS['PFX_err'] . ' | ' ) . 'to ' . PFX_to() . ' | from visitor ' . $email );
		PFX_reply( (bool) $sent, $sent ? 'ok' : 'mail' );
	}

	/** Fresh security token, for pages served from a cache older than the token's lifetime. */
	function PFX_nonce() {
		nocache_headers();
		wp_send_json_success( array( 'nonce' => wp_create_nonce( 'ACT' ) ) );
	}

	add_action( 'wp_ajax_ACT', 'PFX_handle' );
	add_action( 'wp_ajax_nopriv_ACT', 'PFX_handle' );
	add_action( 'admin_post_ACT', 'PFX_handle' );
	add_action( 'admin_post_nopriv_ACT', 'PFX_handle' );
	add_action( 'wp_ajax_ACT_log', 'PFX_log_view' );
	add_action( 'wp_ajax_ACT_nonce', 'PFX_nonce' );
	add_action( 'wp_ajax_nopriv_ACT_nonce', 'PFX_nonce' );
