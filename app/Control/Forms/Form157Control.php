<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo157;

final class Form157Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo157 $repository;

	public function __construct(FormFactory $formFactory, Repo157 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addInteger('f157x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f157x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f157x2');
		$form->addRadioList('f157x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g157a', false);
		if ($this->extended) {
			$form->addText('f157ext', 'Extended');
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
