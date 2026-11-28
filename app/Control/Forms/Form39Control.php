<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo39;

final class Form39Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo39 $repository;

	public function __construct(FormFactory $formFactory, Repo39 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title39', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g39a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addCheckbox('f39x0', 'Flag');
		$row->addInteger('f39x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f39x2', 'Text', 40, 4)->setNullable();
		$row->addHidden('f39x3');
		$row->addRadioList('f39x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f39x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title39'] ?? ''));
	}

}
