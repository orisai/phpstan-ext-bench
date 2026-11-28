<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo151;

final class Form151Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo151 $repository;

	public function __construct(FormFactory $formFactory, Repo151 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addRadioList('f151x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f151x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f151x2', 'F151x2')->setRequired('Fill f151x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f151x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g151a', false);
		if ($this->extended) {
			$form->addText('f151ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g151b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f151x0'] ?? ''));
		$this->redirect('this');
	}

}
