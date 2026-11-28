<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo110;

final class Form110Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo110 $repository;

	public function __construct(FormFactory $formFactory, Repo110 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addSelect('f110x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f110x1', 'Flag');
		$form->addInteger('f110x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f110x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f110x4');
		\Gen\Forms\Helpers\Helper10::add($form, 'g110a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g110b', false);
		if ($this->extended) {
			$form->addText('f110ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f110x0'] ?? null;
		if ($form['f110x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
