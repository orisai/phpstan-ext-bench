<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper11
{

	public function add(\Nette\Forms\Container $parent, string $name = '', bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent;
		$c->addSelect('h11f0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$c->addCheckbox('h11f1', 'Flag');
		$c->addInteger('h11f2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h11f3', 'Text', 40, 4)->setNullable();
		$c->addHidden('h11f4');
		if ($withNote) {
			$c->addText('h11extra');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 11';
	}

}
