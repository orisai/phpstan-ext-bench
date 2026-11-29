<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit2ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit2ControlFactory $editFactory */
$editFactory = $container->getByType(Edit2ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t2x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t2x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x1']->control; ?></td>
<?php $form['s2x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x4']->control; ?></td>
<?php $form['s2x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x7']->control; ?></td>
<?php $form['s2x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x10']->control; ?></td>
<?php $form['s2x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x13']->control; ?></td>
<?php $form['s2x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x16']->control; ?></td>
<?php $form['s2x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x19']->control; ?></td>
<?php $form['s2x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x22']->control; ?></td>
<?php $form['s2x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x25']->control; ?></td>
<?php $form['s2x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t2x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t2x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c2x28']->control; ?></td>
<?php $form['s2x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
