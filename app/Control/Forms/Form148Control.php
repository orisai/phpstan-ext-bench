<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo148;

final class Form148Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo148 $repository;

	public function __construct(FormFactory $formFactory, Repo148 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addInteger('f148x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f148x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f148x2');
		$form->addRadioList('f148x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f148x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f148x5', 'F148x5')->setRequired('Fill f148x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f148x6', 'E-mail');
		\Gen\Forms\Helpers\Helper16::add($form, 'g148a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g148b', false);
		if ($this->extended) {
			$form->addText('f148ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f148x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f148x0'] ?? null;
		if ($form['f148x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
