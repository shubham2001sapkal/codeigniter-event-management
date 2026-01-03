<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div style="border:1px solid #990000;padding:20px;margin:0 0 20px 0;">

	<h4>A Database Error Occurred</h4>

	<p>Error Number: <?php echo $heading; ?></p>

	<p><?php echo $message; ?></p>

	<?php if (defined('SHOW_DEBUG_BACKTRACE') && SHOW_DEBUG_BACKTRACE === TRUE): ?>

		<?php if (isset($exception) && is_object($exception)): ?>
			<?php foreach ($exception->getTrace() as $error): ?>
				<?php if (isset($error['file']) && strpos($error['file'], realpath(BASEPATH)) !== 0): ?>
					<p style="margin-left:10px">
					File: <?php echo $error['file']; ?><br />
					Line: <?php echo $error['line']; ?><br />
					Function: <?php echo $error['function']; ?>
					</p>
				<?php endif ?>
			<?php endforeach ?>
		<?php else: ?>
			<?php foreach (debug_backtrace() as $error): ?>
				<?php if (isset($error['file']) && strpos($error['file'], realpath(BASEPATH)) !== 0): ?>
					<p style="margin-left:10px">
					File: <?php echo $error['file']; ?><br />
					Line: <?php echo $error['line']; ?><br />
					Function: <?php echo $error['function']; ?>
					</p>
				<?php endif ?>
			<?php endforeach ?>
		<?php endif ?>

	<?php endif ?>

</div>

