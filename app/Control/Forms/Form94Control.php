<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo94;

final class Form94Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo94 $repository;

	public function __construct(FormFactory $formFactory, Repo94 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title94', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g94a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addInteger('f94x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f94x1', 'Text', 40, 4)->setNullable();
		$row->addHidden('f94x2');
		$row->addRadioList('f94x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f94x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f94x5', 'F94x5')->setRequired('Fill f94x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f94x6', 'E-mail');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title94'] ?? ''));
	}

}
