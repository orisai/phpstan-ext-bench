<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo29;

final class Form29Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo29 $repository;

	public function __construct(FormFactory $formFactory, Repo29 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title29', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g29a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addSelect('f29x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f29x1', 'Flag');
		$row->addInteger('f29x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f29x3', 'Text', 40, 4)->setNullable();
		$row->addHidden('f29x4');
		$row->addRadioList('f29x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f29x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f29x7', 'F29x7')->setRequired('Fill f29x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title29'] ?? ''));
	}

}
