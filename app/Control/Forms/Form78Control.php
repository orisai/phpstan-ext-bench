<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo78;

final class Form78Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo78 $repository;

	public function __construct(FormFactory $formFactory, Repo78 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addHidden('f78x0');
		$form->addRadioList('f78x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f78x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper6::add($form, 'g78a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g78b', false);
		if ($this->extended) {
			$form->addText('f78ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f78x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f78x0'] ?? null;
		if ($form['f78x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
