<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit29ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit29ControlFactory $editFactory */
$editFactory = $container->getByType(Edit29ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t29x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t29x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x1']->control; ?></td>
<?php $form['s29x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x4']->control; ?></td>
<?php $form['s29x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x7']->control; ?></td>
<?php $form['s29x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x10']->control; ?></td>
<?php $form['s29x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x13']->control; ?></td>
<?php $form['s29x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x16']->control; ?></td>
<?php $form['s29x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x19']->control; ?></td>
<?php $form['s29x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x22']->control; ?></td>
<?php $form['s29x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x25']->control; ?></td>
<?php $form['s29x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t29x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t29x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c29x28']->control; ?></td>
<?php $form['s29x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
