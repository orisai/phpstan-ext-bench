<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo114;

final class Form114Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo114 $repository;

	public function __construct(FormFactory $formFactory, Repo114 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title114', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g114a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addHidden('f114x0');
		$row->addRadioList('f114x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f114x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title114'] ?? ''));
	}

}
