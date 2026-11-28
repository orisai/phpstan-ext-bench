<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo24;

final class Form24Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo24 $repository;

	public function __construct(FormFactory $formFactory, Repo24 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title24', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g24a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addHidden('f24x0');
		$row->addRadioList('f24x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f24x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title24'] ?? ''));
	}

}
