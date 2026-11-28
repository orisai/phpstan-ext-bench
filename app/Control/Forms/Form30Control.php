<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo30;

final class Form30Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo30 $repository;

	public function __construct(FormFactory $formFactory, Repo30 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addCheckbox('f30x0', 'Flag');
		$form->addInteger('f30x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f30x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper10::add($form, 'g30a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g30b', false);
		if ($this->extended) {
			$form->addText('f30ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f30x0'] ?? null;
		if ($form['f30x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
