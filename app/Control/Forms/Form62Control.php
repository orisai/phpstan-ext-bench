<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo62;

final class Form62Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo62 $repository;

	public function __construct(FormFactory $formFactory, Repo62 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f62x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f62x1', 'F62x1')->setRequired('Fill f62x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f62x2', 'E-mail');
		$form->addSelect('f62x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f62x4', 'Flag');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g62a', true);
		if ($this->extended) {
			$form->addText('f62ext', 'Extended');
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
