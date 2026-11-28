<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo85;

final class Form85Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo85 $repository;

	public function __construct(FormFactory $formFactory, Repo85 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addInteger('f85x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f85x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f85x2');
		$form->addRadioList('f85x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g85a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g85b', true);
		if ($this->extended) {
			$form->addText('f85ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f85x0'] ?? null;
		if ($form['f85x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
