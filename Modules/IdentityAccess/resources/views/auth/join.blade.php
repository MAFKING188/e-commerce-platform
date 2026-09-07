@section('title', 'Join SmartShop | Shop or Sell')

<x-app-layout>
<div class="join-hero">
    <div class="join-hero-content">
        <span>CHOOSE YOUR PATH</span>
        <h1>Join SmartShop.</h1>
        <p>Whether you're here to discover curated pieces or sell your own creations — we've got a place for you.</p>
    </div>
</div>

<div class="join-cards">
    <div class="join-card">
        <div class="join-card-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
        <h2>Shop as a Member</h2>
        <p>Browse curated collections from verified artisans. Track orders, save favorites, and enjoy a seamless shopping experience.</p>
        <ul class="join-card-features">
            <li>Access to all products and collections</li>
            <li>Save items to your personal Archive</li>
            <li>Track orders and delivery status</li>
            <li>Write reviews and earn trust</li>
            <li>Instant access — no approval needed</li>
        </ul>
        <a href="{{ url('/signup?role=user') }}" class="btn btn-primary join-card-btn">Start Shopping</a>
    </div>

    <div class="join-card join-card--accent">
        <div class="join-card-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        </div>
        <h2>Sell as an Artisan</h2>
        <p>List your handcrafted products on SmartShop. Manage inventory, fulfill orders, and grow your brand with our tools.</p>
        <ul class="join-card-features">
            <li>Your own branded storefront page</li>
            <li>Inventory management dashboard</li>
            <li>Order fulfillment and tracking</li>
            <li>Earnings and payout tracking</li>
            <li>Reviewed before activation</li>
        </ul>
        <a href="{{ url('/signup?role=partner') }}" class="btn btn-accent join-card-btn">Apply to Sell</a>
    </div>
</div>

<div class="join-trust">
    <div class="join-trust-item">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <span>Secure Payments</span>
    </div>
    <div class="join-trust-item">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <span>Verified Artisans</span>
    </div>
    <div class="join-trust-item">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        <span>Guaranteed Delivery</span>
    </div>
    <div class="join-trust-item">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>24/7 Support</span>
    </div>
</div>

</x-app-layout>

<style>
.join-hero {
    text-align: center;
    padding: 3rem 0 2rem;
}
.join-hero-content span {
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    color: var(--brand-accent);
}
.join-hero h1 {
    font-size: 3rem;
    font-weight: 800;
    color: var(--text-900);
    margin: 0.5rem 0 1rem;
    letter-spacing: -0.03em;
}
.join-hero p {
    color: var(--text-600);
    font-size: 1.1rem;
    max-width: 520px;
    margin: 0 auto;
}
.join-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    max-width: 860px;
    margin: 2rem auto 3rem;
}
@media (max-width: 768px) {
    .join-cards { grid-template-columns: 1fr; }
    .join-hero h1 { font-size: 2.25rem; }
}
.join-card {
    background: var(--surface-100);
    border: 1px solid var(--border);
    border-radius: 1.5rem;
    padding: 2.5rem;
    text-align: left;
    transition: all 0.3s ease;
}
.join-card:hover {
    border-color: var(--brand-accent);
    box-shadow: var(--shadow-md);
    transform: translateY(-4px);
}
.join-card--accent {
    border-color: var(--brand-accent);
    background: var(--brand-accent-soft);
}
.join-card-icon {
    width: 56px;
    height: 56px;
    background: var(--brand-accent-soft);
    color: var(--brand-accent);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
}
.join-card--accent .join-card-icon {
    background: var(--brand-accent);
    color: white;
}
.join-card h2 {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-900);
    margin-bottom: 0.75rem;
}
.join-card p {
    color: var(--text-600);
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}
.join-card-features {
    list-style: none;
    padding: 0;
    margin: 0 0 2rem;
}
.join-card-features li {
    padding: 0.5rem 0;
    color: var(--text-600);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.join-card-features li::before {
    content: "✓";
    color: var(--brand-accent);
    font-weight: 800;
    font-size: 0.85rem;
}
.join-card-btn {
    width: 100%;
    text-align: center;
}
.join-trust {
    display: flex;
    justify-content: center;
    gap: 2.5rem;
    flex-wrap: wrap;
    padding: 2rem 0;
    border-top: 1px solid var(--border);
    max-width: 860px;
    margin: 0 auto;
}
.join-trust-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-400);
    font-size: 0.85rem;
    font-weight: 600;
}
.join-trust-item svg {
    color: var(--brand-accent);
}
</style>
