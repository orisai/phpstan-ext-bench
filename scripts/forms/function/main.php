<?php declare(strict_types = 1);

use Nette\Forms\Form;
use function PHPStan\dumpType;

function forms_function_render(): void
{
	$form = new Form();
	$form->addText('email');
	include __DIR__ . '/handler.php';
	dumpType($form['late']);
}

forms_function_render();
