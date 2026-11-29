<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit17ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit17ControlFactory $editFactory */
$editFactory = $container->getByType(Edit17ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t17x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t17x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x1']->control; ?></td>
<?php $form['s17x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x4']->control; ?></td>
<?php $form['s17x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x7']->control; ?></td>
<?php $form['s17x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x10']->control; ?></td>
<?php $form['s17x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x13']->control; ?></td>
<?php $form['s17x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x16']->control; ?></td>
<?php $form['s17x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x19']->control; ?></td>
<?php $form['s17x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x22']->control; ?></td>
<?php $form['s17x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x25']->control; ?></td>
<?php $form['s17x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t17x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t17x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c17x28']->control; ?></td>
<?php $form['s17x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
