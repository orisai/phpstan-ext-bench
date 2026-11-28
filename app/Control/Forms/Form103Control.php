<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo103;

final class Form103Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo103 $repository;

	public function __construct(FormFactory $formFactory, Repo103 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addInteger('f103x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f103x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f103x2');
		$form->addRadioList('f103x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g103a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g103b', false);
		if ($this->extended) {
			$form->addText('f103ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f103x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f103x0'] ?? null;
		if ($form['f103x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
