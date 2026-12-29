<?php
// config/y2k-ui.php — Shared Y2K Chrome SVG filters, bead gradients, and animated charm strands

if (!function_exists('y2k_svg_defs')) {
    function y2k_svg_defs(): string
    {
        return <<<'SVG'
<svg class="y2k-svg-defs" width="0" height="0" aria-hidden="true" focusable="false">
  <defs>
    <!-- Embossed Liquid Chrome Filter for display emblems and hardware bezels -->
    <filter id="y2k-liquid-chrome" x="-15%" y="-15%" width="130%" height="130%" color-interpolation-filters="sRGB">
      <feTurbulence type="fractalNoise" baseFrequency="0.018 0.04" numOctaves="2" seed="7" result="noise"/>
      <feGaussianBlur in="noise" stdDeviation="2.5" result="smoothNoise"/>
      <feDisplacementMap in="SourceGraphic" in2="smoothNoise" scale="3.5" xChannelSelector="R" yChannelSelector="G" result="warped"/>
      <feSpecularLighting in="warped" surfaceScale="3.2" specularConstant="1.15" specularExponent="28" lighting-color="#F8FBFF" result="specular">
        <fePointLight x="120" y="-60" z="220"/>
      </feSpecularLighting>
      <feComposite in="specular" in2="warped" operator="in" result="specClip"/>
      <feComposite in="warped" in2="specClip" operator="arithmetic" k1="0" k2="1" k3="0.65" k4="0"/>
    </filter>

    <!-- Glossy Chrome & Jelly Bead Gradients -->
    <linearGradient id="bead-chrome-silver" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#FFFFFF"/>
      <stop offset="30%" stop-color="#DCE4F2"/>
      <stop offset="55%" stop-color="#7E8CA8"/>
      <stop offset="78%" stop-color="#F4F7FF"/>
      <stop offset="100%" stop-color="#9BAAC6"/>
    </linearGradient>

    <radialGradient id="bead-pearl" cx="32%" cy="28%" r="70%">
      <stop offset="0%" stop-color="#FFFFFF"/>
      <stop offset="45%" stop-color="#EEF3FF"/>
      <stop offset="80%" stop-color="#C7B8FF"/>
      <stop offset="100%" stop-color="#8A99B8"/>
    </radialGradient>

    <radialGradient id="bead-jelly-pink" cx="32%" cy="28%" r="72%">
      <stop offset="0%" stop-color="#FFD1E6"/>
      <stop offset="38%" stop-color="#FF2D78"/>
      <stop offset="82%" stop-color="#C91865"/>
      <stop offset="100%" stop-color="#590B32"/>
    </radialGradient>

    <radialGradient id="bead-jelly-lime" cx="32%" cy="28%" r="72%">
      <stop offset="0%" stop-color="#F7FFCC"/>
      <stop offset="45%" stop-color="#CCFF00"/>
      <stop offset="85%" stop-color="#7EB800"/>
      <stop offset="100%" stop-color="#2D4A00"/>
    </radialGradient>

    <radialGradient id="bead-jelly-cobalt" cx="32%" cy="28%" r="72%">
      <stop offset="0%" stop-color="#D6E4FF"/>
      <stop offset="42%" stop-color="#2E5BFF"/>
      <stop offset="85%" stop-color="#1732A8"/>
      <stop offset="100%" stop-color="#0B1026"/>
    </radialGradient>

    <radialGradient id="bead-jelly-lilac" cx="32%" cy="28%" r="72%">
      <stop offset="0%" stop-color="#FFFFFF"/>
      <stop offset="45%" stop-color="#C7B8FF"/>
      <stop offset="85%" stop-color="#7C63D6"/>
      <stop offset="100%" stop-color="#2B1F63"/>
    </radialGradient>
  </defs>
</svg>
SVG;
    }
}

if (!function_exists('y2k_bead_strand')) {
    /**
     * Render a parameterized Y2K beaded charm SVG strand.
     * Variants: hero-left | hero-right | corner-mini | sidebar-drop
     */
    function y2k_bead_strand(string $variant = 'hero-left', string $extraClass = ''): string
    {
        $configs = [
            'hero-left' => [
                'w' => 96,
                'h' => 230,
                'cord' => 'M48,4 C34,54 62,102 46,154 C41,176 48,196 48,214',
                'beads' => [
                    ['type' => 'ring',  'cx' => 48, 'cy' => 14,  'r' => 7],
                    ['type' => 'orb',   'cx' => 43, 'cy' => 44,  'r' => 13, 'fill' => 'bead-pearl'],
                    ['type' => 'star',  'cx' => 48, 'cy' => 84,  's' => 17, 'fill' => 'bead-chrome-silver'],
                    ['type' => 'orb',   'cx' => 52, 'cy' => 122, 'r' => 14, 'fill' => 'bead-jelly-pink'],
                    ['type' => 'cube',  'cx' => 45, 'cy' => 160, 's' => 22, 'fill' => 'bead-jelly-lime', 'rot' => -14],
                    ['type' => 'heart', 'cx' => 48, 'cy' => 200, 's' => 1.05, 'fill' => 'bead-jelly-cobalt'],
                ],
            ],
            'hero-right' => [
                'w' => 96,
                'h' => 210,
                'cord' => 'M48,4 C64,48 34,92 50,142 C56,164 48,180 48,196',
                'beads' => [
                    ['type' => 'ring',  'cx' => 48, 'cy' => 14,  'r' => 7],
                    ['type' => 'orb',   'cx' => 54, 'cy' => 44,  'r' => 12, 'fill' => 'bead-jelly-cobalt'],
                    ['type' => 'orb',   'cx' => 44, 'cy' => 80,  'r' => 15, 'fill' => 'bead-chrome-silver'],
                    ['type' => 'star',  'cx' => 46, 'cy' => 118, 's' => 18, 'fill' => 'bead-jelly-lime'],
                    ['type' => 'orb',   'cx' => 52, 'cy' => 154, 'r' => 12, 'fill' => 'bead-jelly-lilac'],
                    ['type' => 'heart', 'cx' => 48, 'cy' => 186, 's' => 0.95, 'fill' => 'bead-jelly-pink'],
                ],
            ],
            'corner-mini' => [
                'w' => 76,
                'h' => 140,
                'cord' => 'M38,4 C26,38 48,68 38,124',
                'beads' => [
                    ['type' => 'ring', 'cx' => 38, 'cy' => 12,  'r' => 6],
                    ['type' => 'orb',  'cx' => 34, 'cy' => 40,  'r' => 11, 'fill' => 'bead-jelly-pink'],
                    ['type' => 'orb',  'cx' => 42, 'cy' => 72,  'r' => 10, 'fill' => 'bead-pearl'],
                    ['type' => 'star', 'cx' => 38, 'cy' => 108, 's' => 16, 'fill' => 'bead-chrome-silver'],
                ],
            ],
            'sidebar-drop' => [
                'w' => 72,
                'h' => 150,
                'cord' => 'M36,4 C48,40 24,78 36,132',
                'beads' => [
                    ['type' => 'ring', 'cx' => 36, 'cy' => 12,  'r' => 6],
                    ['type' => 'cube', 'cx' => 40, 'cy' => 44,  's' => 18, 'fill' => 'bead-jelly-lime', 'rot' => 12],
                    ['type' => 'orb',  'cx' => 32, 'cy' => 80,  'r' => 12, 'fill' => 'bead-jelly-cobalt'],
                    ['type' => 'orb',  'cx' => 36, 'cy' => 116, 'r' => 13, 'fill' => 'bead-chrome-silver'],
                ],
            ],
        ];

        $cfg = $configs[$variant] ?? $configs['corner-mini'];
        $cls = trim('bead-strand bead-strand--' . $variant . ' ' . $extraClass);
        $svg = '<div class="' . htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true">';
        $svg .= '<svg viewBox="0 0 ' . $cfg['w'] . ' ' . $cfg['h'] . '" width="' . $cfg['w'] . '" height="' . $cfg['h'] . '" fill="none" xmlns="http://www.w3.org/2000/svg">';
        $svg .= '<path d="' . $cfg['cord'] . '" stroke="url(#bead-chrome-silver)" stroke-width="3" stroke-linecap="round"/>';

        foreach ($cfg['beads'] as $idx => $b) {
            $delay = number_format($idx * 0.25, 2, '.', '');
            $svg .= '<g class="bead-node" style="animation-delay:' . $delay . 's">';
            if ($b['type'] === 'ring') {
                $svg .= sprintf(
                    '<circle cx="%d" cy="%d" r="%d" stroke="url(#bead-chrome-silver)" stroke-width="3.5" fill="none"/><circle cx="%d" cy="%d" r="%d" stroke="#0B1026" stroke-width="1" fill="none"/>',
                    $b['cx'], $b['cy'], $b['r'], $b['cx'], $b['cy'], $b['r'] + 1
                );
            } elseif ($b['type'] === 'orb') {
                $r = $b['r'];
                $cx = $b['cx'];
                $cy = $b['cy'];
                $svg .= sprintf(
                    '<circle cx="%d" cy="%d" r="%d" fill="url(#%s)" stroke="#0B1026" stroke-width="1.6"/>',
                    $cx, $cy, $r, $b['fill']
                );
                $svg .= sprintf(
                    '<ellipse cx="%.1f" cy="%.1f" rx="%.1f" ry="%.1f" fill="#FFFFFF" opacity="0.75" transform="rotate(-28 %.1f %.1f)"/>',
                    $cx - $r * 0.34, $cy - $r * 0.34, $r * 0.28, $r * 0.16, $cx - $r * 0.34, $cy - $r * 0.34
                );
            } elseif ($b['type'] === 'cube') {
                $s = $b['s'];
                $half = $s / 2;
                $cx = $b['cx'];
                $cy = $b['cy'];
                $rot = $b['rot'] ?? 0;
                $svg .= sprintf(
                    '<g transform="translate(%d,%d) rotate(%d)"><rect x="%.1f" y="%.1f" width="%d" height="%d" rx="6" fill="url(#%s)" stroke="#0B1026" stroke-width="1.6"/><rect x="%.1f" y="%.1f" width="%.1f" height="%.1f" rx="2" fill="#FFFFFF" opacity="0.55"/></g>',
                    $cx, $cy, $rot, -$half, -$half, $s, $s, $b['fill'], -$half + 3, -$half + 3, $s * 0.45, $s * 0.22
                );
            } elseif ($b['type'] === 'star') {
                $cx = $b['cx'];
                $cy = $b['cy'];
                $s = $b['s'];
                $k = $s * 0.28;
                $d = sprintf(
                    'M%d,%d Q%d,%d %d,%d Q%d,%d %d,%d Q%d,%d %d,%d Q%d,%d %d,%d Z',
                    $cx, $cy - $s,
                    $cx + $k, $cy - $k, $cx + $s, $cy,
                    $cx + $k, $cy + $k, $cx, $cy + $s,
                    $cx - $k, $cy + $k, $cx - $s, $cy,
                    $cx - $k, $cy - $k, $cx, $cy - $s
                );
                $svg .= '<path d="' . $d . '" fill="url(#' . $b['fill'] . ')" stroke="#0B1026" stroke-width="1.6" stroke-linejoin="round"/>';
                $svg .= sprintf('<circle cx="%d" cy="%d" r="2.5" fill="#FFFFFF" opacity="0.85"/>', $cx - 3, $cy - 4);
            } elseif ($b['type'] === 'heart') {
                $cx = $b['cx'];
                $cy = $b['cy'];
                $sc = $b['s'];
                $svg .= sprintf(
                    '<g transform="translate(%d,%d) scale(%.2f)"><path d="M0,14 C-14,5 -18,-9 -8,-13 C-2,-15 0,-9 0,-9 C0,-9 2,-15 8,-13 C18,-9 14,5 0,14 Z" fill="url(#%s)" stroke="#0B1026" stroke-width="1.6"/><ellipse cx="-6" cy="-7" rx="3" ry="1.8" fill="#FFFFFF" opacity="0.7" transform="rotate(-25 -6 -7)"/></g>',
                    $cx, $cy, $sc, $b['fill']
                );
            }
            $svg .= '</g>';
        }

        $svg .= '</svg></div>';
        return $svg;
    }
}

if (!function_exists('y2k_fx_script')) {
    function y2k_fx_script(): string
    {
        return <<<'HTML'
<script>
(function () {
  const KEY = 'photopedia_fx_paused';
  const btn = document.getElementById('fx-motion-toggle');
  const apply = (paused) => {
    document.body.classList.toggle('fx-paused', paused);
    if (btn) {
      btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
      const label = btn.querySelector('.fx-state-label');
      if (label) label.textContent = paused ? 'FX: OFF' : 'FX: ON';
    }
  };
  let saved = false;
  try {
    const raw = localStorage.getItem(KEY);
    if (raw === '1') saved = true;
    else if (raw === null && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) saved = true;
  } catch (_) {}
  apply(saved);
  if (btn) {
    btn.addEventListener('click', () => {
      const next = !document.body.classList.contains('fx-paused');
      apply(next);
      try { localStorage.setItem(KEY, next ? '1' : '0'); } catch (_) {}
    });
  }
})();
</script>
HTML;
    }
}
