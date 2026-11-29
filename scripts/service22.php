<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit22ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit22ControlFactory $editFactory */
$editFactory = $container->getByType(Edit22ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t22x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t22x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x1']->control; ?></td>
<?php $form['s22x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x4']->control; ?></td>
<?php $form['s22x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x7']->control; ?></td>
<?php $form['s22x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x10']->control; ?></td>
<?php $form['s22x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x13']->control; ?></td>
<?php $form['s22x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x16']->control; ?></td>
<?php $form['s22x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x19']->control; ?></td>
<?php $form['s22x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x22']->control; ?></td>
<?php $form['s22x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x25']->control; ?></td>
<?php $form['s22x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t22x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t22x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c22x28']->control; ?></td>
<?php $form['s22x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
