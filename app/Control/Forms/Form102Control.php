<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo102;

final class Form102Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo102 $repository;

	public function __construct(FormFactory $formFactory, Repo102 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addCheckbox('f102x0', 'Flag');
		$form->addInteger('f102x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f102x2', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g102a', true);
		if ($this->extended) {
			$form->addText('f102ext', 'Extended');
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
