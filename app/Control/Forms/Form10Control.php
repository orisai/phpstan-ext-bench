<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo10;

final class Form10Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo10 $repository;

	public function __construct(FormFactory $formFactory, Repo10 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addEmail('f10x0', 'E-mail');
		$form->addSelect('f10x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f10x2', 'Flag');
		$form->addInteger('f10x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f10x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f10x5');
		$form->addRadioList('f10x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper10::add($form, 'g10a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g10b', false);
		if ($this->extended) {
			$form->addText('f10ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f10x0'] ?? null;
		if ($form['f10x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
