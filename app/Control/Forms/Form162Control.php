<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo162;

final class Form162Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo162 $repository;

	public function __construct(FormFactory $formFactory, Repo162 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f162x0', 'F162x0')->setRequired('Fill f162x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f162x1', 'E-mail');
		$form->addSelect('f162x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g162a', true);
		if ($this->extended) {
			$form->addText('f162ext', 'Extended');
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
