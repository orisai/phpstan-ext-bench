<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper2
{

	public static function add(AppForm $parent, string $name, bool $withNote = false): AppReplicator
	{
		$rows = $parent->addDynamic($name, function (AppContainer $c): void {
			$c->addSelect('h2f0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
			$c->addCheckbox('h2f1', 'Flag');
			$c->addInteger('h2f2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
			$c->addTextArea('h2f3', 'Text', 40, 4)->setNullable();
			$c->addHidden('h2f4');
			$c->addRadioList('h2f5', 'Choice', [1 => 'One', 2 => 'Two']);
			$c->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add')->setValidationScope([])->addCreateOnClick();

		return $rows;
	}

	public static function describe(): string
	{
		return 'helper 2';
	}

}
