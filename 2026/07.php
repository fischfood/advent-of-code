<?php
/**
 * Day 07: TITLE
 * Part 1: 0.86850 Seconds (40m44s - 2217th < x )
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-07-sample.txt' );
// $data = file_get_contents( 'data/data-07.txt' );

$dataset = explode( "\n", $data );

// Part One
function part_one( $dataset ) {
	$find = [];
	$known = [];

	foreach( $dataset as $d ) {
		if ( str_contains( $d, 'at' ) ) {
			$lc = explode( ' is at ', $d );
			$known[ $lc[0] ] = explode( ',', $lc[1] );
		} elseif ( str_contains( $d, 'between' ) ) {
			$lb = explode( ' is between ', $d );
			$find[ $lb[0] ][ 'needs' ] = explode( ' and ', $lb[1] );
		} else {
			$lxyf = explode( ' is ', $d );
			[ $distance, $needs ] = explode( ' from ', $lxyf[1] );
			$find[ $lxyf[0] ] = [
				'needs' => [$needs],
				'distance' => $distance
			];
		}
	}

	$i = 0;

	while ( ! empty( $find ) ) {
		$start = array_keys( $find );
		foreach( $find as $l => $f ) {
			$has = true;

			$needed = $f['needs'];

			$total = count( $f['needs'] );
			foreach( $f['needs'] as $n ) {
				if ( ! array_key_exists( $n, $known ) ) {
					$has = false;
				}
			}

			if ( $has ) {
				// echo "$i: Checking $l \n";
				if ( $total === 1 ) {
					$distance = explode( ',', $f['distance'] );
					// Distance from point

					$x = $known[$needed[0]][0] + (int) $distance[0];
					$y = $known[$needed[0]][1] + (int) $distance[1];

					$known[$l] = [ $x, $y ];

					unset( $find[$l] );

				} else {

					$x1 = $known[$needed[0]][0];
					$y1 = $known[$needed[0]][1];

					$x2 = $known[$needed[1]][0];
					$y2 = $known[$needed[1]][1];

					$x = ( $x1 + $x2 ) / 2;
					$y = ( $y1 + $y2 ) / 2;

					$known[$l] = [ $x, $y ];
					unset( $find[$l] );

				}
			}
		}
		$left = array_keys( $find );
		if ( $left === $start ) {
			break;
		}
	}

	echo implode( ',', $known['SHOVEL'] );

	// Part 2

	/*
	Notes for later, not doing this tonight, It's 1:04AM and only 721 people have completed part 2, 2285 for Part 1:
	- Coordinates can have multiple names:
	-- THHPP is between QHQV and C
	-- THHPP is between FPH and QHQV
	--- So C === FPH, and I'm also overwriting keys
	- ALSO:
	-- FPH is +105,+186 from ST
	-- DWFMTG is +105,+186 from ST
	--- So FPH === DWFMTG
	*/

}

// Part Two
function part_two( $dataset ) {
	# Do More Things
}

echo PHP_EOL . 'Day 07: TITLE' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
