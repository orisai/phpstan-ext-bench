<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo96;

final class Form96Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo96 $repository;

	public function __construct(FormFactory $formFactory, Repo96 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addHidden('f96x0');
		$form->addRadioList('f96x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f96x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper12::add($form, 'g96a', true);
		if ($this->extended) {
			$form->addText('f96ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g96b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f96x0'] ?? ''));
		$this->redirect('this');
	}

}
