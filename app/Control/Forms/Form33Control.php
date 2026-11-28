<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo33;

final class Form33Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo33 $repository;

	public function __construct(FormFactory $formFactory, Repo33 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addHidden('f33x0');
		$form->addRadioList('f33x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f33x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f33x3', 'F33x3')->setRequired('Fill f33x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f33x4', 'E-mail');
		$form->addSelect('f33x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g33a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g33b', true);
		if ($this->extended) {
			$form->addText('f33ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f33x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f33x0'] ?? null;
		if ($form['f33x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
