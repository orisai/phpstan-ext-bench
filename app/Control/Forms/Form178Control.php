<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo178;

final class Form178Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo178 $repository;

	public function __construct(FormFactory $formFactory, Repo178 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addRadioList('f178x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f178x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f178x2', 'F178x2')->setRequired('Fill f178x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f178x3', 'E-mail');
		$form->addSelect('f178x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f178x5', 'Flag');
		$form->addInteger('f178x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper6::add($form, 'g178a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g178b', false);
		if ($this->extended) {
			$form->addText('f178ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f178x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f178x0'] ?? null;
		if ($form['f178x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
