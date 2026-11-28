<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo104;

final class Form104Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo104 $repository;

	public function __construct(FormFactory $formFactory, Repo104 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title104', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g104a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addTextArea('f104x0', 'Text', 40, 4)->setNullable();
		$row->addHidden('f104x1');
		$row->addRadioList('f104x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f104x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f104x4', 'F104x4')->setRequired('Fill f104x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title104'] ?? ''));
	}

}
