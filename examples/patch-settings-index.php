<?php

/**
 * Inject the OIDC Groups tile into Snipe-IT's Admin Settings grid.
 *
 * Adds `@include('oidc::admin-settings-tile')` right after the SAML tile in
 * resources/views/settings/index.blade.php, so the tile renders alongside the
 * LDAP / Google / SAML auth tiles.
 *
 * Run from the Snipe-IT root (e.g. in the image build):
 *   php packages/snipeit-oidc/examples/patch-settings-index.php
 *
 * Idempotent: re-running is a no-op. Exits non-zero (failing the build) if the
 * Snipe-IT layout has changed and the anchor can't be found — re-verify after a
 * Snipe-IT upgrade.
 */

$file = 'resources/views/settings/index.blade.php';

$src = @file_get_contents($file);
if ($src === false) {
    fwrite(STDERR, "patch-settings-index: cannot read {$file} (run me from the Snipe-IT root)\n");
    exit(1);
}

$include = "@include('oidc::admin-settings-tile')";
if (strpos($src, $include) !== false) {
    echo "patch-settings-index: already patched\n";
    exit(0);
}

// Anchor on the SAML tile's help paragraph; the next three </div> close the
// box-body, the box, and the column — insert our tile after the column closes.
$anchor = "<p class=\"index-block\">{{ trans('admin/settings/general.saml_help') }}</p>";
$pos = strpos($src, $anchor);
if ($pos === false) {
    fwrite(STDERR, "patch-settings-index: SAML tile anchor not found — Snipe-IT layout changed\n");
    exit(1);
}

$cursor = $pos + strlen($anchor);
for ($i = 0; $i < 3; $i++) {
    $cursor = strpos($src, '</div>', $cursor);
    if ($cursor === false) {
        fwrite(STDERR, "patch-settings-index: could not find the SAML column close\n");
        exit(1);
    }
    $cursor += strlen('</div>');
}

$patched = substr($src, 0, $cursor) . "\n      {$include}" . substr($src, $cursor);

if (@file_put_contents($file, $patched) === false) {
    fwrite(STDERR, "patch-settings-index: cannot write {$file}\n");
    exit(1);
}

echo "patch-settings-index: OIDC Groups tile injected\n";
exit(0);
