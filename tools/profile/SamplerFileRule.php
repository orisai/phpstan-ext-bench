<?php declare(strict_types = 1);

namespace OrisaiBenchmark\Profile;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Rules\Rule;
use Sampler;

/**
 * @implements Rule<FileNode>
 */
final class SamplerFileRule implements Rule
{

	public function getNodeType(): string
	{
		return FileNode::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		if (class_exists(Sampler::class, false)) {
			Sampler::$file = $scope->getFile();
		}

		return [];
	}

}
