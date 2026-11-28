<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo152;

final class Form152Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo152 $repository;

	public function __construct(FormFactory $formFactory, Repo152 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f152x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f152x1', 'F152x1')->setRequired('Fill f152x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f152x2', 'E-mail');
		$form->addSelect('f152x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f152x4', 'Flag');
		\Gen\Forms\Helpers\Helper4::add($form, 'g152a', false);
		if ($this->extended) {
			$form->addText('f152ext', 'Extended');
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
