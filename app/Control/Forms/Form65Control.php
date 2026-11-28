<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo65;

final class Form65Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo65 $repository;

	public function __construct(FormFactory $formFactory, Repo65 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addSelect('f65x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f65x1', 'Flag');
		$form->addInteger('f65x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f65x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f65x4');
		$form->addRadioList('f65x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f65x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f65x7', 'F65x7')->setRequired('Fill f65x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g65a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g65b', true);
		if ($this->extended) {
			$form->addText('f65ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f65x0'] ?? null;
		if ($form['f65x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
