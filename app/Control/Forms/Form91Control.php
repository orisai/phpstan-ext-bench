<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo91;

final class Form91Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo91 $repository;

	public function __construct(FormFactory $formFactory, Repo91 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addEmail('f91x0', 'E-mail');
		$form->addSelect('f91x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f91x2', 'Flag');
		$form->addInteger('f91x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g91a', false);
		if ($this->extended) {
			$form->addText('f91ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g91b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f91x0'] ?? ''));
		$this->redirect('this');
	}

}
