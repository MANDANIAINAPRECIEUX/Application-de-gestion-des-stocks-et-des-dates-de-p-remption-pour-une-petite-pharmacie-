<?php
/*
 * Convertit vos anciennes pages Blade (sidebar dans chaque page)
 * vers le nouveau layout partagé (layouts/app + partials/sidebar).
 *
 * Utilisation (à la racine du projet Laravel) :
 *
 *     php convert-views.php                 -> dossier resources/views
 *     php convert-views.php chemin/views    -> autre dossier
 *
 * - Vos fichiers d'origine sont sauvegardés dans resources/views-backup/
 * - Votre CSS de page et votre JavaScript sont conservés tels quels.
 * - Sont retirés : <head>, sidebar, en-tête de page (maintenant dans le layout).
 */

$viewsDir = rtrim($argv[1] ?? 'resources/views', '/\\');

if (!is_dir($viewsDir)) {
    fwrite(STDERR, "Dossier introuvable : $viewsDir\n");
    exit(1);
}

$backupDir = dirname($viewsDir) . '/views-backup';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}


/* Retourne la position juste après la balise fermante qui correspond à
   la balise ouvrante <div ...> située à $start. */
function endOfDiv(string $html, int $start): int
{
    $depth = 0;
    $pos = $start;

    while (preg_match('#<(/?)div\b[^>]*>#i', $html, $m, PREG_OFFSET_CAPTURE, $pos)) {
        $depth += ($m[1][0] === '/') ? -1 : 1;
        $pos = $m[0][1] + strlen($m[0][0]);

        if ($depth === 0) {
            return $pos;
        }
    }

    return -1;
}


function convertPage(string $src): ?string
{
    // ---- Titre de l'onglet
    $tabTitle = 'Pharma Stock';
    if (preg_match('#<title>(.*?)</title>#s', $src, $m)) {
        $tabTitle = trim(preg_replace('#\s*-\s*Pharma Stock\s*$#u', '', trim($m[1])));
    }

    // ---- CSS de la page (conservé tel quel)
    $css = '';
    if (preg_match_all('#<style>(.*?)</style>#s', $src, $m)) {
        $css = trim(implode("\n\n", $m[1]));
    }

    // ---- <main> ... </main>
    if (!preg_match('#<main[^>]*>#i', $src, $mainOpen, PREG_OFFSET_CAPTURE)) {
        return null;
    }

    $mainInnerStart = $mainOpen[0][1] + strlen($mainOpen[0][0]);
    $mainCloseStart = strripos($src, '</main>');

    if ($mainCloseStart === false) {
        return null;
    }

    $inner = substr($src, $mainInnerStart, $mainCloseStart - $mainInnerStart);

    // ---- En-tête de page (retiré : il est dans le layout)
    $pageTitle = 'Pharma Stock';
    $pageSubtitle = '';
    $headerActions = '';

    if (preg_match('#<div\s+class="page-header">#i', $inner, $h, PREG_OFFSET_CAPTURE)) {

        $hStart = $h[0][1];
        $hEnd = endOfDiv($inner, $hStart);

        if ($hEnd !== -1) {

            $headerHtml = substr($inner, $hStart, $hEnd - $hStart);

            if (preg_match('#class="page-title"[^>]*>(.*?)</div>#s', $headerHtml, $t)) {
                $pageTitle = trim($t[1]);
            }

            if (preg_match('#class="page-subtitle"[^>]*>(.*?)</div>#s', $headerHtml, $t)) {
                $pageSubtitle = trim($t[1]);
            }

            // Bouton IA du dashboard (ou tout bouton placé dans .header-actions)
            if (preg_match('#<button[^>]*id="openAiButton".*?</button>#s', $headerHtml, $b)) {
                $headerActions = trim($b[0]);
            }

            $inner = substr($inner, 0, $hStart) . substr($inner, $hEnd);
        }
    }

    $content = trim($inner);

    // ---- Après </main> : popups + script
    $after = substr($src, $mainCloseStart + strlen('</main>'));
    $after = preg_replace('#</body>|</html>#i', '', $after);

    $scriptPos = strripos($after, '<script>');
    $scriptJs = '';
    $modals = $after;

    if ($scriptPos !== false) {
        $scriptEnd = strripos($after, '</script>');
        $modals = substr($after, 0, $scriptPos);
        $scriptJs = substr($after, $scriptPos, $scriptEnd + strlen('</script>') - $scriptPos);
    }

    $modals = trim($modals);

    // ---- Assemblage
    $out = "@extends('layouts.app')\n\n";
    $out .= "@section('title')" . $tabTitle . "@endsection\n";
    $out .= "@section('page_title')" . $pageTitle . "@endsection\n";
    $out .= "@section('page_subtitle')" . $pageSubtitle . "@endsection\n\n";

    if ($headerActions !== '') {
        $out .= "@section('header_actions')\n" . $headerActions . "\n@endsection\n\n";
    }

    if ($css !== '') {
        $out .= "@push('styles')\n<style>\n" . $css . "\n</style>\n@endpush\n\n";
    }

    $out .= "@section('content')\n" . $content . "\n@endsection\n\n";

    if ($modals !== '') {
        $out .= "@section('modals')\n" . $modals . "\n@endsection\n\n";
    }

    if ($scriptJs !== '') {
        $out .= "@push('scripts')\n" . $scriptJs . "\n@endpush\n";
    }

    return $out;
}


$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($viewsDir, FilesystemIterator::SKIP_DOTS)
);

$done = 0;

foreach ($iterator as $file) {

    $path = $file->getPathname();

    if (!preg_match('#\.blade\.php$#', $path)) {
        continue;
    }

    $src = file_get_contents($path);

    // Uniquement les anciennes pages (DOCTYPE + sidebar écrite en dur)
    if (
        stripos($src, '<!DOCTYPE') === false ||
        strpos($src, '<aside class="sidebar">') === false ||
        strpos($src, "@extends('layouts.app')") !== false
    ) {
        continue;
    }

    $converted = convertPage($src);

    if ($converted === null) {
        echo "IGNORE  (structure inattendue) : $path\n";
        continue;
    }

    $backupName = $backupDir . '/' . str_replace(['/', '\\', ':'], '_', $path);
    file_put_contents($backupName, $src);
    file_put_contents($path, $converted);

    echo "OK      : $path\n";
    $done++;
}

echo "\n$done page(s) convertie(s). Sauvegardes dans : $backupDir\n";
