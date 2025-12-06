<?php
/**
 * url.inc.php
 * Utilities to normalize asset URLs so they work under XAMPP subpaths
 * and Codespaces (or any base path), handling various DB-stored formats.
 */

if (!function_exists('get_cycle3_base_path')) {
  /**
   * Compute web base path up to and including '/src/cycle3' or '/cycle3'.
   * Falls back to traversing three levels from current script.
   */
  function get_cycle3_base_path(): string {
    $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    if ($script !== '') {
      $pos = strpos($script, '/src/cycle3/');
      if ($pos !== false) return rtrim(substr($script, 0, $pos + strlen('/src/cycle3')), '/');
      $pos = strpos($script, '/cycle3/');
      if ($pos !== false) return rtrim(substr($script, 0, $pos + strlen('/cycle3')), '/');
      // Fallback: climb three directories
      $base = dirname(dirname(dirname($script)));
      if ($base === '/' || $base === '\\') return '';
      return rtrim($base, '/');
    }
    return '';
  }
}

if (!function_exists('normalize_image_url')) {
  /**
   * Normalize a possibly-relative image URL to an absolute web path
   * under the cycle3 base. Accepts http(s), protocol-relative, and data URIs.
   */
  function normalize_image_url(?string $url): string {
    $u = trim((string)($url ?? ''));
    if ($u === '') return '';

    // Allow absolute/protocol-relative URLs and data URIs
    if (preg_match('#^(?:https?:)?//#i', $u) || stripos($u, 'data:') === 0) {
      return $u;
    }

    // Strip common repo prefixes if present
    $u = preg_replace('#^/??src/cycle3/#i', '', ltrim($u, '/')) ?? $u;
    $u = preg_replace('#^/??cycle3/#i', '', $u) ?? $u;

    // Remove leading ./ or ../ segments
    $u = preg_replace('#^(?:\./)+#', '', $u) ?? $u;
    $u = preg_replace('#^(?:\.\./)+#', '', $u) ?? $u;

    // Join with base path
    $base = get_cycle3_base_path();
    return rtrim($base, '/') . '/' . ltrim($u, '/');
  }
}

?>
<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 2
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->
