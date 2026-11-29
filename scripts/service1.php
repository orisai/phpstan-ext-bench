<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit1ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit1ControlFactory $editFactory */
$editFactory = $container->getByType(Edit1ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t1x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t1x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x1']->control; ?></td>
<?php $form['s1x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x4']->control; ?></td>
<?php $form['s1x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x7']->control; ?></td>
<?php $form['s1x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x10']->control; ?></td>
<?php $form['s1x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x13']->control; ?></td>
<?php $form['s1x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x16']->control; ?></td>
<?php $form['s1x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x19']->control; ?></td>
<?php $form['s1x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x22']->control; ?></td>
<?php $form['s1x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x25']->control; ?></td>
<?php $form['s1x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t1x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t1x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c1x28']->control; ?></td>
<?php $form['s1x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
