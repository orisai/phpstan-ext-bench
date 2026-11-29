<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit9ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit9ControlFactory $editFactory */
$editFactory = $container->getByType(Edit9ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t9x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t9x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x1']->control; ?></td>
<?php $form['s9x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x4']->control; ?></td>
<?php $form['s9x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x7']->control; ?></td>
<?php $form['s9x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x10']->control; ?></td>
<?php $form['s9x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x13']->control; ?></td>
<?php $form['s9x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x16']->control; ?></td>
<?php $form['s9x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x19']->control; ?></td>
<?php $form['s9x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x22']->control; ?></td>
<?php $form['s9x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x25']->control; ?></td>
<?php $form['s9x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t9x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t9x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c9x28']->control; ?></td>
<?php $form['s9x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
