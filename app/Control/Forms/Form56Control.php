<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo56;

final class Form56Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo56 $repository;

	public function __construct(FormFactory $formFactory, Repo56 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addSelect('f56x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f56x1', 'Flag');
		$form->addInteger('f56x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f56x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f56x4');
		\Gen\Forms\Helpers\Helper12::add($form, 'g56a', true);
		if ($this->extended) {
			$form->addText('f56ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g56b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f56x0'] ?? ''));
		$this->redirect('this');
	}

}
