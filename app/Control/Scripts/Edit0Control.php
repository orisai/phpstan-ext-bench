<?php declare(strict_types = 1);

namespace Gen\Control\Scripts;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Nette\Application\UI\Control;

final class Edit0Control extends Control
{

	private FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	public function createForm(?int $id): AppForm
	{
		$form = $this->formFactory->create();
		$form->addHidden('id', $id === null ? null : (string) $id);
		$form->addHidden('action', $id === null ? 'add' : 'edit');
		$form->addText('t0x0', 'Text 0')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 0.');
		$form->addCheckbox('c0x1', 'Flag 1')
			->addCondition($form::Equal, true)
			->toggle('box-1');
		$form->addSelect('s0x2', 'Pick 2')
			->setPrompt('-')
			->addConditionOn($form['c0x1'], $form::Equal, true)
			->setRequired('Pick 2.');
		$form->addText('t0x3', 'Text 3')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 3.');
		$form->addCheckbox('c0x4', 'Flag 4')
			->addCondition($form::Equal, true)
			->toggle('box-4');
		$form->addSelect('s0x5', 'Pick 5')
			->setPrompt('-')
			->addConditionOn($form['c0x4'], $form::Equal, true)
			->setRequired('Pick 5.');
		$form->addText('t0x6', 'Text 6')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 6.');
		$form->addCheckbox('c0x7', 'Flag 7')
			->addCondition($form::Equal, true)
			->toggle('box-7');
		$form->addSelect('s0x8', 'Pick 8')
			->setPrompt('-')
			->addConditionOn($form['c0x7'], $form::Equal, true)
			->setRequired('Pick 8.');
		$form->addText('t0x9', 'Text 9')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 9.');
		$form->addCheckbox('c0x10', 'Flag 10')
			->addCondition($form::Equal, true)
			->toggle('box-10');
		$form->addSelect('s0x11', 'Pick 11')
			->setPrompt('-')
			->addConditionOn($form['c0x10'], $form::Equal, true)
			->setRequired('Pick 11.');
		$form->addText('t0x12', 'Text 12')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 12.');
		$form->addCheckbox('c0x13', 'Flag 13')
			->addCondition($form::Equal, true)
			->toggle('box-13');
		$form->addSelect('s0x14', 'Pick 14')
			->setPrompt('-')
			->addConditionOn($form['c0x13'], $form::Equal, true)
			->setRequired('Pick 14.');
		$form->addText('t0x15', 'Text 15')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 15.');
		$form->addCheckbox('c0x16', 'Flag 16')
			->addCondition($form::Equal, true)
			->toggle('box-16');
		$form->addSelect('s0x17', 'Pick 17')
			->setPrompt('-')
			->addConditionOn($form['c0x16'], $form::Equal, true)
			->setRequired('Pick 17.');
		$form->addText('t0x18', 'Text 18')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 18.');
		$form->addCheckbox('c0x19', 'Flag 19')
			->addCondition($form::Equal, true)
			->toggle('box-19');
		$form->addSelect('s0x20', 'Pick 20')
			->setPrompt('-')
			->addConditionOn($form['c0x19'], $form::Equal, true)
			->setRequired('Pick 20.');
		$form->addText('t0x21', 'Text 21')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 21.');
		$form->addCheckbox('c0x22', 'Flag 22')
			->addCondition($form::Equal, true)
			->toggle('box-22');
		$form->addSelect('s0x23', 'Pick 23')
			->setPrompt('-')
			->addConditionOn($form['c0x22'], $form::Equal, true)
			->setRequired('Pick 23.');
		$form->addText('t0x24', 'Text 24')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 24.');
		$form->addCheckbox('c0x25', 'Flag 25')
			->addCondition($form::Equal, true)
			->toggle('box-25');
		$form->addSelect('s0x26', 'Pick 26')
			->setPrompt('-')
			->addConditionOn($form['c0x25'], $form::Equal, true)
			->setRequired('Pick 26.');
		$form->addText('t0x27', 'Text 27')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 27.');
		$form->addCheckbox('c0x28', 'Flag 28')
			->addCondition($form::Equal, true)
			->toggle('box-28');
		$form->addSelect('s0x29', 'Pick 29')
			->setPrompt('-')
			->addConditionOn($form['c0x28'], $form::Equal, true)
			->setRequired('Pick 29.');
		if ($id !== null) {
			$form->addSubmit('delete', 'Delete');
		}

		$form->addSubmit('save', 'Save');

		return $form;
	}

}
