<?php declare(strict_types = 1);

namespace Gen\Control\Scripts;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Nette\Application\UI\Control;

final class Edit15Control extends Control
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
		$form->addText('t15x0', 'Text 0')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 0.');
		$form->addCheckbox('c15x1', 'Flag 1')
			->addCondition($form::Equal, true)
			->toggle('box-1');
		$form->addSelect('s15x2', 'Pick 2')
			->setPrompt('-')
			->addConditionOn($form['c15x1'], $form::Equal, true)
			->setRequired('Pick 2.');
		$form->addText('t15x3', 'Text 3')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 3.');
		$form->addCheckbox('c15x4', 'Flag 4')
			->addCondition($form::Equal, true)
			->toggle('box-4');
		$form->addSelect('s15x5', 'Pick 5')
			->setPrompt('-')
			->addConditionOn($form['c15x4'], $form::Equal, true)
			->setRequired('Pick 5.');
		$form->addText('t15x6', 'Text 6')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 6.');
		$form->addCheckbox('c15x7', 'Flag 7')
			->addCondition($form::Equal, true)
			->toggle('box-7');
		$form->addSelect('s15x8', 'Pick 8')
			->setPrompt('-')
			->addConditionOn($form['c15x7'], $form::Equal, true)
			->setRequired('Pick 8.');
		$form->addText('t15x9', 'Text 9')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 9.');
		$form->addCheckbox('c15x10', 'Flag 10')
			->addCondition($form::Equal, true)
			->toggle('box-10');
		$form->addSelect('s15x11', 'Pick 11')
			->setPrompt('-')
			->addConditionOn($form['c15x10'], $form::Equal, true)
			->setRequired('Pick 11.');
		$form->addText('t15x12', 'Text 12')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 12.');
		$form->addCheckbox('c15x13', 'Flag 13')
			->addCondition($form::Equal, true)
			->toggle('box-13');
		$form->addSelect('s15x14', 'Pick 14')
			->setPrompt('-')
			->addConditionOn($form['c15x13'], $form::Equal, true)
			->setRequired('Pick 14.');
		$form->addText('t15x15', 'Text 15')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 15.');
		$form->addCheckbox('c15x16', 'Flag 16')
			->addCondition($form::Equal, true)
			->toggle('box-16');
		$form->addSelect('s15x17', 'Pick 17')
			->setPrompt('-')
			->addConditionOn($form['c15x16'], $form::Equal, true)
			->setRequired('Pick 17.');
		$form->addText('t15x18', 'Text 18')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 18.');
		$form->addCheckbox('c15x19', 'Flag 19')
			->addCondition($form::Equal, true)
			->toggle('box-19');
		$form->addSelect('s15x20', 'Pick 20')
			->setPrompt('-')
			->addConditionOn($form['c15x19'], $form::Equal, true)
			->setRequired('Pick 20.');
		$form->addText('t15x21', 'Text 21')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 21.');
		$form->addCheckbox('c15x22', 'Flag 22')
			->addCondition($form::Equal, true)
			->toggle('box-22');
		$form->addSelect('s15x23', 'Pick 23')
			->setPrompt('-')
			->addConditionOn($form['c15x22'], $form::Equal, true)
			->setRequired('Pick 23.');
		$form->addText('t15x24', 'Text 24')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 24.');
		$form->addCheckbox('c15x25', 'Flag 25')
			->addCondition($form::Equal, true)
			->toggle('box-25');
		$form->addSelect('s15x26', 'Pick 26')
			->setPrompt('-')
			->addConditionOn($form['c15x25'], $form::Equal, true)
			->setRequired('Pick 26.');
		$form->addText('t15x27', 'Text 27')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 27.');
		$form->addCheckbox('c15x28', 'Flag 28')
			->addCondition($form::Equal, true)
			->toggle('box-28');
		$form->addSelect('s15x29', 'Pick 29')
			->setPrompt('-')
			->addConditionOn($form['c15x28'], $form::Equal, true)
			->setRequired('Pick 29.');
		if ($id !== null) {
			$form->addSubmit('delete', 'Delete');
		}

		$form->addSubmit('save', 'Save');

		return $form;
	}

}
