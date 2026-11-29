<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit15ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit15ControlFactory $editFactory */
$editFactory = $container->getByType(Edit15ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t15x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t15x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x1']->control; ?></td>
<?php $form['s15x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x4']->control; ?></td>
<?php $form['s15x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x7']->control; ?></td>
<?php $form['s15x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x10']->control; ?></td>
<?php $form['s15x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x13']->control; ?></td>
<?php $form['s15x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x16']->control; ?></td>
<?php $form['s15x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x19']->control; ?></td>
<?php $form['s15x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x22']->control; ?></td>
<?php $form['s15x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x25']->control; ?></td>
<?php $form['s15x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t15x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t15x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c15x28']->control; ?></td>
<?php $form['s15x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
