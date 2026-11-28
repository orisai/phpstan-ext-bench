<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper0
{

	public static function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addText('h0f0', 'H0f0')->setRequired('Fill h0f0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h0f1', 'E-mail');
		$c->addSelect('h0f2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h0f3', 'Flag');
		if ($withNote) {
			$c->addText('h0extra');
		}

		return $c;
	}

	public static function describe(): string
	{
		return 'helper 0';
	}

}
