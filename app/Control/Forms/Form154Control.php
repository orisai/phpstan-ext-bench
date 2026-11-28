<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo154;

final class Form154Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo154 $repository;

	public function __construct(FormFactory $formFactory, Repo154 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title154', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g154a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addEmail('f154x0', 'E-mail');
		$row->addSelect('f154x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f154x2', 'Flag');
		$row->addInteger('f154x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f154x4', 'Text', 40, 4)->setNullable();
		$row->addHidden('f154x5');
		$row->addRadioList('f154x6', 'Choice', [1 => 'One', 2 => 'Two']);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title154'] ?? ''));
	}

}
