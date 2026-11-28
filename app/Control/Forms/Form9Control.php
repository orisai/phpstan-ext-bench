<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo9;

final class Form9Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo9 $repository;

	public function __construct(FormFactory $formFactory, Repo9 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title9', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g9a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f9x0', 'F9x0')->setRequired('Fill f9x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f9x1', 'E-mail');
		$row->addSelect('f9x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f9x3', 'Flag');
		$row->addInteger('f9x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f9x5', 'Text', 40, 4)->setNullable();
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title9'] ?? ''));
	}

}
