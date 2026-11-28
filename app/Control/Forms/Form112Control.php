<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo112;

final class Form112Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo112 $repository;

	public function __construct(FormFactory $formFactory, Repo112 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addInteger('f112x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f112x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f112x2');
		$form->addRadioList('f112x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f112x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f112x5', 'F112x5')->setRequired('Fill f112x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f112x6', 'E-mail');
		\Gen\Forms\Helpers\Helper4::add($form, 'g112a', false);
		if ($this->extended) {
			$form->addText('f112ext', 'Extended');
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
