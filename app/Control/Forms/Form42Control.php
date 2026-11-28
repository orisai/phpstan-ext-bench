<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo42;

final class Form42Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo42 $repository;

	public function __construct(FormFactory $formFactory, Repo42 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addHidden('f42x0');
		$form->addRadioList('f42x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f42x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g42a', true);
		if ($this->extended) {
			$form->addText('f42ext', 'Extended');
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
