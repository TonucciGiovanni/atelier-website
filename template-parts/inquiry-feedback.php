<?php
$is_contact = ($args['kind'] ?? 'project') === 'contact';
$inquiry_status = isset($_GET['inquiry'])
    ? sanitize_key(wp_unslash($_GET['inquiry']))
    : '';

$clean_project_url = remove_query_arg('inquiry');
?>

<?php if ($inquiry_status === 'success'): ?>
    <div class="inquiry-modal-backdrop" data-inquiry-modal>
        <section
            class="inquiry-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="inquiry-modal-title"
            aria-describedby="inquiry-modal-description"
            tabindex="-1"
        >
            <a
                class="inquiry-modal-close"
                href="<?php echo esc_url($clean_project_url); ?>"
                data-inquiry-close
                aria-label="Close confirmation"
            >
                ×
            </a>

            <div class="inquiry-modal-icon" aria-hidden="true">
                ✓
            </div>

            <p class="eyebrow"><?php echo $is_contact ? 'Enquiry received' : 'Project brief received'; ?></p>

            <h2 id="inquiry-modal-title">
                <?php echo $is_contact ? 'Your message is with us.' : 'Your project is now on our table.'; ?>
            </h2>

            <p id="inquiry-modal-description">
                <?php echo $is_contact ? 'Thank you. We have received your message and will follow up using the contact details you provided.' : 'Thank you. We have received your project details and will review the scope before following up using the contact information you provided.'; ?>
            </p>

            <p class="inquiry-modal-next">
                While we review your message, you can explore selected work or continue looking through this page.
            </p>

            <div class="button-row">
                <a
                    class="button primary"
                    href="<?php echo esc_url(atelier_page_url('work')); ?>"
                >
                    Explore our work
                </a>

                <a
                    class="button secondary"
                    href="<?php echo esc_url($clean_project_url); ?>"
                    data-inquiry-close
                >
                    Stay on this page
                </a>
            </div>
        </section>
    </div>
<?php elseif ($inquiry_status === 'invalid'): ?>
    <div class="notice error" role="alert" aria-live="assertive">
        Please provide your name, a valid email address, consent to be
        contacted, and a message of at least 20 characters.
    </div>

<?php elseif ($inquiry_status === 'rate_limited'): ?>
    <div class="notice error" role="alert" aria-live="assertive">
        We received a recent submission from this connection. Please wait
        one minute before sending another enquiry.
    </div>

<?php elseif ($inquiry_status !== ''): ?>
    <div class="notice error" role="alert" aria-live="assertive">
        We could not save your enquiry. Please check the required fields
        and try again.
    </div>
<?php endif; ?>
