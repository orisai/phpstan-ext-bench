<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo173;

final class Form173Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo173 $repository;

	public function __construct(FormFactory $formFactory, Repo173 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addSelect('f173x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f173x1', 'Flag');
		$form->addInteger('f173x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f173x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f173x4');
		$form->addRadioList('f173x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f173x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f173x7', 'F173x7')->setRequired('Fill f173x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g173a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g173b', true);
		if ($this->extended) {
			$form->addText('f173ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f173x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f173x0'] ?? null;
		if ($form['f173x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
