<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo36;

final class Form36Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo36 $repository;

	public function __construct(FormFactory $formFactory, Repo36 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f36x0', 'F36x0')->setRequired('Fill f36x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f36x1', 'E-mail');
		$form->addSelect('f36x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper12::add($form, 'g36a', true);
		if ($this->extended) {
			$form->addText('f36ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g36b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f36x0'] ?? ''));
		$this->redirect('this');
	}

}
