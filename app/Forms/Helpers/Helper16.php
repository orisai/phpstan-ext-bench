<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper16
{

	public static function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addRadioList('h16f0', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h16f1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h16f2', 'H16f2')->setRequired('Fill h16f2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h16f3', 'E-mail');
		$c->addSelect('h16f4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		if ($withNote) {
			$c->addText('h16extra');
		}

		return $c;
	}

	public static function describe(): string
	{
		return 'helper 16';
	}

}
