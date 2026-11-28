<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo188;

final class Form188Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo188 $repository;

	public function __construct(FormFactory $formFactory, Repo188 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f188x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f188x1', 'F188x1')->setRequired('Fill f188x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f188x2', 'E-mail');
		$form->addSelect('f188x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f188x4', 'Flag');
		\Gen\Forms\Helpers\Helper16::add($form, 'g188a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g188b', false);
		if ($this->extended) {
			$form->addText('f188ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f188x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f188x0'] ?? null;
		if ($form['f188x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
