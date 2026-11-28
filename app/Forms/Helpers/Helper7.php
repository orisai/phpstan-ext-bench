<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper7
{

	public function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addRadioList('h7f0', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h7f1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h7f2', 'H7f2')->setRequired('Fill h7f2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h7f3', 'E-mail');
		$c->addSelect('h7f4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h7f5', 'Flag');
		if ($withNote) {
			$c->addText('h7extra');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 7';
	}

}
