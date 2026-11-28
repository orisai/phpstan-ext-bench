<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo48;

final class Form48Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo48 $repository;

	public function __construct(FormFactory $formFactory, Repo48 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addCheckbox('f48x0', 'Flag');
		$form->addInteger('f48x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f48x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper16::add($form, 'g48a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g48b', false);
		if ($this->extended) {
			$form->addText('f48ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f48x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f48x0'] ?? null;
		if ($form['f48x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
