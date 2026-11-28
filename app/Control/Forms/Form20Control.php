<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo20;

final class Form20Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo20 $repository;

	public function __construct(FormFactory $formFactory, Repo20 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addSelect('f20x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f20x1', 'Flag');
		$form->addInteger('f20x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f20x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f20x4');
		\Gen\Forms\Helpers\Helper0::add($form, 'g20a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g20b', true);
		if ($this->extended) {
			$form->addText('f20ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f20x0'] ?? null;
		if ($form['f20x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
