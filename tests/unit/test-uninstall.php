<?php
/**
 * uninstall.php removes every option the plugin registers when the opt-in is on.
 */

class Test_Uninstall extends WP_UnitTestCase {

	/**
	 * Collect every option name the plugin reads or writes, straight from source.
	 *
	 * @return string[]
	 */
	private function registered_options() {
		$root    = dirname( __DIR__, 2 );
		$files   = array( $root . '/nivo-ajax-search-for-woocommerce.php' );
		$iterator = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root . '/includes', FilesystemIterator::SKIP_DOTS ) );
		foreach ( $iterator as $file ) {
			if ( 'php' === $file->getExtension() ) {
				$files[] = $file->getPathname();
			}
		}

		$options = array();
		foreach ( $files as $file ) {
			$source = file_get_contents( $file );
			if ( preg_match_all( "/(?:get|update|add)_option\(\s*'(nivo_search_[a-z_]+)'/", $source, $m ) ) {
				$options = array_merge( $options, $m[1] );
			}
			if ( preg_match_all( "/const\s+[A-Z_]*OPTION[A-Z_]*\s*=\s*'(nivo_search_[a-z_]+)'/", $source, $m ) ) {
				$options = array_merge( $options, $m[1] );
			}
		}

		return array_values( array_unique( $options ) );
	}

	private function run_uninstall() {
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'nivo-ajax-search-for-woocommerce/nivo-ajax-search-for-woocommerce.php' );
		}
		include dirname( __DIR__, 2 ) . '/uninstall.php';
	}

	public function test_opt_in_uninstall_deletes_every_registered_option() {
		$options = $this->registered_options();
		$this->assertContains( 'nivo_search_ranking', $options );
		$this->assertContains( 'nivo_search_merch_rules', $options );
		$this->assertContains( 'nivo_search_index_job', $options );

		foreach ( $options as $option ) {
			update_option( $option, 'x' );
		}
		update_option( 'nivo_search_delete_data_on_uninstall', 'yes' );

		$this->run_uninstall();

		foreach ( $options as $option ) {
			$this->assertFalse( get_option( $option ), "Option {$option} survived uninstall." );
		}
	}

	public function test_default_uninstall_keeps_user_settings() {
		update_option( 'nivo_search_delete_data_on_uninstall', 'no' );
		update_option( 'nivo_search_ranking', array( 'weight_title' => 5 ) );

		$this->run_uninstall();

		$this->assertSame( array( 'weight_title' => 5 ), get_option( 'nivo_search_ranking' ) );
	}
}
