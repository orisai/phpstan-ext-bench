<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo31;

final class Form31Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo31 $repository;

	public function __construct(FormFactory $formFactory, Repo31 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addInteger('f31x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f31x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f31x2');
		$form->addRadioList('f31x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g31a', false);
		if ($this->extended) {
			$form->addText('f31ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g31b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f31x0'] ?? ''));
		$this->redirect('this');
	}

}
