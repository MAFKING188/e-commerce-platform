@section('title', 'Support | SmartShop')

<x-app-layout>

<div class="contact-layout">
    <div class="contact-info">
        <h1>Connect <br>With Us.</h1>
        <p>Our dedicated support team is here to assist you with any inquiries or tailored consultations regarding our archive.</p>

        <div class="contact-methods">
            <div class="method-item">
                <h4>General Inquiries</h4>
                <p>support@smartshop-luwi.tech</p>
            </div>
            <div class="method-item">
                <h4>Client Support</h4>
                <p>+212 (0) 6 24 54 84 29</p>
            </div>
            <div class="method-item">
                <h4>Response Time</h4>
                <p>Within 24 hours on business days</p>
            </div>
        </div>
    </div>

    <div class="contact-form-box">
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            @if (session('success'))
                <p class="form-success">{{ session('success') }}</p>
            @endif
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="first_name">First Name</label>
                    <input id="first_name" type="text" name="first_name" class="auth-input" placeholder="e.g. Jane" value="{{ old('first_name') }}" required>
                    @error('first_name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="last_name">Last Name</label>
                    <input id="last_name" type="text" name="last_name" class="auth-input" placeholder="e.g. Doe" value="{{ old('last_name') }}" required>
                    @error('last_name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group full-width">
                    <label class="form-label" for="email">Email Address</label>
                    <input id="email" type="email" name="email" class="auth-input" placeholder="jane@example.com" value="{{ old('email') }}" required>
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group full-width">
                    <label class="form-label" for="message">Support Inquiry</label>
                    <textarea id="message" name="message" class="auth-input no-resize" rows="5" placeholder="How can we assist you today?" required>{{ old('message') }}</textarea>
                    @error('message') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary contact-submit-btn">
                Submit Inquiry
            </button>
        </form>
    </div>
</div>

<section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <div class="faq-grid">
        <div class="faq-item">
            <h4>How do I track my order?</h4>
            <p>Once your order ships, you'll receive a tracking link via email. You can also view order status in your account dashboard under Order History.</p>
        </div>
        <div class="faq-item">
            <h4>What is your return policy?</h4>
            <p>We offer a 30-day return guarantee. If your piece doesn't match the description, contact us for a full refund or replacement.</p>
        </div>
        <div class="faq-item">
            <h4>How do I become a seller on SmartShop?</h4>
            <p>Visit our <a href="{{ route('join') }}">Join page</a> and select "Apply to Sell." Your account will be reviewed before activation.</p>
        </div>
        <div class="faq-item">
            <h4>What payment methods do you accept?</h4>
            <p>We accept PayPal and direct bank transfers. All payments are processed securely.</p>
        </div>
        <div class="faq-item">
            <h4>How long does shipping take?</h4>
            <p>Most orders ship within 2-5 business days. Delivery times vary by location, typically 5-14 business days.</p>
        </div>
        <div class="faq-item">
            <h4>Can I contact a seller directly?</h4>
            <p>Yes! Each product page shows the artisan's name. You can visit their storefront or reach out through our support team.</p>
        </div>
    </div>
</section>

</x-app-layout>