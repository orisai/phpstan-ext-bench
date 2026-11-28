<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo195;

final class Form195Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo195 $repository;

	public function __construct(FormFactory $formFactory, Repo195 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addHidden('f195x0');
		$form->addRadioList('f195x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f195x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f195x3', 'F195x3')->setRequired('Fill f195x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f195x4', 'E-mail');
		$form->addSelect('f195x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g195a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g195b', false);
		if ($this->extended) {
			$form->addText('f195ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f195x0'] ?? null;
		if ($form['f195x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
