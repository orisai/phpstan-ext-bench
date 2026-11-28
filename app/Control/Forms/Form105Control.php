<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo105;

final class Form105Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo105 $repository;

	public function __construct(FormFactory $formFactory, Repo105 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addHidden('f105x0');
		$form->addRadioList('f105x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f105x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f105x3', 'F105x3')->setRequired('Fill f105x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f105x4', 'E-mail');
		$form->addSelect('f105x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g105a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g105b', true);
		if ($this->extended) {
			$form->addText('f105ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f105x0'] ?? null;
		if ($form['f105x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
