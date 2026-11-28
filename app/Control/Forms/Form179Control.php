<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo179;

final class Form179Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo179 $repository;

	public function __construct(FormFactory $formFactory, Repo179 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title179', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g179a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f179x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f179x1', 'F179x1')->setRequired('Fill f179x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f179x2', 'E-mail');
		$row->addSelect('f179x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f179x4', 'Flag');
		$row->addInteger('f179x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f179x6', 'Text', 40, 4)->setNullable();
		$row->addHidden('f179x7');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title179'] ?? ''));
	}

}
