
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
