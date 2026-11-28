<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo190;

final class Form190Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo190 $repository;

	public function __construct(FormFactory $formFactory, Repo190 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addEmail('f190x0', 'E-mail');
		$form->addSelect('f190x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f190x2', 'Flag');
		$form->addInteger('f190x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f190x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f190x5');
		$form->addRadioList('f190x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper10::add($form, 'g190a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g190b', false);
		if ($this->extended) {
			$form->addText('f190ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f190x0'] ?? null;
		if ($form['f190x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
