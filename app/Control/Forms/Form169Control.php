<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo169;

final class Form169Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo169 $repository;

	public function __construct(FormFactory $formFactory, Repo169 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title169', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g169a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addRadioList('f169x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f169x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f169x2', 'F169x2')->setRequired('Fill f169x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f169x3', 'E-mail');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title169'] ?? ''));
	}

}
