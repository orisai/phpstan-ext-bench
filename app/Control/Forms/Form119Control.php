<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo119;

final class Form119Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo119 $repository;

	public function __construct(FormFactory $formFactory, Repo119 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title119', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g119a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addSelect('f119x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f119x1', 'Flag');
		$row->addInteger('f119x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f119x3', 'Text', 40, 4)->setNullable();
		$row->addHidden('f119x4');
		$row->addRadioList('f119x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f119x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f119x7', 'F119x7')->setRequired('Fill f119x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title119'] ?? ''));
	}

}
