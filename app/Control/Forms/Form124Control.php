<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo124;

final class Form124Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo124 $repository;

	public function __construct(FormFactory $formFactory, Repo124 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title124', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g124a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addRadioList('f124x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f124x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f124x2', 'F124x2')->setRequired('Fill f124x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f124x3', 'E-mail');
		$row->addSelect('f124x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f124x5', 'Flag');
		$row->addInteger('f124x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title124'] ?? ''));
	}

}
