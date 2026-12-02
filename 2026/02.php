<?php
/**
 * Day 02: Fulminating Farmland
 * Part 1: 0.00019 Seconds (29m31s - 3565th < x )
 * Part 2: 0.00010 Seconds (55m55s - 4113rd < x < 4694th)
 */

// The usual
$starttime = microtime( true );

// Samples: number => [ part 1, part 2 ]
$samples = [
	1 => [ 'obbvb',  'rybryb' ],
	2 => [ 'roygbv', 'vrvbvg' ],
	3 => [ 'vbgyor', 'groovyyoyo' ],
	4 => [ 'vvvvvv', 'roygbvroygbvroygbv' ],
];

// Set a sample number, or uncomment the real file line
$dataset = 1;
// $dataset = trim( file_get_contents( 'data/data-02.txt' ) );

[ $data_one, $data_two ] = is_int( $dataset ) ? $samples[ $dataset ] : [ $dataset, $dataset ];
$dataset_one = str_split( $data_one, 1 );
$dataset_two = str_split( $data_two, 1 );

// Part One
function part_one( $dataset ) {
	$start = 0;
	$distance = 0;
	$string = str_split( 'roygbv', 1 );

	$letter = $string[$start];

	foreach( $dataset as $k => $d ) {
		if ( $d === $letter ) {
			$distance += count($string);
		} else {
			$to = array_search( $d, $string );
			$moved = $to - $start;

			if ( $moved < 1 ) {
				$moved += count($string);
			}
			$start = array_search( $d, $string );
			$letter = $d;
			$distance += $moved;
		}
	}

	echo $distance;
}

// Part Two
function part_two( $dataset ) {
	$start = 0;
	$distance = 0;
	$letter = 'r';
	$string = str_split( 'roygbv', 1 );

	$totals = array_count_values( $dataset );

	if ( array_key_exists( $letter, $totals ) ) {
		$distance += $totals[$letter] * count($string);
		unset( $totals[$letter] );
	}

	while ( count($totals) ) {
		$this_dis = 0;

		foreach( $totals as $l => $t ) {
			$to = array_search( $l, $string );
			$moved = $to - $start;

			if ( $moved < 1 ) {
				$moved += count($string);
			}

			if ( $moved > $this_dis ) {
				$this_dis = $moved;
				$letter = $l;
			}
		}

		$start = array_search( $letter, $string );
		$distance += $this_dis + ( ( $totals[$letter] - 1 ) * count($string) );

		unset( $totals[$letter] );
	}

	echo $distance;
}

echo PHP_EOL . 'Day 02: Fulminating Farmland' . PHP_EOL . 'Part 1: ';
part_one( $dataset_one );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset_two );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
