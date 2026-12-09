<?php

namespace Zumba;

/**
 * A cast takes no space before the value it casts.
 */
function castSpacing($value) {
	$results = [];
	$results[] = (int)$value;
	$results[] = (int) $value;
	$results[] = (string)  $value;
	$results[] = (bool)
		$value;
	$results[] = (array)[$value];
	return $results;
}
?>
--EXPECT--
--------------------------------------------------------------------------------
FOUND 3 ERRORS AFFECTING 3 LINES
--------------------------------------------------------------------------------
 11 | ERROR | [x] Expected 0 spaces after cast statement; 1 found
 12 | ERROR | [x] Expected 0 spaces after cast statement; 2 found
 13 | ERROR | [x] Expected 0 spaces after cast statement; newline found
--------------------------------------------------------------------------------
