<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo80;

final class Form80Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo80 $repository;

	public function __construct(FormFactory $formFactory, Repo80 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f80x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f80x1', 'F80x1')->setRequired('Fill f80x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f80x2', 'E-mail');
		$form->addSelect('f80x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f80x4', 'Flag');
		\Gen\Forms\Helpers\Helper0::add($form, 'g80a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g80b', true);
		if ($this->extended) {
			$form->addText('f80ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f80x0'] ?? null;
		if ($form['f80x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
