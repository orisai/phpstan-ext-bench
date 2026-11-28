<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo141;

final class Form141Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo141 $repository;

	public function __construct(FormFactory $formFactory, Repo141 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addHidden('f141x0');
		$form->addRadioList('f141x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f141x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f141x3', 'F141x3')->setRequired('Fill f141x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f141x4', 'E-mail');
		$form->addSelect('f141x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g141a', false);
		if ($this->extended) {
			$form->addText('f141ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g141b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f141x0'] ?? ''));
		$this->redirect('this');
	}

}
