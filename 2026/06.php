<?php
/**
 * Day 06: Obscured Airfield
 * Part 1: 0.86850 Seconds (29m08s - 1214th < x )
 * Part 2: 0.87001 Seconds (1h42m15s - 1511th < x < 1588th)
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-06-sample.txt' );
// $data = file_get_contents( 'data/data-06.txt' );

ini_set('memory_limit', '10G');

$dataset = explode( "\n", $data );

// Part One
function part_one( $dataset ) {
	$connections = [];
	$totals = [];

	foreach( $dataset as $d ) {
		[$start, $endpoints] = explode( '-', $d );
		$ends = explode( ',', $endpoints );

		foreach( $ends as $end ) {
			$connections[ $start ][ $end ] = true;
			$connections[ $end ][ $start ] = true;
		}
	}

	// Points with only 2 connections are corners, 3 are sides, 4 are within
	foreach( $connections as $point => $c ) {
		$totals[$point] = count( $c );
	}

	asort( $totals );

	// Get only corners
	$corners   = array_keys( $totals, 2 );
	$distances = build_distances( $connections );

	$corner_totals = [];

	// Grab any corner as the first
	$tl = array_shift( $corners );

	// Get distance to each other corner, sort long to short
	foreach ( $corners as $corner ) {
		$corner_totals[ $corner ] = calculate_total_distance( [ $tl, $corner ], $distances );
	}

	arsort( $corner_totals );

	$cts = array_keys( $corner_totals );

	$tr = $cts[2];
	$bl = $cts[1];
	$br = $cts[0]; // Furthest, Opposite side

	// Get left and right paths
	$side_a_path = shortest_path( $tl, $bl, $connections, $distances );
	$side_b_path = shortest_path( $tr, $br, $connections, $distances );

	// Find the middle of each
	$length_mid = (int) floor( count( $side_a_path ) / 2 );
	$a_middle = $side_a_path[ $length_mid ];
	$b_middle = $side_b_path[ $length_mid ];

	// Get the middle from these = middle X, middle Y
	$middle_path = shortest_path( $a_middle, $b_middle, $connections, $distances );

	// echo $middle_path[ $length_mid ];

	// echo count( $side_a_path );

	// Part 2 here

	// Get total steps to determine X,Y change
	$length = $distances[ $tl ][ $tr ];

	// Get distance from two points on the same side
	$coords_123 = [];
	for ( $i = 1; $i <= 3; $i++ ) {
		$tld = $distances[ $tl ][ $i ];
		$trd = $distances[ $tr ][ $i ];

		// Manhattan X change = ( a - b + L ) / 2
		// Manhattan Y chage = ( a + b - L ) / 2
		$og_x = ( $tld - $trd + $length ) / 2;
		$og_y = ( $tld + $trd - $length ) / 2;

		$coords_123[$i] = [$og_x, $og_y];
	}

	// Sample
	$want_1 = [11,20];
	$want_2 = [10,22];
	$want_3 = [12,20];

	// Real
	// $want_1 = [47,30];
	// $want_2 = [29,59];
	// $want_3 = [56,35];

	// Check if my grid direction is correct
	$og_1 = $coords_123[1];
	$og_2 = $coords_123[2];

	// Get my x,y delta
	$mine = [ $og_2[0] - $og_1[0], $og_2[1] - $og_1[1] ];

	// Get puzzle's expected x,y delta
	$want = [ $want_2[0] - $want_1[0], $want_2[1] - $want_1[1] ];

	// Compare my x delta to the puzzle's x delta
	$swap = abs( $mine[0] ) !== abs( $want[0] );

	// If they don't equal, the x,y coords are swapped
	// Flip on the diagonal
	if ( $swap ) {
		$mine = [ $mine[1], $mine[0] ];
	}

	// Now check again to see if X and Y need to be mirrored either way
	$flip_x = $mine[0] === $want[0] ? 1 : -1;
	$flip_y = $mine[1] === $want[1] ? 1 : -1;

	// Set my coordinates to face the same way as the puzzle's
	foreach ( $coords_123 as $i => [ $x, $y ] ) {
		if ( $swap ) {
			[ $x, $y ] = [ $y, $x ];
		}

		$coords_123[ $i ] = [ $x * $flip_x, $y * $flip_y ];
	}

	// Grab offset needed to match puzzle coords
	$offset = [ $want_1[0] - $coords_123[1][0], $want_1[1] - $coords_123[1][1] ];

	// Get original coordinates for a specific ID
	// Sample = 7, Real = 2026
	$id = 7;
	// $id = 2026;

	// Do the same as before for points 1, 2, and 3, but for this ID
	$tl_id = $distances[ $tl ][ $id ];
	$tr_id = $distances[ $tr ][ $id ];

	$id_x = ( $tl_id - $tr_id + $length ) / 2;
	$id_y = ( $tl_id + $tr_id - $length ) / 2;

	// Apply the same swaps
	if ( $swap ) {
		[ $id_x, $id_y ] = [ $id_y, $id_x ];
	}
	$id_x *= $flip_x;
	$id_y *= $flip_y;

	// Add the offset
	$id_real = [ $id_x + $offset[0], $id_y + $offset[1] ];

	echo implode( ',', $id_real );
	
}

// Part Two
function part_two( $dataset ) {
	// The light with ID 1 goes at coordinates 47,30.
	// The light with ID 2 goes at coordinates 29,59.
	// The light with ID 3 goes at coordinates 56,35.
}


function shortest_path( $from, $to, $connections, $distances ) {
	$path    = [ $from ];
	$current = $from;

	while ( $current !== $to ) {
		foreach ( array_keys( $connections[ $current ] ) as $next ) {
			if ( $distances[ $next ][ $to ] === $distances[ $current ][ $to ] - 1 ) {
				$current = $next;
				$path[]  = $next;
				break;
			}
		}
	}

	return $path;
}

function build_distances( $connections ) {
	$distances = [];

	foreach ( array_keys( $connections ) as $source ) {
		$distances[ $source ] = [ $source => 0 ];
		$queue = [ $source ];

		while ( $queue ) {
			$current = array_shift( $queue );

			foreach ( array_keys( $connections[ $current ] ) as $next ) {
				if ( ! isset( $distances[ $source ][ $next ] ) ) {
					$distances[ $source ][ $next ] = $distances[ $source ][ $current ] + 1;
					$queue[] = $next;
				}
			}
		}
	}

	return $distances;
}

function calculate_total_distance( $path, $distances ) {
    $total_distance = 0;

    for ( $i = 0; $i < count($path) - 1; $i++ ) {
        $from = $path[$i];
        $to = $path[$i + 1];
        $total_distance += $distances[$from][$to];
    }

    return $total_distance;
}

echo PHP_EOL . 'Day 06: Obscured Airfield' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
// part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
