<?php
if (!defined('ABSPATH')) { exit; }

function atelier_policy_sections(string $kind): array {
    if ($kind === 'privacy') {
        return [
            'Information you choose to share' => 'Our enquiry forms ask for your name, email address, message and, where relevant, business details, telephone number and project preferences. The project planner may include your selected currency, scope and indicative estimate. We also record your consent and the time you gave it.',
            'How we use it' => 'We use this information to respond to your enquiry, understand your requirements and discuss a potential project. Enquiries are stored in our private website administration area, and a notification is sent to the studio so we can follow up. Please do not include passwords or sensitive personal information in your message.',
            'Site operation and security' => 'The website uses basic safeguards to reduce unwanted submissions, including a temporary rate-limit record derived from connection information. Your web browser can remember planner preferences on your device. See our Cookies page for information about browser storage.',
            'Service providers' => 'Hosting, website maintenance and email delivery may involve service providers that process information necessary to operate the website and respond to you. Access to enquiry records is restricted to authorised people.',
            'Retention and your choices' => 'We aim to keep enquiry information only for as long as needed to handle the enquiry, manage any resulting project and meet applicable obligations. You can contact us to ask about your information, request a correction or discuss deletion and other applicable rights.',
            'Contact us' => 'For questions about how your information is handled, use the Contact page and let us know that your message concerns privacy.',
        ];
    }
    if ($kind === 'cookies') {
        return [
            'Project Planner preferences' => 'The Project Planner uses local browser storage to remember your chosen currency, project type, page range and add-ons. These preferences help keep your estimate consistent when you move between pages. They are stored on your device rather than being sent to us until you submit a project brief.',
            'Website functionality' => 'WordPress may use essential cookies for features such as signing in to the website administration area. The website also includes basic form safeguards to help it function reliably.',
            'Other services' => 'The theme loads fonts from Google Fonts to display the website. Such requests can involve technical connection information. The theme does not itself include an advertising or analytics tracker. If we introduce other optional technologies, we will update the information we provide about them.',
            'Manage your choices' => 'You can clear or block cookies and local storage through your browser settings. Blocking storage may mean that your planner preferences are not retained between visits, although you can still use the planner.',
        ];
    }
    return [
        'Using this website' => 'This website introduces Atelïer and provides information about our services, work and project process. The information is intended to help you decide whether to start a conversation.',
        'Estimates and quotations' => 'The Project Planner shows indicative planning ranges. They are not fixed quotations or a commitment to deliver a specific scope, and displayed currency conversions are approximate. A final quotation and delivery arrangement will follow a review of the requirements.',
        'Working together' => 'A project begins only after we agree on its scope, responsibilities, price and timeline. The details of any engagement, payment, deliverables, intellectual property and support will be set out in the relevant project agreement.',
        'Portfolio and website content' => 'Portfolio entries are described according to their real status. Studio concepts and independent work are not presented as commissioned client projects. Confidential contributions do not disclose protected client information. Please obtain permission before reusing protected content or imagery.',
        'Questions' => 'If you have a question about these terms or a potential project, use the Contact page to get in touch.',
    ];
}
