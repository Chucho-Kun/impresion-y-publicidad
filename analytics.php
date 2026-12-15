<?php
/**
 * Google Analytics 4 (gtag.js).
 *
 * El ID de medición se configura con la variable de entorno GA_MEASUREMENT_ID
 * (por ejemplo en Apache: SetEnv GA_MEASUREMENT_ID G-XXXXXXXXXX).
 * Como alternativa, puede definirse en un archivo .env en la raíz del sitio:
 *   GA_MEASUREMENT_ID=G-XXXXXXXXXX
 *
 * Si la variable no está definida o no tiene un formato válido de GA4,
 * no se imprime ningún código de seguimiento.
 */
$gaMeasurementId = getenv('GA_MEASUREMENT_ID');
if ($gaMeasurementId === false || $gaMeasurementId === '') {
    $gaMeasurementId = $_ENV['GA_MEASUREMENT_ID'] ?? $_SERVER['GA_MEASUREMENT_ID'] ?? '';
}
if ($gaMeasurementId === '') {
    $envFile = __DIR__ . '/.env';
    if (is_readable($envFile)) {
        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            list($key, $value) = explode('=', $line, 2);
            if (trim($key) === 'GA_MEASUREMENT_ID') {
                $value = trim($value);
                if (strlen($value) >= 2) {
                    $first = $value[0];
                    $last = substr($value, -1);
                    if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                        $value = substr($value, 1, -1);
                    }
                }
                $gaMeasurementId = $value;
                break;
            }
        }
    }
}
$gaMeasurementId = trim((string) $gaMeasurementId);
if ($gaMeasurementId !== '' && preg_match('/^G-[A-Za-z0-9]+$/', $gaMeasurementId)) {
    $gaMeasurementIdEscaped = htmlspecialchars($gaMeasurementId, ENT_QUOTES, 'UTF-8');
?>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $gaMeasurementIdEscaped; ?>"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', '<?php echo $gaMeasurementIdEscaped; ?>');
	</script>
<?php
}
