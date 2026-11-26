@php
    $homeUrl = route('home');
    $shopUrl = route('shop.index');
@endphp

<x-public-layout
    title="404 Blueprint Not Found — F+ CONSTRUCTION"
    description="The requested page or architectural blueprint could not be found on F+ Construction. Return to our Iloilo construction portal or browse our material catalog."
    body-class="error404"
>
<main class="gw-section gw-grid-bg" style="min-height:68vh;display:flex;align-items:center;">
  <div class="gw-container">
    <div style="max-width:680px;margin:0 auto;padding:48px 36px;border-radius:var(--gw-radius-lg);background:var(--gw-bg-card);border:1px solid var(--gw-border-strong);box-shadow:var(--gw-shadow-lg);text-align:center;">
      <div class="gw-eyebrow-pill" style="margin-bottom:14px;">
        <i class="fas fa-compass-drafting" aria-hidden="true"></i>
        <span>STATUS 404 · COORDINATE NOT FOUND</span>
      </div>

      <div style="font-family:var(--gw-font-display);font-size:clamp(4.5rem, 11vw, 7.5rem);font-weight:800;line-height:0.95;color:var(--gw-amber);letter-spacing:-0.04em;margin:8px 0 16px;">
        404
      </div>

      <h1 style="font-family:var(--gw-font-display);font-size:clamp(1.5rem, 3vw, 2.1rem);font-weight:800;color:#ffffff;margin:0 0 14px;">
        Blueprint or Page Not Found
      </h1>

      <p style="color:var(--gw-text-muted);font-size:15.5px;line-height:1.65;margin:0 auto 30px;max-width:480px;">
        The page you requested has been moved, archived, or does not exist at these coordinates. Return to our Iloilo construction headquarters or browse our material catalog.
      </p>

      <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ $homeUrl }}" class="gw-btn-amber">
          <i class="fas fa-house" aria-hidden="true"></i>
          <span>Return to Homepage</span>
        </a>
        <a href="{{ $shopUrl }}" class="gw-btn-ghost">
          <i class="fas fa-cubes" aria-hidden="true"></i>
          <span>Open Supply Storefront</span>
        </a>
        <a href="tel:+639087827867" class="gw-btn-ghost" data-copy="0908 782 7867">
          <i class="fas fa-phone-alt" aria-hidden="true"></i>
          <span>Call 0908 782 7867</span>
        </a>
      </div>
    </div>
  </div>
</main>
</x-public-layout>
