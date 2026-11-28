<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper12
{

	public static function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addCheckbox('h12f0', 'Flag');
		$c->addInteger('h12f1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h12f2', 'Text', 40, 4)->setNullable();
		$c->addHidden('h12f3');
		$c->addRadioList('h12f4', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h12f5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		if ($withNote) {
			$c->addText('h12extra');
		}

		return $c;
	}

	public static function describe(): string
	{
		return 'helper 12';
	}

}
