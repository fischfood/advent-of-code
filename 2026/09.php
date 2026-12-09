<?php
/**
 * Day 09: Peaceful Parlor
 * Part 1: 0.04551 Seconds (70m22s - 1536th < x < 1673rd )
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-09-sample.txt' );
// $data = file_get_contents( 'data/data-09.txt' );

$dataset = explode( "\n", $data );

// Part One
function part_one( $dataset ) {
	$grid = [];
	$check = [];
	$print = [];

	$cost = [
		'|' => 2,
		'-' => 3,
		'F' => 5,
		'7' => 7,
		'L' => 11,
		'J' => 13,
	];

	foreach( $dataset as $y => $row ) {
		foreach( str_split( $row, 1 ) as $x => $char ) {
			$grid[$y][$x] = $char;

			if ( '.' === $char ) {
				$check["$y,$x"] = [$y, $x];
			} elseif ( '#' !== $char ) {
				$print["$y,$x"] = $cost[$char];
			}
		}
	}

	$size = count( $dataset );

	$run = true;

	while ( $run === true ) {
		$start_count = count( $check );

		foreach( $check as $coord => [ $y, $x ] ) {
			// Check all 4 directions

			// | = Vertical
			// - = Horizontal
			// F = Down and Right
			// 7 = Down and Left
			// L = Up and Left
			// J = Up and Right
			// # = Blocked (Can't Assign)

			$left = $right = $up = $down = 1;
			$char = false;

			// Check Up
			if ( ! isset( $grid[$y - 1][$x] ) || in_array( $grid[$y - 1][$x], ['#', '-', 'L', 'J'], true ) ) {
				$up = 0;
			}
			
			// Down
			if ( ! isset( $grid[$y + 1][$x] ) || in_array( $grid[$y + 1][$x], ['#', '-', '7', 'F'], true ) ) {
				$down = 0;
			}

			// Left
			if ( ! isset( $grid[$y][$x - 1] ) || in_array( $grid[$y][$x - 1], ['#', '|', '7', 'J'], true ) ) {
				$left = 0;
			}

			// Right
			if ( ! isset( $grid[$y][$x + 1] ) || in_array( $grid[$y][$x + 1], ['#', '|', 'L', 'F'], true ) ) {
				$right = 0;
			}

			if ( $up + $down + $left + $right === 2 ) {
				if ( $up ) {
					$char = '|';
					if ( $left ) { $char = 'J'; }
					if ( $right ) { $char = 'L'; }
				} elseif ( $down ) {
					$char = 'F';
					if ( $left ) { $char = '7'; }
				} else {
					$char = '-';
				}
			}

			// Also check forced direction
			// Up + ...
			if ( isset( $grid[$y - 1][$x] ) && in_array( $grid[$y - 1][$x], ['|', '7', 'F'], true ) ) {
				// Down
				if ( isset( $grid[$y + 1][$x] ) && in_array( $grid[$y + 1][$x], ['|', 'L', 'J'] ) ) { $char = '|'; }
				// Left
				if ( isset( $grid[$y][$x - 1] ) && in_array( $grid[$y][$x - 1], ['-', 'L', 'F'] ) ) { $char = 'J'; }
				// Right
				if ( isset( $grid[$y][$x + 1] ) && in_array( $grid[$y][$x + 1], ['-', 'J', '7'] ) ) { $char = 'L'; }
			} 
			// Down + ...
			elseif ( isset( $grid[$y + 1][$x] ) && in_array( $grid[$y + 1][$x], ['|', 'L', 'J'] ) ) {
				// Left
				if ( isset( $grid[$y][$x - 1] ) && in_array( $grid[$y][$x - 1], ['-', 'L', 'F'] ) ) { $char = '7'; }
				// Right
				if ( isset( $grid[$y][$x + 1] ) && in_array( $grid[$y][$x + 1], ['-', 'J', '7'] ) ) { $char = 'F'; }
			}
			// Else Left + Right
			elseif ( isset( $grid[$y][$x - 1] ) && in_array( $grid[$y][$x - 1], ['-', 'L', 'F'] ) ) {
				if ( isset( $grid[$y][$x + 1] ) && in_array( $grid[$y][$x + 1], ['-', 'J', '7'] ) ) { $char = '-'; }
			}
			
			if ( $char ) {
				$grid[$y][$x] = $char;
				$print["$y,$x"] = $cost[$char];
				unset( $check[$coord] );
			}

		}

		$end_count = count( $check );
		if ( $start_count === $end_count ) {
			$run = false;
		}
	}

	// Show Grid
	// foreach( $grid as $g ) {
	// 	echo "\n" . implode( '', $g );
	// }
	// echo "\n";

	$total = 0;
	foreach( $print as $coord => $p ) {
		[$y, $x] = explode(',', $coord );
		$total += $p * ( ( $y + 1 ) + ( $x * 1000 ) );
	}

	echo $total;
}

// Part Two
function part_two( $dataset ) {
	# Do More Things
}

echo PHP_EOL . 'Day 09: Peaceful Parlor' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
