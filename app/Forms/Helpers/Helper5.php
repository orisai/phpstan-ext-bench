<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper5
{

	public function add(\Nette\Forms\Container $parent, string $name, bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent->addContainer($name);
		$c->addTextArea('h5f0', 'Text', 40, 4)->setNullable();
		$c->addHidden('h5f1');
		$c->addRadioList('h5f2', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h5f3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		if ($withNote) {
			$c->addTextArea('note');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 5';
	}

}
