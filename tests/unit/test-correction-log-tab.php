<?php
/**
 * The correction log is reachable from the admin and no upsell copy remains.
 */

class Test_Correction_Log_Tab extends WP_UnitTestCase {

	public function test_tab_renders_through_the_analytics_page() {
		wp_set_current_user( $this->factory()->user->create( array( 'role' => 'administrator' ) ) );
		new NivoSearch\Search_Analytics_Page();

		ob_start();
		do_action( 'nivo_render_analytics_tab' );
		$html = ob_get_clean();

		$this->assertStringContainsString( 'nivo-analytics-wrap', $html );
		$this->assertStringNotContainsString( 'Coming Soon', $html );
	}

	public function test_settings_page_lists_the_corrections_tab() {
		$source = file_get_contents( dirname( __DIR__, 2 ) . '/includes/admin/Admin_Settings.php' );

		$this->assertStringContainsString( "'corrections'", $source );
		$this->assertStringContainsString( 'nivo_render_analytics_tab', $source );
	}

	public function test_no_upgrade_to_pro_strings_in_admin() {
		foreach ( array( 'includes/admin/Search_Optimization.php', 'includes/classes/Typo_Manager.php' ) as $file ) {
			$source = file_get_contents( dirname( __DIR__, 2 ) . '/' . $file );
			$this->assertStringNotContainsString( 'Upgrade to', $source );
			$this->assertStringNotContainsString( 'Pro tier', $source );
		}
	}
}
