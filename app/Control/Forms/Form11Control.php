<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo11;

final class Form11Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo11 $repository;

	public function __construct(FormFactory $formFactory, Repo11 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addSelect('f11x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f11x1', 'Flag');
		$form->addInteger('f11x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f11x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f11x4');
		$form->addRadioList('f11x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f11x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f11x7', 'F11x7')->setRequired('Fill f11x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g11a', false);
		if ($this->extended) {
			$form->addText('f11ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g11b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f11x0'] ?? ''));
		$this->redirect('this');
	}

}
