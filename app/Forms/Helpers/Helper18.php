<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper18
{

	public static function add(AppForm $parent, string $name, bool $withNote = false): AppReplicator
	{
		$rows = $parent->addDynamic($name, function (AppContainer $c): void {
			$c->addText('h18f0', 'H18f0')->setRequired('Fill h18f0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
			$c->addEmail('h18f1', 'E-mail');
			$c->addSelect('h18f2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
			$c->addCheckbox('h18f3', 'Flag');
			$c->addInteger('h18f4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
			$c->addTextArea('h18f5', 'Text', 40, 4)->setNullable();
			$c->addHidden('h18f6');
			$c->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add')->setValidationScope([])->addCreateOnClick();

		return $rows;
	}

	public static function describe(): string
	{
		return 'helper 18';
	}

}
