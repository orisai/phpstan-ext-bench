<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper19
{

	public function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addEmail('h19f0', 'E-mail');
		$c->addSelect('h19f1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h19f2', 'Flag');
		$c->addInteger('h19f3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h19f4', 'Text', 40, 4)->setNullable();
		$c->addHidden('h19f5');
		$c->addRadioList('h19f6', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h19f7', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		if ($withNote) {
			$c->addText('h19extra');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 19';
	}

}
