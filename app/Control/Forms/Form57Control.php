<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo57;

final class Form57Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo57 $repository;

	public function __construct(FormFactory $formFactory, Repo57 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addCheckbox('f57x0', 'Flag');
		$form->addInteger('f57x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f57x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f57x3');
		$form->addRadioList('f57x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f57x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g57a', false);
		if ($this->extended) {
			$form->addText('f57ext', 'Extended');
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
