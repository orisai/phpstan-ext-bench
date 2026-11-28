<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo168;

final class Form168Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo168 $repository;

	public function __construct(FormFactory $formFactory, Repo168 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addHidden('f168x0');
		$form->addRadioList('f168x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f168x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper16::add($form, 'g168a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g168b', false);
		if ($this->extended) {
			$form->addText('f168ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f168x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f168x0'] ?? null;
		if ($form['f168x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
