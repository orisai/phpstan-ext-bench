<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo47;

final class Form47Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo47 $repository;

	public function __construct(FormFactory $formFactory, Repo47 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addSelect('f47x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f47x1', 'Flag');
		$form->addInteger('f47x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f47x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f47x4');
		$form->addRadioList('f47x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f47x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f47x7', 'F47x7')->setRequired('Fill f47x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g47a', true);
		if ($this->extended) {
			$form->addText('f47ext', 'Extended');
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
