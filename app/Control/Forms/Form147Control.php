<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo147;

final class Form147Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo147 $repository;

	public function __construct(FormFactory $formFactory, Repo147 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addCheckbox('f147x0', 'Flag');
		$form->addInteger('f147x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f147x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f147x3');
		$form->addRadioList('f147x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f147x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g147a', true);
		if ($this->extended) {
			$form->addText('f147ext', 'Extended');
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
