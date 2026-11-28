<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo122;

final class Form122Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo122 $repository;

	public function __construct(FormFactory $formFactory, Repo122 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addTextArea('f122x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f122x1');
		$form->addRadioList('f122x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f122x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f122x4', 'F122x4')->setRequired('Fill f122x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g122a', true);
		if ($this->extended) {
			$form->addText('f122ext', 'Extended');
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
