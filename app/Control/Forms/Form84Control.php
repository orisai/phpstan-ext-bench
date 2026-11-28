<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo84;

final class Form84Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo84 $repository;

	public function __construct(FormFactory $formFactory, Repo84 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title84', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g84a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addCheckbox('f84x0', 'Flag');
		$row->addInteger('f84x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f84x2', 'Text', 40, 4)->setNullable();
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title84'] ?? ''));
	}

}
