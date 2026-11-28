<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo67;

final class Form67Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo67 $repository;

	public function __construct(FormFactory $formFactory, Repo67 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addInteger('f67x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f67x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f67x2');
		$form->addRadioList('f67x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g67a', true);
		if ($this->extended) {
			$form->addText('f67ext', 'Extended');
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
