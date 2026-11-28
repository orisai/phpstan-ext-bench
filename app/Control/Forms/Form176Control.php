<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo176;

final class Form176Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo176 $repository;

	public function __construct(FormFactory $formFactory, Repo176 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addTextArea('f176x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f176x1');
		$form->addRadioList('f176x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f176x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f176x4', 'F176x4')->setRequired('Fill f176x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper12::add($form, 'g176a', true);
		if ($this->extended) {
			$form->addText('f176ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g176b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f176x0'] ?? ''));
		$this->redirect('this');
	}

}
