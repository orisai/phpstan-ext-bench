<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper14
{

	public static function add(AppForm $parent, string $name, bool $withNote = false): AppReplicator
	{
		$rows = $parent->addDynamic($name, function (AppContainer $c): void {
			$c->addTextArea('h14f0', 'Text', 40, 4)->setNullable();
			$c->addHidden('h14f1');
			$c->addRadioList('h14f2', 'Choice', [1 => 'One', 2 => 'Two']);
			$c->addText('h14f3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
			$c->addText('h14f4', 'H14f4')->setRequired('Fill h14f4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
			$c->addEmail('h14f5', 'E-mail');
			$c->addSelect('h14f6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
			$c->addCheckbox('h14f7', 'Flag');
			$c->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add')->setValidationScope([])->addCreateOnClick();

		return $rows;
	}

	public static function describe(): string
	{
		return 'helper 14';
	}

}
