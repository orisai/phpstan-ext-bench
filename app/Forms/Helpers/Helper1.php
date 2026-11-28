<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper1
{

	public function add(\Nette\Forms\Container $parent, string $name, bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent->addContainer($name);
		$c->addEmail('h1f0', 'E-mail');
		$c->addSelect('h1f1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h1f2', 'Flag');
		$c->addInteger('h1f3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h1f4', 'Text', 40, 4)->setNullable();
		if ($withNote) {
			$c->addTextArea('note');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 1';
	}

}
