<?php declare(strict_types = 1);

namespace Gen\Presenters;

use Gen\Control\Forms\Form46Control;
use Gen\Control\Forms\Form46ControlFactory;
use Gen\Control\Forms\Form11Control;
use Gen\Control\Forms\Form11ControlFactory;
use Gen\Control\Grids\Grid22Control;
use Gen\Control\Grids\Grid22ControlFactory;
use Gen\Forms\AppForm;
use Gen\Model\Repo82;

final class P82Presenter extends BasePresenter
{

	/** @inject */
	public Grid22ControlFactory $gridFactory;

	/** @inject */
	public Form46ControlFactory $editFactory;

	/** @inject */
	public Form11ControlFactory $createFactory;

	private Repo82 $repository;

	private ?int $id = null;

	public function __construct(Repo82 $repository)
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
		$this['edit']['form']->setDefaults(['f46x0' => $entity->getName()]);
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

	protected function createComponentGrid(): Grid22Control
	{
		$grid = $this->gridFactory->create();
		$grid->onReload[] = function (): void {
			$this->redrawControl('grid');
		};

		return $grid;
	}

	protected function createComponentEdit(): Form46Control
	{
		return $this->editFactory->create();
	}

	protected function createComponentCreate(): Form11Control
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

		(new \Gen\Forms\Helpers\Helper7())->add($form, 's82', false);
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
