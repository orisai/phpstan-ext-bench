<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo32;

final class Form32Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo32 $repository;

	public function __construct(FormFactory $formFactory, Repo32 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addTextArea('f32x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f32x1');
		$form->addRadioList('f32x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f32x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f32x4', 'F32x4')->setRequired('Fill f32x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper4::add($form, 'g32a', false);
		if ($this->extended) {
			$form->addText('f32ext', 'Extended');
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
