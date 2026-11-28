<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper9
{

	public function add(\Nette\Forms\Container $parent, string $name, bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent->addContainer($name);
		$c->addText('h9f0', 'H9f0')->setRequired('Fill h9f0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h9f1', 'E-mail');
		$c->addSelect('h9f2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h9f3', 'Flag');
		$c->addInteger('h9f4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h9f5', 'Text', 40, 4)->setNullable();
		$c->addHidden('h9f6');
		$c->addRadioList('h9f7', 'Choice', [1 => 'One', 2 => 'Two']);
		if ($withNote) {
			$c->addTextArea('note');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 9';
	}

}
