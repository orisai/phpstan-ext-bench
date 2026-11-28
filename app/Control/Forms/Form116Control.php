<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo116;

final class Form116Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo116 $repository;

	public function __construct(FormFactory $formFactory, Repo116 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f116x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f116x1', 'F116x1')->setRequired('Fill f116x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f116x2', 'E-mail');
		$form->addSelect('f116x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f116x4', 'Flag');
		\Gen\Forms\Helpers\Helper12::add($form, 'g116a', true);
		if ($this->extended) {
			$form->addText('f116ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g116b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f116x0'] ?? ''));
		$this->redirect('this');
	}

}
