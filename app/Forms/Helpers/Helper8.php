<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper8
{

	public static function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addText('h8f0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h8f1', 'H8f1')->setRequired('Fill h8f1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h8f2', 'E-mail');
		$c->addSelect('h8f3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h8f4', 'Flag');
		$c->addInteger('h8f5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h8f6', 'Text', 40, 4)->setNullable();
		if ($withNote) {
			$c->addText('h8extra');
		}

		return $c;
	}

	public static function describe(): string
	{
		return 'helper 8';
	}

}
