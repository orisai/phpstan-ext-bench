<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit5ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit5ControlFactory $editFactory */
$editFactory = $container->getByType(Edit5ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t5x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t5x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x1']->control; ?></td>
<?php $form['s5x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x4']->control; ?></td>
<?php $form['s5x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x7']->control; ?></td>
<?php $form['s5x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x10']->control; ?></td>
<?php $form['s5x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x13']->control; ?></td>
<?php $form['s5x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x16']->control; ?></td>
<?php $form['s5x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x19']->control; ?></td>
<?php $form['s5x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x22']->control; ?></td>
<?php $form['s5x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x25']->control; ?></td>
<?php $form['s5x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t5x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t5x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c5x28']->control; ?></td>
<?php $form['s5x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
