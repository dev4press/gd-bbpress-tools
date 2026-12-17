<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders enabled plugin BBCodes using the WordPress shortcode parser.
 */
class GDBTOBBCodeRenderer {
	private array $callbacks;

	public function __construct( array $callbacks ) {
		$this->callbacks = $callbacks;
	}

	/**
	 * Renders only callbacks that this plugin registered and still owns.
	 *
	 * @param string $content Content containing BBCodes.
	 * @param bool   $unautop Whether to remove automatic paragraphs around standalone BBCodes.
	 */
	public function render( string $content, bool $unautop = false ) : string {
		global $shortcode_tags;

		if ( ! str_contains( $content, '[' ) || empty( $shortcode_tags ) ) {
			return $content;
		}

		$registered = $shortcode_tags;
		$allowed    = array();

		foreach ( $this->callbacks as $tag => $callback ) {
			if ( ( $registered[ $tag ] ?? null ) === $callback ) {
				$allowed[ $tag ] = $callback;
			}
		}

		if ( empty( $allowed ) ) {
			return $content;
		}

		$shortcode_tags = $allowed;

		try {
			if ( $unautop ) {
				$content = shortcode_unautop( $content );
			}

			return do_shortcode( $content );
		} finally {
			$shortcode_tags = $registered;
		}
	}
}
