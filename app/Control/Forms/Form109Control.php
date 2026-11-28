<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo109;

final class Form109Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo109 $repository;

	public function __construct(FormFactory $formFactory, Repo109 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title109', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g109a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addEmail('f109x0', 'E-mail');
		$row->addSelect('f109x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f109x2', 'Flag');
		$row->addInteger('f109x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title109'] ?? ''));
	}

}
