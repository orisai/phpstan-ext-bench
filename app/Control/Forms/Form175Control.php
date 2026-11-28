<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo175;

final class Form175Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo175 $repository;

	public function __construct(FormFactory $formFactory, Repo175 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addInteger('f175x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f175x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f175x2');
		$form->addRadioList('f175x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g175a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g175b', false);
		if ($this->extended) {
			$form->addText('f175ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f175x0'] ?? null;
		if ($form['f175x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
