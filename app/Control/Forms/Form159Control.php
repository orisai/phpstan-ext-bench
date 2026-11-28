<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo159;

final class Form159Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo159 $repository;

	public function __construct(FormFactory $formFactory, Repo159 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title159', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g159a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addHidden('f159x0');
		$row->addRadioList('f159x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f159x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f159x3', 'F159x3')->setRequired('Fill f159x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f159x4', 'E-mail');
		$row->addSelect('f159x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title159'] ?? ''));
	}

}
