<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo156;

final class Form156Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo156 $repository;

	public function __construct(FormFactory $formFactory, Repo156 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addCheckbox('f156x0', 'Flag');
		$form->addInteger('f156x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f156x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper12::add($form, 'g156a', true);
		if ($this->extended) {
			$form->addText('f156ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g156b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f156x0'] ?? ''));
		$this->redirect('this');
	}

}
