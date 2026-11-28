<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo5;

final class Form5Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo5 $repository;

	public function __construct(FormFactory $formFactory, Repo5 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addTextArea('f5x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f5x1');
		$form->addRadioList('f5x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f5x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f5x4', 'F5x4')->setRequired('Fill f5x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f5x5', 'E-mail');
		$form->addSelect('f5x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f5x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g5a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g5b', true);
		if ($this->extended) {
			$form->addText('f5ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f5x0'] ?? null;
		if ($form['f5x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
