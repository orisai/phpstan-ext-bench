<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo199;

final class Form199Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo199 $repository;

	public function __construct(FormFactory $formFactory, Repo199 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title199', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g199a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addEmail('f199x0', 'E-mail');
		$row->addSelect('f199x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f199x2', 'Flag');
		$row->addInteger('f199x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title199'] ?? ''));
	}

}
