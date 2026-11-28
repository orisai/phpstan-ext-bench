<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo66;

final class Form66Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo66 $repository;

	public function __construct(FormFactory $formFactory, Repo66 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addCheckbox('f66x0', 'Flag');
		$form->addInteger('f66x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f66x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper2::add($form, 'g66a', false);
		if ($this->extended) {
			$form->addText('f66ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g66b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f66x0'] ?? ''));
		$this->redirect('this');
	}

}
