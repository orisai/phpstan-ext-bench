<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo4;

final class Form4Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo4 $repository;

	public function __construct(FormFactory $formFactory, Repo4 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title4', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g4a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addInteger('f4x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f4x1', 'Text', 40, 4)->setNullable();
		$row->addHidden('f4x2');
		$row->addRadioList('f4x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f4x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f4x5', 'F4x5')->setRequired('Fill f4x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f4x6', 'E-mail');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title4'] ?? ''));
	}

}
