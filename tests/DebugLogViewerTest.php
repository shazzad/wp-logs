<?php
/**
 * Tests for what the debug log viewer shows.
 *
 * @package Shazzad\WpLogs
 */

use Shazzad\WpLogs\RestController\DebugLogController;
use Shazzad\WpLogs\WpDebugLog;

/**
 * The viewer shows the log file as text, line for line.
 */
class DebugLogViewerTest extends WP_UnitTestCase {
	/**
	 * Log file created for the test, removed afterwards.
	 *
	 * @var string
	 */
	private $log_file;

	public function set_up() {
		parent::set_up();

		$this->log_file = WpDebugLog::get_log_file();
		wp_set_current_user( self::factory()->user->create( [ 'role' => 'administrator' ] ) );
	}

	public function tear_down() {
		if ( file_exists( $this->log_file ) ) {
			unlink( $this->log_file );
		}
		parent::tear_down();
	}

	/**
	 * What the viewer returns for a log with the given content.
	 *
	 * @param string $log Log file content.
	 * @return array
	 */
	private function view( $log ) {
		file_put_contents( $this->log_file, $log );

		$response = ( new DebugLogController() )->get_items( new WP_REST_Request( 'GET', '/swpl/v1/debug-log' ) );

		return $response['data'];
	}

	public function test_plain_log_is_shown_as_written() {
		$log  = "[25-Sep-2026 00:00:00 UTC] PHP Notice:  Undefined variable \$a in /var/www/a.php on line 3\n";
		$data = $this->view( $log );

		$this->assertSame( '<pre>' . $log . '</pre>', $data['content'] );
	}

	public function test_line_with_tags_is_shown_as_text() {
		$data = $this->view( "[25-Sep-2026 00:00:00 UTC] Response: <b>bold</b> <img src=x> & \"quoted\" 'single'\n" );

		$this->assertStringNotContainsString( '<b>', $data['content'] );
		$this->assertStringNotContainsString( '<img', $data['content'] );
		$this->assertStringContainsString( '&lt;b&gt;bold&lt;/b&gt; &lt;img src=x&gt; &amp; &quot;quoted&quot; &#039;single&#039;', $data['content'] );
	}

	public function test_entity_in_a_line_is_shown_as_written() {
		$data = $this->view( "value was &lt;empty&gt; &amp; null\n" );

		$this->assertStringContainsString( 'value was &amp;lt;empty&amp;gt; &amp;amp; null', $data['content'] );
	}

	public function test_closing_pre_tag_in_a_line_stays_inside_the_log() {
		$data = $this->view( "one</pre><p>two</p>\nthree\n" );

		$this->assertSame( 1, substr_count( $data['content'], '<pre>' ) );
		$this->assertSame( 1, substr_count( $data['content'], '</pre>' ) );
		$this->assertStringEndsWith( "three\n</pre>", $data['content'] );
	}

	public function test_line_with_invalid_bytes_still_shows_the_log() {
		$data = $this->view( "first line\nbroken \xC3\x28 bytes <i>here</i>\nlast line\n" );

		$this->assertStringContainsString( 'first line', $data['content'] );
		$this->assertStringContainsString( '&lt;i&gt;here&lt;/i&gt;', $data['content'] );
		$this->assertStringContainsString( 'last line', $data['content'] );
		$this->assertTrue( mb_check_encoding( $data['content'], 'UTF-8' ), 'The response must stay encodable as JSON.' );
	}

	public function test_clear_button_is_still_offered() {
		$data = $this->view( "a line\n" );

		$this->assertStringContainsString( 'id="swpl-wp-debug-log-delete-btn"', $data['footer'] );
	}

	public function test_missing_and_empty_log_messages_keep_their_markup() {
		$this->assertSame( '<code>debug.log</code> file empty.', $this->view( '' )['content'] );

		unlink( $this->log_file );
		$response = ( new DebugLogController() )->get_items( new WP_REST_Request( 'GET', '/swpl/v1/debug-log' ) );

		$this->assertStringStartsWith( '<code>debug.log</code>', $response['data']['content'] );
	}
}
