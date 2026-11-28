<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo69;

final class Form69Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo69 $repository;

	public function __construct(FormFactory $formFactory, Repo69 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title69', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g69a', true);
	}

	protected function row(AppContainer $row): void
	{
		$row->addHidden('f69x0');
		$row->addRadioList('f69x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f69x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f69x3', 'F69x3')->setRequired('Fill f69x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f69x4', 'E-mail');
		$row->addSelect('f69x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title69'] ?? ''));
	}

}
