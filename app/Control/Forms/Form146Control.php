<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo146;

final class Form146Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo146 $repository;

	public function __construct(FormFactory $formFactory, Repo146 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addSelect('f146x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f146x1', 'Flag');
		$form->addInteger('f146x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f146x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f146x4');
		\Gen\Forms\Helpers\Helper2::add($form, 'g146a', false);
		if ($this->extended) {
			$form->addText('f146ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g146b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f146x0'] ?? ''));
		$this->redirect('this');
	}

}
