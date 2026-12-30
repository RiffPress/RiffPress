<?php
/**
 * Riff Sign In: email codes.
 *
 * @package Riff\SignIn
 */

use Riff\SignIn\Codes;
use Riff\SignIn\Passkeys;
use Riff\SignIn\Sign_In;

/**
 * Codes sent to an address, and what they open.
 */
class Test_Riff_Sign_In_Codes extends Riff_TestCase {

	/**
	 * What was mailed: [ email, code, link ] for each code made.
	 *
	 * @var array[]
	 */
	private array $sent = array();

	public function set_up(): void {
		parent::set_up();
		Sign_In::register();
		add_action( 'riff_sign_in_code', array( $this, 'record' ), 10, 3 );
		add_filter( 'riff_sign_in_send', '__return_false' );
		$_SERVER['REMOTE_ADDR'] = '203.0.113.' . wp_rand( 1, 254 );
		// wp-env is a local environment, where the limits are higher; the tests are of a real site's.
		$this->environment( 'production' );
	}

	/**
	 * Sets the environment Codes sees, since WordPress keeps its own for the whole run.
	 *
	 * @param string|null $type The environment, or null for WordPress's.
	 */
	private function environment( ?string $type ): void {
		( new ReflectionProperty( Codes::class, 'environment' ) )->setValue( null, $type );
	}

	public function record( string $email, string $code, string $link ): void {
		$this->sent[] = array( $email, $code, $link );
	}

	/**
	 * Opens or closes registration where the site keeps it: "Anyone can register" on a single
	 * site, and the network's registration setting on a network, which WordPress reads in its
	 * place.
	 *
	 * @param bool $open Whether anyone may register.
	 */
	private function registration( bool $open ): void {
		if ( is_multisite() ) {
			update_site_option( 'registration', $open ? 'user' : 'none' );
		} else {
			update_option( 'users_can_register', $open ? 1 : 0 );
		}
	}

	public function test_a_code_signs_an_existing_user_in_and_a_wrong_one_does_not(): void {
		$user = self::factory()->user->create( array( 'user_email' => 'ella@example.com', 'role' => 'subscriber' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$sent = Codes::request( 'ella@example.com', home_url( '/listen/' ) );
		$this->assertIsArray( $sent );
		$this->assertCount( 1, $this->sent, 'one email, to the address' );
		[ $to, $code, $link ] = $this->sent[0];
		$this->assertSame( 'ella@example.com', $to );
		$this->assertMatchesRegularExpression( '/^\d{6}$/', $code );
		$this->assertStringContainsString( Codes::QUERY . '=' . $sent['token'] . '.' . $code, $link, 'the link carries the token and the code' );

		$wrong = Codes::verify( $sent['token'], '000000' === $code ? '111111' : '000000' );
		$this->assertWPError( $wrong );
		$this->assertSame( 'riff_sign_in_wrong', $wrong->get_error_code() );
		$this->assertSame( 0, get_current_user_id() );

		$this->assertSame( $user, Codes::verify( $sent['token'], ' ' . substr( $code, 0, 3 ) . ' ' . substr( $code, 3 ) )->ID, 'spaces from a paste are fine' );
		$this->assertSame( $user, get_current_user_id(), 'and the listener is signed in' );
		$this->assertWPError( Codes::verify( $sent['token'], $code ), 'a code works once' );
	}

	public function test_five_wrong_tries_end_a_code(): void {
		self::factory()->user->create( array( 'user_email' => 'duke@example.com' ) );
		$token = Codes::request( 'duke@example.com' )['token'];
		$code  = $this->sent[0][1];
		for ( $i = 0; $i < Codes::TRIES; $i++ ) {
			$this->assertSame( 'riff_sign_in_wrong', Codes::verify( $token, '999999' === $code ? '000000' : '999999' )->get_error_code() );
		}
		$this->assertSame( 'riff_sign_in_tries', Codes::verify( $token, $code )->get_error_code(), 'even the right one, after five wrong' );
	}

	public function test_an_unknown_address_gets_the_same_answer_and_no_email_while_registration_is_closed(): void {
		$this->registration( false );
		$sent = Codes::request( 'nobody@example.com' );
		$this->assertIsArray( $sent, 'the answer says nothing about who has an account' );
		$this->assertSame( array(), $this->sent, 'nothing is mailed where nobody can sign in' );
		$this->assertSame( 'riff_sign_in_wrong', Codes::verify( $sent['token'], '123456' )->get_error_code() );
	}

	public function test_with_registration_open_a_new_address_becomes_a_user_when_its_code_comes_back(): void {
		$this->registration( true );
		update_option( 'default_role', 'subscriber' );
		$sent = Codes::request( 'new.listener@example.com' );
		$this->assertCount( 1, $this->sent );
		$this->assertFalse( get_user_by( 'email', 'new.listener@example.com' ), 'not until the code comes back' );
		$made = array();
		add_action(
			'riff_sign_in_registered',
			static function ( $user ) use ( &$made ) {
				$made[] = $user->ID;
			}
		); // phpcs:ignore Generic.Functions.OpeningFunctionBraceKernighanRitchie.ContentAfterBrace, Squiz.Functions.MultiLineFunctionDeclaration.ContentAfterBrace
		$user = Codes::verify( $sent['token'], $this->sent[0][1] );
		$this->assertInstanceOf( WP_User::class, $user );
		$this->assertSame( 'new.listener@example.com', $user->user_email );
		$this->assertSame( 'new.listener', $user->user_login, 'named after the address' );
		$this->assertContains( 'subscriber', $user->roles );
		$this->assertSame( array( $user->ID ), $made );
		$this->assertSame( $user->ID, get_current_user_id() );

		wp_set_current_user( 0 );
		$again = Codes::request( 'new.listener@example.org' );
		$this->assertSame( 'new.listener2', Codes::verify( $again['token'], $this->sent[1][1] )->user_login, 'a taken name is numbered' );
	}

	public function test_codes_are_limited_per_address_and_per_network_address(): void {
		self::factory()->user->create( array( 'user_email' => 'count@example.com' ) );
		for ( $i = 0; $i < Codes::PER_EMAIL; $i++ ) {
			$this->assertIsArray( Codes::request( 'count@example.com' ) );
		}
		$limited = Codes::request( 'count@example.com' );
		$this->assertWPError( $limited );
		$this->assertSame( 429, $limited->get_error_data()['status'] );
		$this->assertSame( 'riff_sign_in_email', Codes::request( 'not an address' )->get_error_code() );

		$_SERVER['REMOTE_ADDR'] = '198.51.100.7';
		for ( $i = 0; $i < Codes::PER_IP; $i++ ) {
			$this->assertIsArray( Codes::request( "many$i@example.com" ), "request $i" );
		}
		$this->assertSame( 'riff_sign_in_limit', Codes::request( 'onemore@example.com' )->get_error_code() );
	}

	public function test_the_limits_are_higher_only_on_a_local_site(): void {
		add_filter( 'riff_sign_in_limits', static fn() => 1000 );
		foreach ( array( 'production', 'staging', 'development' ) as $n => $type ) {
			$this->environment( $type );
			$_SERVER['REMOTE_ADDR'] = '198.51.100.' . ( 10 + $n );
			for ( $i = 0; $i < Codes::PER_EMAIL; $i++ ) {
				$this->assertIsArray( Codes::request( "$type@example.com" ), "$type request $i" );
			}
			$this->assertSame( 'riff_sign_in_limit', Codes::request( "$type@example.com" )->get_error_code(), "$type keeps the limit, whatever the filter says" );
			for ( $i = 0; $i < Codes::PER_IP - Codes::PER_EMAIL; $i++ ) {
				$this->assertIsArray( Codes::request( "$type$i@example.com" ), "$type address request $i" );
			}
			$this->assertSame( 'riff_sign_in_limit', Codes::request( "$type-more@example.com" )->get_error_code(), "$type keeps the network address limit" );
		}

		$this->environment( 'local' );
		$_SERVER['REMOTE_ADDR'] = '198.51.100.20';
		for ( $i = 0; $i <= Codes::PER_EMAIL; $i++ ) {
			$this->assertIsArray( Codes::request( 'local@example.com' ), "local request $i" );
		}

		add_filter( 'riff_sign_in_limits', static fn() => 2, 11 );
		for ( $i = 0; $i < 2 * Codes::PER_EMAIL; $i++ ) {
			$this->assertIsArray( Codes::request( 'twice@example.com' ), "local request $i at twice" );
		}
		$this->assertSame( 'riff_sign_in_limit', Codes::request( 'twice@example.com' )->get_error_code(), 'the filter sets how many times higher, locally' );
	}

	/**
	 * Calls one of Codes' private counting methods.
	 *
	 * @param string $method  count, counted or uncount.
	 * @param mixed  ...$args Its arguments.
	 * @return mixed
	 */
	private function counting( string $method, ...$args ) {
		$call = new ReflectionMethod( Codes::class, $method );
		return $call->invoke( null, ...$args );
	}

	public function test_a_count_adds_one_each_time_and_starts_again_once_its_time_is_up(): void {
		foreach ( array( false, true ) as $cache ) {
			$was = wp_using_ext_object_cache( $cache );
			try {
				$name = 'riff_signin_rate_test_' . ( $cache ? 'cache' : 'table' );
				$this->assertSame( 0, $this->counting( 'counted', $name ) );
				$this->assertSame( 1, $this->counting( 'count', $name, 60 ) );
				$this->assertSame( 2, $this->counting( 'count', $name, 60 ) );
				$this->assertSame( 3, $this->counting( 'count', $name, 60 ) );
				$this->assertSame( 3, $this->counting( 'counted', $name ), 'reading does not add' );
				$this->counting( 'uncount', $name );
				$this->assertSame( 0, $this->counting( 'counted', $name ) );
			} finally {
				wp_using_ext_object_cache( $was );
			}
		}

		global $wpdb;
		$name = 'riff_signin_rate_test_expired';
		$this->counting( 'count', $name, 60 );
		$this->counting( 'count', $name, 60 );
		$wpdb->update( $wpdb->options, array( 'option_value' => (string) ( time() - 1 ) ), array( 'option_name' => '_transient_timeout_' . $name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$this->assertSame( 0, $this->counting( 'counted', $name ), 'an expired count reads as none' );
		$this->assertSame( 1, $this->counting( 'count', $name, 60 ), 'and starts again' );
		$this->assertGreaterThan( time(), (int) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", '_transient_timeout_' . $name ) ), 'with a new time' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	public function test_two_counts_from_the_same_starting_value_both_land(): void {
		$name   = 'riff_signin_rate_test_together';
		$other  = null;
		$inject = function ( $query ) use ( $name, &$other, &$inject ) {
			if ( null === $other && str_contains( $query, 'option_value = option_value + 1' ) && str_contains( $query, $name ) ) {
				// Another request counts after this one has started, before its own step lands.
				remove_filter( 'query', $inject );
				$other = $this->counting( 'count', $name, 60 );
			}
			return $query;
		};
		add_filter( 'query', $inject );
		$mine = $this->counting( 'count', $name, 60 );
		remove_filter( 'query', $inject );
		$this->assertSame( 1, $other );
		$this->assertSame( 2, $mine, 'both counted, neither lost' );
		$this->assertSame( 2, $this->counting( 'counted', $name ) );
	}

	public function test_requests_that_arrive_together_stay_within_the_limit(): void {
		self::factory()->user->create( array( 'user_email' => 'together@example.com' ) );
		$answers = array();
		$inject  = function ( $query ) use ( &$answers, &$inject ) {
			if ( str_contains( $query, 'option_value = option_value + 1' ) && str_contains( $query, 'riff_signin_rate_email_' ) ) {
				remove_filter( 'query', $inject );
				for ( $i = 0; $i < Codes::PER_EMAIL + 2; $i++ ) {
					$answers[] = Codes::request( 'together@example.com' );
				}
			}
			return $query;
		};
		add_filter( 'query', $inject );
		$answers[] = Codes::request( 'together@example.com' );
		remove_filter( 'query', $inject );
		$this->assertCount( Codes::PER_EMAIL, array_filter( $answers, 'is_array' ), 'only as many as the limit, however they arrive' );
	}

	public function test_the_link_in_the_email_signs_in_and_lands_where_the_code_was_asked_from(): void {
		$user = self::factory()->user->create( array( 'user_email' => 'link@example.com' ) );
		$sent = Codes::request( 'link@example.com', home_url( '/listen/?riff_view=albums' ) );
		$this->assertSame( home_url( '/listen/?riff_view=albums' ), Codes::landing( $sent['token'] ) );
		$this->assertSame( home_url( '/' ), Codes::landing( 'nonsense' ) );
		$outside = Codes::request( 'link@example.com', 'https://evil.example/' );
		$this->assertSame( home_url( '/' ), Codes::landing( $outside['token'] ), 'only this site' );

		$this->assertSame( array( 'redirected', home_url( '/listen/?riff_view=albums' ) ), $this->open( $sent['token'] . '.' . $this->sent[0][1], true ) );
		$this->assertSame( $user, get_current_user_id() );
	}

	public function tear_down(): void {
		$this->environment( null );
		unset( $_GET['newuseremail'], $_GET[ Codes::QUERY ], $_POST[ Codes::QUERY ], $_COOKIE[ Codes::COOKIE ], $_SERVER['HTTP_SEC_FETCH_SITE'], $_SERVER['HTTP_ORIGIN'], $_SERVER['HTTP_REFERER'] );
		parent::tear_down();
	}

	/**
	 * Opens the link as a browser would, by GET, or by the POST of the page that asks, and says how
	 * the request ended: `asked` for the page that asks, `redirected` and where, or `refused` and why.
	 *
	 * @param string $value  The token and the code, with a dot between.
	 * @param bool   $posted Whether it is the button's POST.
	 * @return array [ how, what ].
	 */
	private function open( string $value, bool $posted = false ): array {
		unset( $_GET[ Codes::QUERY ], $_POST[ Codes::QUERY ] );
		if ( $posted ) {
			$_POST[ Codes::QUERY ] = $value;
		} else {
			$_GET[ Codes::QUERY ] = $value;
		}
		$stop = static function ( $to ) {
			throw new RuntimeException( esc_url_raw( $to ) );
		};
		add_filter( 'wp_redirect', $stop );
		remove_all_filters( 'template_include' );
		try {
			Sign_In::link();
			$template = apply_filters( 'template_include', '' );
			return array( 'asked', $template );
		} catch ( RuntimeException $e ) {
			return array( 'redirected', $e->getMessage() );
		} catch ( WPDieException $e ) {
			return array( 'refused', $e->getMessage() );
		} finally {
			remove_filter( 'wp_redirect', $stop );
		}
	}

	public function test_opening_the_link_in_another_browser_asks_first_and_uses_nothing_up(): void {
		$user  = self::factory()->user->create( array( 'user_email' => 'scanned@example.com' ) );
		$sent  = Codes::request( 'scanned@example.com', home_url( '/listen/' ) );
		$value = $sent['token'] . '.' . $this->sent[0][1];

		for ( $i = 0; $i < Codes::TRIES + 1; $i++ ) {
			[ $how, $template ] = $this->open( $value );
			$this->assertSame( 'asked', $how, 'a scanner, or another browser, is asked' );
		}
		$this->assertStringEndsWith( 'templates/link.php', $template );
		$this->assertSame( 0, get_current_user_id(), 'nobody is signed in' );
		$this->assertTrue( Codes::pending( $sent['token'] ), 'and the code is still there, however many times the link is opened' );

		ob_start();
		require $template;
		$page = (string) ob_get_clean();
		$this->assertStringContainsString( 'Sign in to ' . get_bloginfo( 'name' ) . '?', $page );
		$this->assertMatchesRegularExpression( '/<form method="post" action="' . preg_quote( esc_url( home_url( '/' ) ), '/' ) . '">/', $page );
		$this->assertStringContainsString( 'name="' . Codes::QUERY . '" value="' . esc_attr( $value ) . '"', $page, 'its one button carries the token and code' );
		$this->assertStringContainsString( 'class="riff-signin', $page, 'drawn as the sheet is' );
		$this->assertStringContainsString( '<h1 id="riff-signin-title">Sign in as s•••@example.com?</h1>', $page, 'it says which account, with most of the address hidden' );
		$this->assertStringNotContainsString( 'scanned@example.com', $page );
		$this->assertStringContainsString( 'No code was asked for from this browser.', $page, 'and warns when this browser asked for none' );

		$_COOKIE[ Codes::COOKIE ] = Codes::browser( 'an-earlier-token' );
		$this->open( $value );
		ob_start();
		require $template;
		$this->assertStringNotContainsString( 'No code was asked for from this browser.', (string) ob_get_clean(), 'but not when it asked for another code' );
		unset( $_COOKIE[ Codes::COOKIE ] );

		$this->assertSame( array( 'redirected', home_url( '/listen/' ) ), $this->open( $value, true ), 'the button signs in, and lands where the code was asked from' );
		$this->assertSame( $user, get_current_user_id() );
	}

	public function test_the_page_that_asks_says_so_and_a_private_site_lets_the_link_reach_it(): void {
		self::factory()->user->create( array( 'user_email' => 'gated@example.com' ) );
		$sent  = Codes::request( 'gated@example.com' );
		$value = $sent['token'] . '.' . $this->sent[0][1];

		$before = did_action( 'riff_sign_in_asking' );
		$this->assertSame( 'asked', $this->open( $value )[0] );
		$this->assertSame( $before + 1, did_action( 'riff_sign_in_asking' ), 'a plugin drawing its own page later can tell' );

		$front = new WP();
		$feed  = new WP();

		$feed->query_vars = array( 'feed' => 'rss2' );
		$this->assertTrue( Sign_In::open_for_link( false, $front ), 'the link on the front page' );
		$this->assertFalse( Sign_In::open_for_link( false, $feed ), 'not anything else carrying it, such as a feed' );
		unset( $_GET[ Codes::QUERY ] );
		$this->assertFalse( Sign_In::open_for_link( false, $front ), 'and not without a link' );
	}

	public function test_the_button_uses_the_code_up(): void {
		$user  = self::factory()->user->create( array( 'user_email' => 'pressed@example.com' ) );
		$sent  = Codes::request( 'pressed@example.com' );
		$value = $sent['token'] . '.' . $this->sent[0][1];

		$_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-origin';
		$this->assertSame( 'redirected', $this->open( $value, true )[0] );
		$this->assertSame( $user, get_current_user_id() );
		$this->assertFalse( Codes::pending( $sent['token'] ), 'the code is used' );

		wp_set_current_user( 0 );
		$this->assertSame( 'refused', $this->open( $value, true )[0], 'and works once' );
		$this->assertSame( array( 'refused', 'That code has expired. Ask for a new one.' ), $this->open( $value ), 'the link says so at once' );
	}

	public function test_in_the_browser_that_asked_the_link_signs_straight_in(): void {
		$user  = self::factory()->user->create( array( 'user_email' => 'same@example.com' ) );
		$sent  = Codes::request( 'same@example.com', home_url( '/listen/' ) );
		$value = $sent['token'] . '.' . $this->sent[0][1];

		$_COOKIE[ Codes::COOKIE ] = Codes::browser( 'another-token' );
		$this->assertSame( 'asked', $this->open( $value )[0], 'a mark for another code is not this one' );

		$_COOKIE[ Codes::COOKIE ] = Codes::browser( $sent['token'] );
		$this->assertSame( array( 'redirected', home_url( '/listen/' ) ), $this->open( $value ) );
		$this->assertSame( $user, get_current_user_id() );
		$this->assertFalse( Codes::pending( $sent['token'] ) );
		$this->assertArrayNotHasKey( Codes::COOKIE, $_COOKIE, 'the mark goes once it is used' );
	}

	public function test_a_wrong_expired_or_cross_site_sign_in_by_link_fails(): void {
		self::factory()->user->create( array( 'user_email' => 'refused@example.com' ) );
		$sent  = Codes::request( 'refused@example.com' );
		$code  = $this->sent[0][1];
		$wrong = '000000' === $code ? '111111' : '000000';

		$this->assertSame( array( 'refused', 'That code has expired. Ask for a new one.' ), $this->open( 'nonsense.123456' ), 'an unknown token' );

		$this->assertSame( 'asked', $this->open( $sent['token'] . '.' . $wrong )[0], 'a wrong code only finds out on the POST' );
		$this->assertSame( array( 'refused', 'That code did not match. Check the email and try again.' ), $this->open( $sent['token'] . '.' . $wrong, true ) );

		$_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';
		$this->assertSame( 'refused', $this->open( $sent['token'] . '.' . $code, true )[0], 'a form on another site' );
		$_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-site';
		$this->assertSame( 'refused', $this->open( $sent['token'] . '.' . $code, true )[0], 'or on a sibling site under the same domain' );
		unset( $_SERVER['HTTP_SEC_FETCH_SITE'] );
		$_SERVER['HTTP_ORIGIN'] = 'https://evil.example';
		$this->assertSame( 'refused', $this->open( $sent['token'] . '.' . $code, true )[0], 'and from a browser that sends no Sec-Fetch-Site, by its Origin' );
		$this->assertSame( 0, get_current_user_id() );
		$this->assertTrue( Codes::pending( $sent['token'] ), 'neither used the code up' );

		$_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';
		$this->assertSame( 'asked', $this->open( $sent['token'] . '.' . $code )[0], 'a link opened from webmail is cross-site too, and only asks' );
		unset( $_SERVER['HTTP_SEC_FETCH_SITE'] );

		$_SERVER['HTTP_ORIGIN'] = 'null';
		$this->assertTrue( Sign_In::cross_site(), 'an opaque origin is another site' );
		$_SERVER['HTTP_ORIGIN'] = home_url();
		$this->assertFalse( Sign_In::cross_site() );
		unset( $_SERVER['HTTP_ORIGIN'] );
		$_SERVER['HTTP_REFERER'] = 'https://evil.example/page';
		$this->assertTrue( Sign_In::cross_site(), 'the Referer, when there is no Origin' );
		unset( $_SERVER['HTTP_REFERER'] );
		$this->assertFalse( Sign_In::cross_site(), 'and nothing to go on is not another site' );

		for ( $i = 1; $i < Codes::TRIES; $i++ ) {
			$this->open( $sent['token'] . '.' . $wrong, true );
		}
		$this->assertSame( array( 'refused', 'That code has expired. Ask for a new one.' ), $this->open( $sent['token'] . '.' . $code ), 'five tries end it, and the link says so' );
	}

	/**
	 * What wp_mail() was asked to send, without sending it.
	 *
	 * @param callable $work What sends.
	 * @return array[] [ to, subject, message ] each.
	 */
	private function mailed( callable $work ): array {
		$mails = array();
		$catch = static function ( $short, $atts ) use ( &$mails ) {
			$mails[] = array( $atts['to'], $atts['subject'], $atts['message'] );
			return true;
		};
		remove_filter( 'riff_sign_in_send', '__return_false' );
		add_filter( 'pre_wp_mail', $catch, 10, 2 );
		try {
			$work();
		} finally {
			remove_filter( 'pre_wp_mail', $catch );
			add_filter( 'riff_sign_in_send', '__return_false' );
		}
		return $mails;
	}

	public function test_the_mail_goes_after_the_answer_in_the_same_way_for_every_address(): void {
		$this->registration( false );
		self::factory()->user->create( array( 'user_email' => 'member@example.com' ) );
		_set_cron_array( array() );

		$mails = $this->mailed(
			function () use ( &$member, &$stranger ) {
				$member   = Codes::request( 'member@example.com' );
				$stranger = Codes::request( 'stranger@example.com' );
			}
		);
		$this->assertSame( array(), $mails, 'nothing is mailed while the answer is made' );
		$this->assertSame( array_keys( $member ), array_keys( $stranger ), 'the answers are alike' );
		$events = array();
		foreach ( _get_cron_array() as $hooks ) {
			foreach ( $hooks[ Codes::MAIL ] ?? array() as $event ) {
				$events[] = $event['args'][0];
			}
		}
		$this->assertSame( array( $member['token'], $stranger['token'] ), $events, 'one cron event each, whoever the address is' );

		$mails = $this->mailed(
			static function () use ( $member, $stranger ) {
				do_action( Codes::MAIL, $member['token'] );
				do_action( Codes::MAIL, $stranger['token'] );
				do_action( Codes::MAIL, $member['token'] );
			}
		);
		$this->assertCount( 1, $mails, 'the event mails the member, once, and nobody else' );
		$this->assertSame( 'member@example.com', $mails[0][0] );
		$this->assertStringContainsString( $this->sent[0][1], $mails[0][1] );

		// Where PHP can finish the answer first, the mail waits for the end of the request instead.
		( new ReflectionProperty( Codes::class, 'finishes' ) )->setValue( null, true );
		try {
			_set_cron_array( array() );
			$mails = $this->mailed(
				function () use ( &$member ) {
					$member = Codes::request( 'member@example.com' );
					$this->assertNotFalse( has_action( 'shutdown', array( Codes::class, 'flush' ) ) );
					$this->assertFalse( wp_next_scheduled( Codes::MAIL, array( $member['token'] ) ), 'no event' );
					Codes::flush();
				}
			);
			$this->assertCount( 1, $mails, 'mailed at the end of the request' );
		} finally {
			( new ReflectionProperty( Codes::class, 'finishes' ) )->setValue( null, null );
		}
	}

	public function test_an_address_allows_only_so_many_wrong_codes_a_day_across_its_codes(): void {
		self::factory()->user->create( array( 'user_email' => 'guessed@example.com' ) );
		add_filter( 'riff_sign_in_failed_codes', static fn() => Codes::TRIES + 2 );
		$first = Codes::request( 'guessed@example.com' );
		$code  = $this->sent[0][1];
		$wrong = '000000' === $code ? '111111' : '000000';
		for ( $i = 0; $i < Codes::TRIES; $i++ ) {
			Codes::verify( $first['token'], $wrong );
		}
		$second = Codes::request( 'guessed@example.com' );
		$code   = $this->sent[1][1];
		$wrong  = '000000' === $code ? '111111' : '000000';
		$this->assertSame( 'riff_sign_in_wrong', Codes::verify( $second['token'], $wrong )->get_error_code() );
		$this->assertSame( 'riff_sign_in_wrong', Codes::verify( $second['token'], $wrong )->get_error_code() );
		$locked = Codes::verify( $second['token'], $code );
		$this->assertSame( 'riff_sign_in_locked', $locked->get_error_code(), 'a new code does not buy more tries' );
		$this->assertSame( 429, $locked->get_error_data()['status'] );
		$this->assertSame( 0, get_current_user_id() );
	}

	public function test_a_right_code_takes_its_own_try_back(): void {
		self::factory()->user->create( array( 'user_email' => 'often@example.com' ) );
		add_filter( 'riff_sign_in_failed_codes', static fn() => 1 );
		for ( $i = 0; $i < Codes::PER_EMAIL; $i++ ) {
			wp_set_current_user( 0 );
			$sent = Codes::request( 'often@example.com' );
			$this->assertInstanceOf( WP_User::class, Codes::verify( $sent['token'], $this->sent[ $i ][1] ), "sign-in $i is not a wrong code" );
		}
	}

	public function test_the_site_name_in_the_mail_is_one_short_quoted_line(): void {
		self::factory()->user->create( array( 'user_email' => 'named@example.com' ) );
		update_option( 'blogname', "Tom &amp; Jerry's\n\nClick https://evil.example now " . str_repeat( 'very ', 20 ) . 'long' );
		$mails = $this->mailed(
			static function () {
				do_action( Codes::MAIL, Codes::request( 'named@example.com' )['token'] );
			}
		);
		$this->assertCount( 1, $mails );
		[ , $subject, $message ] = $mails[0];
		$this->assertMatchesRegularExpression( '/^\d{6} is your code for “Tom & Jerry\'s Click https:\/\/evil\.example now [a-z ]+…”$/u', $subject, 'decoded, on one line, in quotes' );
		$this->assertLessThanOrEqual( 60 + 2, mb_strlen( substr( $subject, strpos( $subject, '“' ) ) ), 'and no longer than sixty characters' );
		$this->assertStringStartsWith( 'Your code to sign in to “Tom & Jerry', $message );
	}

	public function test_the_routes_answer_as_the_sheet_asks(): void {
		do_action( 'rest_api_init' );
		$user    = self::factory()->user->create( array( 'user_email' => 'rest@example.com' ) );
		$request = new WP_REST_Request( 'POST', '/riff-sign-in/v1/code' );
		$request->set_body_params( array( 'email' => 'rest@example.com' ) );
		$response = rest_do_request( $request );
		$this->assertSame( 200, $response->get_status() );
		$token = $response->get_data()['token'];

		$verify = new WP_REST_Request( 'POST', '/riff-sign-in/v1/code/verify' );
		$verify->set_body_params( array( 'token' => $token, 'code' => $this->sent[0][1] ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertSame( 403, rest_do_request( $verify )->get_status(), 'the right code, as a form any page can send, is refused' );
		$verify->set_header( 'Content-Type', 'application/json' );
		foreach ( array(
			'HTTP_SEC_FETCH_SITE' => 'cross-site',
			'HTTP_ORIGIN'         => 'https://evil.example',
		) as $header => $from ) {
			$_SERVER[ $header ] = $from;
			$this->assertSame( 403, rest_do_request( $verify )->get_status(), "and so is JSON from another site, by $header" );
			unset( $_SERVER[ $header ] );
		}
		$this->assertSame( 0, get_current_user_id() );
		$this->assertTrue( Codes::pending( $token ), 'neither used a try' );
		$_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-origin';
		$verify->set_body_params( array( 'token' => $token, 'code' => 'nope' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertSame( 400, rest_do_request( $verify )->get_status() );
		$verify->set_body_params( array( 'token' => $token, 'code' => $this->sent[0][1] ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$response = rest_do_request( $verify );
		$this->assertSame( 200, $response->get_status() );
		$this->assertTrue( $response->get_data()['signedIn'] );
		$this->assertSame( 0, $response->get_data()['passkeys'] );
		$this->assertNotEmpty( $response->get_data()['nonce'] );
		$this->assertSame( $user, get_current_user_id() );
		$this->assertSame( 400, rest_do_request( $request )->get_status(), 'signed in already' );
	}

	public function test_the_sheet_loads_with_the_player_and_not_for_the_signed_in(): void {
		do_action( 'riff_before_player' );
		$this->assertTrue( wp_script_is( 'riff-sign-in', 'enqueued' ) );
		$this->assertContains( 'riff-tokens', wp_styles()->registered['riff-sign-in']->deps, 'styled in Riff\'s tokens' );
		// What is printed before the script, wherever in the list WordPress keeps it.
		$before = implode( "\n", array_filter( (array) wp_scripts()->get_data( 'riff-sign-in', 'before' ) ) );
		$this->assertStringContainsString( '"signedIn":false', $before );
		$this->assertStringContainsString( 'riff-sign-in\\/v1\\/', $before, 'its routes, as JSON writes them' );
	}

	public function test_site_health_recommends_a_mail_service_when_nothing_delivers(): void {
		$this->assertSame( 'recommended', Sign_In::health()['status'] );
		add_filter( 'pre_wp_mail', '__return_null' );
		$this->assertSame( 'good', Sign_In::health()['status'] );
	}

	/**
	 * A user with a passkey, a session, an application password and a password of their own: every
	 * way into an account but a code.
	 *
	 * @param int $user The user.
	 * @return array [ session token, application password's uuid ].
	 */
	private function ways_in( int $user ): array {
		update_user_meta(
			$user,
			Passkeys::META,
			array(
				array(
					'id'      => 'phone',
					'key'     => 'pem',
					'name'    => 'Phone',
					'created' => time(),
				),
			)
		);
		add_user_meta( $user, Passkeys::ID_META, 'phone' );
		wp_set_password( 'known password', $user );
		$session = WP_Session_Tokens::get_instance( $user )->create( time() + DAY_IN_SECONDS );
		add_filter( 'wp_is_application_passwords_available', '__return_true' );
		[ , $item ] = WP_Application_Passwords::create_new_application_password( $user, array( 'name' => 'App' ) );
		return array( $session, $item['uuid'] );
	}

	/**
	 * Changes the signed-in user's own email over core's REST API, which takes it with no mail to
	 * the new address.
	 *
	 * @param string $email The new address.
	 */
	private function change_own_email( string $email ): void {
		$request = new WP_REST_Request( 'PUT', '/wp/v2/users/me' );
		$request->set_param( 'email', $email );
		$this->assertSame( 200, rest_do_request( $request )->get_status() );
	}

	public function test_an_address_taken_on_without_proof_is_proven_by_its_first_code_which_ends_every_other_way_in(): void {
		$this->registration( true );
		$account = self::factory()->user->create( array( 'user_email' => 'taker@example.com', 'role' => 'subscriber' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		wp_set_current_user( $account );
		[ $session, $app ] = $this->ways_in( $account );
		// A change asked for on the profile screen, as core keeps it until its link comes back.
		update_user_meta( $account, '_new_email', array( 'hash' => 'asked', 'newemail' => 'owner@example.com' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->change_own_email( 'owner@example.com' );
		// The other order too: a passkey saved after the change, by the session that made it.
		update_user_meta(
			$account,
			Passkeys::META,
			array_merge(
				Passkeys::all( $account ),
				array(
					array(
						'id'      => 'laptop',
						'key'     => 'pem',
						'name'    => 'Laptop',
						'created' => time(),
					),
				)
			)
		);
		wp_set_current_user( 0 );

		$sent = Codes::request( 'owner@example.com' );
		$user = Codes::verify( $sent['token'], $this->sent[0][1] );
		$this->assertSame( $account, $user->ID, 'the address\'s owner has the account now' );
		$this->assertSame( array(), Passkeys::all( $account ), 'no passkey saved before the address was proven still opens it' );
		$this->assertNull( WP_Session_Tokens::get_instance( $account )->get( $session ), 'nor any session from before' );
		$this->assertNull( WP_Application_Passwords::get_user_application_password( $account, $app ), 'nor an application password' );
		$this->assertFalse( wp_check_password( 'known password', get_userdata( $account )->user_pass, $account ), 'nor the password' );
		$this->assertSame( '', get_user_meta( $account, '_new_email', true ), 'nor a change of address still waiting for its link' );
		$this->assertSame( $account, get_current_user_id() );

		// Proven once, the address keeps the account's ways in from then on.
		$session = WP_Session_Tokens::get_instance( $account )->create( time() + DAY_IN_SECONDS );
		wp_set_current_user( 0 );
		$again = Codes::request( 'owner@example.com' );
		Codes::verify( $again['token'], $this->sent[1][1] );
		$this->assertIsArray( WP_Session_Tokens::get_instance( $account )->get( $session ) );
	}

	public function test_an_address_proven_by_core_or_set_by_someone_who_may_keeps_the_accounts_ways_in(): void {
		$account     = self::factory()->user->create( array( 'user_email' => 'mover@example.com' ) );
		[ $session ] = $this->ways_in( $account );

		// Core's own change from the profile screen, as the link in its mail to the new address
		// comes back (wp-admin/user-edit.php).
		wp_set_current_user( $account );
		update_user_meta( $account, '_new_email', array( 'hash' => 'h4sh', 'newemail' => 'moved@example.com' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$_GET['newuseremail'] = 'h4sh';
		wp_update_user( array( 'ID' => $account, 'user_email' => 'moved@example.com' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		delete_user_meta( $account, '_new_email' );
		unset( $_GET['newuseremail'] );
		wp_set_current_user( 0 );
		$sent = Codes::request( 'moved@example.com' );
		$this->assertSame( $account, Codes::verify( $sent['token'], $this->sent[0][1] )->ID );
		$this->assertCount( 1, Passkeys::all( $account ) );
		$this->assertIsArray( WP_Session_Tokens::get_instance( $account )->get( $session ) );

		// An administrator's.
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		wp_update_user( array( 'ID' => $account, 'user_email' => 'set@example.com' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		wp_set_current_user( 0 );
		$sent = Codes::request( 'set@example.com' );
		$this->assertSame( $account, Codes::verify( $sent['token'], $this->sent[1][1] )->ID );
		$this->assertCount( 1, Passkeys::all( $account ) );
		$this->assertIsArray( WP_Session_Tokens::get_instance( $account )->get( $session ) );
	}

	public function test_a_change_only_asked_for_or_made_where_nothing_was_listening_proves_nothing(): void {
		foreach ( array( 'asked', 'unheard' ) as $i => $how ) {
			$account = self::factory()->user->create( array( 'user_email' => "$how@example.com" ) );
			$this->ways_in( $account );
			wp_set_current_user( $account );
			if ( 'asked' === $how ) {
				// The profile screen keeps what was asked for before its mail is answered, and the
				// address then changed over REST: what was asked for is no proof.
				update_user_meta( $account, '_new_email', array( 'hash' => 'h4sh', 'newemail' => "$how-taken@example.com" ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
				$this->change_own_email( "$how-taken@example.com" );
			} else {
				// A site of the network without Riff Sign In, which hears nothing of the change.
				remove_action( 'profile_update', array( Codes::class, 'changed' ) );
				wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
				wp_update_user( array( 'ID' => $account, 'user_email' => "$how-taken@example.com" ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
				add_action( 'profile_update', array( Codes::class, 'changed' ), 10, 2 );
			}
			wp_set_current_user( 0 );
			$sent = Codes::request( "$how-taken@example.com" );
			$this->assertSame( $account, Codes::verify( $sent['token'], $this->sent[ $i ][1] )->ID, $how );
			$this->assertSame( array(), Passkeys::all( $account ), $how );
			wp_set_current_user( 0 );
		}
	}

	public function test_an_account_from_before_keeps_its_ways_in_and_is_proven_from_its_first_code(): void {
		$account     = self::factory()->user->create( array( 'user_email' => 'older@example.com' ) );
		[ $session ] = $this->ways_in( $account );
		delete_user_meta( $account, Codes::PROVEN );
		$sent = Codes::request( 'older@example.com' );
		Codes::verify( $sent['token'], $this->sent[0][1] );
		$this->assertCount( 1, Passkeys::all( $account ) );
		$this->assertIsArray( WP_Session_Tokens::get_instance( $account )->get( $session ) );
		$this->assertNotSame( '', get_user_meta( $account, Codes::PROVEN, true ) );

		// And one that takes on another address itself is judged by the address it had.
		$taker = self::factory()->user->create( array( 'user_email' => 'older-taker@example.com' ) );
		delete_user_meta( $taker, Codes::PROVEN );
		wp_set_current_user( $taker );
		$this->ways_in( $taker );
		$this->change_own_email( 'older-owner@example.com' );
		wp_set_current_user( 0 );
		$sent = Codes::request( 'older-owner@example.com' );
		$this->assertSame( $taker, Codes::verify( $sent['token'], $this->sent[1][1] )->ID );
		$this->assertSame( array(), Passkeys::all( $taker ) );
	}

	public function test_a_password_reset_to_an_address_taken_on_without_proof_ends_every_other_way_in(): void {
		$account = self::factory()->user->create( array( 'user_email' => 'resetter@example.com' ) );
		wp_set_current_user( $account );
		[ $session ] = $this->ways_in( $account );
		$this->change_own_email( 'reset-owner@example.com' );
		wp_set_current_user( 0 );
		reset_password( get_userdata( $account ), 'the owner\'s own' );
		$this->assertSame( array(), Passkeys::all( $account ) );
		$this->assertNull( WP_Session_Tokens::get_instance( $account )->get( $session ) );
		$this->assertTrue( wp_check_password( 'the owner\'s own', get_userdata( $account )->user_pass, $account ), 'the password just set stays' );
		$this->assertTrue( Codes::proven( get_userdata( $account ) ) );
	}

	public function test_a_code_opens_only_the_account_that_still_has_the_address_it_went_to(): void {
		$account = self::factory()->user->create( array( 'user_email' => 'before@example.com' ) );
		$sent    = Codes::request( 'before@example.com' );
		wp_update_user( array( 'ID' => $account, 'user_email' => 'after@example.com' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertSame( 'riff_sign_in_expired', Codes::verify( $sent['token'], $this->sent[0][1] )->get_error_code() );
		$this->assertSame( 0, get_current_user_id() );
	}

	public function test_a_sign_in_answers_to_the_sites_own_login_checks(): void {
		$account = self::factory()->user->create( array( 'user_email' => 'checked@example.com' ) );
		$failed  = array();
		add_action(
			'wp_login_failed',
			static function ( $login ) use ( &$failed ) {
				$failed[] = $login;
			}
		); // phpcs:ignore Generic.Functions.OpeningFunctionBraceKernighanRitchie.ContentAfterBrace, Squiz.Functions.MultiLineFunctionDeclaration.ContentAfterBrace
		foreach ( array( 'authenticate', 'wp_authenticate_user' ) as $i => $hook ) {
			$refuse  = static fn() => new WP_Error( 'second_factor', '<strong>Error:</strong> Use your second factor.' );
			add_filter( $hook, $refuse, 50 );
			$sent    = Codes::request( 'checked@example.com' );
			$refused = Codes::verify( $sent['token'], $this->sent[ $i ][1] );
			remove_filter( $hook, $refuse, 50 );
			$this->assertWPError( $refused, $hook );
			$this->assertSame( 'second_factor', $refused->get_error_code(), $hook );
			$this->assertSame( 'Error: Use your second factor.', $refused->get_error_message(), 'as plain text' );
			$this->assertSame( 0, get_current_user_id(), $hook );
		}
		$this->assertCount( 2, $failed, 'each refusal is a failed login, as core counts one' );
		$sent = Codes::request( 'checked@example.com' );
		$this->assertSame( $account, Codes::verify( $sent['token'], $this->sent[2][1] )->ID, 'and with nothing refusing, the code signs in' );
	}

	public function test_a_new_account_answers_to_the_sites_registration_checks(): void {
		$this->registration( true );
		$refuse = static function ( WP_Error $errors ) {
			$errors->add( 'captcha', '<strong>Error:</strong> Prove you are a person.' );
			return $errors;
		};
		add_filter( 'registration_errors', $refuse );
		$sent    = Codes::request( 'robot@example.com' );
		$refused = Codes::verify( $sent['token'], $this->sent[0][1] );
		$this->assertWPError( $refused );
		$this->assertSame( 'Error: Prove you are a person.', $refused->get_error_message() );
		$this->assertFalse( get_user_by( 'email', 'robot@example.com' ) );
		remove_filter( 'registration_errors', $refuse );

		if ( is_multisite() ) {
			update_site_option( 'banned_email_domains', array( 'banned.example' ) );
			$sent = Codes::request( 'someone@banned.example' );
			$this->assertWPError( Codes::verify( $sent['token'], $this->sent[1][1] ), 'nor from a domain the network bans' );
			$this->assertFalse( get_user_by( 'email', 'someone@banned.example' ) );
		}
	}

	public function test_on_a_network_an_address_has_one_allowance_of_wrong_codes_across_its_sites(): void {
		if ( ! is_multisite() ) {
			$this->markTestSkipped( 'A network only.' );
		}
		self::factory()->user->create( array( 'user_email' => 'everywhere@example.com' ) );
		add_filter( 'riff_sign_in_failed_codes', static fn() => 2 );
		$first = Codes::request( 'everywhere@example.com' );
		$wrong = '000000' === $this->sent[0][1] ? '111111' : '000000';
		Codes::verify( $first['token'], $wrong );
		Codes::verify( $first['token'], $wrong );
		switch_to_blog( self::factory()->blog->create() );
		$second = Codes::request( 'everywhere@example.com' );
		$locked = Codes::verify( $second['token'], $this->sent[1][1] );
		restore_current_blog();
		$this->assertSame( 'riff_sign_in_locked', $locked->get_error_code(), 'another site on the network is no fresh allowance' );

		// A network address's limit stays each site's own, for visitors who share a connection.
		$_SERVER['REMOTE_ADDR'] = '198.51.100.7';
		for ( $i = 0; $i < Codes::PER_IP; $i++ ) {
			Codes::request( "shared$i@example.com" );
		}
		$this->assertSame( 'riff_sign_in_limit', Codes::request( 'onemore@example.com' )->get_error_code() );
		switch_to_blog( self::factory()->blog->create() );
		$elsewhere = Codes::request( 'onemore@example.com' );
		restore_current_blog();
		$this->assertIsArray( $elsewhere );
	}
}
