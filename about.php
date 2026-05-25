<?php 
// 1. Load the header layout (Your fixed, leak-free navigation bar)
require_once 'includes/header.php'; 
?>

<style>
    :root {
        --royal-dark: #1a1510;
        --heritage-gold: #b38f4d;
        --border-soft: #ebdcc5;
        --bg-warm: #faf7f2;
    }

    body {
        background-color: var(--bg-warm);
        font-family: 'Georgia', serif;
        margin: 0;
        color: var(--royal-dark);
    }

    .about-main {
        max-width: 900px; 
        margin: 4rem auto; 
        padding: 0 1.5rem; 
        text-align: center;
    }

    .gold-divider {
        width: 60px; 
        height: 2px; 
        background: var(--heritage-gold); 
        margin: 0 auto 3rem;
    }

    .story-text {
        margin-bottom: 3rem; 
        line-height: 1.8; 
        font-size: 1.1rem; 
        color: #4a4035; 
        text-align: justify;
    }

    /* Core grid alignment mechanics */
    .feature-grid {
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
        gap: 2rem; 
        margin-top: 4rem;
    }

    .feature-card {
        background: white; 
        padding: 2.5rem 2rem; 
        border: 1px solid var(--border-soft);
        box-shadow: 0 5px 15px rgba(0,0,0,0.01);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(179,143,77,0.1);
    }
</style>

<main class="about-main">
    <h1 style="font-size: 2.8rem; font-weight: 400; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 1rem; color: var(--royal-dark);">
        TrendyCraft
    </h1>
    <div class="gold-divider"></div>
    
    <div class="story-text">
        <p style="margin-bottom: 1.5rem;">
            Founded with a vision to preserve and elevate traditional design, <strong>TrendyCraft</strong> curated an exquisite sanctuary for timeless luxury. We bridge heritage artistry with modern curation, sourcing directly from exceptional craftsmen who pour generations of precision into every creation.
        </p>
        <p>
            Our statement jewelry and luxury accents are more than mere accessories—they represent personal tapestries, milestones, and expressions of cultural pride. We commit strictly to authentic materials, ethical sourcing, and uncompromising execution across our entire treasury.
        </p>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <i class="fa fa-gem" style="font-size: 2rem; color: var(--heritage-gold); margin-bottom: 1.2rem;"></i>
            <h3 style="margin-bottom: 0.7rem; font-weight: 500; font-family: sans-serif; letter-spacing: 0.5px; font-size: 1.2rem;">Flawless Purity</h3>
            <p style="font-size: 0.9rem; color: #64748b; font-family: sans-serif; line-height: 1.5; margin: 0;">Rigorous screening to verify the structural grade of every premium asset.</p>
        </div>
        <div class="feature-card">
            <i class="fa-solid fa-hands-holding-child" style="font-size: 2rem; color: var(--heritage-gold); margin-bottom: 1.2rem;"></i>
            <h3 style="margin-bottom: 0.7rem; font-weight: 500; font-family: sans-serif; letter-spacing: 0.5px; font-size: 1.2rem;">Honest Artistry</h3>
            <p style="font-size: 0.9rem; color: #64748b; font-family: sans-serif; line-height: 1.5; margin: 0;">Direct financial backing for global heritage clusters and traditional creators.</p>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>