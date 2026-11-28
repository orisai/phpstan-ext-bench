<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo120;

final class Form120Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo120 $repository;

	public function __construct(FormFactory $formFactory, Repo120 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addCheckbox('f120x0', 'Flag');
		$form->addInteger('f120x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f120x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper0::add($form, 'g120a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g120b', true);
		if ($this->extended) {
			$form->addText('f120ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f120x0'] ?? null;
		if ($form['f120x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
