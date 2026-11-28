<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit0ControlFactory;
use function PHPStan\dumpType;

require_once __DIR__ . '/../../bootstrap.php';

$factory = $container->getByType(Edit0ControlFactory::class);
$form = $factory->create()->createForm(null);
dumpType($factory);
dumpType($form['t0x0']);
include __DIR__ . '/render.php';
dumpType($form['c0x1']);
