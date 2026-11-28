<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo64;

final class Form64Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo64 $repository;

	public function __construct(FormFactory $formFactory, Repo64 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title64', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g64a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addEmail('f64x0', 'E-mail');
		$row->addSelect('f64x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f64x2', 'Flag');
		$row->addInteger('f64x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f64x4', 'Text', 40, 4)->setNullable();
		$row->addHidden('f64x5');
		$row->addRadioList('f64x6', 'Choice', [1 => 'One', 2 => 'Two']);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title64'] ?? ''));
	}

}
