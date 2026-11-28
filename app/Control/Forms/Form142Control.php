<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo142;

final class Form142Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo142 $repository;

	public function __construct(FormFactory $formFactory, Repo142 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addRadioList('f142x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f142x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f142x2', 'F142x2')->setRequired('Fill f142x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f142x3', 'E-mail');
		$form->addSelect('f142x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f142x5', 'Flag');
		$form->addInteger('f142x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g142a', true);
		if ($this->extended) {
			$form->addText('f142ext', 'Extended');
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
