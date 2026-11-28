<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo87;

final class Form87Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo87 $repository;

	public function __construct(FormFactory $formFactory, Repo87 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addHidden('f87x0');
		$form->addRadioList('f87x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f87x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f87x3', 'F87x3')->setRequired('Fill f87x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f87x4', 'E-mail');
		$form->addSelect('f87x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g87a', true);
		if ($this->extended) {
			$form->addText('f87ext', 'Extended');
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
