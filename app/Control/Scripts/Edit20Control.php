<?php declare(strict_types = 1);

namespace Gen\Control\Scripts;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Nette\Application\UI\Control;

final class Edit20Control extends Control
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
		$form->addText('t20x0', 'Text 0')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 0.');
		$form->addCheckbox('c20x1', 'Flag 1')
			->addCondition($form::Equal, true)
			->toggle('box-1');
		$form->addSelect('s20x2', 'Pick 2')
			->setPrompt('-')
			->addConditionOn($form['c20x1'], $form::Equal, true)
			->setRequired('Pick 2.');
		$form->addText('t20x3', 'Text 3')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 3.');
		$form->addCheckbox('c20x4', 'Flag 4')
			->addCondition($form::Equal, true)
			->toggle('box-4');
		$form->addSelect('s20x5', 'Pick 5')
			->setPrompt('-')
			->addConditionOn($form['c20x4'], $form::Equal, true)
			->setRequired('Pick 5.');
		$form->addText('t20x6', 'Text 6')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 6.');
		$form->addCheckbox('c20x7', 'Flag 7')
			->addCondition($form::Equal, true)
			->toggle('box-7');
		$form->addSelect('s20x8', 'Pick 8')
			->setPrompt('-')
			->addConditionOn($form['c20x7'], $form::Equal, true)
			->setRequired('Pick 8.');
		$form->addText('t20x9', 'Text 9')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 9.');
		$form->addCheckbox('c20x10', 'Flag 10')
			->addCondition($form::Equal, true)
			->toggle('box-10');
		$form->addSelect('s20x11', 'Pick 11')
			->setPrompt('-')
			->addConditionOn($form['c20x10'], $form::Equal, true)
			->setRequired('Pick 11.');
		$form->addText('t20x12', 'Text 12')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 12.');
		$form->addCheckbox('c20x13', 'Flag 13')
			->addCondition($form::Equal, true)
			->toggle('box-13');
		$form->addSelect('s20x14', 'Pick 14')
			->setPrompt('-')
			->addConditionOn($form['c20x13'], $form::Equal, true)
			->setRequired('Pick 14.');
		$form->addText('t20x15', 'Text 15')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 15.');
		$form->addCheckbox('c20x16', 'Flag 16')
			->addCondition($form::Equal, true)
			->toggle('box-16');
		$form->addSelect('s20x17', 'Pick 17')
			->setPrompt('-')
			->addConditionOn($form['c20x16'], $form::Equal, true)
			->setRequired('Pick 17.');
		$form->addText('t20x18', 'Text 18')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 18.');
		$form->addCheckbox('c20x19', 'Flag 19')
			->addCondition($form::Equal, true)
			->toggle('box-19');
		$form->addSelect('s20x20', 'Pick 20')
			->setPrompt('-')
			->addConditionOn($form['c20x19'], $form::Equal, true)
			->setRequired('Pick 20.');
		$form->addText('t20x21', 'Text 21')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 21.');
		$form->addCheckbox('c20x22', 'Flag 22')
			->addCondition($form::Equal, true)
			->toggle('box-22');
		$form->addSelect('s20x23', 'Pick 23')
			->setPrompt('-')
			->addConditionOn($form['c20x22'], $form::Equal, true)
			->setRequired('Pick 23.');
		$form->addText('t20x24', 'Text 24')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 24.');
		$form->addCheckbox('c20x25', 'Flag 25')
			->addCondition($form::Equal, true)
			->toggle('box-25');
		$form->addSelect('s20x26', 'Pick 26')
			->setPrompt('-')
			->addConditionOn($form['c20x25'], $form::Equal, true)
			->setRequired('Pick 26.');
		$form->addText('t20x27', 'Text 27')
			->setHtmlAttribute('class', 'wide')
			->setRequired('Fill text 27.');
		$form->addCheckbox('c20x28', 'Flag 28')
			->addCondition($form::Equal, true)
			->toggle('box-28');
		$form->addSelect('s20x29', 'Pick 29')
			->setPrompt('-')
			->addConditionOn($form['c20x28'], $form::Equal, true)
			->setRequired('Pick 29.');
		if ($id !== null) {
			$form->addSubmit('delete', 'Delete');
		}

		$form->addSubmit('save', 'Save');

		return $form;
	}

}
