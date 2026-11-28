<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo194;

final class Form194Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo194 $repository;

	public function __construct(FormFactory $formFactory, Repo194 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title194', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g194a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addTextArea('f194x0', 'Text', 40, 4)->setNullable();
		$row->addHidden('f194x1');
		$row->addRadioList('f194x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f194x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f194x4', 'F194x4')->setRequired('Fill f194x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title194'] ?? ''));
	}

}
