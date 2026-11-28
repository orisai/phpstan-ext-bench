<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo74;

final class Form74Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo74 $repository;

	public function __construct(FormFactory $formFactory, Repo74 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title74', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g74a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addSelect('f74x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f74x1', 'Flag');
		$row->addInteger('f74x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f74x3', 'Text', 40, 4)->setNullable();
		$row->addHidden('f74x4');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title74'] ?? ''));
	}

}
