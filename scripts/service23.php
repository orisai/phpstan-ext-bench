<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit23ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit23ControlFactory $editFactory */
$editFactory = $container->getByType(Edit23ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t23x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t23x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x1']->control; ?></td>
<?php $form['s23x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x4']->control; ?></td>
<?php $form['s23x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x7']->control; ?></td>
<?php $form['s23x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x10']->control; ?></td>
<?php $form['s23x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x13']->control; ?></td>
<?php $form['s23x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x16']->control; ?></td>
<?php $form['s23x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x19']->control; ?></td>
<?php $form['s23x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x22']->control; ?></td>
<?php $form['s23x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x25']->control; ?></td>
<?php $form['s23x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t23x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t23x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c23x28']->control; ?></td>
<?php $form['s23x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
