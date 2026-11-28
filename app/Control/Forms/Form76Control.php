<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo76;

final class Form76Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo76 $repository;

	public function __construct(FormFactory $formFactory, Repo76 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addInteger('f76x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f76x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f76x2');
		$form->addRadioList('f76x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f76x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f76x5', 'F76x5')->setRequired('Fill f76x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f76x6', 'E-mail');
		\Gen\Forms\Helpers\Helper12::add($form, 'g76a', true);
		if ($this->extended) {
			$form->addText('f76ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g76b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f76x0'] ?? ''));
		$this->redirect('this');
	}

}
