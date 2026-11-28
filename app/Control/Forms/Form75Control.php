<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo75;

final class Form75Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo75 $repository;

	public function __construct(FormFactory $formFactory, Repo75 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addCheckbox('f75x0', 'Flag');
		$form->addInteger('f75x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f75x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f75x3');
		$form->addRadioList('f75x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f75x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g75a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g75b', false);
		if ($this->extended) {
			$form->addText('f75ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f75x0'] ?? null;
		if ($form['f75x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
