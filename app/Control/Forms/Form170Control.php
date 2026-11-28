<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo170;

final class Form170Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo170 $repository;

	public function __construct(FormFactory $formFactory, Repo170 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f170x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f170x1', 'F170x1')->setRequired('Fill f170x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f170x2', 'E-mail');
		$form->addSelect('f170x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f170x4', 'Flag');
		\Gen\Forms\Helpers\Helper10::add($form, 'g170a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g170b', false);
		if ($this->extended) {
			$form->addText('f170ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f170x0'] ?? null;
		if ($form['f170x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
