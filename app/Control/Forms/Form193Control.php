<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo193;

final class Form193Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo193 $repository;

	public function __construct(FormFactory $formFactory, Repo193 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addInteger('f193x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f193x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f193x2');
		$form->addRadioList('f193x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g193a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g193b', true);
		if ($this->extended) {
			$form->addText('f193ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f193x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f193x0'] ?? null;
		if ($form['f193x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
