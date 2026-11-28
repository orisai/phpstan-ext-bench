<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo14;

final class Form14Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo14 $repository;

	public function __construct(FormFactory $formFactory, Repo14 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title14', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g14a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addTextArea('f14x0', 'Text', 40, 4)->setNullable();
		$row->addHidden('f14x1');
		$row->addRadioList('f14x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f14x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f14x4', 'F14x4')->setRequired('Fill f14x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title14'] ?? ''));
	}

}
