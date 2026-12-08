<?php
/**
 * Day 08: Word Pass
 * Part 1: 0.00001 Seconds (09m51s - 726th < x )
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-08-sample.txt' );
// $data = file_get_contents( 'data/data-08.txt' );

$dataset = explode( "\n", $data );

// Part One
function part_one( $dataset ) {
	$seed = explode(': ', $dataset[0] )[1];
	$start = explode(': ', $dataset[1] )[1];
	$length = explode(': ', $dataset[2] )[1];

	$needed = (int) $start + $length;

	$i = 0;

	while ( strlen( $seed ) < $needed ) {
		$letters = substr( $seed, $i, $i + 1 );
		$seed .= strrev( $letters );
		$i++;
	}

	echo substr( $seed, $start - 1, $length );
	
}

// Part Two
function part_two( $dataset ) {
	# Do More Things
}

echo PHP_EOL . 'Day 08: Word Pass' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
// part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
