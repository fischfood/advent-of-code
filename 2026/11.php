<?php
/**
 * Day 11: Sprawling Warehouse
 * Part 1: 0.00038 Seconds (20m25s - 1370th < x < 1895th )
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-11-sample.txt' );
// $data = file_get_contents( 'data/data-11.txt' );

$dataset = explode( "\n", $data );

// Part One
function part_one( $dataset ) {
	$acc = 2026;

	foreach( $dataset as $eq ) {
		[$xx, $math] = explode( ' = ' , $eq );

		if ( str_contains( $math, 'if' ) ) {
			[$math, $if] = explode( ' if ' , $math );

			preg_match( '/acc ([<>]) (-?\d+)/', $if, $matches );
			[, $op, $num] = $matches;

			$isltgt = eval( "return $acc $op $num;" );

			if ( $isltgt ) {
				$mte = str_replace( 'acc', '$acc', $math);
				$acc = eval( "return $mte;");
			}

		} else {
			$mte = str_replace( 'acc', '$acc', $math);
			$acc = eval( "return $mte;");
		}
	}

	echo $acc;
}

// Part Two
function part_two( $dataset ) {
	# Dear god
}

echo PHP_EOL . 'Day 11: Sprawling Warehouse' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
