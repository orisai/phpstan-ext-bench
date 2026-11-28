<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo59;

final class Form59Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo59 $repository;

	public function __construct(FormFactory $formFactory, Repo59 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title59', 'Title')->setRequired();
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g59a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addTextArea('f59x0', 'Text', 40, 4)->setNullable();
		$row->addHidden('f59x1');
		$row->addRadioList('f59x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$row->addText('f59x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$row->addText('f59x4', 'F59x4')->setRequired('Fill f59x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$row->addEmail('f59x5', 'E-mail');
		$row->addSelect('f59x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f59x7', 'Flag');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title59'] ?? ''));
	}

}
