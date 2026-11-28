<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo149;

final class Form149Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo149 $repository;

	public function __construct(FormFactory $formFactory, Repo149 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title149', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g149a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addTextArea('f149x0', 'Text', 40, 4)->setNullable();
		$row->addHidden('f149x1');
		$row->addRadioList('f149x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f149x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f149x4', 'F149x4')->setRequired('Fill f149x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f149x5', 'E-mail');
		$row->addSelect('f149x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f149x7', 'Flag');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title149'] ?? ''));
	}

}
