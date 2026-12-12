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

	public function test_user_signal_one_privileged_among_several_roles_is_privileged() {
		$this->assertSame( 'privileged', WRA_Rules::user_signal( array( 'editor', 'administrator' ), array( 'administrator' ) ) );
	}

	public function test_csv_cell_neutralises_formula_prefixes() {
		foreach ( array( '=HYPERLINK("http://x")', '+1', '-2+3', '@SUM(A1)', "\tcmd", "\rcmd" ) as $value ) {
			$this->assertSame( "'" . $value, WRA_Rules::csv_cell( $value ) );
		}
	}

	public function test_csv_cell_leaves_normal_values_alone() {
		$this->assertSame( 'maria.chen', WRA_Rules::csv_cell( 'maria.chen' ) );
		$this->assertSame( 'a=b', WRA_Rules::csv_cell( 'a=b' ) );
		$this->assertSame( '', WRA_Rules::csv_cell( '' ) );
		$this->assertSame( '12', WRA_Rules::csv_cell( 12 ) );
	}

	public function test_apply_limit_exactly_at_limit_is_not_truncated() {
		$this->assertSame( array( array( 1, 2, 3 ), false ), WRA_Rules::apply_limit( array( 1, 2, 3 ), 3 ) );
	}

	public function test_apply_limit_over_limit_is_truncated() {
		$this->assertSame( array( array( 1, 2, 3 ), true ), WRA_Rules::apply_limit( array( 1, 2, 3, 4 ), 3 ) );
	}

	public function test_apply_limit_under_limit() {
		$this->assertSame( array( array( 1 ), false ), WRA_Rules::apply_limit( array( 1 ), 3 ) );
	}
}
