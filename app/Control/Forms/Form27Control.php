<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo27;

final class Form27Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo27 $repository;

	public function __construct(FormFactory $formFactory, Repo27 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f27x0', 'F27x0')->setRequired('Fill f27x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f27x1', 'E-mail');
		$form->addSelect('f27x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f27x3', 'Flag');
		$form->addInteger('f27x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f27x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g27a', true);
		if ($this->extended) {
			$form->addText('f27ext', 'Extended');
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
