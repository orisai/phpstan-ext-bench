<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo185;

final class Form185Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo185 $repository;

	public function __construct(FormFactory $formFactory, Repo185 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addTextArea('f185x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f185x1');
		$form->addRadioList('f185x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f185x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f185x4', 'F185x4')->setRequired('Fill f185x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f185x5', 'E-mail');
		$form->addSelect('f185x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f185x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g185a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g185b', true);
		if ($this->extended) {
			$form->addText('f185ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f185x0'] ?? null;
		if ($form['f185x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
