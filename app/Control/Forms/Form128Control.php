<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo128;

final class Form128Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo128 $repository;

	public function __construct(FormFactory $formFactory, Repo128 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addSelect('f128x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f128x1', 'Flag');
		$form->addInteger('f128x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f128x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f128x4');
		\Gen\Forms\Helpers\Helper16::add($form, 'g128a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g128b', false);
		if ($this->extended) {
			$form->addText('f128ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f128x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f128x0'] ?? null;
		if ($form['f128x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
