<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit3ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit3ControlFactory $editFactory */
$editFactory = $container->getByType(Edit3ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t3x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t3x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x1']->control; ?></td>
<?php $form['s3x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x4']->control; ?></td>
<?php $form['s3x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x7']->control; ?></td>
<?php $form['s3x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x10']->control; ?></td>
<?php $form['s3x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x13']->control; ?></td>
<?php $form['s3x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x16']->control; ?></td>
<?php $form['s3x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x19']->control; ?></td>
<?php $form['s3x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x22']->control; ?></td>
<?php $form['s3x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x25']->control; ?></td>
<?php $form['s3x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t3x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t3x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c3x28']->control; ?></td>
<?php $form['s3x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
