<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo138;

final class Form138Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo138 $repository;

	public function __construct(FormFactory $formFactory, Repo138 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addCheckbox('f138x0', 'Flag');
		$form->addInteger('f138x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f138x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper6::add($form, 'g138a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g138b', false);
		if ($this->extended) {
			$form->addText('f138ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f138x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f138x0'] ?? null;
		if ($form['f138x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
