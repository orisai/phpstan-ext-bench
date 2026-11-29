<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit8ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit8ControlFactory $editFactory */
$editFactory = $container->getByType(Edit8ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t8x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t8x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x1']->control; ?></td>
<?php $form['s8x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x4']->control; ?></td>
<?php $form['s8x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x7']->control; ?></td>
<?php $form['s8x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x10']->control; ?></td>
<?php $form['s8x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x13']->control; ?></td>
<?php $form['s8x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x16']->control; ?></td>
<?php $form['s8x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x19']->control; ?></td>
<?php $form['s8x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x22']->control; ?></td>
<?php $form['s8x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x25']->control; ?></td>
<?php $form['s8x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t8x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t8x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c8x28']->control; ?></td>
<?php $form['s8x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
