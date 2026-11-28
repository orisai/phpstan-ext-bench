<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo99;

final class Form99Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo99 $repository;

	public function __construct(FormFactory $formFactory, Repo99 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title99', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g99a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f99x0', 'F99x0')->setRequired('Fill f99x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f99x1', 'E-mail');
		$row->addSelect('f99x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f99x3', 'Flag');
		$row->addInteger('f99x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f99x5', 'Text', 40, 4)->setNullable();
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title99'] ?? ''));
	}

}
