<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo37;

final class Form37Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo37 $repository;

	public function __construct(FormFactory $formFactory, Repo37 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addEmail('f37x0', 'E-mail');
		$form->addSelect('f37x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f37x2', 'Flag');
		$form->addInteger('f37x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g37a', false);
		if ($this->extended) {
			$form->addText('f37ext', 'Extended');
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
