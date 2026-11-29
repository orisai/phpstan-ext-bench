<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit25ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit25ControlFactory $editFactory */
$editFactory = $container->getByType(Edit25ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t25x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t25x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x1']->control; ?></td>
<?php $form['s25x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x4']->control; ?></td>
<?php $form['s25x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x7']->control; ?></td>
<?php $form['s25x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x10']->control; ?></td>
<?php $form['s25x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x13']->control; ?></td>
<?php $form['s25x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x16']->control; ?></td>
<?php $form['s25x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x19']->control; ?></td>
<?php $form['s25x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x22']->control; ?></td>
<?php $form['s25x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x25']->control; ?></td>
<?php $form['s25x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t25x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t25x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c25x28']->control; ?></td>
<?php $form['s25x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
