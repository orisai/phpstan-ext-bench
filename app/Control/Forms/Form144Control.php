<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo144;

final class Form144Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo144 $repository;

	public function __construct(FormFactory $formFactory, Repo144 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title144', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g144a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f144x0', 'F144x0')->setRequired('Fill f144x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f144x1', 'E-mail');
		$row->addSelect('f144x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title144'] ?? ''));
	}

}
