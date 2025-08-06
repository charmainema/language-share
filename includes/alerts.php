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

function renderAutoDismissAlert($id, $type, $message, $displayTime = 2500, $fadeTime = 1000)
{
    $allowed_types = ['success', 'danger', 'warning', 'info'];
    if (!in_array($type, $allowed_types)) {
        $type = 'info'; 
    }

    echo <<<HTML
		<div id="{$id}" class="alert alert-{$type} alert-dismissible fade show d-flex align-items-center justify-content-center position-fixed top-50 start-50 translate-middle text-center px-4" role="alert" style="z-index: 1055; min-width: 300px;">
			<div class="flex-grow-1">{$message}</div>
			<button type="button" class="btn-close ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		<script>
			setTimeout(function() {
				const alert = document.getElementById('{$id}');
				if (alert) {
					alert.style.transition = 'opacity {$fadeTime}ms ease-out';
					alert.style.opacity = '0';
					setTimeout(() => alert.remove(), {$fadeTime});
				}
			}, {$displayTime});
		</script>
	HTML;
}


?>
