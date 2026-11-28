<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo26;

final class Form26Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo26 $repository;

	public function __construct(FormFactory $formFactory, Repo26 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f26x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f26x1', 'F26x1')->setRequired('Fill f26x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f26x2', 'E-mail');
		$form->addSelect('f26x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f26x4', 'Flag');
		\Gen\Forms\Helpers\Helper2::add($form, 'g26a', false);
		if ($this->extended) {
			$form->addText('f26ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g26b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f26x0'] ?? ''));
		$this->redirect('this');
	}

}
