<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo155;

final class Form155Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo155 $repository;

	public function __construct(FormFactory $formFactory, Repo155 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addSelect('f155x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f155x1', 'Flag');
		$form->addInteger('f155x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f155x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f155x4');
		$form->addRadioList('f155x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f155x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f155x7', 'F155x7')->setRequired('Fill f155x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g155a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g155b', false);
		if ($this->extended) {
			$form->addText('f155ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f155x0'] ?? null;
		if ($form['f155x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
