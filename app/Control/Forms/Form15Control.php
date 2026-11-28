<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo15;

final class Form15Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo15 $repository;

	public function __construct(FormFactory $formFactory, Repo15 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addHidden('f15x0');
		$form->addRadioList('f15x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f15x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f15x3', 'F15x3')->setRequired('Fill f15x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f15x4', 'E-mail');
		$form->addSelect('f15x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g15a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g15b', false);
		if ($this->extended) {
			$form->addText('f15ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f15x0'] ?? null;
		if ($form['f15x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
