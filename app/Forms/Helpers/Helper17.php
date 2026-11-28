<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper17
{

	public function add(\Nette\Forms\Container $parent, string $name, bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent->addContainer($name);
		$c->addText('h17f0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h17f1', 'H17f1')->setRequired('Fill h17f1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h17f2', 'E-mail');
		$c->addSelect('h17f3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h17f4', 'Flag');
		$c->addInteger('h17f5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		if ($withNote) {
			$c->addTextArea('note');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 17';
	}

}
