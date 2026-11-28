<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo3;

final class Form3Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo3 $repository;

	public function __construct(FormFactory $formFactory, Repo3 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addCheckbox('f3x0', 'Flag');
		$form->addInteger('f3x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f3x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f3x3');
		$form->addRadioList('f3x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f3x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g3a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g3b', false);
		if ($this->extended) {
			$form->addText('f3ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f3x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f3x0'] ?? null;
		if ($form['f3x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
