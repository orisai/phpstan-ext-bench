<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo126;

final class Form126Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo126 $repository;

	public function __construct(FormFactory $formFactory, Repo126 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f126x0', 'F126x0')->setRequired('Fill f126x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f126x1', 'E-mail');
		$form->addSelect('f126x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper2::add($form, 'g126a', false);
		if ($this->extended) {
			$form->addText('f126ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g126b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f126x0'] ?? ''));
		$this->redirect('this');
	}

}
