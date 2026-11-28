<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo117;

final class Form117Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo117 $repository;

	public function __construct(FormFactory $formFactory, Repo117 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f117x0', 'F117x0')->setRequired('Fill f117x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f117x1', 'E-mail');
		$form->addSelect('f117x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f117x3', 'Flag');
		$form->addInteger('f117x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f117x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g117a', false);
		if ($this->extended) {
			$form->addText('f117ext', 'Extended');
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
