<x-public-layout
    title="Privacy Policy &amp; Requisition Terms — F+ CONSTRUCTION"
    description="Data handling, project inquiry confidentiality, and material order verification policy for F+ Construction (Dumangas, Iloilo)."
    :hide-dispatch="true"
>
<section class="gw-portal-section">
    <div class="gw-container" style="max-width:860px;">
        <div class="gw-portal-card" style="padding:40px;">
            <div class="gw-section-eyebrow" style="margin-bottom:12px;">
                <i class="fas fa-shield-alt" aria-hidden="true"></i> COMPLIANCE &amp; CONFIDENTIALITY
            </div>
            <h1 class="gw-chapter-title" style="margin-bottom:18px;">Privacy Policy &amp; Client Data Handling</h1>
            <p style="color:var(--gw-text-muted);line-height:1.75;margin-bottom:24px;">
                F+ CONSTRUCTION (&ldquo;Design · Build · Supply&rdquo;, operating out of Brgy. Ermita, Dumangas, Iloilo) collects only the contact coordinates, project site locations, and material requisition records needed to prepare engineering quotations, dispatch construction aggregates, and maintain Client Dossier records.
            </p>

            <h2 class="gw-chapter-subtitle" style="font-size:1.25rem;margin-bottom:10px;color:#fff;">1. Requisition &amp; Inquiry Records</h2>
            <p style="color:var(--gw-text-muted);line-height:1.75;margin-bottom:20px;">
                Details submitted through the Material Store checkout or Online Requisition &amp; Appointment dispatch form are routed strictly to our engineering coordination channel (<code>jcjamesula@gmail.com</code>) and authenticated staff inside the Operations Console.
            </p>

            <h2 class="gw-chapter-subtitle" style="font-size:1.25rem;margin-bottom:10px;color:#fff;">2. Account Security &amp; Access Roles</h2>
            <p style="color:var(--gw-text-muted);line-height:1.75;margin-bottom:28px;">
                Client, Staff, and Administrator accounts are protected with encrypted password hashing, role-based middleware, and active session controls. You may update your site delivery profile or request record updates anytime inside your Client Portal.
            </p>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <a href="{{ route('home') }}" class="gw-btn-amber">
                    <i class="fas fa-home" aria-hidden="true"></i>
                    <span>Return to Home</span>
                </a>
                <a href="{{ route('portal') }}" class="gw-btn-ghost">
                    <i class="fas fa-user-circle" aria-hidden="true"></i>
                    <span>Client Portal</span>
                </a>
            </div>
        </div>
    </div>
</section>
</x-public-layout>
