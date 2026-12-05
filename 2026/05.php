<?php
/**
 * Day 05: Rhythmic Factory
 * Part 1: 0.00066 Seconds (25m32s - 1144th < x )
 * Part 2: 0.03936 Seconds (53m22s - 1855th < x < 2034th)
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-05-sample.txt' );
// $data = file_get_contents( 'data/data-05.txt' );

$dataset = explode( " ", $data );

// Part One
function part_one( $dataset ) {
	$distinct = [];

	// Three presses
	foreach( $dataset as $b1 ) {
		foreach( $dataset as $b2 ) {
			foreach( $dataset as $b3 ) {
				$val = button_presses( [$b1, $b2, $b3] );
				$distinct[ $val ] = $val;
			}
		}
	}

	asort( $distinct );
	echo array_sum( $distinct );
}

// Part Two
function part_two( $dataset ) {
	$max = 9999;

	// Start a queue, and keep track to prevent the same presses
	$queue = [ 0 ];
	$distinct = [ 0 ];

	// Unlimited presses
	while ( ! empty( $queue ) ) {

		// Take and remove the first
		$val = array_shift( $queue );

		// RUN ALL THE PRESSES
		foreach( $dataset as $b ) {

			// Determine outcomes
			$new_val = button_presses( [ $b ], $val );

			// If we've seen this number, we know the outcomes. This path is done
			if ( array_key_exists( $new_val, $distinct ) ) {
				continue;
			}

			// Otherwise, keep going if it's less than the max
			// Add the start to the queue, and log that it's been tested
			if ( $new_val <= $max ) {
				$queue[] = $new_val;
				$distinct[ $new_val ] = $new_val;
			}
		}
	}

	asort( $distinct );
	echo array_sum( $distinct );
}

function button_presses( $buttons, $total = 0 ) {

	foreach( $buttons as $button ) {
		$e = str_replace( ['[',']',], '', $button );

		switch ( $e ) {
			case 'bksp':
				$total = floor( $total / 10 );
				break;
			case 'oct':
				$total = base_convert( $total, 10, 8 );
				break;
			case str_contains( $e, '->'):
				$convert = explode( '->', $e );
				$total = str_replace( $convert[0], $convert[1], $total );
				break;
			case str_contains( $e, '/' ):
				$total = floor( $total / str_replace( '/', '', $e ) );
				break;
			case str_contains( $e, '*' ):
				$total = $total * str_replace( '*', '', $e );
				break;
			default:
				$total = $total . $e;
				break;
		}
	}

	return intval( $total );
}

echo PHP_EOL . 'Day 05: Rhythmic Factory' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
