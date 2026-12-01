<?php
/**
 * Day 01: Dusty Shed
 * Part 1: 0.00012 Seconds (3m00s)
 * Part 2: 0.00012 Seconds (3m32s - 38th < x < 834th)
 */

// The usual
$starttime = microtime( true );
$data = file_get_contents( 'data/data-01-sample.txt' );
// $data = file_get_contents( 'data/data-01.txt' );

$rows = explode( "\n", $data );
$steps = str_split( $data, 1 );

$dataset = $rows;
include_once( '../functions.php' );

// Part One
function part_one( $dataset ) {

	$nums = array_count_values( $dataset );
	arsort( $nums );

	echo array_product( array_slice( array_keys( $nums ), 0, 3) );
}

// Part Two
function part_two( $dataset ) {
	$nums = array_count_values( $dataset );
	asort( $nums );

	echo array_product( array_slice( array_keys( $nums ), 0, 3) );
}

echo PHP_EOL . 'Day 01: Dusty Shed' . PHP_EOL . 'Part 1: ';
part_one( $dataset );
echo PHP_EOL . 'Part 2: ';
part_two( $dataset );
echo PHP_EOL;
echo 'Total time to generate: ' . ( microtime( true ) - $starttime );
echo PHP_EOL;
