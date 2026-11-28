<?php declare(strict_types = 1);

namespace Gen\Forms\Helpers;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;

final class Helper13
{

	public function add(\Nette\Forms\Container $parent, string $name, bool $withNote = false): \Nette\Forms\Container
	{
		$c = $parent->addContainer($name);
		$c->addInteger('h13f0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$c->addTextArea('h13f1', 'Text', 40, 4)->setNullable();
		$c->addHidden('h13f2');
		$c->addRadioList('h13f3', 'Choice', [1 => 'One', 2 => 'Two']);
		$c->addText('h13f4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$c->addText('h13f5', 'H13f5')->setRequired('Fill h13f5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$c->addEmail('h13f6', 'E-mail');
		if ($withNote) {
			$c->addTextArea('note');
		}

		return $c;
	}

	public function describe(): string
	{
		return 'helper 13';
	}

}
