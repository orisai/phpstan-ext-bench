<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo89;

final class Form89Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo89 $repository;

	public function __construct(FormFactory $formFactory, Repo89 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title89', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g89a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addText('f89x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f89x1', 'F89x1')->setRequired('Fill f89x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f89x2', 'E-mail');
		$row->addSelect('f89x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f89x4', 'Flag');
		$row->addInteger('f89x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f89x6', 'Text', 40, 4)->setNullable();
		$row->addHidden('f89x7');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title89'] ?? ''));
	}

}
