<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo0;

final class Form0Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo0 $repository;

	public function __construct(FormFactory $formFactory, Repo0 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f0x0', 'F0x0')->setRequired('Fill f0x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f0x1', 'E-mail');
		$form->addSelect('f0x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper0::add($form, 'g0a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g0b', true);
		if ($this->extended) {
			$form->addText('f0ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f0x0'] ?? null;
		if ($form['f0x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
