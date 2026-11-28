<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo46;

final class Form46Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo46 $repository;

	public function __construct(FormFactory $formFactory, Repo46 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addEmail('f46x0', 'E-mail');
		$form->addSelect('f46x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f46x2', 'Flag');
		$form->addInteger('f46x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f46x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f46x5');
		$form->addRadioList('f46x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper2::add($form, 'g46a', false);
		if ($this->extended) {
			$form->addText('f46ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g46b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f46x0'] ?? ''));
		$this->redirect('this');
	}

}
