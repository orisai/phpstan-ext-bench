<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo165;

final class Form165Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo165 $repository;

	public function __construct(FormFactory $formFactory, Repo165 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addCheckbox('f165x0', 'Flag');
		$form->addInteger('f165x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f165x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f165x3');
		$form->addRadioList('f165x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f165x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g165a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g165b', true);
		if ($this->extended) {
			$form->addText('f165ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f165x0'] ?? null;
		if ($form['f165x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
