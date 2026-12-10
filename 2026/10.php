<?php
/**
 * Day 10: Icy Expanse
 * Part 1: 0.00231 Seconds (26m51s - 1065th < x <  )
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-10-sample.txt' );
// $data = file_get_contents( 'data/data-10.txt' );

$dataset = explode( "\n\n", $data );
include_once( '../functions.php' );

// Part One
function part_one( $dataset ) {
	$region_totals = [];

	foreach( $dataset as $region ) {
		$map = [];
		$starts = [];
		$shelters = [];

		foreach( explode( "\n", $region ) as $y => $row ) {
			foreach( str_split( $row, 1 ) as $x => $char ) {
				$map[$y][$x] = $char;

				if ( $char === '@' ) {
					$starts[] = [ $x, $y ];
				}

				if ( $char === 'S' ) {
					$shelters[] = [ $x, $y ];
				}
			}
		}

		$y_bounds = count($map);
    	$x_bounds = count($map[0]);

		$total = 0;

		foreach ( $starts as $i => $s ) {
			$path = bfs( $s, $shelters[$i], $map, $x_bounds, $y_bounds );
			$total += count( $path ) - 1;
		}

		$region_totals[] = $total;

	}

	echo array_product( $region_totals );
}

// Part Two
function part_two( $dataset ) {
	# Do More Things
}

echo PHP_EOL . 'Day 10: Icy Expanse' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
