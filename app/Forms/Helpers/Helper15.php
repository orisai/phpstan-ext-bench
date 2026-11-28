<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper15
{

	public function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addHidden('h15f0');
		$c->addRadioList('h15f1', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h15f2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h15f3', 'H15f3')->setRequired('Fill h15f3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		if ($withNote) {
			$c->addText('h15extra');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 15';
	}

}
