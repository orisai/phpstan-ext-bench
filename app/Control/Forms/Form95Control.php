<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo95;

final class Form95Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo95 $repository;

	public function __construct(FormFactory $formFactory, Repo95 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addTextArea('f95x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f95x1');
		$form->addRadioList('f95x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f95x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f95x4', 'F95x4')->setRequired('Fill f95x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f95x5', 'E-mail');
		$form->addSelect('f95x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f95x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g95a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g95b', false);
		if ($this->extended) {
			$form->addText('f95ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f95x0'] ?? null;
		if ($form['f95x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
