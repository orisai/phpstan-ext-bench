<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo139;

final class Form139Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo139 $repository;

	public function __construct(FormFactory $formFactory, Repo139 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title139', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g139a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addInteger('f139x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f139x1', 'Text', 40, 4)->setNullable();
		$row->addHidden('f139x2');
		$row->addRadioList('f139x3', 'Choice', [1 => 'One', 2 => 'Two']);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title139'] ?? ''));
	}

}
