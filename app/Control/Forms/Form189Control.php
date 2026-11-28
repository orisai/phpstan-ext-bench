<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo189;

final class Form189Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo189 $repository;

	public function __construct(FormFactory $formFactory, Repo189 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title189', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g189a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f189x0', 'F189x0')->setRequired('Fill f189x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f189x1', 'E-mail');
		$row->addSelect('f189x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f189x3', 'Flag');
		$row->addInteger('f189x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f189x5', 'Text', 40, 4)->setNullable();
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title189'] ?? ''));
	}

}
