<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo1;

final class Form1Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo1 $repository;

	public function __construct(FormFactory $formFactory, Repo1 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addEmail('f1x0', 'E-mail');
		$form->addSelect('f1x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f1x2', 'Flag');
		$form->addInteger('f1x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g1a', false);
		if ($this->extended) {
			$form->addText('f1ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g1b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f1x0'] ?? ''));
		$this->redirect('this');
	}

}
