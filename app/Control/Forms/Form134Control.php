<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo134;

final class Form134Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo134 $repository;

	public function __construct(FormFactory $formFactory, Repo134 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title134', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g134a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f134x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f134x1', 'F134x1')->setRequired('Fill f134x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f134x2', 'E-mail');
		$row->addSelect('f134x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f134x4', 'Flag');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title134'] ?? ''));
	}

}
