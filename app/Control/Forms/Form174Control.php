<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo174;

final class Form174Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo174 $repository;

	public function __construct(FormFactory $formFactory, Repo174 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title174', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g174a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addCheckbox('f174x0', 'Flag');
		$row->addInteger('f174x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f174x2', 'Text', 40, 4)->setNullable();
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title174'] ?? ''));
	}

}
