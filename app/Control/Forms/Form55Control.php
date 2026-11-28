<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo55;

final class Form55Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo55 $repository;

	public function __construct(FormFactory $formFactory, Repo55 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addEmail('f55x0', 'E-mail');
		$form->addSelect('f55x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f55x2', 'Flag');
		$form->addInteger('f55x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g55a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g55b', false);
		if ($this->extended) {
			$form->addText('f55ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f55x0'] ?? null;
		if ($form['f55x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
