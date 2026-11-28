<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo181;

final class Form181Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo181 $repository;

	public function __construct(FormFactory $formFactory, Repo181 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addEmail('f181x0', 'E-mail');
		$form->addSelect('f181x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f181x2', 'Flag');
		$form->addInteger('f181x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g181a', false);
		if ($this->extended) {
			$form->addText('f181ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g181b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f181x0'] ?? ''));
		$this->redirect('this');
	}

}
