<?php 
require_once 'includes/header.php'; 

$notification = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = clean($_POST['name']);
    $sender_email = clean($_POST['email']);
    $sender_message = clean($_POST['message']);

    if (!empty($sender_name) && !empty($sender_email) && !empty($sender_message)) {
        if (filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
            // Log message details to a file for tracking
            $log_entry = "[" . date('Y-m-d H:i:s') . "] From: $sender_name ($sender_email) - Msg: $sender_message\n";
            file_put_contents('contact_inquiries.log', $log_entry, FILE_APPEND);
            
            $notification = "<div style='background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;'>Your inquiry has been logged securely. Our concierge team will reach out shortly.</div>";
        } else {
            $notification = "<div style='background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;'>Please provide a valid email structure.</div>";
        }
    } else {
        $notification = "<div style='background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;'>All input fields are required.</div>";
    }
}
?>
<style>
    /* Add this button styling */
    .btn {
        display: block;
        width: 100%;
        padding: 0.8rem;
        background: var(--royal-dark); /* Using your defined root variable */
        color: white;
        border: none;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn:hover {
        background: var(--heritage-gold); /* Using your defined root variable */
        box-shadow: 0 4px 10px rgba(179, 143, 77, 0.3);
    }
</style>

<main style="max-width: 1000px; margin: 4rem auto; padding: 0 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem;">
    <div>
        <h2 style="font-size: 2rem; font-weight: 400; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 1rem;">
            Connect With Us
        </h2>
        <div style="width: 40px; height: 2px; background: var(--heritage-gold); margin-bottom: 2rem;"></div>
        <p style="color: #64748b; line-height: 1.7; margin-bottom: 2rem;">
            Whether you need assistance tracking a parcel or scheduling a private viewing, our team is available to assist you.
        </p>
        
        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            <i class="fa fa-map-marker-alt" style="color: var(--heritage-gold); font-size: 1.2rem;"></i>
            <span>Butwal, Rupandehi Nepal</span>
        </div>
        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            <i class="fa fa-envelope" style="color: var(--heritage-gold); font-size: 1.2rem;"></i>
            <span>trendycart@gmail.com</span>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <i class="fa fa-phone" style="color: var(--heritage-gold); font-size: 1.2rem;"></i>
            <span>+977-9787874562</span>
        </div>
    </div>

    <div style="background: white; padding: 2.5rem; border: 1px solid var(--border-soft);">
        <?php echo $notification; ?>
        <form action="contact.php" method="POST">
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Your Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-soft); background: var(--silk-cream); outline: none;">
            </div>
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-soft); background: var(--silk-cream); outline: none;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.4rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Inquiry Message</label>
                <textarea name="message" rows="5" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-soft); background: var(--silk-cream); outline: none; resize: none;"></textarea>
            </div>
            <button type="submit" class="btn">Transmit Message</button>
        </form>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>