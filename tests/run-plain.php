<?php
/**
 * Dependency-free test runner: runs tests/RulesTest.php without PHPUnit by
 * providing a tiny stand-in for PHPUnit's TestCase.
 *
 * Usage:  php tests/run-plain.php
 * (If you have PHPUnit installed, just run `phpunit` instead.)
 */
namespace PHPUnit\Framework {
	class TestCase {
		public static $assertions = 0;
		public function assertSame( $expected, $actual ) {
			self::$assertions++;
			if ( $expected !== $actual ) {
				throw new \Exception( 'Expected ' . var_export( $expected, true ) . ' but got ' . var_export( $actual, true ) );
			}
		}
	}
}
namespace {
	require __DIR__ . '/bootstrap.php';
	require __DIR__ . '/RulesTest.php';
	$test = new RulesTest();
	$pass = 0; $fail = 0;
	foreach ( get_class_methods( $test ) as $m ) {
		if ( 0 !== strpos( $m, 'test_' ) ) { continue; }
		try { $test->$m(); $pass++; echo "PASS $m\n"; }
		catch ( Exception $e ) { $fail++; echo "FAIL $m: " . $e->getMessage() . "\n"; }
	}
	echo "\n$pass passed, $fail failed\n";
	exit( $fail ? 1 : 0 );
}
