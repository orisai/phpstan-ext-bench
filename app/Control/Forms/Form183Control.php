<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo183;

final class Form183Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo183 $repository;

	public function __construct(FormFactory $formFactory, Repo183 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addCheckbox('f183x0', 'Flag');
		$form->addInteger('f183x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f183x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f183x3');
		$form->addRadioList('f183x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f183x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g183a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g183b', false);
		if ($this->extended) {
			$form->addText('f183ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f183x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f183x0'] ?? null;
		if ($form['f183x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
