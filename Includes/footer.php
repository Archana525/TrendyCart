<style>
    :root {
        --royal-dark: #1a1510;
        --heritage-gold: #b38f4d;
        --border-soft: #ebdcc5;
        --text-muted: #a0aec0;
    }

    .footer {
        background: var(--royal-dark);
        color: #f7fafc;
        padding: 4rem 0 2rem 0;
        margin-top: 5rem;
        font-family: 'sans-serif';
        border-top: 3px solid var(--heritage-gold);
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 3rem;
    }

    .footer h3 {
        color: var(--heritage-gold);
        font-family: 'Georgia', serif;
        font-size: 1.3rem;
        font-weight: 400;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 0;
        margin-bottom: 1.5rem;
    }

    .footer p {
        color: #cbd5e1;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0 0 0.8rem 0;
    }

    .footer i {
        margin-right: 8px;
        color: var(--heritage-gold);
    }

    .social-icons {
        display: flex;
        gap: 1.2rem;
        margin-top: 1rem;
    }

    .social-icons a {
        color: #cbd5e1;
        font-size: 1.3rem;
        transition: color 0.3s ease, transform 0.3s ease;
        display: inline-block;
    }

    .social-icons a:hover {
        color: var(--heritage-gold);
        transform: translateY(-3px);
    }

    .footer-bottom {
        max-width: 1200px;
        margin: 3rem auto 0 auto;
        padding: 1.5rem 1.5rem 0 1.5rem;
        border-top: 1px solid #2d241c;
        text-align: center;
        font-size: 0.85rem;
        color: #718096;
        letter-spacing: 0.5px;
    }
</style>

<footer class="footer">
    <div class="footer-container">
        <div>
            <h3>TrendyCart</h3>
            <p>Your premium marketplace destination for finest traditional jewelry, accessories, and artisanal luxury statements.</p>
        </div>
        <div>
            <h3>Contact Desk</h3>
            <p><i class="fa fa-envelope"></i> contact@trendycraft.com</p>
            <p><i class="fa fa-phone"></i> +1 (234) 567-890</p>
        </div>
        <div>
            <h3>Connect With Us</h3>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">&copy; 2026 TrendyCraft Luxury Boutique. Created for College Project Evaluation.</div>
</footer>

<script src="js/script.js"></script>
</body>
</html>