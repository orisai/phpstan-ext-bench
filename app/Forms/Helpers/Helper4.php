<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper4
{

	public static function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addInteger('h4f0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h4f1', 'Text', 40, 4)->setNullable();
		$c->addHidden('h4f2');
		$c->addRadioList('h4f3', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h4f4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h4f5', 'H4f5')->setRequired('Fill h4f5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h4f6', 'E-mail');
		$c->addSelect('h4f7', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		if ($withNote) {
			$c->addText('h4extra');
		}

		return $c;
	}

	public static function describe(): string
	{
		return 'helper 4';
	}

}
