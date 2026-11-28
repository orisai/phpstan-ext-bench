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