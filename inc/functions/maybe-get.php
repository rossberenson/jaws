<?php
/**
 * Safe array access.
 *
 * @package jaws
 */

/**
 * Get a value from an array if the key exists.
 *
 * Kept for backwards compatibility; prefer `$array[ $key ] ?? $default_value`.
 *
 * @param array      $data          Array to read from.
 * @param string|int $key           Key.
 * @param mixed      $default_value Value returned when the key does not exist.
 *
 * @return mixed
 */
function jaws_maybe_get( $data = [], $key = 0, $default_value = null ) {
	return $data[ $key ] ?? $default_value;
}
