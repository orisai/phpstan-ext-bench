<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo82;

final class Form82Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo82 $repository;

	public function __construct(FormFactory $formFactory, Repo82 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addEmail('f82x0', 'E-mail');
		$form->addSelect('f82x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f82x2', 'Flag');
		$form->addInteger('f82x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f82x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f82x5');
		$form->addRadioList('f82x6', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g82a', true);
		if ($this->extended) {
			$form->addText('f82ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$section = $values['section'] ?? [];
		$this->repository->save((string) json_encode($section));
		$this->redirect('this');
	}

}
