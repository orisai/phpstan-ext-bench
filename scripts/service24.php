<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit24ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit24ControlFactory $editFactory */
$editFactory = $container->getByType(Edit24ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t24x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t24x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x1']->control; ?></td>
<?php $form['s24x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x4']->control; ?></td>
<?php $form['s24x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x7']->control; ?></td>
<?php $form['s24x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x10']->control; ?></td>
<?php $form['s24x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x13']->control; ?></td>
<?php $form['s24x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x16']->control; ?></td>
<?php $form['s24x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x19']->control; ?></td>
<?php $form['s24x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x22']->control; ?></td>
<?php $form['s24x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x25']->control; ?></td>
<?php $form['s24x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t24x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t24x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c24x28']->control; ?></td>
<?php $form['s24x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
