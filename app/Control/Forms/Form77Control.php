<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo77;

final class Form77Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo77 $repository;

	public function __construct(FormFactory $formFactory, Repo77 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addTextArea('f77x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f77x1');
		$form->addRadioList('f77x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f77x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f77x4', 'F77x4')->setRequired('Fill f77x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f77x5', 'E-mail');
		$form->addSelect('f77x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f77x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g77a', false);
		if ($this->extended) {
			$form->addText('f77ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$section = $values['section'] ?? [];
		$this->repository->save((string) json_encode($section));
		$this->redirect('this');
	}

}
