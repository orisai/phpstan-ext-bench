<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit0ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit0ControlFactory $editFactory */
$editFactory = $container->getByType(Edit0ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t0x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t0x0']->getControlPart(); ?></td><td><?php echo $form['t0x0']->getLabelPart()->addClass('title'); ?></td>
<td><?php echo $form['c0x1']->control; ?></td>
<?php $form['s0x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x4']->control; ?></td>
<?php $form['s0x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x7']->control; ?></td>
<?php $form['s0x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x10']->control; ?></td>
<?php $form['s0x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x13']->control; ?></td>
<?php $form['s0x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x16']->control; ?></td>
<?php $form['s0x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x19']->control; ?></td>
<?php $form['s0x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x22']->control; ?></td>
<?php $form['s0x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x25']->control; ?></td>
<?php $form['s0x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t0x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t0x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c0x28']->control; ?></td>
<?php $form['s0x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
