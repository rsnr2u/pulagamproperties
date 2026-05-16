<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run()
    {
        helper('setting');
        $data = [
            [
                'title'            => 'Terms & Conditions',
                'slug'             => 'terms-and-conditions',
                'content'          => '<h2>Introduction</h2><p>Welcome to {site_name}. By using our website, you agree to these terms and conditions. If you do not agree, please do not use the site.</p><h2>Use of Website</h2><p>Our website is for informational purposes only. You may view and print content for personal use, but you must not misuse the site or copy content for commercial purposes without our permission.</p><h2>Project Information Disclaimer</h2><p>All project details, including pricing, availability, and specifications, are subject to change without notice. We encourage users to verify all details independently before making any investment decisions.</p><h2>Enquiry & Communication</h2><p>By submitting an enquiry form, you agree to be contacted by our team via Phone, Email, or WhatsApp regarding our projects and services.</p><h2>Accuracy of Information</h2><p>While we strive to provide accurate information, we do not guarantee that all content on this website is complete or error-free.</p><h2>Limitation of Liability</h2><p>We are not responsible for any decisions made based on the information provided on this website. We shall not be liable for any losses or damages resulting from the use of our site.</p><h2>External Links</h2><p>Our website may contain links to third-party sites. We do not have control over these sites and are not responsible for their content or privacy practices.</p><h2>Changes to Terms</h2><p>We may update these terms at any time. Your continued use of the website means you accept the updated terms.</p><h2>Governing Law</h2><p>These terms are governed by the laws of our local jurisdiction. Any disputes will be handled in the local courts.</p><h2>Contact Information</h2><p>If you have questions about our Terms & Conditions, please contact us at {email} or {phone}.</p>',
                'meta_title'       => 'Terms & Conditions | ' . get_setting('site_name'),
                'meta_description' => 'Simple and clear terms and conditions for using our website.',
                'status'           => 'published',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
            [
                'title'            => 'Privacy Policy',
                'slug'             => 'privacy-policy',
                'content'          => '<h2>Introduction</h2><p>At {site_name}, we are committed to protecting your privacy. This policy explains how we collect and use your information when you visit our website.</p><h2>Information We Collect</h2><p>We collect information you provide through our forms (Contact Form, Enquiry Form, and Agent Registration), including:</p><ul><li>Name</li><li>Phone number</li><li>Email address</li><li>Message and requirements</li></ul><h2>How We Use Information</h2><p>We use your data to:</p><ul><li>Respond to your enquiries</li><li>Share project details and brochures</li><li>Contact you regarding real estate opportunities</li></ul><h2>Communication</h2><p>We may contact you via Phone, Email, or WhatsApp to provide the information you requested.</p><h2>Cookies & Tracking</h2><p>We use Google Analytics and basic website tracking to understand how visitors use our site and to improve our services.</p><h2>Third-party Services</h2><p>We use services from Google (for analytics and Maps) and WhatsApp to enhance your experience on our website.</p><h2>Data Protection</h2><p>We use reasonable methods to protect your personal information from unauthorized access.</p><h2>Data Sharing</h2><p>We do not sell your personal information to any third parties.</p><h2>Changes to Policy</h2><p>We may update this privacy policy at any time. Any changes will be posted on this page.</p><h2>Contact Information</h2><p>If you have any questions, you can reach us at {email} or {phone}.</p>',
                'meta_title'       => 'Privacy Policy | ' . get_setting('site_name'),
                'meta_description' => 'Simple and clear privacy policy explaining how we handle your data.',
                'status'           => 'published',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
            [
                'title'            => 'Disclaimer',
                'slug'             => 'disclaimer',
                'content'          => '<h2>General Disclaimer</h2><p>The information on this website is provided for general guidance and informational purposes only. While we try to keep the information accurate, we do not guarantee its completeness or reliability.</p><h2>Project Information Disclaimer</h2><p>All project details, including prices, availability, plot sizes, and layouts, are subject to change at any time without prior notice. Interested users and buyers are required to verify all details independently with our sales team before making any commitments.</p><h2>Images Disclaimer</h2><p>Images, floor plans, and 3D renderings shown on this website are for representational purposes only. They are intended to provide an idea of the project and may not reflect the actual finished project or specific units.</p><h2>Location Disclaimer</h2><p>Maps, distance markers, and location coordinates are approximate and are provided only for easy identification. Actual distances and travel times may vary.</p><h2>Third-party Disclaimer</h2><p>This website may contain links to third-party websites or services that are not controlled by {site_name}. We are not responsible for the content or reliability of any external sites.</p><h2>Limitation of Liability</h2><p>In no event shall {site_name} or its partners be liable for any losses, damages, or decisions made based on the information provided on this website.</p><h2>Updates</h2><p>The information on this website may be updated, removed, or changed at any time. We recommend checking back regularly for the most current information.</p><h2>Contact Information</h2><p>If you have any questions regarding this disclaimer, please contact us at {email} or {phone}.</p>',
                'meta_title'       => 'Disclaimer | ' . get_setting('site_name'),
                'meta_description' => 'Professional disclaimer regarding project information, images, and locations.',
                'status'           => 'published',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
            [
                'title'            => 'Refund & Cancellation Policy',
                'slug'             => 'refund-policy',
                'content'          => '
                <p class="text-muted small">Last updated: ' . date('d F Y') . '</p>
                <p>This Refund & Cancellation Policy outlines the terms applicable to any <strong>booking amount, token advance, or reservation fee</strong> paid towards projects marketed or developed by <strong>{site_name}</strong> (“Company”, “we”, “our”, “us”). By making a payment, you agree to the terms below.</p>

                <h2>1. Scope of This Policy</h2>
                <ul>
                    <li>This policy applies <strong>only to booking/advance payments</strong> made to reserve a plot/unit in our projects.</li>
                    <li>Final sale, registration, and payment schedules are governed by <strong>project-specific agreements</strong> shared separately at the time of booking.</li>
                </ul>

                <h2>2. Booking / Reservation</h2>
                <ul>
                    <li>A booking amount is collected to <strong>temporarily reserve</strong> a specific plot/unit, subject to <strong>availability and confirmation</strong>.</li>
                    <li>A booking is considered <strong>“confirmed”</strong> only after successful receipt of payment and internal confirmation by the Company.</li>
                    <li>The Company reserves the right to <strong>decline or cancel a booking</strong> in case of duplicate reservations, data errors, or non-availability.</li>
                </ul>

                <h2>3. Cooling-Off Period</h2>
                <p>A <strong>cooling-off period of up to 7 days</strong> from the date of booking may be offered (project-dependent). Cancellation requests within this period may be eligible for a higher refund percentage.</p>

                <h2>4. Cancellation Policy</h2>
                <p>Customers may request cancellation by submitting a written request via email to <strong>{email}</strong> or through our official channels.</p>
                <h3>Cancellation scenarios:</h3>
                <ol>
                    <li><strong>Before Confirmation:</strong> Generally fully refundable (minus gateway charges).</li>
                    <li><strong>Within Cooling-Off Period:</strong> Eligible for full or partial refund as per project terms.</li>
                    <li><strong>After Cooling-Off Period:</strong> Refund will be partial or not applicable.</li>
                    <li><strong>Post Agreement Stage:</strong> Cancellation may not be permitted or may involve significant deductions.</li>
                </ol>

                <h2>5. Refund Structure (Indicative)</h2>
                <div class="table-responsive">
                    <table class="table table-bordered small">
                        <thead class="table-light">
                            <tr><th>Stage</th><th>Refund Percentage</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Before Confirmation</td><td>100% refund (minus gateway charges)</td></tr>
                            <tr><td>Within Cooling-Off Period</td><td>Up to 100% or 95% (5% admin charges)</td></tr>
                            <tr><td>After Cooling-Off Period</td><td>70%–90% refund</td></tr>
                            <tr><td>After Agreement / Final Allotment</td><td>Non-refundable or as per agreement terms</td></tr>
                        </tbody>
                    </table>
                </div>

                <h2>6. Deductions & Charges</h2>
                <p>Refunds may be subject to administrative fees, payment gateway charges, non-recoverable taxes, and third-party service costs already incurred.</p>

                <h2>7. Refund Timeline</h2>
                <p>Approved refunds are processed within <strong>7–15 working days</strong> from the date of approval. The time taken to reflect depends on your bank.</p>

                <h2>8. Mode of Refund</h2>
                <p>Refunds will be issued via the <strong>original mode of payment</strong> wherever possible.</p>

                <h2>9. Non-Refundable Situations</h2>
                <p>Refunds may not be applicable after the permissible period, once registration process is initiated, or for special allocations already executed.</p>

                <h2>10. Changes to This Policy</h2>
                <p>The Company reserves the right to <strong>modify this policy at any time</strong> without prior notice.</p>

                <h2>11. Contact Us</h2>
                <p>For cancellations or refund queries:<br>
                <strong>Email:</strong> {email}<br>
                <strong>Phone:</strong> {phone}<br>
                <strong>Office Address:</strong> {address}</p>
                ',
                'meta_title'       => 'Refund & Cancellation Policy | ' . get_setting('site_name'),
                'meta_description' => 'Detailed policy regarding booking amounts, cancellations, and refund structures.',
                'status'           => 'published',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ],
        ];

        // Upsert logic
        foreach ($data as $page) {
            $existing = $this->db->table('pages')->where('slug', $page['slug'])->get()->getRow();
            if ($existing) {
                $this->db->table('pages')->where('id', $existing->id)->update($page);
            } else {
                $this->db->table('pages')->insert($page);
            }
        }
    }
}
