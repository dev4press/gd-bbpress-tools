<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders enabled BBCodes and explicitly allowed WordPress shortcodes.
 */
class GDBTOBBCodeRenderer {
	private array $callbacks;
	private array $additional_shortcodes;
	private array $registered_shortcodes = array();
	private array $allowed_shortcodes = array();

	public function __construct( array $callbacks, array $additional_shortcodes = array() ) {
		$this->callbacks             = $callbacks;
		$this->additional_shortcodes = $additional_shortcodes;
	}

	/**
	 * Renders plugin-owned BBCodes and explicitly allowed registered shortcodes.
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
		$allowed    = $this->get_allowed_shortcodes( $registered );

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

	private function get_allowed_shortcodes( array $registered ) : array {
		// Nested renders see the already-restricted registry.
		if ( $registered === $this->registered_shortcodes || $registered === $this->allowed_shortcodes ) {
			return $this->allowed_shortcodes;
		}

		$allowed = array();

		foreach ( $this->callbacks as $tag => $callback ) {
			if ( ( $registered[ $tag ] ?? null ) === $callback ) {
				$allowed[ $tag ] = $callback;
			}
		}

		foreach ( $this->additional_shortcodes as $tag ) {
			$callback = $registered[ $tag ] ?? null;

			if ( is_callable( $callback ) ) {
				$allowed[ $tag ] = $callback;
			}
		}

		$this->registered_shortcodes = $registered;
		$this->allowed_shortcodes    = $allowed;

		return $allowed;
	}
}
