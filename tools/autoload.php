<?php declare(strict_types = 1);

// Loaded by PHPStan as --autoload-file in every process, before its container is built.
// BENCH_TRACE_LIB=<dir>, BENCH_NETTE_LIB=<dir> and BENCH_SPAGHETTI_LIB=<dir> load a library's classes from that
// checkout instead of vendor/.
// SAMPLER_OUT=<prefix> starts the sampling profiler (tools/profile/sampler.php).

use Composer\Autoload\ClassLoader;

foreach ([
	'BENCH_TRACE_LIB' => 'OriPhpstan\\Trace\\',
	'BENCH_NETTE_LIB' => 'OriPhpstan\\Nette\\',
	'BENCH_SPAGHETTI_LIB' => 'OriPhpstan\\Spaghetti\\',
] as $variable => $prefix) {
	$lib = getenv($variable);
	if ($lib === false || $lib === '') {
		continue;
	}

	foreach (ClassLoader::getRegisteredLoaders() as $loader) {
		$loader->setPsr4($prefix, [$lib . '/src']);
	}
}

spl_autoload_register(static function (string $class): void {
	if ($class === 'OrisaiBenchmark\\Profile\\SamplerFileRule') {
		require __DIR__ . '/profile/SamplerFileRule.php';
	}
});

if (getenv('SAMPLER_OUT') !== false && getenv('SAMPLER_OUT') !== '') {
	require_once __DIR__ . '/profile/sampler.php';
}
