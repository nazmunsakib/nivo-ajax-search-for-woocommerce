<?php
/**
 * Typo correction: no-op "corrections" must not surface as "Did you mean".
 */

class Test_Typo_Correction extends WP_UnitTestCase {

	public function set_up() {
		parent::set_up();
		delete_transient( NivoSearch\Typo_Manager::CACHE_TRANSIENT );
		delete_option( NivoSearch\Typo_Manager::CUSTOM_RULES_OPTION );
	}

	public function tear_down() {
		delete_transient( NivoSearch\Typo_Manager::CACHE_TRANSIENT );
		delete_option( NivoSearch\Typo_Manager::CUSTOM_RULES_OPTION );
		parent::tear_down();
	}

	public function test_valid_word_near_a_misspelling_key_is_not_corrected() {
		$from = null;
		$to   = null;
		$out  = NivoSearch\Typo_Manager::correct_query( 'headphones', $from, $to );

		$this->assertSame( 'headphones', $out );
		$this->assertNull( $from );
		$this->assertNull( $to );
	}

	public function test_comparison_ignores_case() {
		$from = null;
		$to   = null;
		$out  = NivoSearch\Typo_Manager::correct_query( 'Headphones', $from, $to );

		$this->assertSame( 'Headphones', $out );
		$this->assertNull( $to );
	}

	public function test_genuine_typo_is_still_corrected() {
		$from = null;
		$to   = null;
		$out  = NivoSearch\Typo_Manager::correct_query( 'hodie', $from, $to );

		$this->assertSame( 'hoodie', $out );
		$this->assertSame( 'hodie', $from );
		$this->assertSame( 'hoodie', $to );
	}

	public function test_self_mapping_custom_rule_does_not_produce_did_you_mean_or_log() {
		update_option(
			NivoSearch\Typo_Manager::CUSTOM_RULES_OPTION,
			array( array( 'from' => 'headphons', 'to' => 'headphons' ) )
		);
		delete_transient( NivoSearch\Typo_Manager::CACHE_TRANSIENT );
		update_option( 'nivo_search_show_did_you_mean', 1 );

		$response = NivoSearch\Nivo_Ajax_Search::get_instance()->build_search_response( 'headphons', 0 );

		$this->assertIsArray( $response );
		$this->assertArrayNotHasKey( 'did_you_mean', $response );
		$this->assertArrayNotHasKey( '_corrected_to', $response );
	}

	public function test_valid_word_with_no_results_has_no_did_you_mean() {
		update_option( 'nivo_search_show_did_you_mean', 1 );

		$response = NivoSearch\Nivo_Ajax_Search::get_instance()->build_search_response( 'headphones', 0 );

		$this->assertIsArray( $response );
		$this->assertArrayNotHasKey( 'did_you_mean', $response );
		$this->assertArrayNotHasKey( '_corrected_to', $response );
	}
}
