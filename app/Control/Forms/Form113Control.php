<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo113;

final class Form113Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo113 $repository;

	public function __construct(FormFactory $formFactory, Repo113 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addTextArea('f113x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f113x1');
		$form->addRadioList('f113x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f113x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f113x4', 'F113x4')->setRequired('Fill f113x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f113x5', 'E-mail');
		$form->addSelect('f113x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f113x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g113a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g113b', true);
		if ($this->extended) {
			$form->addText('f113ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f113x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f113x0'] ?? null;
		if ($form['f113x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
