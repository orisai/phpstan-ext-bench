<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo34;

final class Form34Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo34 $repository;

	public function __construct(FormFactory $formFactory, Repo34 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title34', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g34a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addRadioList('f34x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f34x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f34x2', 'F34x2')->setRequired('Fill f34x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f34x3', 'E-mail');
		$row->addSelect('f34x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f34x5', 'Flag');
		$row->addInteger('f34x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title34'] ?? ''));
	}

}
