<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo54;

final class Form54Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo54 $repository;

	public function __construct(FormFactory $formFactory, Repo54 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title54', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g54a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f54x0', 'F54x0')->setRequired('Fill f54x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f54x1', 'E-mail');
		$row->addSelect('f54x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title54'] ?? ''));
	}

}
