<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo12;

final class Form12Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo12 $repository;

	public function __construct(FormFactory $formFactory, Repo12 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addCheckbox('f12x0', 'Flag');
		$form->addInteger('f12x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f12x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper4::add($form, 'g12a', false);
		if ($this->extended) {
			$form->addText('f12ext', 'Extended');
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
