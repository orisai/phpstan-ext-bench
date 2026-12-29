<?php declare(strict_types = 1);

// Generates a Nette application shaped like the reference consumer (proportions, not code).
// usage: php generate.php <out dir> [presenters=120] [formControls=200] [grids=60] [scripts=120] [models=2000]
// Writes <out>/app, <out>/lib, <out>/scripts, <out>/config/services.neon and <out>/container-loader.php, replacing earlier
// output.

if ($argc < 2 || $argc > 7) {
	fwrite(STDERR, "usage: php generate.php <out dir> [presenters=120] [formControls=200] [grids=60] [scripts=120] [models=2000]\n");
	exit(2);
}

$out = rtrim($argv[1], '/');
$P = (int) ($argv[2] ?? 120);
$F = (int) ($argv[3] ?? 200);
$G = (int) ($argv[4] ?? 60);
$L = (int) ($argv[5] ?? 120);
$M = (int) ($argv[6] ?? 2000);
$H = 20; // form helpers
$B = 5; // base builders
if ($P < 1 || $F < $B || $G < 1 || $L < 0 || $M < 2) {
	fwrite(STDERR, "presenters >= 1, formControls >= $B, grids >= 1, scripts >= 0, models >= 2\n");
	exit(2);
}

function w(string $path, string $code): void
{
	if (!is_dir(dirname($path))) {
		mkdir(dirname($path), 0777, true);
	}

	file_put_contents($path, $code);
}

function remove(string $path): void
{
	if (is_link($path) || is_file($path)) {
		unlink($path);

		return;
	}

	if (!is_dir($path)) {
		return;
	}

	$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
	foreach ($files as $file) {
		$file->isDir() && !$file->isLink() ? rmdir($file->getPathname()) : unlink($file->getPathname());
	}

	rmdir($path);
}

foreach (['app', 'lib', 'scripts', 'config/services.neon', 'container-loader.php'] as $generated) {
	remove("$out/$generated");
}

$a = "$out/app";

// ---------------------------------------------------------------- forms infrastructure
w("$a/Forms/SharedMethods.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Forms;

use Nette\Forms\Controls\BaseControl;
use Nette\Forms\Controls\SubmitButton;
use Nette\Forms\Controls\TextInput;
use Nette\Forms\Form;

trait SharedMethods
{

	/**
	 * @param string|int $name
	 */
	public function addContainer($name): AppContainer
	{
		$control = new AppContainer();
		$control->currentGroup = $this->currentGroup;
		if ($this->currentGroup !== null) {
			$this->currentGroup->add($control);
		}

		return $this[$name] = $control;
	}

	/**
	 * @param string|\Stringable|null $label
	 */
	public function addEmail(string $name, $label = null, int $maxLength = 255): TextInput
	{
		$control = $this->addText($name, $label, null, $maxLength);
		$control->setHtmlType('email');
		$control->addCondition(Form::Filled)
			->addRule(Form::Email, 'Enter a valid e-mail address.');

		return $control;
	}

	/**
	 * @param callable(AppContainer): void $factory
	 * @param int<0, max> $createDefault
	 *
	 * @orisai-nette-form-adds $name Gen\Forms\AppReplicator
	 */
	public function addDynamic(string $name, callable $factory, int $createDefault = 0, bool $forceDefault = false): AppReplicator
	{
		$control = new AppReplicator($factory, $createDefault, $forceDefault);
		$control->containerClass = AppContainer::class;
		$control->currentGroup = $this->currentGroup;

		return $this[$name] = $control;
	}

	/**
	 * @param string|\Stringable|null $caption
	 *
	 * @orisai-nette-form-adds $name
	 */
	public function addSubmit(string $name, $caption = null, ?\Closure $onSubmit = null): AppSubmitButton
	{
		$control = $this[$name] = new AppSubmitButton($caption);
		if ($onSubmit !== null) {
			$control->onClick[] = $onSubmit;
		}

		return $control;
	}

	/**
	 * @orisai-nette-form-disabler
	 */
	public function setDisabled(): void
	{
		foreach ($this->getComponents(true, BaseControl::class) as $control) {
			$control->setDisabled();
		}
	}

}
PHP);
w("$a/Forms/AppForm.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Forms;\n\n/** @orisai-nette-component-generic */\nclass AppForm extends \\Nette\\Application\\UI\\Form\n{\n\n\tuse SharedMethods;\n\n}\n");
w("$a/Forms/AppContainer.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Forms;\n\n/** @orisai-nette-component-generic */\nfinal class AppContainer extends \\Nette\\Forms\\Container\n{\n\n\tuse SharedMethods;\n\n}\n");
w("$a/Forms/AppReplicator.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Forms;\n\n/** @orisai-nette-component-generic */\nfinal class AppReplicator extends \\Kdyby\\Replicator\\Container\n{\n\n\tuse SharedMethods;\n\n}\n");
w("$a/Forms/AppSubmitButton.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Forms;

use Kdyby\Replicator\Container as ReplicatorContainer;
use Nette\Forms\Controls\SubmitButton;

final class AppSubmitButton extends SubmitButton
{

	public function addRemoveOnClick(?callable $callback = null): self
	{
		$this->setValidationScope([]);
		$this->onClick[] = function (SubmitButton $button) use ($callback): void {
			/** @var ReplicatorContainer $replicator */
			$replicator = $button->lookup(ReplicatorContainer::class);
			if ($callback !== null) {
				$callback($replicator, $button->getParent());
			}

			$replicator->remove($button->getParent());
		};

		return $this;
	}

	public function addCreateOnClick(bool $allowEmpty = false): self
	{
		$this->onClick[] = function (SubmitButton $button) use ($allowEmpty): void {
			/** @var ReplicatorContainer $replicator */
			$replicator = $button->lookup(ReplicatorContainer::class);
			if ($allowEmpty || $replicator->isAllFilled()) {
				$replicator->createOne();
			}
		};

		return $this;
	}

}
PHP);
w("$a/Forms/FormFactory.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Forms;

use Nette\Localization\Translator;

final class FormFactory
{

	private ?Translator $translator;

	public function __construct(?Translator $translator = null)
	{
		$this->translator = $translator;
	}

	public function create(): AppForm
	{
		$form = new AppForm();
		$form->setTranslator($this->translator);
		$form->addProtection('Expired, send again.');

		return $form;
	}

	public function createPlain(): AppForm
	{
		$form = new AppForm();
		$form->setTranslator($this->translator);

		return $form;
	}

}
PHP);

// ---------------------------------------------------------------- 20 helpers
$fieldKinds = [
	fn (string $n) => "\$c->addText('$n', '" . ucfirst($n) . "')->setRequired('Fill $n.')->addRule(\\Nette\\Forms\\Form::MaxLength, null, 120);",
	fn (string $n) => "\$c->addEmail('$n', 'E-mail');",
	fn (string $n) => "\$c->addSelect('$n', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');",
	fn (string $n) => "\$c->addCheckbox('$n', 'Flag');",
	fn (string $n) => "\$c->addInteger('$n', 'Number')->addRule(\\Nette\\Forms\\Form::Range, null, [0, 100]);",
	fn (string $n) => "\$c->addTextArea('$n', 'Text', 40, 4)->setNullable();",
	fn (string $n) => "\$c->addHidden('$n');",
	fn (string $n) => "\$c->addRadioList('$n', 'Choice', [1 => 'One', 2 => 'Two']);",
	fn (string $n) => "\$c->addText('{$n}', 'Code')->addCondition(\\Nette\\Forms\\Form::Filled)->addRule(\\Nette\\Forms\\Form::Pattern, 'Bad', '[A-Z]+');",
];
$helpersStatic = [];
for ($h = 0; $h < $H; $h++) {
	$static = $h % 2 === 0;
	$lines = [];
	$n = 4 + ($h % 5);
	for ($i = 0; $i < $n; $i++) {
		$lines[] = "\t\t" . $fieldKinds[($h + $i) % count($fieldKinds)]("h{$h}f{$i}");
	}

	$kind = $h % 4;
	if ($kind === 1) {
		// a container helper
		$body = "\t\t\$c = \$parent->addContainer(\$name);\n" . implode("\n", $lines) . "\n\t\tif (\$withNote) {\n\t\t\t\$c->addTextArea('note');\n\t\t}\n\n\t\treturn \$c;";
		$sig = "\\Nette\\Forms\\Container \$parent, string \$name, bool \$withNote = false): \\Nette\\Forms\\Container";
	} elseif ($kind === 2) {
		// a replicator helper
		$body = "\t\t\$rows = \$parent->addDynamic(\$name, function (AppContainer \$c): void {\n" . implode("\n", array_map(fn ($l) => "\t" . $l, $lines)) . "\n\t\t\t\$c->addSubmit('remove', 'Remove')->addRemoveOnClick();\n\t\t}, 1);\n\t\t\$rows->addSubmit('add', 'Add')->setValidationScope([])->addCreateOnClick();\n\n\t\treturn \$rows;";
		$sig = "AppForm \$parent, string \$name, bool \$withNote = false): AppReplicator";
	} else {
		$body = "\t\t\$c = \$parent;\n" . implode("\n", $lines) . "\n\t\tif (\$withNote) {\n\t\t\t\$c->addText('h{$h}extra');\n\t\t}\n\n\t\treturn \$c;";
		$sig = "\\Nette\\Forms\\Container \$parent, string \$name = '', bool \$withNote = false): \\Nette\\Forms\\Container";
	}

	$mods = $static ? 'public static function' : 'public function';
	$helpersStatic[$h] = $static;
	w("$a/Forms/Helpers/Helper{$h}.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Forms\\Helpers;\n\nuse Gen\\Forms\\AppContainer;\nuse Gen\\Forms\\AppForm;\nuse Gen\\Forms\\AppReplicator;\n\nfinal class Helper{$h}\n{\n\n\t$mods add(" . $sig . "\n\t{\n$body\n\t}\n\n\tpublic " . ($static ? 'static ' : '') . "function describe(): string\n\t{\n\t\treturn 'helper $h';\n\t}\n\n}\n");
}

function helperCall(int $h, string $target, array $helpersStatic, string $name, string $self = '$this'): string
{
	$withNote = $h % 3 === 0 ? 'true' : 'false';
	$recv = $helpersStatic[$h] ? "\\Gen\\Forms\\Helpers\\Helper{$h}::" : "(new \\Gen\\Forms\\Helpers\\Helper{$h}())->";
	if ($h % 4 === 2 && $target !== '$form') {
		$target = '$form';
	}

	return "{$recv}add($target, '$name', $withNote);";
}

// ---------------------------------------------------------------- base control + 5 base builders
w("$a/Control/BaseControl.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Control;

use Nette\Application\UI\Control;

/**
 * @property-read \Nette\Bridges\ApplicationLatte\Template $template
 */
abstract class BaseControl extends Control
{

	public function render(): void
	{
		$this->template->setFile($this->getTemplateFilePath());
		$this->template->render();
	}

	protected function getTemplateFilePath(): string
	{
		$reflection = new \ReflectionClass($this);

		return dirname((string) $reflection->getFileName()) . '/templates/' . lcfirst($reflection->getShortName()) . '.latte';
	}

}
PHP);

$baseBodies = [
	// 0: template method with an abstract hook and a stored method handler
	<<<'PHP'
	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$this->configure($form);
		$form->addSubmit('save', 'Save');
		$form->onSuccess[] = [$this, 'formSucceeded'];

		return $form;
	}

	abstract protected function configure(AppForm $form): void;

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;
PHP,
	// 1: two hooks, a group and a closure handler
	<<<'PHP'
	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$form->addGroup('Main');
		$this->buildMain($form);
		$form->addGroup('Details');
		$this->buildDetails($form);
		$form->addSubmit('save', 'Save');
		$form->addSubmit('cancel', 'Cancel')->setValidationScope([]);
		$form->onSuccess[] = function (AppForm $form, array $values): void {
			$this->saved($values);
		};

		return $form;
	}

	abstract protected function buildMain(AppForm $form): void;

	protected function buildDetails(AppForm $form): void
	{
		$form->addTextArea('remark', 'Remark');
	}

	/**
	 * @param array<string, mixed> $values
	 */
	abstract protected function saved(array $values): void;
PHP,
	// 2: a container per section, filled by a hook given the container
	<<<'PHP'
	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$form->addHidden('id');
		$section = $form->addContainer('section');
		$this->section($section);
		$form->addSubmit('save', 'Save');
		$form->onValidate[] = [$this, 'validateForm'];
		$form->onSuccess[] = [$this, 'formSucceeded'];

		return $form;
	}

	abstract protected function section(\Nette\Forms\Container $section): void;

	public function validateForm(AppForm $form): void
	{
		if ($form['id']->getValue() === '') {
			$form->addError('Missing id');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;
PHP,
	// 3: plain form without protection and with defaults read from a model
	<<<'PHP'
	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->createPlain();
		$this->fields($form);
		$form->addSubmit('send', 'Send');
		$form->setDefaults($this->defaults());
		$form->onSuccess[] = [$this, 'formSucceeded'];
		$form->onError[] = function (AppForm $form): void {
			$this->flashMessage('Errors', 'danger');
		};

		return $form;
	}

	abstract protected function fields(AppForm $form): void;

	/**
	 * @return array<string, mixed>
	 */
	protected function defaults(): array
	{
		return [];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;
PHP,
	// 4: header fields and replicated rows built by hooks
	<<<'PHP'
	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$this->header($form);
		$rows = $form->addDynamic('rows', function (AppContainer $row): void {
			$this->row($row);
			$row->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add row')->setValidationScope([])->addCreateOnClick();
		$form->addSubmit('save', 'Save')->onClick[] = [$this, 'saveClicked'];

		return $form;
	}

	abstract protected function header(AppForm $form): void;

	abstract protected function row(AppContainer $row): void;

	abstract public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void;
PHP,
];
for ($b = 0; $b < $B; $b++) {
	w("$a/Control/Forms/BaseForm{$b}Control.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Forms;\n\nuse Gen\\Control\\BaseControl;\nuse Gen\\Forms\\AppContainer;\nuse Gen\\Forms\\AppForm;\nuse Gen\\Forms\\FormFactory;\n\n/** @orisai-nette-component-scope parent write form */ abstract class BaseForm{$b}Control extends BaseControl\n{\n\n\tprotected FormFactory \$formFactory;\n\n\tpublic function __construct(FormFactory \$formFactory)\n\t{\n\t\t\$this->formFactory = \$formFactory;\n\t}\n\n" . $baseBodies[$b] . "\n\n}\n");
}

// ---------------------------------------------------------------- form controls
$formFieldsOf = [];
for ($i = 0; $i < $F; $i++) {
	$b = $i % $B;
	$h1 = ($i * 7) % $H;
	$h2 = ($i * 11 + 3) % $H;
	$own = [];
	$nOwn = 3 + ($i % 6);
	for ($k = 0; $k < $nOwn; $k++) {
		$own[] = "\t\t" . $fieldKinds[($i + $k) % count($fieldKinds)]("f{$i}x{$k}");
	}

	$ownCode = str_replace('$c->', '$form->', implode("\n", $own));
	$cond = "\t\tif (\$this->extended) {\n\t\t\t\$form->addText('f{$i}ext', 'Extended');\n\t\t}";
	$names = array_map(fn ($k) => "f{$i}x{$k}", range(0, $nOwn - 1));
	$handler = "\t\t\$name = \$values['f{$i}x0'] ?? null;\n\t\tif (\$form['f{$i}x0']->getValue() !== null && \$name !== null) {\n\t\t\t\$this->repository->save((string) \$name);\n\t\t}\n\n\t\t\$this->flashMessage('Saved');\n\t\t\$this->redirect('this');";
	$uses = "use Gen\\Forms\\AppContainer;\nuse Gen\\Forms\\AppForm;\n";
	$repo = $i % max(1, $M);
	switch ($b) {
		case 0:
			// Two handlers hand the form on to a helper method reading a field: an existing one, and one no builder adds.
			$store = '';
			if ($i === 0 || $i === 5) {
				$handler = "\t\t\$this->store(\$form);\n\t\t\$this->redirect('this');";
				$store = "\n\n\tprivate function store(AppForm \$form): void\n\t{\n\t\t\$this->repository->save(\$form['f{$i}x" . ($i === 0 ? 0 : 9) . "']->getValue());\n\t}";
			}

			$methods = "\tprotected function configure(AppForm \$form): void\n\t{\n$ownCode\n\t\t" . helperCall($h1, '$form', $helpersStatic, "g{$i}a") . "\n\t\t" . helperCall($h2, '$form', $helpersStatic, "g{$i}b") . "\n$cond\n\t}\n\n\t/**\n\t * @param array<string, mixed> \$values\n\t */\n\tpublic function formSucceeded(AppForm \$form, array \$values): void\n\t{\n$handler\n\t}$store";
			break;
		case 1:
			$methods = "\tprotected function buildMain(AppForm \$form): void\n\t{\n$ownCode\n\t\t" . helperCall($h1, '$form', $helpersStatic, "g{$i}a") . "\n$cond\n\t}\n\n\tprotected function buildDetails(AppForm \$form): void\n\t{\n\t\tparent::buildDetails(\$form);\n\t\t" . helperCall($h2, '$form', $helpersStatic, "g{$i}b") . "\n\t}\n\n\t/**\n\t * @param array<string, mixed> \$values\n\t */\n\tprotected function saved(array \$values): void\n\t{\n\t\t\$this->repository->save((string) (\$values['f{$i}x0'] ?? ''));\n\t\t\$this->redirect('this');\n\t}";
			break;
		case 2:
			$methods = "\tprotected function section(\\Nette\\Forms\\Container \$form): void\n\t{\n$ownCode\n\t\t" . helperCall($h1 % 4 === 2 ? ($h1 + 1) % $H : $h1, '$form', $helpersStatic, "g{$i}a") . "\n$cond\n\t}\n\n\t/**\n\t * @param array<string, mixed> \$values\n\t */\n\tpublic function formSucceeded(AppForm \$form, array \$values): void\n\t{\n\t\t\$section = \$values['section'] ?? [];\n\t\t\$this->repository->save((string) json_encode(\$section));\n\t\t\$this->redirect('this');\n\t}";
			break;
		case 3:
			$methods = "\tprotected function fields(AppForm \$form): void\n\t{\n$ownCode\n\t\t" . helperCall($h1, '$form', $helpersStatic, "g{$i}a") . "\n\t\t" . helperCall($h2, '$form', $helpersStatic, "g{$i}b") . "\n$cond\n\t}\n\n\tprotected function defaults(): array\n\t{\n\t\treturn ['f{$i}x0' => \$this->repository->defaultName()];\n\t}\n\n\t/**\n\t * @param array<string, mixed> \$values\n\t */\n\tpublic function formSucceeded(AppForm \$form, array \$values): void\n\t{\n$handler\n\t}";
			break;
		default:
			$rowFields = str_replace('$form->', '$row->', $ownCode);
			$methods = "\tprotected function header(AppForm \$form): void\n\t{\n\t\t\$form->addText('title{$i}', 'Title')->setRequired();\n\t\t" . helperCall($h1 % 4 === 2 ? ($h1 + 1) % $H : $h1, '$form', $helpersStatic, "g{$i}a") . "\n\t}\n\n\tprotected function row(AppContainer \$row): void\n\t{\n$rowFields\n\t}\n\n\tpublic function saveClicked(\\Nette\\Forms\\Controls\\SubmitButton \$button): void\n\t{\n\t\t\$form = \$button->getForm();\n\t\t\$values = \$form->getValues('array');\n\t\t\$this->repository->save((string) (\$values['title{$i}'] ?? ''));\n\t}";
	}

	$repoClass = 'Repo' . ($repo % max(1, intdiv($M, 2)));
	$code = "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Forms;\n\n{$uses}use Gen\\Forms\\FormFactory;\nuse Gen\\Model\\$repoClass;\n\nfinal class Form{$i}Control extends BaseForm{$b}Control\n{\n\n\tpublic bool \$extended = false;\n\n\tprivate $repoClass \$repository;\n\n\tpublic function __construct(FormFactory \$formFactory, $repoClass \$repository)\n\t{\n\t\tparent::__construct(\$formFactory);\n\t\t\$this->repository = \$repository;\n\t}\n\n$methods\n\n}\n";
	w("$a/Control/Forms/Form{$i}Control.php", $code);
	w("$a/Control/Forms/Form{$i}ControlFactory.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Forms;\n\ninterface Form{$i}ControlFactory\n{\n\n\tpublic function create(): Form{$i}Control;\n\n}\n");
	$inputs = $b === 4 ? '' : implode("\n\t", array_map(fn ($n) => "<div>{label $n /}{input $n}</div>", $names));
	// The first three replicator templates render row fields: correctly, with a missing row field and a labelless
	// button, and with a dynamic full name next to a typo of the replicator's own child.
	$rowMacros = [4 => '{label f4x0 /}{input f4x0}', 9 => '{input f9x0}{input f9x9}{label remove /}'][$i] ?? '';
	$rowsAfter = $i === 14 ? "{input rows-{\$id}-f14x0}" : '';
	$rowsOwn = $i === 14 ? "\n\t{input rows-ad}" : '';
	$tpl = $b === 2
		? "{form form}\n\t{input id}\n\t{formContainer section}\n\t\t" . str_replace(["{label ", "{input "], ["{label ", "{input "], $inputs) . "\n\t{/formContainer}\n\t{input save}\n{/form}\n"
		: "{form form, class: 'ajax'}\n\t<ul n:if=\"\$form->hasErrors()\"><li n:foreach=\"\$form->errors as \$error\">{\$error}</li></ul>\n\t$inputs\n\t" . ($b === 4 ? "{input title$i}\n\t{foreach \$form['rows']->getContainers() as \$id => \$row}{formContainer rows-{\$id}}{$rowMacros}{input remove}{/formContainer}{$rowsAfter}{/foreach}\n\t{input rows-add}$rowsOwn\n\t" : '') . "{input " . ($b === 3 ? 'send' : 'save') . "}\n{/form}\n";
	w("$a/Control/Forms/templates/form{$i}Control.latte", $tpl);
	$formFieldsOf[$i] = $names;
}

// ---------------------------------------------------------------- cooperation controls: the form of a factory service a
// private property of an abstract base holds, built in the base with containers and an abstract hook, rendered by each
// final subclass's template (added 2026-11-27; the apps generated before have none)
$C = max(2, intdiv($F, 10));
w("$a/Control/Forms/BaseCooperationControl.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

abstract class BaseCooperationControl extends BaseControl
{

	public bool $sk = false;

	public bool $readOnly = false;

	private FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	abstract protected function buildTypeFields(AppForm $form): void;

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$form->addHidden('type', 'cooperation');
		$this->addPerson($form);
		$this->addAddress($form);
		$this->buildTypeFields($form);
		$form->addSubmit('send', 'Save');
		if ($this->readOnly) {
			$form->setDisabled();
		}

		$form->onSuccess[] = [$this, 'formSucceeded'];

		return $form;
	}

	private function addPerson(AppForm $form): void
	{
		$person = $form->addContainer('person');
		$person->addText('title', 'Title');
		$person->addText('name', 'Name')->setRequired();
		if ($this->sk) {
			$form->addText('maiden_name', 'Maiden name')->setRequired();
		}

		$form->addText('birthday', 'Birthday')->setRequired();
	}

	private function addAddress(AppForm $form): void
	{
		$address = $form->addContainer('address');
		$address->addText('street', 'Street')->setRequired();
		$address->addText('city', 'City');
	}

}
PHP);
for ($i = 0; $i < $C; $i++) {
	$h1 = ($i * 7 + 1) % $H;
	$repoClass = 'Repo' . ($i % max(1, intdiv($M, 2)));
	$own = [];
	$nOwn = 2 + ($i % 4);
	for ($k = 0; $k < $nOwn; $k++) {
		$own[] = "\t\t" . $fieldKinds[($i + $k) % count($fieldKinds)]("c{$i}x{$k}");
	}

	$ownCode = str_replace('$c->', '$form->', implode("\n", $own));
	$names = array_map(fn ($k) => "c{$i}x{$k}", range(0, $nOwn - 1));
	$code = "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Forms;\n\nuse Gen\\Forms\\AppForm;\nuse Gen\\Forms\\FormFactory;\nuse Gen\\Model\\$repoClass;\n\nfinal class Coop{$i}Control extends BaseCooperationControl\n{\n\n\tprivate $repoClass \$repository;\n\n\tpublic function __construct(FormFactory \$formFactory, $repoClass \$repository)\n\t{\n\t\tparent::__construct(\$formFactory);\n\t\t\$this->repository = \$repository;\n\t}\n\n\tprotected function buildTypeFields(AppForm \$form): void\n\t{\n$ownCode\n\t\t\$extra = \$form->addContainer('extra');\n\t\t\$extra->addText('note', 'Note');\n\t\t" . helperCall($h1 % 4 === 2 ? ($h1 + 1) % $H : $h1, '$form', $helpersStatic, "k{$i}a") . "\n\t\tif (\$this->sk) {\n\t\t\t\$form->addText('c{$i}sk', 'SK');\n\t\t}\n\t}\n\n\t/**\n\t * @param array<string, mixed> \$values\n\t */\n\tpublic function formSucceeded(AppForm \$form, array \$values): void\n\t{\n\t\t\$this->repository->save((string) (\$values['c{$i}x0'] ?? ''));\n\t\t\$this->redirect('this');\n\t}\n\n}\n";
	w("$a/Control/Forms/Coop{$i}Control.php", $code);
	w("$a/Control/Forms/Coop{$i}ControlFactory.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Forms;\n\ninterface Coop{$i}ControlFactory\n{\n\n\tpublic function create(): Coop{$i}Control;\n\n}\n");
	$inputs = implode("\n\t", array_map(fn ($n) => "<div n:class=\"\$form[$n]->hasErrors() ? 'has-error'\">{label $n /}{input $n}</div>", $names));
	w(
		"$a/Control/Forms/templates/coop{$i}Control.latte",
		"{form form}\n\t{input type}\n\t<div n:class=\"'group', \$form[person][title]->hasErrors() ? 'has-error'\">{label person-title/}{input person-title}{inputError person-title}</div>\n\t<div n:class=\"\$form[person][name]->hasErrors() ? 'has-error'\">{label person-name/}{input person-name}</div>\n\t<div n:ifset=\"\$form[maiden_name]\" n:class=\"\$form[maiden_name]->hasErrors() ? 'has-error'\">{label maiden_name/}{input maiden_name}</div>\n\t<div n:class=\"\$form[birthday]->hasErrors() ? 'has-error'\">{label birthday/}{input birthday}</div>\n\t{input address-street}\n\t{input address-city}\n\t$inputs\n\t{input extra-note}\n\t<div n:ifset=\"\$form[c{$i}sk]\">{input c{$i}sk}</div>\n\t{input send}\n{/form}\n",
	);
}

// ---------------------------------------------------------------- grids
w("$a/Control/Grids/BaseGrid.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Control\Grids;

use Gen\Control\BaseControl;
use Gen\Forms\AppForm;

abstract class BaseGrid extends BaseControl
{

	/** @var array<callable(self): void> */
	public array $onReload = [];

	/** @var array<string, string> */
	protected array $columns = [];

	protected int $page = 1;

	public function handlePage(int $page): void
	{
		$this->page = $page;
		$this->redrawControl('rows');
	}

	public function handleReload(): void
	{
		$this->onReload($this);
	}

	protected function createComponentFilter(): AppForm
	{
		$form = new AppForm();
		$form->addText('q', 'Search');
		foreach ($this->columns as $name => $label) {
			$form->addCheckbox('show_' . $name, $label);
		}

		$form->addSubmit('filter', 'Filter');
		$form->onSuccess[] = function (AppForm $form, array $values): void {
			$this->page = 1;
			$this->redrawControl('rows');
		};

		return $form;
	}

	public function addColumn(string $name, string $label): self
	{
		$this->columns[$name] = $label;

		return $this;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	abstract protected function rows(): array;

	public function render(): void
	{
		$this->template->rows = $this->rows();
		$this->template->columns = $this->columns;
		$this->template->page = $this->page;
		parent::render();
	}

}
PHP);
for ($i = 0; $i < $G; $i++) {
	$repoClass = 'Repo' . ($i % max(1, intdiv($M, 2)));
	$cols = '';
	for ($k = 0; $k < 3 + $i % 4; $k++) {
		$cols .= "\t\t\$this->addColumn('c{$k}', 'Column {$k}');\n";
	}

	w("$a/Control/Grids/Grid{$i}Control.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Grids;\n\nuse Gen\\Model\\$repoClass;\n\nfinal class Grid{$i}Control extends BaseGrid\n{\n\n\tprivate $repoClass \$repository;\n\n\tpublic function __construct($repoClass \$repository)\n\t{\n\t\t\$this->repository = \$repository;\n$cols\t}\n\n\tprotected function rows(): array\n\t{\n\t\t\$rows = [];\n\t\tforeach (\$this->repository->findAll() as \$entity) {\n\t\t\t\$rows[] = ['c0' => \$entity->getName(), 'c1' => \$entity->getCode()];\n\t\t}\n\n\t\treturn \$rows;\n\t}\n\n\tpublic function handleDelete(int \$id): void\n\t{\n\t\t\$this->repository->delete(\$id);\n\t\t\$this->onReload(\$this);\n\t}\n\n}\n");
	w("$a/Control/Grids/Grid{$i}ControlFactory.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Grids;\n\ninterface Grid{$i}ControlFactory\n{\n\n\tpublic function create(): Grid{$i}Control;\n\n}\n");
	w("$a/Control/Grids/templates/grid{$i}Control.latte", "<div class=\"grid\">\n\t{form filter}\n\t\t{input q}\n\t\t{foreach \$columns as \$name => \$label}{input \"show_\$name\"}{/foreach}\n\t\t{input filter}\n\t{/form}\n\t<table n:snippet=\"rows\">\n\t\t<tr n:foreach=\"\$rows as \$row\">\n\t\t\t<td n:foreach=\"\$columns as \$name => \$label\">{\$row[\$name] ?? ''}</td>\n\t\t\t<td><a n:href=\"delete!, id: \$iterator->counter\" class=\"ajax\">x</a></td>\n\t\t</tr>\n\t</table>\n\t<a n:href=\"page!, page: \$page + 1\">next</a>\n</div>\n");
}

// ---------------------------------------------------------------- vendor data grid
// A data grid outside the analysed paths (lib/, scanned, so vendor code to the trace) building its inner form itself: a
// filter container with a control per column, values written from the remembered filter in loops and branches. It
// stands in for a vendor grid package; a real one is larger (translator, data sources, property access, magic
// accessors) and is read the same way. Each `DataGrid{i}Control` registers twelve columns with closures and reads the
// inner form in a local, so the trace runs the grid's vendor code.
w("$out/lib/datagrid/DataGrid.php", <<<'PHP'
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
PHP);
w("$out/lib/datagrid/Column.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Vendor\DataGrid;

use Nette\Forms\Controls\SelectBox;

class Column
{

	private DataGrid $grid;

	private string $name;

	/** @var callable|null */
	private $render = null;

	/** @var callable|null */
	private $editable = null;

	public function __construct(DataGrid $grid, string $name)
	{
		$this->grid = $grid;
		$this->name = $name;
	}

	public function setCustomRender(callable $render): self
	{
		$this->render = $render;

		return $this;
	}

	public function setEditableCallback(callable $editable): self
	{
		$this->editable = $editable;

		return $this;
	}

	public function isEditable(): bool
	{
		return $this->editable !== null;
	}

	/**
	 * @param array<int|string, string> $items
	 */
	public function setFilterSelect(array $items): self
	{
		$filters = $this->grid->filters();
		$filters->removeComponent($filters[$this->name]);
		$select = new SelectBox(null, $items);
		$filters->addComponent($select, $this->name);
		foreach ($items as $value => $_) {
			if ($value === '') {
				$select->setPrompt('-');
			}
		}

		return $this;
	}

}
PHP);
$DG = max(2, intdiv($G, 2));
for ($i = 0; $i < $DG; $i++) {
	$repoClass = 'Repo' . ($i % max(1, intdiv($M, 2)));
	$columns = '';
	for ($k = 0; $k < 12; $k++) {
		$columns .= "\t\t\$grid->addColumnText('c{$k}', 'Column {$k}')\n\t\t\t->setCustomRender(fn (\$row): string => (string) (\$row['c{$k}'] ?? ''))";
		if ($k % 3 === 0) {
			$columns .= "\n\t\t\t->setEditableCallback(function (\$id, \$value): void {\n\t\t\t\t\$this->repository->save((string) \$value);\n\t\t\t})";
		}

		if ($k % 4 === 1) {
			$columns .= "\n\t\t\t->setFilterSelect(['' => '', 'a' => 'A'] + \$this->states)";
		}

		$columns .= ";\n";
	}

	w("$a/Control/Grids/DataGrid{$i}Control.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Grids;\n\nuse Gen\\Model\\$repoClass;\nuse Nette\\Application\\UI\\Control;\nuse Vendor\\DataGrid\\DataGrid;\n\nfinal class DataGrid{$i}Control extends Control\n{\n\n\t/** @var array<string, string> */\n\tprivate array \$states = [];\n\n\tprivate $repoClass \$repository;\n\n\tpublic function __construct($repoClass \$repository)\n\t{\n\t\t\$this->repository = \$repository;\n\t}\n\n\tpublic function handleExport(): void\n\t{\n\t\t\$form = \$this['grid']->getForm();\n\t\t\$values = \$form->getValues('array');\n\t\t\$this->repository->save((string) json_encode(\$values));\n\t}\n\n\tprotected function createComponentGrid(): DataGrid\n\t{\n\t\t\$grid = new DataGrid();\n\t\t\$grid->onFetchData[] = function (DataGrid \$grid): void {\n\t\t\t\$this->states = array_map('strval', \$grid->getActualFilter());\n\t\t};\n$columns\t\t\$grid->render();\n\n\t\treturn \$grid;\n\t}\n\n}\n");
}

// ---------------------------------------------------------------- menu control
w("$a/Control/MenuControl.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control;\n\nfinal class MenuControl extends BaseControl\n{\n\n\t/** @var array<string, string> */\n\tpublic array \$items = [];\n\n\tpublic function render(): void\n\t{\n\t\t\$this->template->items = \$this->items;\n\t\tparent::render();\n\t}\n\n}\n");
w("$a/Control/templates/menuControl.latte", "<ul>{foreach \$items as \$link => \$label}<li><a n:href=\"\$link\">{\$label}</a></li>{/foreach}</ul>\n");

// ---------------------------------------------------------------- typed template classes (P0 and P1 create the controls)
// Typed0 assigns every property on its render path; Typed1 assigns $heading on some paths, $count in one render only
// and $footer nowhere.
$tplUse = "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control;\n\nuse Nette\\Bridges\\ApplicationLatte\\Template;\n\n";
w("$a/Control/Typed0Template.php", $tplUse . "final class Typed0Template extends Template\n{\n\n\tpublic string \$heading;\n\n\t/** @var array<string, string> */\n\tpublic array \$items;\n\n\tpublic ?string \$note = null;\n\n}\n");
w("$a/Control/Typed0Control.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control;\n\n/**\n * @property-read Typed0Template \$template\n */\nfinal class Typed0Control extends BaseControl\n{\n\n\tpublic function render(): void\n\t{\n\t\t\$this->template->heading = 'Typed';\n\t\t\$this->template->items = ['a' => 'A', 'b' => 'B'];\n\t\tparent::render();\n\t}\n\n}\n");
w("$a/Control/templates/typed0Control.latte", "<h2>{\$heading}</h2>\n<ul>{foreach \$items as \$key => \$label}<li data-key=\"{\$key}\">{\$label}</li>{/foreach}</ul>\n<p n:if=\"\$note !== null\">{\$note}</p>\n");
w("$a/Control/Typed1Template.php", $tplUse . "final class Typed1Template extends Template\n{\n\n\tpublic string \$heading;\n\n\tpublic int \$count;\n\n\tpublic string \$footer;\n\n}\n");
w("$a/Control/Typed1Control.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control;\n\n/**\n * @property-read Typed1Template \$template\n */\nfinal class Typed1Control extends BaseControl\n{\n\n\tpublic bool \$wide = false;\n\n\tpublic function render(): void\n\t{\n\t\tif (\$this->wide) {\n\t\t\t\$this->template->heading = 'Wide';\n\t\t}\n\n\t\tparent::render();\n\t}\n\n\tpublic function renderCompact(): void\n\t{\n\t\t\$this->template->heading = 'Compact';\n\t\t\$this->template->count = 1;\n\t\tparent::render();\n\t}\n\n}\n");
w("$a/Control/templates/typed1Control.latte", "<h2>{\$heading}</h2>\n<p>{\$count}</p>\n<footer>{\$footer}</footer>\n");

// ---------------------------------------------------------------- models
$types = ['string', 'int', 'bool', '?string', 'float'];
$repoCount = max(1, intdiv($M, 2));
for ($i = 0; $i < $M; $i++) {
	if ($i < $repoCount) {
		$e = "Entity$i";
		$code = "<?php declare(strict_types = 1);\n\nnamespace Gen\\Model;\n\nclass Repo$i\n{\n\n\t/** @var array<int, $e> */\n\tprivate array \$items = [];\n\n\tpublic ?Repo" . (($i + 1) % $repoCount) . " \$next = null;\n\n";
		$code .= "\t/**\n\t * @return list<$e>\n\t */\n\tpublic function findAll(): array\n\t{\n\t\treturn array_values(\$this->items);\n\t}\n\n";
		$code .= "\tpublic function find(int \$id): ?$e\n\t{\n\t\treturn \$this->items[\$id] ?? null;\n\t}\n\n";
		$code .= "\tpublic function save(string \$name): $e\n\t{\n\t\t\$entity = new $e();\n\t\t\$entity->setName(\$name);\n\t\t\$this->items[] = \$entity;\n\n\t\treturn \$entity;\n\t}\n\n";
		$code .= "\tpublic function delete(int \$id): void\n\t{\n\t\tunset(\$this->items[\$id]);\n\t}\n\n\tpublic function defaultName(): string\n\t{\n\t\treturn 'default';\n\t}\n\n";
		for ($k = 0; $k < 20; $k++) {
			$code .= "\t/**\n\t * @return list<$e>\n\t */\n\tpublic function findBy$k(" . ($k % 2 ? 'int $limit = 10' : 'string $q = \'\'') . "): array\n\t{\n\t\t\$out = [];\n\t\tforeach (\$this->items as \$item) {\n\t\t\tif (" . ($k % 2 ? 'count($out) < $limit' : "\$q === '' || strpos(\$item->getName(), \$q) !== false") . ") {\n\t\t\t\t\$out[] = \$item;\n\t\t\t}\n\t\t}\n\n\t\treturn \$this->next !== null && \$out === [] ? [] : \$out;\n\t}\n\n";
		}

		$code .= "}\n";
		w("$a/Model/Repo$i.php", $code);
	} else {
		$j = $i - $repoCount;
		$code = "<?php declare(strict_types = 1);\n\nnamespace Gen\\Model;\n\nclass Entity$j\n{\n\n\tprivate string \$name = '';\n\n\tprivate string \$code = '';\n\n";
		$props = [];
		for ($k = 0; $k < 11; $k++) {
			$t = $types[($j + $k) % count($types)];
			$default = ['string' => "''", 'int' => '0', 'bool' => 'false', '?string' => 'null', 'float' => '0.0'][$t];
			$code .= "\tprivate $t \$p$k = $default;\n\n";
			$props[$k] = $t;
		}

		$code .= "\tpublic function getName(): string\n\t{\n\t\treturn \$this->name;\n\t}\n\n\tpublic function setName(string \$name): void\n\t{\n\t\t\$this->name = \$name;\n\t}\n\n\tpublic function getCode(): string\n\t{\n\t\treturn \$this->code !== '' ? \$this->code : strtoupper(substr(\$this->name, 0, 3));\n\t}\n\n";
		foreach ($props as $k => $t) {
			$code .= "\tpublic function getP$k(): $t\n\t{\n\t\treturn \$this->p$k;\n\t}\n\n\tpublic function setP$k($t \$value): self\n\t{\n\t\t\$this->p$k = \$value;\n\n\t\treturn \$this;\n\t}\n\n";
		}

		$code .= "}\n";
		w("$a/Model/Entity$j.php", $code);
	}
}

// ---------------------------------------------------------------- presenters
w("$a/Presenters/BasePresenter.php", <<<'PHP'
<?php declare(strict_types = 1);

namespace Gen\Presenters;

use Gen\Control\MenuControl;
use Nette\Application\UI\Presenter;

abstract class BasePresenter extends Presenter
{

	protected function startup(): void
	{
		parent::startup();
		if (!$this->getUser()->isLoggedIn() && $this->getAction() !== 'default') {
			$this->redirect('Sign:in');
		}
	}

	protected function beforeRender(): void
	{
		parent::beforeRender();
		$this->template->appName = 'Generated';
		$this->template->year = (int) date('Y');
	}

	protected function createComponentMenu(): MenuControl
	{
		$menu = new MenuControl();
		$menu->items = ['default' => 'Home', 'edit' => 'Edit'];

		return $menu;
	}

	public function handleLogout(): void
	{
		$this->getUser()->logout();
		$this->redirect('this');
	}

}
PHP);
w("$a/Presenters/templates/@layout.latte", "<!DOCTYPE html>\n<html>\n<head><title>{\$appName} {ifset title}{include title|stripHtml}{/ifset}</title></head>\n<body>\n\t{control menu}\n\t<div n:foreach=\"\$flashes as \$flash\" class=\"flash {\$flash->type}\">{\$flash->message}</div>\n\t{include content}\n\t<footer>{\$year}</footer>\n</body>\n</html>\n");
for ($i = 0; $i < $P; $i++) {
	$g = $i % max(1, $G);
	$f1 = ($i * 3) % max(1, $F);
	$f2 = ($i * 5 + 1) % max(1, $F);
	if ($f2 === $f1) {
		$f2 = ($f1 + 1) % max(1, $F);
	}
	$repoClass = 'Repo' . ($i % $repoCount);
	$hl = ($i * 13) % $H;
	$code = "<?php declare(strict_types = 1);\n\nnamespace Gen\\Presenters;\n\nuse Gen\\Control\\Forms\\Form{$f1}Control;\nuse Gen\\Control\\Forms\\Form{$f1}ControlFactory;\nuse Gen\\Control\\Forms\\Form{$f2}Control;\nuse Gen\\Control\\Forms\\Form{$f2}ControlFactory;\nuse Gen\\Control\\Grids\\Grid{$g}Control;\nuse Gen\\Control\\Grids\\Grid{$g}ControlFactory;\nuse Gen\\Forms\\AppForm;\nuse Gen\\Model\\$repoClass;\n\nfinal class P{$i}Presenter extends BasePresenter\n{\n\n\t/** @inject */\n\tpublic Grid{$g}ControlFactory \$gridFactory;\n\n\t/** @inject */\n\tpublic Form{$f1}ControlFactory \$editFactory;\n\n\t/** @inject */\n\tpublic Form{$f2}ControlFactory \$createFactory;\n\n\tprivate $repoClass \$repository;\n\n\tprivate ?int \$id = null;\n\n\tpublic function __construct($repoClass \$repository)\n\t{\n\t\tparent::__construct();\n\t\t\$this->repository = \$repository;\n\t}\n\n";
	$code .= "\tpublic function renderDefault(string \$q = ''): void\n\t{\n\t\t\$this->template->items = \$this->repository->findBy0(\$q);\n\t\t\$this->template->q = \$q;\n\t}\n\n";
	$code .= "\tpublic function actionEdit(int \$id): void\n\t{\n\t\t\$entity = \$this->repository->find(\$id);\n\t\tif (\$entity === null) {\n\t\t\t\$this->error('Not found');\n\t\t}\n\n\t\t\$this->id = \$id;\n\t\t\$this['edit']->extended = \$id > 10;\n\t\t\$this['edit']['form']->setDefaults(['f{$f1}x0' => \$entity->getName()]);\n\t}\n\n";
	$code .= "\tpublic function renderEdit(int \$id): void\n\t{\n\t\t\$this->template->entity = \$this->repository->find(\$this->id ?? \$id);\n\t}\n\n";
	$code .= "\tpublic function renderDetail(int \$id): void\n\t{\n\t\t\$entity = \$this->repository->find(\$id);\n\t\tif (\$entity === null) {\n\t\t\t\$this->redirect('default');\n\t\t}\n\n\t\t\$this->template->entity = \$entity;\n\t\t\$this->template->related = \$this->repository->findBy1(5);\n\t\tif (\$this->isAjax()) {\n\t\t\t\$this->redrawControl('detail');\n\t\t}\n\t}\n\n";
	$code .= "\tpublic function handleDelete(int \$id): void\n\t{\n\t\t\$this->repository->delete(\$id);\n\t\t\$this->flashMessage('Deleted');\n\t\t\$this->redirect('default');\n\t}\n\n";
	if ($i % 2 === 0) {
		$code .= "\tpublic function handleToggle(int \$id): void\n\t{\n\t\t\$this->template->toggled = \$id;\n\t\t\$this->redrawControl('items');\n\t}\n\n";
	}

	$code .= "\tprotected function createComponentGrid(): Grid{$g}Control\n\t{\n\t\t\$grid = \$this->gridFactory->create();\n\t\t\$grid->onReload[] = function (): void {\n\t\t\t\$this->redrawControl('grid');\n\t\t};\n\n\t\treturn \$grid;\n\t}\n\n";
	$typed = '';
	if ($i < 2) {
		$code .= "\tprotected function createComponentTyped(): \\Gen\\Control\\Typed{$i}Control\n\t{\n\t\t\$control = new \\Gen\\Control\\Typed{$i}Control();\n" . ($i === 1 ? "\t\t\$control->wide = \$this->getAction() === 'default';\n" : '') . "\n\t\treturn \$control;\n\t}\n\n";
		$typed = "\t{control typed}\n" . ($i === 1 ? "\t{control typed:compact}\n" : '');
	}

	$code .= "\tprotected function createComponentEdit(): Form{$f1}Control\n\t{\n\t\treturn \$this->editFactory->create();\n\t}\n\n";
	$code .= "\tprotected function createComponentCreate(): Form{$f2}Control\n\t{\n\t\t\$control = \$this->createFactory->create();\n\t\t\$control->extended = true;\n\n\t\treturn \$control;\n\t}\n\n";
	$code .= "\tprotected function createComponentSearchForm(): AppForm\n\t{\n\t\t\$form = new AppForm();\n\t\t\$form->addText('q', 'Search')->setDefaultValue(\$this->getParameter('q'));\n\t\tif (\$this->getAction() === 'default') {\n\t\t\t\$form->addSelect('order', 'Order', ['asc' => 'Asc', 'desc' => 'Desc']);\n\t\t}\n\n\t\t" . helperCall($hl % 4 === 2 ? ($hl + 1) % $H : $hl, '$form', $helpersStatic, "s{$i}") . "\n\t\t\$form->addSubmit('search', 'Search');\n\t\t\$form->onSuccess[] = [\$this, 'searchSucceeded'];\n\n\t\treturn \$form;\n\t}\n\n";
	$code .= "\t/**\n\t * @param array<string, mixed> \$values\n\t */\n\tpublic function searchSucceeded(AppForm \$form, array \$values): void\n\t{\n\t\t\$q = (string) \$values['q'];\n\t\tif (isset(\$form['order'])) {\n\t\t\t\$q .= ':' . \$form['order']->getValue();\n\t\t}\n\n\t\t\$this->redirect('default', ['q' => \$q]);\n\t}\n\n}\n";
	w("$a/Presenters/P{$i}Presenter.php", $code);
	$tdir = "$a/Presenters/templates/P$i";
	w("$tdir/default.latte", "{block title}List $i{/block}\n{block content}\n\t{form searchForm}\n\t\t{input q}\n\t\t{ifset \$form['order']}{input order}{/ifset}\n\t\t{input search}\n\t{/form}\n\t<ul n:snippet=\"items\">\n\t\t<li n:foreach=\"\$items as \$item\">{\$item->getName()} <a n:href=\"edit, id: \$iterator->counter\">edit</a> <a n:href=\"delete!, id: \$iterator->counter\">x</a></li>\n\t</ul>\n\t{snippet grid}{control grid}{/snippet}\n\t{control create}\n$typed{/block}\n");
	w("$tdir/edit.latte", "{block content}\n\t<h1>Edit {\$entity?->getName()}</h1>\n\t{control edit}\n{/block}\n");
	w("$tdir/detail.latte", "{block content}\n\t<div n:snippet=\"detail\">\n\t\t<h1>{\$entity->getName()}</h1>\n\t\t<p>{\$entity->getCode()}</p>\n\t\t<ul><li n:foreach=\"\$related as \$r\">{\$r->getName()}</li></ul>\n\t</div>\n{/block}\n");
}

// ---------------------------------------------------------------- legacy scripts
for ($i = 0; $i < $L; $i++) {
	$h = ($i * 17) % $H;
	$repoClass = 'Repo' . ($i % $repoCount);
	$withForm = $i % 3 !== 2;
	$code = "<?php declare(strict_types = 1);\n\nuse Gen\\Forms\\AppForm;\nuse Gen\\Model\\$repoClass;\n\nrequire_once __DIR__ . '/bootstrap.php';\n\n/** @var $repoClass \$repository */\n\$repository = \$container->getByType($repoClass::class);\n\$id = (int) (\$_GET['id'] ?? 0);\n\$entity = \$repository->find(\$id);\n\nfunction legacy{$i}_format(string \$s): string\n{\n\treturn htmlspecialchars(\$s);\n}\n\n\$title = 'Legacy $i';\ninclude __DIR__ . '/layout/header.php';\n\n";
	if ($withForm) {
		$code .= "\$form = new AppForm();\n\$form->addText('name', 'Name')->setRequired();\n\$form->addEmail('email');\n" . helperCall($h % 4 === 2 ? ($h + 1) % $H : $h, '$form', $helpersStatic, "l{$i}") . "\nif (\$entity !== null) {\n\t\$form->addHidden('id', (string) \$id);\n\t\$form->setDefaults(['name' => \$entity->getName()]);\n}\n\n\$form->addSubmit('save', 'Save');\nif (\$form->isSuccess()) {\n\t\$values = \$form->getValues('array');\n\t\$repository->save((string) \$values['name']);\n\tif (isset(\$form['id'])) {\n\t\techo legacy{$i}_format((string) \$form['id']->getValue());\n\t}\n\n\theader('Location: ?saved=1');\n\texit;\n}\n\necho \$form;\n";
	} else {
		$code .= "foreach (\$repository->findBy0('') as \$row) {\n\techo '<p>' . legacy{$i}_format(\$row->getName()) . '</p>';\n}\n";
	}

	w("$out/scripts/legacy$i.php", "{$code}\ninclude __DIR__ . '/layout/footer.php';\n");
}

// ---------------------------------------------------------------- legacy scripts reading a form a control's method builds
// The control comes from a generated factory the scripts take from the DI container their bootstrap defines.
$SV = max(2, intdiv($L, 4));
w("$out/scripts/bootstrap.php", "<?php declare(strict_types = 1);\n\n/** @var array{app: \\Nette\\DI\\Container} \$loaded */\n\$loaded = require __DIR__ . '/../container-loader.php';\n\$container = \$loaded['app'];\n");
for ($k = 0; $k < $SV; $k++) {
	$fields = [];
	$reads = [];
	for ($f = 0; $f < 30; $f++) {
		switch ($f % 3) {
			case 0:
				$fields[] = "\t\t\$form->addText('t{$k}x$f', 'Text $f')\n\t\t\t->setHtmlAttribute('class', 'wide')\n\t\t\t->setRequired('Fill text $f.');";
				// One unguarded label of a nullable type is kept: the control type it reports is the forms trace's answer.
				$label = $k === 0 && $f === 0
					? "\$form['t{$k}x$f']->getLabelPart()->addClass('title')"
					: "(\$label = \$form['t{$k}x$f']->getLabelPart()) !== null ? \$label->addClass('title') : ''";
				$reads[] = "<td><?php echo \$form['t{$k}x$f']->getControlPart(); ?></td><td><?php echo $label; ?></td>";
				break;
			case 1:
				$fields[] = "\t\t\$form->addCheckbox('c{$k}x$f', 'Flag $f')\n\t\t\t->addCondition(\$form::Equal, true)\n\t\t\t->toggle('box-$f');";
				$reads[] = "<td><?php echo \$form['c{$k}x$f']->control; ?></td>";
				break;
			default:
				$fields[] = "\t\t\$form->addSelect('s{$k}x$f', 'Pick $f')\n\t\t\t->setPrompt('-')\n\t\t\t->addConditionOn(\$form['c{$k}x" . ($f - 1) . "'], \$form::Equal, true)\n\t\t\t->setRequired('Pick $f.');";
				$reads[] = "<?php \$form['s{$k}x$f']->setItems(['a' => 'A', 'b' => 'B']); ?>";
		}
	}

	w("$a/Control/Scripts/Edit{$k}Control.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Scripts;\n\nuse Gen\\Forms\\AppForm;\nuse Gen\\Forms\\FormFactory;\nuse Nette\\Application\\UI\\Control;\n\nfinal class Edit{$k}Control extends Control\n{\n\n\tprivate FormFactory \$formFactory;\n\n\tpublic function __construct(FormFactory \$formFactory)\n\t{\n\t\t\$this->formFactory = \$formFactory;\n\t}\n\n\tpublic function createForm(?int \$id): AppForm\n\t{\n\t\t\$form = \$this->formFactory->create();\n\t\t\$form->addHidden('id', \$id === null ? null : (string) \$id);\n\t\t\$form->addHidden('action', \$id === null ? 'add' : 'edit');\n" . implode("\n", $fields) . "\n\t\tif (\$id !== null) {\n\t\t\t\$form->addSubmit('delete', 'Delete');\n\t\t}\n\n\t\t\$form->addSubmit('save', 'Save');\n\n\t\treturn \$form;\n\t}\n\n}\n");
	w("$a/Control/Scripts/Edit{$k}ControlFactory.php", "<?php declare(strict_types = 1);\n\nnamespace Gen\\Control\\Scripts;\n\ninterface Edit{$k}ControlFactory\n{\n\n\tpublic function create(): Edit{$k}Control;\n\n}\n");
	w("$out/scripts/service$k.php", "<?php declare(strict_types = 1);\n\nuse Gen\\Control\\Scripts\\Edit{$k}ControlFactory;\n\nrequire_once __DIR__ . '/bootstrap.php';\n\n/**\n * Dependencies from bootstrap\n *\n * @var \\Nette\\DI\\Container \$container\n */\n\n/** @var Edit{$k}ControlFactory \$editFactory */\n\$editFactory = \$container->getByType(Edit{$k}ControlFactory::class);\n\$form = \$editFactory->create()\n\t->createForm(isset(\$_GET['id']) ? (int) \$_GET['id'] : null);\n\nif (\$form->isSuccess()) {\n\t\$values = \$form->getValues('array');\n\techo htmlspecialchars((string) \$values['t{$k}x0']);\n\texit;\n}\n\n\$form->render('begin');\n?>\n<table>\n<tr>" . implode("\n", $reads) . "</tr>\n</table>\n<?php\necho \$form['action']->getControl();\necho \$form['save']->getControl();\n\$form->render('end');\n");
}

// ---------------------------------------------------------------- includes (orisai/phpstan-spaghetti)
// The layout every legacy script includes, with header contracts, and a handful of scripts per finding of the include
// rules. A fixed number, whatever the size: the snapshot shows each rule firing, the legacy scripts carry the volume.
$s = "$out/scripts";
$php = "<?php declare(strict_types = 1);\n\n";
w("$s/layout/header.php", $php . "/**\n * @var string \$title\n * @var \\Nette\\DI\\Container \$container\n */\n\n\$httpRequest = \$container->getByType(\\Nette\\Http\\IRequest::class);\n?>\n<!DOCTYPE html>\n<html>\n<head><title><?php echo htmlspecialchars(\$title); ?></title></head>\n<body data-path=\"<?php echo htmlspecialchars(\$httpRequest->getUrl()->getPath()); ?>\">\n");
w("$s/layout/footer.php", $php . "?>\n<footer><?php echo htmlspecialchars(\$title); ?>, <?php echo date('Y'); ?></footer>\n</body>\n</html>\n");
foreach (['100', 'null', "['Page']"] as $k => $value) {
	w("$s/includes/typed$k.php", $php . "require_once __DIR__ . '/../bootstrap.php';\n\n\$title = $value;\ninclude __DIR__ . '/../layout/header.php';\n");
}

for ($k = 0; $k < 3; $k++) {
	w("$s/includes/maybe$k.php", $php . "require_once __DIR__ . '/../bootstrap.php';\n\nif (isset(\$_GET['t$k'])) {\n\t\$title = 'Maybe $k';\n}\n\ninclude __DIR__ . '/../layout/header.php';\n");
}

for ($k = 0; $k < 2; $k++) {
	w("$s/includes/untitled$k.php", $php . "require_once __DIR__ . '/../bootstrap.php';\n\ninclude __DIR__ . '/../layout/header.php';\n");
}

$unused = ['highlighted' => 'bool', 'cssClass' => 'string', 'footnote' => 'string|null'];
$boxes = $php . "\$title = 'Boxes';\n\$count = 3;\n\$highlighted = true;\n\$cssClass = 'box';\n\$footnote = null;\n";
foreach (array_keys($unused) as $k => $name) {
	w("$s/layout/box$k.php", $php . "/**\n * @var string \$title\n * @var int \$count\n * @var {$unused[$name]} \$$name\n */\n\n?>\n<div class=\"box\"><h2><?php echo htmlspecialchars(\$title); ?></h2><?php echo \$count; ?></div>\n");
	$boxes .= "include __DIR__ . '/../layout/box$k.php';\n";
}

w("$s/includes/boxes.php", $boxes);
$counters = $php . "\$count = 1;\n";
foreach (["'many'", 'null'] as $k => $value) {
	w("$s/layout/counter$k.php", $php . "/** @var int \$count */\n\necho \$count + 1;\n\$count = $value;\n");
	$counters .= "include __DIR__ . '/../layout/counter$k.php';\n";
}

w("$s/includes/counters.php", $counters . "echo \$count === null ? '-' : \$count;\n");
w("$s/includes/router.php", $php . "\$page = is_string(\$_GET['page'] ?? null) ? \$_GET['page'] : 'home';\ninclude __DIR__ . '/pages/' . \$page . '.php';\nrequire \$_SERVER['DOCUMENT_ROOT'] . '/config.php';\n");
w("$s/includes/stale.php", $php . "\$part = isset(\$_GET['wide']) ? 'wide' : 'narrow';\ninclude __DIR__ . '/parts/' . \$part . '.php';\ninclude __DIR__ . '/../layout/sidebar.php';\nrequire_once __DIR__ . '/../lib/functions.php';\n");
w("$s/includes/parts/wide.php", $php . "echo '<div class=\"wide\"></div>';\n");
w("$s/includes/cycle/page.php", $php . "\$depth = 0;\ninclude __DIR__ . '/menu.php';\n");
w("$s/includes/cycle/menu.php", $php . "\$depth++;\nif (\$depth < 3) {\n\tinclude __DIR__ . '/submenu.php';\n}\n");
w("$s/includes/cycle/submenu.php", $php . "echo '<ul>';\ninclude __DIR__ . '/menu.php';\necho '</ul>';\n");
w("$s/includes/once/page.php", $php . "require_once __DIR__ . '/functions.php';\necho once_format('page');\n");
w("$s/includes/once/functions.php", $php . "require_once __DIR__ . '/helpers.php';\n\nfunction once_format(string \$s): string\n{\n\treturn once_escape(\$s);\n}\n");
w("$s/includes/once/helpers.php", $php . "require_once __DIR__ . '/functions.php';\n\nfunction once_escape(string \$s): string\n{\n\treturn htmlspecialchars(\$s);\n}\n");
// An optional input: omitted, passed, passed with a wrong type.
w("$s/layout/nav.php", $php . "/**\n * @orisai-spaghetti-var-optional bool \$wide\n */\n\n\$wide = \$wide ?? false;\necho \$wide ? '<nav class=\"wide\">' : '<nav>';\n");
w("$s/includes/navs.php", $php . "include __DIR__ . '/../layout/nav.php';\n\$wide = true;\ninclude __DIR__ . '/../layout/nav.php';\n\$wide = 'yes';\ninclude __DIR__ . '/../layout/nav.php';\n");
// Declared outputs: kept, and broken (a wrong type, a possibly undefined one, an undeclared one the includer reads).
foreach ([0, 1] as $k) {
	$body = $k === 0
		? "\$heading = 'Item ' . \$id;\n\$total = \$id * 2;\n"
		: "\$heading = \$id > 0 ? 'Item ' . \$id : null;\nif (\$id > 10) {\n\t\$total = \$id;\n}\n\n\$page = 1;\n";
	w("$s/layout/load$k.php", $php . "/**\n * @var int \$id\n * @orisai-spaghetti-var-out string \$heading\n * @orisai-spaghetti-var-out int \$total\n */\n\n$body");
	w("$s/includes/loads$k.php", $php . "\$id = (int) (\$_GET['id'] ?? 0);\ninclude __DIR__ . '/../layout/load$k.php';\necho htmlspecialchars(\$heading) . \$total" . ($k === 1 ? ' . $page' : '') . ";\n");
}

// An unguarded read without a header: a requirement of the include sites.
w("$s/layout/row.php", $php . "echo '<tr><td>' . htmlspecialchars(\$item) . '</td></tr>';\n");
w("$s/includes/rows.php", $php . "if (isset(\$_GET['item'])) {\n\t\$item = (string) \$_GET['item'];\n}\n\ninclude __DIR__ . '/../layout/row.php';\n\$item = 'last';\ninclude __DIR__ . '/../layout/row.php';\n");
w("$s/includes/rowless.php", $php . "include __DIR__ . '/../layout/row.php';\n");
// After an include the extension cannot follow, a missing header variable is only possibly undefined.
w("$s/includes/lost.php", $php . "require_once __DIR__ . '/../bootstrap.php';\n\ninclude __DIR__ . '/pages/' . basename((string) (\$_GET['page'] ?? 'home')) . '.php';\ninclude __DIR__ . '/../layout/header.php';\n");
// A variable only an include after the first defines, read by a later include whose first mention of it in PHP's order of
// evaluation reads it ($count = $count + 1); an unset() as the first mention reads nothing ($tmp).
w("$s/includes/first/page.php", $php . "require_once __DIR__ . '/../../bootstrap.php';\n\ninclude __DIR__ . '/define.php';\ninclude __DIR__ . '/clean.php';\ninclude __DIR__ . '/count.php';\n");
w("$s/includes/first/define.php", $php . "\$tmp = 1;\n\$count = 0;\n");
w("$s/includes/first/clean.php", $php . "unset(\$tmp);\n");
w("$s/includes/first/count.php", $php . "\$count = \$count + 1;\necho \$count;\n");

// ---------------------------------------------------------------- forms across includes (both extensions)
// The scenarios orisai/phpstan-spaghetti pins with orisai/phpstan-nette: a form built in one file and read, extended or
// shared in the files it includes. dumpType() puts the answers into the findings.
$f = "$s/forms";
$dump = $php . "use Nette\\Forms\\Form;\nuse function PHPStan\\dumpType;\n\n";
$build = $php . "use Nette\\Forms\\Form;\n\n";
$dumpOnly = $php . "use function PHPStan\\dumpType;\n\n";
w("$f/built/main.php", $dump . "\$form = new Form();\n\$form->addText('email');\n\$form->addSubmit('send');\ninclude __DIR__ . '/handler.php';\ndumpType(\$form);\ndumpType(\$form['email']);\ndumpType(\$form['late']);\ndumpType(\$form['nope']);\ndumpType(\$form->getValues());\n");
w("$f/built/handler.php", $dumpOnly . "dumpType(\$form);\ndumpType(\$form['email']);\ndumpType(\$form['nope']);\ndumpType(\$form->getValues());\ndumpType(\$form->getValues()->email);\n\$form->addText('late');\ndumpType(\$form['late']);\n");
w("$f/conditional/main.php", $dump . "\$form = new Form();\n\$form->addText('email');\nif (isset(\$_GET['extra'])) {\n\tinclude __DIR__ . '/handler.php';\n}\n\ndumpType(\$form['extra']);\ndumpType(\$form['email']);\n");
w("$f/conditional/handler.php", $dumpOnly . "dumpType(\$form['email']);\n\$form->addText('extra');\n");
w("$f/early/main.php", $dump . "\$form = new Form();\n\$form->addText('email');\ninclude __DIR__ . '/handler.php';\n\$form->addText('later');\ndumpType(\$form['later']);\n");
w("$f/early/handler.php", $dumpOnly . "dumpType(\$form['email']);\ndumpType(\$form['later']);\n");
w("$f/function/main.php", $dump . "function forms_function_render(): void\n{\n\t\$form = new Form();\n\t\$form->addText('email');\n\tinclude __DIR__ . '/handler.php';\n\tdumpType(\$form['late']);\n}\n\nforms_function_render();\n");
w("$f/function/handler.php", $dumpOnly . "dumpType(\$form);\ndumpType(\$form['email']);\n\$form->addText('late');\n");
w("$f/once/main.php", $dump . "\$form = new Form();\n\$form->addText('email');\ninclude_once __DIR__ . '/handler.php';\ninclude_once __DIR__ . '/handler.php';\ndumpType(\$form['once']);\n");
w("$f/once/handler.php", $dumpOnly . "dumpType(\$form['email']);\n\$form->addText('once');\n");
w("$f/service/main.php", $php . "use Gen\\Control\\Scripts\\Edit0ControlFactory;\nuse function PHPStan\\dumpType;\n\nrequire_once __DIR__ . '/../../bootstrap.php';\n\n\$factory = \$container->getByType(Edit0ControlFactory::class);\n\$form = \$factory->create()->createForm(null);\ndumpType(\$factory);\ndumpType(\$form['t0x0']);\ninclude __DIR__ . '/render.php';\ndumpType(\$form['c0x1']);\n");
w("$f/service/render.php", $dumpOnly . "dumpType(\$form);\ndumpType(\$form['t0x0']);\ndumpType(\$form['c0x1']);\ndumpType(\$form['nope']);\nif (\$form->isSuccess()) {\n\t\$values = \$form->getValues();\n\tdumpType(\$values);\n\tdumpType(\$values->c0x1);\n}\n");
w("$f/shared/first.php", $build . "\$form = new Form();\n\$form->addText('email');\ninclude __DIR__ . '/fields.php';\n");
w("$f/shared/second.php", $build . "\$form = new Form();\n\$form->addInteger('age');\ninclude __DIR__ . '/fields.php';\n");
w("$f/shared/fields.php", $dumpOnly . "dumpType(\$form);\ndumpType(\$form['email']);\ndumpType(\$form['age']);\n");
w("$f/unrelated/main.php", $dump . "\$form = new Form();\n\$form->addText('email');\ninclude __DIR__ . '/header.php';\ndumpType(\$form['email']);\ndumpType(\$form->getValues());\ndumpType(\$form['nope']);\n");
w("$f/unrelated/header.php", $php . "\$heading = 'Header';\necho \$heading;\n");
// Locals holding a control, a container and a replicator of the script's form carry their shapes.
w("$f/locals/main.php", $php . "use Gen\\Forms\\AppContainer;\nuse Gen\\Forms\\AppForm;\nuse function PHPStan\\dumpType;\n\n\$form = new AppForm();\n\$name = \$form->addText('name');\n\$address = \$form->addContainer('address');\n\$address->addText('street');\n\$rows = \$form->addDynamic('rows', function (AppContainer \$row): void {\n\t\$row->addText('item');\n\t\$row->addSubmit('remove')->addRemoveOnClick();\n}, 1);\n\$rows->addSubmit('add')->addCreateOnClick();\ndumpType(\$name);\ndumpType(\$address['street']);\ndumpType(\$address->getComponents());\ndumpType(\$rows['add']);\nforeach (\$rows->getContainers() as \$row) {\n\tdumpType(\$row['item']);\n}\n\ndumpType(\$rows->getComponents());\ndumpType(\$address['stret']);\n");
// Clones nette/forms throws on: of a form, a container and a replicator; of a control whose factory attaches a form and of
// a component that may be a container, possibly; inside a method's try catching the exception, nothing.
w("$f/clone/main.php", $php . "use Gen\\Control\\Forms\\Form0Control;\nuse Gen\\Control\\Forms\\Form0ControlFactory;\nuse Gen\\Forms\\AppContainer;\nuse Gen\\Forms\\AppForm;\nuse Gen\\Forms\\AppReplicator;\nuse Nette\\ComponentModel\\IComponent;\nuse Nette\\NotImplementedException;\n\nfunction forms_clone_form(): AppForm\n{\n\t\$form = new AppForm();\n\t\$form->addText('name');\n\n\treturn clone \$form;\n}\n\nfunction forms_clone_container(AppForm \$form): AppContainer\n{\n\t\$address = \$form->addContainer('address');\n\n\treturn clone \$address;\n}\n\nfunction forms_clone_replicator(AppForm \$form): AppReplicator\n{\n\t\$rows = \$form->addDynamic('rows', function (AppContainer \$row): void {\n\t\t\$row->addText('item');\n\t});\n\n\treturn clone \$rows;\n}\n\nfunction forms_clone_control(Form0ControlFactory \$factory): Form0Control\n{\n\treturn clone \$factory->create();\n}\n\nfunction forms_clone_component(IComponent \$component): IComponent\n{\n\treturn clone \$component;\n}\n\nfinal class FormsCloneCaught\n{\n\n\tpublic static function copy(AppForm \$form): ?AppForm\n\t{\n\t\ttry {\n\t\t\treturn clone \$form;\n\t\t} catch (NotImplementedException \$e) {\n\t\t\treturn null;\n\t\t}\n\t}\n\n}\n");

// ---------------------------------------------------------------- DI container loader
$neon = "services:\n\thttp.request: Nette\\Http\\Request(Nette\\Http\\UrlScript('http://localhost/'))\n\thttp.response: Nette\\Http\\Response\n\t- Gen\\Forms\\FormFactory\n\tpresenterFactory:\n\t\tfactory: Nette\\Application\\PresenterFactory\n\t\tsetup:\n\t\t\t- setMapping(['*': 'Gen\\Presenters\\*Presenter'])\n";
for ($i = 0; $i < $repoCount; $i++) {
	$neon .= "\t- Gen\\Model\\Repo$i\n";
}

for ($i = 0; $i < $G; $i++) {
	$neon .= "\t- implement: Gen\\Control\\Grids\\Grid{$i}ControlFactory\n";
}

for ($i = 0; $i < $F; $i++) {
	$neon .= "\t- implement: Gen\\Control\\Forms\\Form{$i}ControlFactory\n";
}

for ($i = 0; $i < $DG; $i++) {
	$neon .= "\t- Gen\\Control\\Grids\\DataGrid{$i}Control\n";
}

for ($i = 0; $i < $C; $i++) {
	$neon .= "\t- implement: Gen\\Control\\Forms\\Coop{$i}ControlFactory\n";
}

for ($k = 0; $k < $SV; $k++) {
	$neon .= "\t- implement: Gen\\Control\\Scripts\\Edit{$k}ControlFactory\n";
}

for ($i = 0; $i < $P; $i++) {
	$neon .= "\t- factory: Gen\\Presenters\\P{$i}Presenter\n\t  inject: true\n";
}

w("$out/config/services.neon", $neon);
w("$out/container-loader.php", <<<'PHP'
<?php declare(strict_types = 1);

spl_autoload_register(static function (string $class): void {
	if (strncmp($class, 'Gen\\', 4) === 0) {
		$file = __DIR__ . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
		if (is_file($file)) {
			require $file;
		}
	}
});

$loader = new Nette\DI\ContainerLoader(__DIR__ . '/var/container/di', true);
$class = $loader->load(static function (Nette\DI\Compiler $compiler): void {
	$compiler->addExtension('di', new Nette\DI\Extensions\DIExtension(false));
	$compiler->addExtension('inject', new Nette\DI\Extensions\InjectExtension());
	$compiler->addExtension('latte', new Nette\Bridges\ApplicationDI\LatteExtension(__DIR__ . '/var/container/latte', false));
	$compiler->loadConfig(__DIR__ . '/config/services.neon');
}, 'gen');

return ['app' => new $class()];
PHP);

echo "generated: presenters=$P formControls=$F grids=$G scripts=$L models=$M\n";
