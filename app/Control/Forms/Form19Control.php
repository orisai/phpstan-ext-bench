<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo19;

final class Form19Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo19 $repository;

	public function __construct(FormFactory $formFactory, Repo19 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title19', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g19a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addEmail('f19x0', 'E-mail');
		$row->addSelect('f19x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f19x2', 'Flag');
		$row->addInteger('f19x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title19'] ?? ''));
	}

}
