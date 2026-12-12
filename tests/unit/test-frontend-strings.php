<?php
/**
 * Front-end strings are translatable, and the block input is labelled.
 */

class Test_Frontend_Strings extends WP_UnitTestCase {

	private function localized_strings() {
		$captured = array();
		add_filter(
			'nivo_search_localize_data',
			static function ( $data ) use ( &$captured ) {
				$captured = $data;
				return $data;
			}
		);

		$enqueue = new NivoSearch\Enqueue();
		$method  = new ReflectionMethod( $enqueue, 'localize_scripts' );
		$method->invoke( $enqueue );
		remove_all_filters( 'nivo_search_localize_data' );

		return isset( $captured['strings'] ) ? $captured['strings'] : array();
	}

	public function test_every_string_key_used_by_the_script_is_localized() {
		$js = file_get_contents( dirname( __DIR__, 2 ) . '/assets/js/nivo-search.js' );
		preg_match_all( "/\bstr\(\s*'([a-z_]+)'/", $js, $m );
		$used = array_unique( $m[1] );

		$this->assertNotEmpty( $used );
		$strings = $this->localized_strings();
		foreach ( $used as $key ) {
			$this->assertArrayHasKey( $key, $strings, "JS string '{$key}' is not localized in Enqueue.php." );
			$this->assertNotSame( '', $strings[ $key ] );
		}

		foreach ( array( 'categories', 'tags', 'products', 'recent_searches', 'clear_history', 'remove', 'select_options', 'close', 'quantity', 'decrease_quantity', 'increase_quantity', 'select_options_for', 'add_to_cart_for', 'search_results' ) as $key ) {
			$this->assertContains( $key, $used, "JS should read '{$key}' from localized strings." );
		}
	}

	public function test_script_has_no_hard_coded_section_titles() {
		$js = file_get_contents( dirname( __DIR__, 2 ) . '/assets/js/nivo-search.js' );

		foreach ( array( '>Categories</h4>', '>Tags</h4>', '>Products</h4>', 'aria-label="Remove"', 'aria-label="Quantity"', 'title="Select options"' ) as $literal ) {
			$this->assertStringNotContainsString( $literal, $js );
		}
	}

	public function test_block_input_has_an_aria_label() {
		$block = new NivoSearch\Gutenberg_Block();
		$html  = $block->render_block( array() );

		$this->assertMatchesRegularExpression( '/<input[^>]*type="search"[^>]*aria-label="[^"]+"/', $html );
	}
}
