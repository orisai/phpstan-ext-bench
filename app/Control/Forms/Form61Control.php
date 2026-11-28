<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo61;

final class Form61Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo61 $repository;

	public function __construct(FormFactory $formFactory, Repo61 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addRadioList('f61x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f61x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f61x2', 'F61x2')->setRequired('Fill f61x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f61x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g61a', false);
		if ($this->extended) {
			$form->addText('f61ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g61b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f61x0'] ?? ''));
		$this->redirect('this');
	}

}
