<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo52;

final class Form52Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo52 $repository;

	public function __construct(FormFactory $formFactory, Repo52 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addRadioList('f52x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f52x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f52x2', 'F52x2')->setRequired('Fill f52x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f52x3', 'E-mail');
		$form->addSelect('f52x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f52x5', 'Flag');
		$form->addInteger('f52x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper4::add($form, 'g52a', false);
		if ($this->extended) {
			$form->addText('f52ext', 'Extended');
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
