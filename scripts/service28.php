<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit28ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit28ControlFactory $editFactory */
$editFactory = $container->getByType(Edit28ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t28x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t28x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x1']->control; ?></td>
<?php $form['s28x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x4']->control; ?></td>
<?php $form['s28x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x7']->control; ?></td>
<?php $form['s28x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x10']->control; ?></td>
<?php $form['s28x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x13']->control; ?></td>
<?php $form['s28x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x16']->control; ?></td>
<?php $form['s28x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x19']->control; ?></td>
<?php $form['s28x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x22']->control; ?></td>
<?php $form['s28x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x25']->control; ?></td>
<?php $form['s28x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t28x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t28x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c28x28']->control; ?></td>
<?php $form['s28x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
