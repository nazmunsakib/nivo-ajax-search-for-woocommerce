<?php
/**
 * Public response payloads must not expose internal bookkeeping keys.
 */

class Test_Response_Payload extends WP_UnitTestCase {

	public function test_strip_internal_keys_removes_correction_bookkeeping() {
		$payload = array(
			'products'        => array(),
			'did_you_mean'    => 'hoodie',
			'_corrected_from' => 'hodie',
			'_corrected_to'   => 'hoodie',
		);

		$out = NivoSearch\Nivo_Ajax_Search::strip_internal_keys( $payload );

		$this->assertArrayNotHasKey( '_corrected_from', $out );
		$this->assertArrayNotHasKey( '_corrected_to', $out );
		$this->assertSame( 'hoodie', $out['did_you_mean'] );
	}

	public function test_cached_payload_keeps_keys_for_analytics_but_rest_strips_them() {
		$response = NivoSearch\Nivo_Ajax_Search::get_instance()->build_search_response( 'hodie', 0 );
		$this->assertIsArray( $response );
		$this->assertSame( 'hodie', $response['_corrected_from'] );

		$request = new WP_REST_Request( 'GET', '/nivo-search/v1/search' );
		$request->set_param( 'q', 'hodie' );
		$data = rest_do_request( $request )->get_data();

		$this->assertArrayNotHasKey( '_corrected_from', $data );
		$this->assertArrayNotHasKey( '_corrected_to', $data );
	}
}
