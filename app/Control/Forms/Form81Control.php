<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo81;

final class Form81Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo81 $repository;

	public function __construct(FormFactory $formFactory, Repo81 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f81x0', 'F81x0')->setRequired('Fill f81x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f81x1', 'E-mail');
		$form->addSelect('f81x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f81x3', 'Flag');
		$form->addInteger('f81x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f81x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g81a', false);
		if ($this->extended) {
			$form->addText('f81ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g81b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f81x0'] ?? ''));
		$this->redirect('this');
	}

}
