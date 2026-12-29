<?php declare(strict_types = 1);

namespace Vendor\DataGrid;

use Nette\Application\UI\Control;
use Nette\Forms\Container;
use Nette\Forms\Controls\SubmitButton;
use Nette\Forms\Form;

/** @orisai-nette-component-scope parent read form */ class DataGrid extends Control
{

	/** @var array<string, Column> */
	protected array $columns = [];

	/** @var array<string, mixed> */
	protected array $filter = [];

	/** @var array<string, mixed> */
	protected array $defaultFilter = [];

	protected int $perPage = 20;

	protected bool $strict = false;

	/** @var array<callable(self): void> */
	public array $onFetchData = [];

	public function addColumnText(string $name, string $label): Column
	{
		$column = new Column($this, $name);
		$this->columns[$name] = $column;
		$control = $this->filters()->addText($name, $label);
		if (isset($this->defaultFilter[$name])) {
			$control->setDefaultValue($this->defaultFilter[$name]);
		}

		if ($this->strict) {
			$control->setRequired();
		}

		return $column;
	}

	public function filters(): Container
	{
		$form = $this->getForm();
		$filters = $form->getComponent('filters', false);
		if (!$filters instanceof Container) {
			$filters = $form->addContainer('filters');
		}

		return $filters;
	}

	public function getForm(): Form
	{
		$form = $this->getComponent('form');
		assert($form instanceof Form);

		return $form;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function getActualFilter(): array
	{
		return $this->filter !== [] ? $this->filter : $this->defaultFilter;
	}

	public function applyFiltering(): void
	{
		$filter = $this->getActualFilter();
		$form = $this->getForm();
		if ($filter !== []) {
			$form->setDefaults(['filters' => $filter]);
			foreach ($filter as $name => $value) {
				$control = $this->filters()->getComponent($name, false);
				if ($control !== null && $value !== null) {
					$form['count']->setValue(1);
				} elseif ($this->strict) {
					$form['count']->setDisabled();
				}
			}
		}

		foreach ($this->columns as $column) {
			if ($column->isEditable()) {
				$form['count']->setValue(2);
			}
		}

		foreach ($this->onFetchData as $handler) {
			$handler($this);
		}
	}

	public function render(): void
	{
		$this->applyFiltering();
		$form = $this->getForm();
		$form['count']->setValue($this->perPage);
		if ($this->perPage > 50) {
			$form['count']->setDisabled();
		}
	}

	public function handleFilter(SubmitButton $button): void
	{
		$form = $button->getForm();
		assert($form instanceof Form);
		foreach ($form->getValues('array')['filters'] ?? [] as $name => $value) {
			if ($value !== '' && $value !== null) {
				$this->filter[$name] = $value;
			} else {
				unset($this->filter[$name]);
			}
		}
	}

	public function handleReset(SubmitButton $button): void
	{
		$this->filter = [];
		$form = $button->getForm();
		assert($form instanceof Form);
		$form->setValues(['filters' => $this->defaultFilter], true);
	}

	protected function createComponentForm(): Form
	{
		$form = new Form();
		$form->setMethod(Form::GET);
		$buttons = $form->addContainer('buttons');
		$buttons->addSubmit('search')->onClick[] = [$this, 'handleFilter'];
		$buttons->addSubmit('reset')->onClick[] = [$this, 'handleReset'];
		$form->addSelect('count', 'Count', [10 => '10', 20 => '20', 50 => '50']);
		if ($this->strict) {
			$form['count']->setRequired();
		}

		return $form;
	}

}