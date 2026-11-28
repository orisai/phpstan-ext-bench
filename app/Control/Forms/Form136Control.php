<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo136;

final class Form136Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo136 $repository;

	public function __construct(FormFactory $formFactory, Repo136 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addEmail('f136x0', 'E-mail');
		$form->addSelect('f136x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f136x2', 'Flag');
		$form->addInteger('f136x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f136x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f136x5');
		$form->addRadioList('f136x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper12::add($form, 'g136a', true);
		if ($this->extended) {
			$form->addText('f136ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g136b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f136x0'] ?? ''));
		$this->redirect('this');
	}

}
