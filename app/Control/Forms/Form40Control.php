<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo40;

final class Form40Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo40 $repository;

	public function __construct(FormFactory $formFactory, Repo40 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addInteger('f40x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f40x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f40x2');
		$form->addRadioList('f40x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f40x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f40x5', 'F40x5')->setRequired('Fill f40x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f40x6', 'E-mail');
		\Gen\Forms\Helpers\Helper0::add($form, 'g40a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g40b', true);
		if ($this->extended) {
			$form->addText('f40ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f40x0'] ?? null;
		if ($form['f40x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
