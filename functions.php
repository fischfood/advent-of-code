<?php
// Djikstra Helper
function calculate_total_distance( $path, $distances ) {
    $total_distance = 0;

    for ( $i = 0; $i < count($path) - 1; $i++ ) {
        $from = $path[$i];
        $to = $path[$i + 1];
        $total_distance += $distances[$from][$to];
    }

    return $total_distance;
}

// Djikstra Helper
function get_permutations( $data ) {

    if ( count( $data ) <= 1) {
        return [$data];
    }

    $permutations = [];

    foreach ( $data as $k => $d ) {
        $remaining = $data;
        unset( $remaining[$k] );

        foreach ( get_permutations($remaining) as $permutation ) {
            $permutations[] = array_merge( [$d], $permutation );
        }
    }

    return $permutations;
}

// Djikstra
function find_all_routes($map, $distances) {
    $locations = array_keys($map);
    $routes = [];
    $permutations = get_permutations($locations);

    foreach ($permutations as $path) {

        $total_distance = calculate_total_distance( $path, $distances );
        $routes[] = [
            'path' => $path,
            'distance' => $total_distance
        ];
    }

    return $routes;
}

// BFS - shortest path on a grid, # is a wall
if ( ! function_exists( 'bfs' ) ) {
    function bfs( $start, $end, $map, $x_bounds, $y_bounds ) {

        $queue = [];
        $visited = [];
        $previous = [];

        $directions = [
            'N' => [0, -1],
            'S' => [0, 1],
            'E' => [1, 0],
            'W' => [-1, 0],
        ];

        $queue[] = [$start[0], $start[1]];
        $visited[$start[1]][$start[0]] = true;

        while ( ! empty( $queue ) ) {

            [$x,$y] = array_shift($queue);

            // If we reached the end, reconstruct the path
            if ($x === $end[0] && $y === $end[1]) {
                $path = [];
                while (isset($previous[$y][$x])) {
                    $path[] = [$x, $y];
                    list($x, $y) = $previous[$y][$x];
                }
                $path[] = $start; // Add the starting point
                return array_reverse($path); // Reverse the path to get it from start to end
            }

            // Explore all 4 directions
            foreach ($directions as $move) {
                $new_x = $x + $move[1];
                $new_y = $y + $move[0];

                // Check boundaries and walls
                if ($new_x >= 0 && $new_x <= $x_bounds && $new_y >= 0 && $new_y <= $y_bounds && $map[$new_y][$new_x] !== '#' && !isset($visited[$new_y][$new_x])) {
                    $visited[$new_y][$new_x] = true;
                    $queue[] = [$new_x, $new_y];
                    $previous[$new_y][$new_x] = [$x, $y]; // Track the previous step
                }
            }
        }

        return false;
    }
}
?>