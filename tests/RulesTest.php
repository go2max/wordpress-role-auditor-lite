<?php

use PHPUnit\Framework\TestCase;

final class RulesTest extends TestCase {

	public function test_enabled_returns_only_sensitive_capabilities_that_are_true() {
		$capabilities = array(
			'manage_options' => true,
			'edit_posts'      => true,
			'edit_users'      => false,
			'unfiltered_html' => true,
		);
		$this->assertSame( array( 'manage_options', 'unfiltered_html' ), WRA_Rules::enabled( $capabilities ) );
	}

	public function test_enabled_returns_empty_array_for_no_sensitive_caps() {
		$this->assertSame( array(), WRA_Rules::enabled( array( 'edit_posts' => true ) ) );
	}

	public function test_user_signal_no_role() {
		$this->assertSame( 'no-role', WRA_Rules::user_signal( array(), array( 'administrator' ) ) );
	}

	public function test_user_signal_standard() {
		$this->assertSame( 'standard', WRA_Rules::user_signal( array( 'subscriber' ), array( 'administrator' ) ) );
	}

	public function test_user_signal_privileged() {
		$this->assertSame( 'privileged', WRA_Rules::user_signal( array( 'administrator' ), array( 'administrator' ) ) );
	}

	public function test_user_signal_multiple_privileged_roles() {
		$this->assertSame(
			'multiple-privileged-roles',
			WRA_Rules::user_signal( array( 'administrator', 'shop_manager' ), array( 'administrator', 'shop_manager' ) )
		);
	}
}
