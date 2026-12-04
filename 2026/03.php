<?php
/**
 * Day 03: Foggy Forest
 * Part 1: 0.03195 Seconds (14m15s - 1323rd < x )
 * Part 2: 0.05814 Seconds (26m08s - 888th < x < 1222nd)
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-03-sample.txt' );
$data = file_get_contents( 'data/data-03.txt' );

$dataset = explode( "\n", $data );

// Part One
function part_one( $dataset ) {
	$rows = [];
	foreach ( $dataset as $y => $row ) {
		$row = str_split( $row, 1 );
		foreach ( $row as $x => $char ) {
			if ( $char === '#' ) {
				$rows[$y][] = $x;
			}
		}
	}

	$squares = [];

	foreach ( $rows as $y1 => $xs ) {

		// Make sure there's at least two #'s in a row, otherwise there's no side
		$count = count( $xs );
		if ( $count < 2 ) {
			continue;
		}

		// Take every pair of x's in this row
		for ( $i = 0; $i < $count - 1; $i++ ) {
			for ( $j = $i + 1; $j < $count; $j++ ) {
				$x1 = $xs[ $i ];
				$x2 = $xs[ $j ];

				// Check the remaining rows for any that have both of these x's
				foreach ( $rows as $y2 => $other_xs ) {
					if ( $y2 <= $y1 ) {
						continue;
					}

					if ( ! in_array( $x1, $other_xs, true ) || ! in_array( $x2, $other_xs, true ) ) {
						continue;
					}

					// Really thought part 2 would be rectangles
					// $rectangles[] = [ $x1, $y1, $x2, $y2 ];

					// It's only a square if height === width
					$is_square = ( $y2 - $y1 === $x2 - $x1 );

					if ( $is_square ) {
						$squares[] = [ $x1, $y1, $x2, $y2 ];
					}
				}
			}
		}
	}

	echo count( $squares );
}

// Part Two
function part_two( $dataset ) {
	$points = [];
	$grid = [];

	foreach ( $dataset as $y => $row ) {
		$row = str_split( $row, 1 );
		foreach ( $row as $x => $char ) {
			if ( $char === '#' ) {
				$points[] = [ $y, $x ];
				$grid[$y][$x] = true;
			}
		}
	}

	$squares = [];
	$count = count( $points );

	foreach ( $points as $i => [ $y1, $x1 ] ) {

		// Check every # after this one
		for ( $j = $i + 1; $j < $count; $j++ ) {
			[ $y2, $x2 ] = $points[ $j ];

			// Get the distance fron the first point...
			$y_delta = $y2 - $y1;
			$x_delta = $x2 - $x1;

			// Check from this point for another spot at the same distance
			// but with swapping Y and X, then checking with positive Y, negative X
			$y3 = $y2 + $x_delta;
			$x3 = $x2 - $y_delta;
			if ( ! isset( $grid[$y3][$x3] ) ) {
				continue;
			}

			// Check for last point, opposite direction of 1 to 2
			$y4 = $y3 - $y_delta;
			$x4 = $x3 - $x_delta;
			if ( ! isset( $grid[$y4][$x4] ) ) {
				continue;
			}

			// Squares can be found from more than one corner
			// Save coordinates in order as the key to prevent dupes

			$corners = [ "$y1,$x1", "$y2,$x2", "$y3,$x3", "$y4,$x4" ];
			sort( $corners );
			$squares[ implode( '|', $corners ) ] = true;
		}
	}

	echo count( $squares );
}

echo PHP_EOL . 'Day 03: Foggy Forest' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
