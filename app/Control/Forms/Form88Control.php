<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo88;

final class Form88Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo88 $repository;

	public function __construct(FormFactory $formFactory, Repo88 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addRadioList('f88x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f88x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f88x2', 'F88x2')->setRequired('Fill f88x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f88x3', 'E-mail');
		$form->addSelect('f88x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f88x5', 'Flag');
		$form->addInteger('f88x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper16::add($form, 'g88a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g88b', false);
		if ($this->extended) {
			$form->addText('f88ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f88x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f88x0'] ?? null;
		if ($form['f88x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
