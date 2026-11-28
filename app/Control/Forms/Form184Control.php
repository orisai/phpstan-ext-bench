<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo184;

final class Form184Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo184 $repository;

	public function __construct(FormFactory $formFactory, Repo184 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title184', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g184a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addInteger('f184x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f184x1', 'Text', 40, 4)->setNullable();
		$row->addHidden('f184x2');
		$row->addRadioList('f184x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f184x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f184x5', 'F184x5')->setRequired('Fill f184x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f184x6', 'E-mail');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title184'] ?? ''));
	}

}
