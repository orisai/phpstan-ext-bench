<?php declare(strict_types = 1);

/**
 * @orisai-spaghetti-var-optional bool $wide
 */

$wide = $wide ?? false;
echo $wide ? '<nav class="wide">' : '<nav>';
