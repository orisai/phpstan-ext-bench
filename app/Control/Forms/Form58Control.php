<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo58;

final class Form58Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo58 $repository;

	public function __construct(FormFactory $formFactory, Repo58 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addInteger('f58x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f58x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f58x2');
		$form->addRadioList('f58x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f58x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f58x5', 'F58x5')->setRequired('Fill f58x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f58x6', 'E-mail');
		\Gen\Forms\Helpers\Helper6::add($form, 'g58a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g58b', false);
		if ($this->extended) {
			$form->addText('f58ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f58x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f58x0'] ?? null;
		if ($form['f58x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
