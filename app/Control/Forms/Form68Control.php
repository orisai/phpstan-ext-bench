<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo68;

final class Form68Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo68 $repository;

	public function __construct(FormFactory $formFactory, Repo68 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addTextArea('f68x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f68x1');
		$form->addRadioList('f68x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f68x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f68x4', 'F68x4')->setRequired('Fill f68x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper16::add($form, 'g68a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g68b', false);
		if ($this->extended) {
			$form->addText('f68ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f68x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f68x0'] ?? null;
		if ($form['f68x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
