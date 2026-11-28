<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper6
{

	public static function add(AppForm $parent, string $name, bool $withNote = false): AppReplicator
	{
		$rows = $parent->addDynamic($name, function (AppContainer $c): void {
			$c->addHidden('h6f0');
			$c->addRadioList('h6f1', 'Choice', [1 => 'One', 2 => 'Two']);
			$c->addText('h6f2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
			$c->addText('h6f3', 'H6f3')->setRequired('Fill h6f3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
			$c->addEmail('h6f4', 'E-mail');
			$c->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add')->setValidationScope([])->addCreateOnClick();

		return $rows;
	}

	public static function describe(): string
	{
		return 'helper 6';
	}

}
