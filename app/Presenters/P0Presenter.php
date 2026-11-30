<?php declare(strict_types = 1);

namespace Gen\Presenters;

use Gen\Control\Forms\Form0Control;
use Gen\Control\Forms\Form0ControlFactory;
use Gen\Control\Forms\Form1Control;
use Gen\Control\Forms\Form1ControlFactory;
use Gen\Control\Grids\Grid0Control;
use Gen\Control\Grids\Grid0ControlFactory;
use Gen\Forms\AppForm;
use Gen\Model\Repo0;

final class P0Presenter extends BasePresenter
{

	/** @inject */
	public Grid0ControlFactory $gridFactory;

	/** @inject */
	public Form0ControlFactory $editFactory;

	/** @inject */
	public Form1ControlFactory $createFactory;

	private Repo0 $repository;

	private ?int $id = null;

	public function __construct(Repo0 $repository)
	{
		parent::__construct();
		$this->repository = $repository;
	}

	public function renderDefault(string $q = ''): void
	{
		$this->template->items = $this->repository->findBy0($q);
		$this->template->q = $q;
	}

	public function actionEdit(int $id): void
	{
		$entity = $this->repository->find($id);
		if ($entity === null) {
			$this->error('Not found');
		}

		$this->id = $id;
		$this['edit']->extended = $id > 10;
		$this['edit']['form']->setDefaults(['f0x0' => $entity->getName()]);
	}

	public function renderEdit(int $id): void
	{
		$this->template->entity = $this->repository->find($this->id ?? $id);
	}

	public function renderDetail(int $id): void
	{
		$entity = $this->repository->find($id);
		if ($entity === null) {
			$this->redirect('default');
		}

		$this->template->entity = $entity;
		$this->template->related = $this->repository->findBy1(5);
		if ($this->isAjax()) {
			$this->redrawControl('detail');
		}
	}

	public function handleDelete(int $id): void
	{
		$this->repository->delete($id);
		$this->flashMessage('Deleted');
		$this->redirect('default');
	}

	public function handleToggle(int $id): void
	{
		$this->template->toggled = $id;
		$this->redrawControl('items');
	}

	protected function createComponentGrid(): Grid0Control
	{
		$grid = $this->gridFactory->create();
		$grid->onReload[] = function (): void {
			$this->redrawControl('grid');
		};

		return $grid;
	}

	protected function createComponentTyped(): \Gen\Control\Typed0Control
	{
		$control = new \Gen\Control\Typed0Control();

		return $control;
	}

	protected function createComponentEdit(): Form0Control
	{
		return $this->editFactory->create();
	}

	protected function createComponentCreate(): Form1Control
	{
		$control = $this->createFactory->create();
		$control->extended = true;

		return $control;
	}

	protected function createComponentSearchForm(): AppForm
	{
		$form = new AppForm();
		$form->addText('q', 'Search')->setDefaultValue($this->getParameter('q'));
		if ($this->getAction() === 'default') {
			$form->addSelect('order', 'Order', ['asc' => 'Asc', 'desc' => 'Desc']);
		}

		\Gen\Forms\Helpers\Helper0::add($form, 's0', true);
		$form->addSubmit('search', 'Search');
		$form->onSuccess[] = [$this, 'searchSucceeded'];

		return $form;
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function searchSucceeded(AppForm $form, array $values): void
	{
		$q = (string) $values['q'];
		if (isset($form['order'])) {
			$q .= ':' . $form['order']->getValue();
		}

		$this->redirect('default', ['q' => $q]);
	}

}
