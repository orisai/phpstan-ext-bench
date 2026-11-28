<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo49;

final class Form49Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo49 $repository;

	public function __construct(FormFactory $formFactory, Repo49 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title49', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g49a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addInteger('f49x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f49x1', 'Text', 40, 4)->setNullable();
		$row->addHidden('f49x2');
		$row->addRadioList('f49x3', 'Choice', [1 => 'One', 2 => 'Two']);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title49'] ?? ''));
	}

}
