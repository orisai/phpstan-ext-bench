<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo70;

final class Form70Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo70 $repository;

	public function __construct(FormFactory $formFactory, Repo70 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addRadioList('f70x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f70x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f70x2', 'F70x2')->setRequired('Fill f70x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f70x3', 'E-mail');
		$form->addSelect('f70x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f70x5', 'Flag');
		$form->addInteger('f70x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper10::add($form, 'g70a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g70b', false);
		if ($this->extended) {
			$form->addText('f70ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f70x0'] ?? null;
		if ($form['f70x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
