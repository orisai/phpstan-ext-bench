<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo93;

final class Form93Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo93 $repository;

	public function __construct(FormFactory $formFactory, Repo93 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addCheckbox('f93x0', 'Flag');
		$form->addInteger('f93x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f93x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f93x3');
		$form->addRadioList('f93x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f93x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g93a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g93b', true);
		if ($this->extended) {
			$form->addText('f93ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f93x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f93x0'] ?? null;
		if ($form['f93x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
