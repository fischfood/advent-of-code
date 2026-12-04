<?php
/**
 * Day 04: Perilous Pier
 * Part 1: 0.00689 Seconds (57m12s - 3049th < x )
 * Part 2: 0.01445 Seconds (61m03s - 2254th < x < 2720th)
 */

// The usual
$starttime = microtime( true );
// $sample = true;

if ( isset( $sample ) ) {
	$data_1 = explode("\n", file_get_contents('data/data-04-sample.txt'));
	$data_2 = explode("\n", file_get_contents('data/data-04-sample-2.txt'));
} else {
	$data_1 = $data_2 = explode("\n", file_get_contents('data/data-04.txt'));
}

// Part One
function part_one_and_two( $dataset, $implode ) {
	$total = 0;

	// For part two, we combine all of the strings into one
	// Put it into an array to keep functionality, it'll only run once
	if ( $implode ) {
		$dataset = [ implode( '', $dataset ) ];
	}

	foreach ( $dataset as $d ) {

		// Starting at 1, group every string by $i characters
		for ( $i = 1; $i <= strlen( $d ); $i++ ) {
			$chunks = str_split( $d, $i );

			// Compare
			if ( ! checkWild( $chunks ) ) {
				continue;
			}

			// If it made it here, it's at the lowest point
			$total += strlen( $chunks[0] );
			break;
		}
	}

	echo $total;
}

function checkWild( $chunks ) {

	$last = count( $chunks ) - 1;
	$length = strlen( $chunks[0] );

	// Make the last string length match the rest with wildcards
	// rgb vs r becomes rgb vs r??
	if ( strlen( $chunks[$last] !== $length ) ) {
		$chunks[$last] = str_pad( $chunks[$last], $length, '?' );
	}

	// Compare by columns, each chunks first character, then second (if exists), etc.
	for ( $i = 0; $i < $length; $i++ ) {

		// Build a comparison array by keys
		$chars = [];

		foreach( $chunks as $chunk ) {

			// Ignore wildcards
			if ( $chunk[$i] !== '?' ) {
				$chars[$chunk[$i]] = $chunk[$i];

				// if we have more than one non-wild character, it doesn't match
				if ( count( $chars ) > 1 ) {
					return false;
				}
			}
		}
	}

	// If we've made it here, every column of characters match:
	// rgb
	// r??
	// r?b
	// Success
	return true;
}

echo PHP_EOL . 'Day 04: Perilous Pier' . PHP_EOL . 'Part 1: ';
part_one_and_two( $data_1, false );
echo PHP_EOL . 'Part 2: ';
part_one_and_two( $data_2, true );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
