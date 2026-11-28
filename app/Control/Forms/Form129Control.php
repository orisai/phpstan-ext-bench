<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo129;

final class Form129Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo129 $repository;

	public function __construct(FormFactory $formFactory, Repo129 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title129', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g129a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addCheckbox('f129x0', 'Flag');
		$row->addInteger('f129x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f129x2', 'Text', 40, 4)->setNullable();
		$row->addHidden('f129x3');
		$row->addRadioList('f129x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f129x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title129'] ?? ''));
	}

}
