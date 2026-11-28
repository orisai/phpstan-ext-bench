<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo125;

final class Form125Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo125 $repository;

	public function __construct(FormFactory $formFactory, Repo125 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f125x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f125x1', 'F125x1')->setRequired('Fill f125x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f125x2', 'E-mail');
		$form->addSelect('f125x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f125x4', 'Flag');
		$form->addInteger('f125x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f125x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f125x7');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g125a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g125b', true);
		if ($this->extended) {
			$form->addText('f125ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f125x0'] ?? null;
		if ($form['f125x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
