<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo100;

final class Form100Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo100 $repository;

	public function __construct(FormFactory $formFactory, Repo100 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addEmail('f100x0', 'E-mail');
		$form->addSelect('f100x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f100x2', 'Flag');
		$form->addInteger('f100x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f100x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f100x5');
		$form->addRadioList('f100x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper0::add($form, 'g100a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g100b', true);
		if ($this->extended) {
			$form->addText('f100ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f100x0'] ?? null;
		if ($form['f100x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
