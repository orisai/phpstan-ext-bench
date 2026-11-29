<?php declare(strict_types = 1);

// usage: php findings.php <json output> <application dir> <tmp dir> <output dir>
// Writes the findings of a PHPStan JSON output, one per line, sorted, to one file per part (see PARTS), paths relative
// to the application, a message spanning lines joined with a literal \n.

const PARTS = ['spaghetti', 'latte', 'nette', 'phpstan'];

if ($argc !== 5) {
	fwrite(STDERR, "usage: php findings.php <json output> <application dir> <tmp dir> <output dir>\n");
	exit(2);
}

[, $json, $app, $tmpDir, $outDir] = $argv;
$result = json_decode((string) file_get_contents($json), true);
if (!is_array($result) || !isset($result['files'], $result['errors'])) {
	fwrite(STDERR, "no PHPStan JSON output in $json, see the run's stderr next to it\n");
	exit(1);
}

function part(string $path, string $identifier): string
{
	if (strncmp($path, 'scripts/', 8) === 0 || strncmp($identifier, 'orisai.spaghetti.', 17) === 0) {
		return 'spaghetti';
	}

	if (substr($path, -6) === '.latte') {
		return 'latte';
	}

	return strncmp($identifier, 'orisai.nette.', 13) === 0 ? 'nette' : 'phpstan';
}

$clean = static fn (string $text): string => str_replace(["$app/", "$tmpDir/", "\n"], ['', '%tmpDir%/', '\n'], $text);
$lines = array_fill_keys(PARTS, []);
foreach ($result['files'] as $file => $data) {
	$path = $clean($file);
	foreach ($data['messages'] as $message) {
		$identifier = $message['identifier'] ?? '';
		$lines[part($path, $identifier)][] = sprintf(
			'%s:%s:%s%s',
			$path,
			$message['line'] ?? '?',
			$clean($message['message']),
			$identifier === '' ? '' : " [$identifier]",
		);
	}
}

foreach ($result['errors'] as $error) {
	$lines['phpstan'][] = '?:?:' . $clean($error);
}

if (!is_dir($outDir)) {
	mkdir($outDir, 0777, true);
}

foreach ($lines as $part => $partLines) {
	sort($partLines, SORT_STRING);
	file_put_contents("$outDir/$part.txt", $partLines === [] ? '' : implode("\n", $partLines) . "\n");
	printf("%6d %s\n", count($partLines), "$part.txt");
}
