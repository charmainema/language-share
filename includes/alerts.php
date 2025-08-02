<?php

function showAlertAndFade($id, $message, $displayTime = 2000, $fadeTime = 500) {
	echo '<div id="' . htmlspecialchars($id) . '" class="alert alert-danger d-flex align-items-center fixed-top w-100 justify-content-center" role="alert">';
	echo '<div>' . htmlspecialchars($message) . '</div>';
	echo '</div>';
	echo <<<EOT
	<script>
	setTimeout(function() {
		const alert = document.getElementById('$id');
		if (alert) {
			alert.style.transition = 'opacity {$fadeTime}ms ease-out';
			alert.style.opacity = '0';
			setTimeout(() => alert.remove(), {$fadeTime});
		}
	}, {$displayTime});
	</script>
	EOT;
}


?>
