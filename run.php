<?php
/**
 * Runs `wp i18n make-pot` without loading WordPress.
 *
 * @package MakePOT_TSF
 *
 * Usage: php run.php <source> <destination> [-- extra make-pot args]
 */

/**
 * MakePOT for TSF files via WP-CLI i18n
 * Copyright (C) 2026 Sybre Waaijer, CyberWire B.V. (https://cyberwire.nl/)
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License version 3 as published
 * by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

$root = __DIR__;
$args = array_slice( $argv, 1 );

if ( \count( $args ) < 2 ) {
	fwrite(
		STDERR,
		"Usage: php run.php <source> <destination> [-- extra make-pot args]\n",
	);
	exit( 1 );
}

if ( ! function_exists( 'mb_ereg' ) ) {
	fwrite(
		STDERR,
		"The mbstring extension is required (ext-mbstring).\n",
	);
	exit( 1 );
}

$wp = "$root/vendor/wp-cli/wp-cli/php/boot-fs.php";

if ( ! is_file( $wp ) ) {
	fwrite(
		STDERR,
		"WP-CLI missing at $wp. Run composer install in $root.\n",
	);
	exit( 1 );
}

$source      = array_shift( $args );
$destination = array_shift( $args );

if ( $args && '--' === $args[0] )
	array_shift( $args );

$cmd = array_merge(
	[
		PHP_BINARY,
		$wp,
		'i18n',
		'make-pot',
		$source,
		$destination,
	],
	$args,
);

$proc = proc_open(
	$cmd,
	[
		0 => STDIN,
		1 => STDOUT,
		2 => STDERR,
	],
	$pipes,
	$root,
);

if ( ! is_resource( $proc ) ) {
	fwrite(
		STDERR,
		"Could not start WP-CLI.\n",
	);
	exit( 1 );
}

exit( proc_close( $proc ) );
