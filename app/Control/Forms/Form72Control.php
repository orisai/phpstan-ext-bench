<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo72;

final class Form72Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo72 $repository;

	public function __construct(FormFactory $formFactory, Repo72 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f72x0', 'F72x0')->setRequired('Fill f72x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f72x1', 'E-mail');
		$form->addSelect('f72x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper4::add($form, 'g72a', false);
		if ($this->extended) {
			$form->addText('f72ext', 'Extended');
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
