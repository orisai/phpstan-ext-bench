<?php declare(strict_types = 1);

/**
 * @var-optional bool $wide
 */

$wide = $wide ?? false;
echo $wide ? '<nav class="wide">' : '<nav>';
