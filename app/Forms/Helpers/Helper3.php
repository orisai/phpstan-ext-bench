<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper3
{

	public function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addCheckbox('h3f0', 'Flag');
		$c->addInteger('h3f1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h3f2', 'Text', 40, 4)->setNullable();
		$c->addHidden('h3f3');
		$c->addRadioList('h3f4', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h3f5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h3f6', 'H3f6')->setRequired('Fill h3f6.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		if ($withNote) {
			$c->addText('h3extra');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 3';
	}

}
