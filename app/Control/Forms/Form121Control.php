<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo121;

final class Form121Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo121 $repository;

	public function __construct(FormFactory $formFactory, Repo121 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addInteger('f121x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f121x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f121x2');
		$form->addRadioList('f121x3', 'Choice', [1 => 'One', 2 => 'Two']);
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g121a', false);
		if ($this->extended) {
			$form->addText('f121ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g121b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f121x0'] ?? ''));
		$this->redirect('this');
	}

}
