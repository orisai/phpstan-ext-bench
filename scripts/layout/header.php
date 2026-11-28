<?php declare(strict_types = 1);

/**
 * @var string $title
 * @var \Nette\DI\Container $container
 */

$httpRequest = $container->getByType(\Nette\Http\IRequest::class);
?>
<!DOCTYPE html>
<html>
<head><title><?php echo htmlspecialchars($title); ?></title></head>
<body data-path="<?php echo htmlspecialchars($httpRequest->getUrl()->getPath()); ?>">
