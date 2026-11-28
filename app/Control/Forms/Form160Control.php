<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo160;

final class Form160Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo160 $repository;

	public function __construct(FormFactory $formFactory, Repo160 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addRadioList('f160x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f160x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f160x2', 'F160x2')->setRequired('Fill f160x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f160x3', 'E-mail');
		$form->addSelect('f160x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f160x5', 'Flag');
		$form->addInteger('f160x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper0::add($form, 'g160a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g160b', true);
		if ($this->extended) {
			$form->addText('f160ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f160x0'] ?? null;
		if ($form['f160x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
