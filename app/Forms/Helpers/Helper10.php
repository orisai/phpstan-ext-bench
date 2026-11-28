<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper10
{

	public static function add(AppForm $parent, string $name, bool $withNote = false): AppReplicator
	{
		$rows = $parent->addDynamic($name, function (AppContainer $c): void {
			$c->addEmail('h10f0', 'E-mail');
			$c->addSelect('h10f1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
			$c->addCheckbox('h10f2', 'Flag');
			$c->addInteger('h10f3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
			$c->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add')->setValidationScope([])->addCreateOnClick();

		return $rows;
	}

	public static function describe(): string
	{
		return 'helper 10';
	}

}
