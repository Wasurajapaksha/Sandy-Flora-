<?php
// about.php
require_once 'includes/header.php';
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto; text-align: center;">
    <h1 class="section-title">About Sandy Flora</h1>

    <div style="display: flex; flex-direction: column; gap: 3rem; margin-top: 3rem;">
        <div
            style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); text-align: left;">
            <h2 style="color: var(--color-rose-gold);">Our Story</h2>
            <p style="margin-bottom: 1rem; font-size: 1.1rem; line-height: 1.8;">Sandy Flora began with a passion for
                bringing the freshest and most vibrant blooms to the heart of Welimada Boralanda. We believe that every
                flower tells a story and every arrangement creates a memory.</p>
            <p style="font-size: 1.1rem; line-height: 1.8;">From our carefully curated wedding bouquets to our cheerful
                birthday selections, we source only the finest quality flowers. Our team is dedicated to providing
                personalized service, ensuring that your floral gifts are as unique as the people receiving them.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div
                style="background: var(--color-light-pink); padding: 2rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); transition: transform 0.3s; color: var(--color-dark);">
                <i class="fa-solid fa-heart"
                    style="font-size: 2.5rem; color: var(--color-rose-gold); margin-bottom: 1rem;"></i>
                <h3>Made with Love</h3>
                <p>Each bouquet is beautifully and thoughtfully arranged by our expert florists.</p>
            </div>
            <div
                style="background: #fdfbfb; padding: 2rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); transition: transform 0.3s; border: 1px solid var(--color-rose-gold);">
                <i class="fa-solid fa-leaf"
                    style="font-size: 2.5rem; color: var(--color-dark); margin-bottom: 1rem;"></i>
                <h3>Premium Quality</h3>
                <p>We source only the finest and highest quality flowers for all occasions.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>