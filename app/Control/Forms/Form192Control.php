<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo192;

final class Form192Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo192 $repository;

	public function __construct(FormFactory $formFactory, Repo192 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addCheckbox('f192x0', 'Flag');
		$form->addInteger('f192x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f192x2', 'Text', 40, 4)->setNullable();
		\Gen\Forms\Helpers\Helper4::add($form, 'g192a', false);
		if ($this->extended) {
			$form->addText('f192ext', 'Extended');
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
