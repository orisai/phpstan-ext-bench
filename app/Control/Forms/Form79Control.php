<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo79;

final class Form79Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo79 $repository;

	public function __construct(FormFactory $formFactory, Repo79 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title79', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g79a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addRadioList('f79x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f79x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f79x2', 'F79x2')->setRequired('Fill f79x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f79x3', 'E-mail');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title79'] ?? ''));
	}

}
