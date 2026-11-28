<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo132;

final class Form132Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo132 $repository;

	public function __construct(FormFactory $formFactory, Repo132 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addHidden('f132x0');
		$form->addRadioList('f132x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f132x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper4::add($form, 'g132a', false);
		if ($this->extended) {
			$form->addText('f132ext', 'Extended');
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
