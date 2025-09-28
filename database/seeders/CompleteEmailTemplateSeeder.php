<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class CompleteEmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Installing complete email template system in English...');

        $installed = 0;
        $updated = 0;

        foreach ($this->getEmailTemplates() as $key => $templateData) {
            $existing = EmailTemplate::where('key', $key)->where('language', 'en')->first();

            if ($existing) {
                $existing->update([
                    'name' => $templateData['name'],
                    'description' => $templateData['description'],
                    'category' => $templateData['category'],
                    'subject' => $templateData['subject'],
                    'html_content' => $templateData['html_content'],
                    'text_content' => $templateData['text_content'],
                    'variables' => $templateData['variables'],
                    'sort_order' => $templateData['sort_order']
                ]);
                $updated++;
            } else {
                EmailTemplate::create([
                    'key' => $key,
                    'name' => $templateData['name'],
                    'description' => $templateData['description'],
                    'category' => $templateData['category'],
                    'subject' => $templateData['subject'],
                    'html_content' => $templateData['html_content'],
                    'text_content' => $templateData['text_content'],
                    'variables' => $templateData['variables'],
                    'is_system' => true,
                    'is_active' => true,
                    'language' => 'en',
                    'sort_order' => $templateData['sort_order']
                ]);
                $installed++;
            }
        }

        $this->command->info("✅ Email templates in English - Installed: {$installed}, Updated: {$updated}");
    }

    /**
     * Get all email templates with complete HTML and text content
     */
    protected function getEmailTemplates(): array
    {
        return [
            // ===== ORDER TEMPLATES =====
            'order.new' => [
                'name' => 'New Order Received',
                'description' => 'Notification sent when a new order is received',
                'category' => 'orders',
                'subject' => 'New Order #{order_number} - {site_name}',
                'variables' => ['order_number', 'total_amount', 'customer_name', 'restaurant_name', 'order_items', 'delivery_address', 'payment_method'],
                'sort_order' => 10,
                'html_content' => $this->getOrderNewHtml(),
                'text_content' => $this->getOrderNewText()
            ],
            'order.approved' => [
                'name' => 'Order Approved',
                'description' => 'Notification sent when an order is approved by restaurant',
                'category' => 'orders',
                'subject' => 'Your order #{order_number} has been approved!',
                'variables' => ['order_number', 'customer_name', 'restaurant_name', 'estimated_time', 'total_amount'],
                'sort_order' => 20,
                'html_content' => $this->getOrderApprovedHtml(),
                'text_content' => $this->getOrderApprovedText()
            ],
            'order.status' => [
                'name' => 'Order Status Update',
                'description' => 'Notification sent when order status changes',
                'category' => 'orders',
                'subject' => 'Update on your order #{order_number}',
                'variables' => ['order_number', 'customer_name', 'restaurant_name', 'status', 'status_message'],
                'sort_order' => 30,
                'html_content' => $this->getOrderStatusHtml(),
                'text_content' => $this->getOrderStatusText()
            ],
            'order.cancelled' => [
                'name' => 'Order Cancelled',
                'description' => 'Notification sent when an order is cancelled',
                'category' => 'orders',
                'subject' => 'Your order #{order_number} has been cancelled',
                'variables' => ['order_number', 'customer_name', 'restaurant_name', 'cancel_reason', 'refund_info'],
                'sort_order' => 40,
                'html_content' => $this->getOrderCancelledHtml(),
                'text_content' => $this->getOrderCancelledText()
            ],
            'order.completed' => [
                'name' => 'Order Completed',
                'description' => 'Notification sent when an order is completed/delivered',
                'category' => 'orders',
                'subject' => 'Your order #{order_number} has been delivered!',
                'variables' => ['order_number', 'customer_name', 'restaurant_name', 'delivery_time', 'rating_link'],
                'sort_order' => 50,
                'html_content' => $this->getOrderCompletedHtml(),
                'text_content' => $this->getOrderCompletedText()
            ],

            // ===== USER TEMPLATES =====
            'user.registered' => [
                'name' => 'User Registration Welcome',
                'description' => 'Welcome email sent to new users',
                'category' => 'users',
                'subject' => 'Welcome to {site_name}!',
                'variables' => ['user_name', 'user_email', 'user_role', 'login_url', 'dashboard_url'],
                'sort_order' => 10,
                'html_content' => $this->getUserRegisteredHtml(),
                'text_content' => $this->getUserRegisteredText()
            ],
            'user.verified' => [
                'name' => 'Email Verified',
                'description' => 'Notification sent when email is verified',
                'category' => 'users',
                'subject' => 'Your account has been verified',
                'variables' => ['user_name', 'dashboard_url', 'login_url'],
                'sort_order' => 20,
                'html_content' => $this->getUserVerifiedHtml(),
                'text_content' => $this->getUserVerifiedText()
            ],
            'user.suspended' => [
                'name' => 'User Account Suspended',
                'description' => 'Notification sent when user account is suspended',
                'category' => 'users',
                'subject' => 'Your account has been suspended',
                'variables' => ['user_name', 'suspension_reason', 'contact_email'],
                'sort_order' => 30,
                'html_content' => $this->getUserSuspendedHtml(),
                'text_content' => $this->getUserSuspendedText()
            ],

            // ===== RESTAURANT TEMPLATES =====
            'restaurant.registered' => [
                'name' => 'Restaurant Registration',
                'description' => 'Welcome email sent when restaurant registers',
                'category' => 'restaurants',
                'subject' => 'Welcome to {site_name} - Restaurant Registration Successful!',
                'variables' => ['restaurant_name', 'owner_name', 'dashboard_url', 'login_url'],
                'sort_order' => 5,
                'html_content' => $this->getRestaurantRegisteredHtml(),
                'text_content' => $this->getRestaurantRegisteredText()
            ],
            'restaurant.approved' => [
                'name' => 'Restaurant Approved',
                'description' => 'Notification sent when restaurant is approved',
                'category' => 'restaurants',
                'subject' => 'Your restaurant has been approved!',
                'variables' => ['restaurant_name', 'owner_name', 'dashboard_url', 'login_url'],
                'sort_order' => 10,
                'html_content' => $this->getRestaurantApprovedHtml(),
                'text_content' => $this->getRestaurantApprovedText()
            ],
            'restaurant.rejected' => [
                'name' => 'Restaurant Rejected',
                'description' => 'Notification sent when restaurant application is rejected',
                'category' => 'restaurants',
                'subject' => 'Restaurant application status',
                'variables' => ['restaurant_name', 'owner_name', 'rejection_reason', 'reapply_url'],
                'sort_order' => 20,
                'html_content' => $this->getRestaurantRejectedHtml(),
                'text_content' => $this->getRestaurantRejectedText()
            ],
            'restaurant.suspended' => [
                'name' => 'Restaurant Suspended',
                'description' => 'Notification sent when restaurant is suspended',
                'category' => 'restaurants',
                'subject' => 'Your restaurant has been suspended',
                'variables' => ['restaurant_name', 'owner_name', 'suspension_reason', 'appeal_url'],
                'sort_order' => 30,
                'html_content' => $this->getRestaurantSuspendedHtml(),
                'text_content' => $this->getRestaurantSuspendedText()
            ],

            // ===== SYSTEM TEMPLATES =====
            'system.test' => [
                'name' => 'System Test Email',
                'description' => 'Test email template for system verification',
                'category' => 'system',
                'subject' => 'Test Email - {site_name}',
                'variables' => ['admin_name', 'test_time', 'current_date'],
                'sort_order' => 10,
                'html_content' => $this->getSystemTestHtml(),
                'text_content' => $this->getSystemTestText()
            ]
        ];
    }

    // ===== ORDER EMAIL CONTENT =====
    protected function getOrderNewHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order Received</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .order-details { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .order-details ul { list-style: none; padding: 0; margin: 0; }
        .order-details li { padding: 8px 0; border-bottom: 1px solid #eee; }
        .order-details li:last-child { border-bottom: none; }
        .order-details strong { color: #8cc63f; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛒 New Order Received!</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <h2>Hello {restaurant_name}!</h2>
            <p>Great news! You have received a new order. Please review the details below and start preparing this delicious order.</p>
            
            <div class="order-details">
                <h3>📋 Order Details</h3>
                <ul>
                    <li><strong>Order Number:</strong> #{order_number}</li>
                    <li><strong>Customer:</strong> {customer_name}</li>
                    <li><strong>Total Amount:</strong> {total_amount}</li>
                    <li><strong>Items Ordered:</strong> {order_items}</li>
                    <li><strong>Delivery Address:</strong> {delivery_address}</li>
                    <li><strong>Payment Method:</strong> {payment_method}</li>
                </ul>
            </div>
            
            <p>⏰ <strong>Action Required:</strong> Please log into your restaurant dashboard to accept this order and provide an estimated preparation time.</p>
            
            <div style="text-align: center;">
                <a href="{dashboard_url}" class="button">View Order in Dashboard</a>
            </div>
            
            <p><strong>Important:</strong> Quick order acceptance leads to better customer satisfaction and higher ratings!</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Need help? Contact us at <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getOrderNewText(): string
    {
        return '🛒 NEW ORDER RECEIVED!

Hello {restaurant_name}!

Great news! You have received a new order. Please review the details below:

📋 ORDER DETAILS:
- Order Number: #{order_number}
- Customer: {customer_name}
- Total Amount: {total_amount}
- Items Ordered: {order_items}
- Delivery Address: {delivery_address}
- Payment Method: {payment_method}

⏰ ACTION REQUIRED: Please log into your restaurant dashboard to accept this order and provide an estimated preparation time.

Dashboard: {dashboard_url}

Important: Quick order acceptance leads to better customer satisfaction and higher ratings!

---
EatzHub™ - Food Delivery Platform
Need help? Contact us at {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getOrderApprovedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .success-box { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .info-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Order Approved!</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <h2>Hello {customer_name}!</h2>
            
            <div class="success-box">
                <h3>🎉 Great News!</h3>
                <p>Your order #{order_number} from <strong>{restaurant_name}</strong> has been approved and is now being prepared!</p>
            </div>
            
            <div class="info-box">
                <h3>📋 Order Summary</h3>
                <p><strong>Order Number:</strong> #{order_number}</p>
                <p><strong>Restaurant:</strong> {restaurant_name}</p>
                <p><strong>Total Amount:</strong> {total_amount}</p>
                <p><strong>Estimated Preparation Time:</strong> {estimated_time}</p>
            </div>
            
            <p>🚀 Your delicious meal is being carefully prepared by our partner restaurant. You will receive another notification when your order is ready for delivery.</p>
            
            <div style="text-align: center;">
                <a href="{dashboard_url}" class="button">Track Your Order</a>
            </div>
            
            <p><strong>💡 Pro Tip:</strong> You can track your order status in real-time through your customer dashboard!</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Questions? Contact us at <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getOrderApprovedText(): string
    {
        return '✅ ORDER APPROVED!

Hello {customer_name}!

🎉 Great News!
Your order #{order_number} from {restaurant_name} has been approved and is now being prepared!

📋 ORDER SUMMARY:
- Order Number: #{order_number}
- Restaurant: {restaurant_name}
- Total Amount: {total_amount}
- Estimated Preparation Time: {estimated_time}

🚀 Your delicious meal is being carefully prepared by our partner restaurant. You will receive another notification when your order is ready for delivery.

Track your order: {dashboard_url}

💡 Pro Tip: You can track your order status in real-time through your customer dashboard!

---
EatzHub™ - Food Delivery Platform
Questions? Contact us at {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getOrderStatusHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Update</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .status-box { background-color: #e3f2fd; border: 1px solid #81c784; color: #1b5e20; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📱 Order Status Update</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <h2>Hello {customer_name}!</h2>
            <p>We have an update on your order from <strong>{restaurant_name}</strong>.</p>
            
            <div class="status-box">
                <h3>📋 Order #{order_number}</h3>
                <h4>Current Status: <strong>{status}</strong></h4>
                <p>{status_message}</p>
            </div>
            
            <p>Stay tuned for more updates as your order progresses through our system!</p>
            
            <div style="text-align: center;">
                <a href="{dashboard_url}" class="button">View Full Order Details</a>
            </div>
            
            <p><em>We will continue to keep you informed about your order status.</em></p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Questions? Contact us at <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getOrderStatusText(): string
    {
        return '📱 ORDER STATUS UPDATE

Hello {customer_name}!

We have an update on your order from {restaurant_name}.

📋 ORDER #{order_number}
Current Status: {status}
{status_message}

Stay tuned for more updates as your order progresses through our system!

View full order details: {dashboard_url}

We will continue to keep you informed about your order status.

---
EatzHub™ - Food Delivery Platform
Questions? Contact us at {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getOrderCancelledHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Cancelled</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .warning-box { background-color: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .info-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>❌ Order Cancelled</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <h2>Hello {customer_name},</h2>
            
            <div class="warning-box">
                <h3>😔 We\'re Sorry</h3>
                <p>Unfortunately, your order #{order_number} from <strong>{restaurant_name}</strong> has been cancelled.</p>
            </div>
            
            <div class="info-box">
                <h3>📋 Cancellation Details</h3>
                <p><strong>Order Number:</strong> #{order_number}</p>
                <p><strong>Restaurant:</strong> {restaurant_name}</p>
                <p><strong>Reason:</strong> {cancel_reason}</p>
                <p><strong>Refund Information:</strong> {refund_info}</p>
            </div>
            
            <p>We sincerely apologize for this inconvenience. Our team is working to ensure this doesn\'t happen again.</p>
            
            <div style="text-align: center;">
                <a href="{site_url}" class="button">Browse Other Restaurants</a>
            </div>
            
            <p><strong>💡 What\'s Next?</strong> Explore our other amazing restaurants and find something else you\'ll love!</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Need assistance? Contact us at <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getOrderCancelledText(): string
    {
        return '❌ ORDER CANCELLED

Hello {customer_name},

😔 We\'re Sorry
Unfortunately, your order #{order_number} from {restaurant_name} has been cancelled.

📋 CANCELLATION DETAILS:
- Order Number: #{order_number}
- Restaurant: {restaurant_name}
- Reason: {cancel_reason}
- Refund Information: {refund_info}

We sincerely apologize for this inconvenience. Our team is working to ensure this doesn\'t happen again.

Browse other restaurants: {site_url}

💡 What\'s Next? Explore our other amazing restaurants and find something else you\'ll love!

---
EatzHub™ - Food Delivery Platform
Need assistance? Contact us at {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getOrderCompletedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Delivered</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .success-box { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px; }
        .rating-section { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Order Delivered!</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <h2>Hello {customer_name}!</h2>
            
            <div class="success-box">
                <h3>🚀 Delivery Complete!</h3>
                <p>Your order #{order_number} from <strong>{restaurant_name}</strong> has been successfully delivered!</p>
                <p><strong>Delivered at:</strong> {delivery_time}</p>
            </div>
            
            <p>We hope you enjoy your delicious meal! Your satisfaction is our top priority.</p>
            
            <div class="rating-section">
                <h3>⭐ How was your experience?</h3>
                <p>Help other customers by sharing your feedback about this order and restaurant.</p>
                <a href="{rating_link}" class="button">Rate Your Order</a>
            </div>
            
            <div style="text-align: center;">
                <a href="{site_url}" class="button">Order Again</a>
                <a href="{dashboard_url}" class="button">View Order History</a>
            </div>
            
            <p><strong>Thank you for choosing EatzHub!</strong> We look forward to serving you again soon.</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Support: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getOrderCompletedText(): string
    {
        return '🎉 ORDER DELIVERED!

Hello {customer_name}!

🚀 Delivery Complete!
Your order #{order_number} from {restaurant_name} has been successfully delivered!

Delivered at: {delivery_time}

We hope you enjoy your delicious meal! Your satisfaction is our top priority.

⭐ HOW WAS YOUR EXPERIENCE?
Help other customers by sharing your feedback about this order and restaurant.

Rate your order: {rating_link}

ORDER AGAIN: {site_url}
VIEW ORDER HISTORY: {dashboard_url}

Thank you for choosing EatzHub! We look forward to serving you again soon.

---
EatzHub™ - Food Delivery Platform
Support: {contact_email}
© {current_year} All rights reserved.';
    }

    // ===== USER EMAIL CONTENT =====
    protected function getUserRegisteredHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to EatzHub</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .welcome-box { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .features-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .features-box ul { list-style: none; padding: 0; }
        .features-box li { padding: 8px 0; }
        .features-box li:before { content: "✅ "; color: #8cc63f; font-weight: bold; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Welcome to EatzHub!</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <div class="welcome-box">
                <h2>Hello {user_name}! 👋</h2>
                <p>Thank you for joining EatzHub as a <strong>{user_role}</strong>!</p>
                <p>Your account has been successfully created and you\'re ready to start exploring.</p>
            </div>
            
            <div class="features-box">
                <h3>🚀 What you can do now:</h3>
                <ul>
                    <li>Browse hundreds of restaurants and cuisines</li>
                    <li>Place orders with just a few clicks</li>
                    <li>Track your orders in real-time</li>
                    <li>Save your favorite restaurants and dishes</li>
                    <li>Manage your profile and delivery addresses</li>
                    <li>Leave reviews to help other customers</li>
                </ul>
            </div>
            
            <div style="text-align: center;">
                <a href="{login_url}" class="button">Login to Your Account</a>
                <a href="{dashboard_url}" class="button">Go to Dashboard</a>
            </div>
            
            <p><strong>🎁 Special Welcome Offer:</strong> Keep an eye out for special promotions available to new members!</p>
            
            <p>If you have any questions or need assistance, our support team is here to help.</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Support: <a href="mailto:{contact_email}">{contact_email}</a> | Website: <a href="{site_url}">{site_url}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getUserRegisteredText(): string
    {
        return '🎉 WELCOME TO EATZHUB!

Hello {user_name}! 👋

Thank you for joining EatzHub as a {user_role}!
Your account has been successfully created and you\'re ready to start exploring.

🚀 WHAT YOU CAN DO NOW:
✅ Browse hundreds of restaurants and cuisines
✅ Place orders with just a few clicks
✅ Track your orders in real-time
✅ Save your favorite restaurants and dishes
✅ Manage your profile and delivery addresses
✅ Leave reviews to help other customers

LOGIN: {login_url}
DASHBOARD: {dashboard_url}

🎁 Special Welcome Offer: Keep an eye out for special promotions available to new members!

If you have any questions or need assistance, our support team is here to help.

---
EatzHub™ - Food Delivery Platform
Support: {contact_email} | Website: {site_url}
© {current_year} All rights reserved.';
    }

    protected function getUserVerifiedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verified</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .success-box { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Email Verified!</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <div class="success-box">
                <h2>🎉 Congratulations {user_name}!</h2>
                <p>Your email address has been successfully verified.</p>
                <p>Your account is now fully activated and ready to use!</p>
            </div>
            
            <p>You now have access to all EatzHub features and can start ordering from your favorite restaurants.</p>
            
            <div style="text-align: center;">
                <a href="{dashboard_url}" class="button">Go to Dashboard</a>
                <a href="{login_url}" class="button">Login Now</a>
            </div>
            
            <p><strong>🔐 Security Tip:</strong> Always log out from shared devices to keep your account secure.</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Support: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getUserVerifiedText(): string
    {
        return '✅ EMAIL VERIFIED!

🎉 Congratulations {user_name}!

Your email address has been successfully verified.
Your account is now fully activated and ready to use!

You now have access to all EatzHub features and can start ordering from your favorite restaurants.

DASHBOARD: {dashboard_url}
LOGIN: {login_url}

🔐 Security Tip: Always log out from shared devices to keep your account secure.

---
EatzHub™ - Food Delivery Platform
Support: {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getUserSuspendedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Suspended</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .warning-box { background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .info-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Account Suspended</h1>
            <p>EatzHub™ - Food Delivery Platform</p>
        </div>
        <div class="content">
            <h2>Hello {user_name},</h2>
            
            <div class="warning-box">
                <h3>🚫 Account Suspension Notice</h3>
                <p>We regret to inform you that your EatzHub account has been temporarily suspended.</p>
            </div>
            
            <div class="info-box">
                <h3>📋 Suspension Details</h3>
                <p><strong>Reason:</strong> {suspension_reason}</p>
                <p><strong>Account Status:</strong> Temporarily Suspended</p>
                <p><strong>Action Required:</strong> Contact Support</p>
            </div>
            
            <p>If you believe this suspension was made in error or if you have questions about this decision, please contact our support team immediately.</p>
            
            <div style="text-align: center;">
                <a href="mailto:{contact_email}" class="button">Contact Support</a>
            </div>
            
            <p><strong>📞 Support Information:</strong><br>
            Email: {contact_email}<br>
            We typically respond within 24 hours.</p>
            
            <p>We appreciate your understanding and look forward to resolving this matter promptly.</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Support: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getUserSuspendedText(): string
    {
        return '⚠️ ACCOUNT SUSPENDED

Hello {user_name},

🚫 ACCOUNT SUSPENSION NOTICE
We regret to inform you that your EatzHub account has been temporarily suspended.

📋 SUSPENSION DETAILS:
- Reason: {suspension_reason}
- Account Status: Temporarily Suspended
- Action Required: Contact Support

If you believe this suspension was made in error or if you have questions about this decision, please contact our support team immediately.

📞 SUPPORT INFORMATION:
Email: {contact_email}
We typically respond within 24 hours.

We appreciate your understanding and look forward to resolving this matter promptly.

---
EatzHub™ - Food Delivery Platform
Support: {contact_email}
© {current_year} All rights reserved.';
    }

    // ===== RESTAURANT EMAIL CONTENT =====
    protected function getRestaurantRegisteredHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Registration Successful</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .welcome-box { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .next-steps { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .next-steps ol { padding-left: 20px; }
        .next-steps li { margin: 10px 0; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Welcome to EatzHub!</h1>
            <p>EatzHub™ - Restaurant Partner Platform</p>
        </div>
        <div class="content">
            <div class="welcome-box">
                <h2>Congratulations {owner_name}!</h2>
                <p>Your restaurant <strong>"{restaurant_name}"</strong> has been successfully registered with EatzHub!</p>
                <p>🚀 Your journey as our restaurant partner begins now!</p>
            </div>
            
            <h3>🎯 What Happens Next?</h3>
            <p>Your restaurant is now active and ready to start receiving orders! Here\'s what you can do immediately:</p>
            
            <div class="next-steps">
                <h4>📋 Next Steps:</h4>
                <ol>
                    <li><strong>Complete Your Menu:</strong> Add your dishes, prices, and mouth-watering photos</li>
                    <li><strong>Set Operating Hours:</strong> Configure when you\'re available for orders</li>
                    <li><strong>Upload Restaurant Photos:</strong> Showcase your restaurant\'s atmosphere</li>
                    <li><strong>Configure Delivery Settings:</strong> Set your delivery radius and fees</li>
                    <li><strong>Start Receiving Orders:</strong> Begin serving hungry customers!</li>
                </ol>
            </div>
            
            <div style="text-align: center;">
                <a href="{dashboard_url}" class="button">Access Restaurant Dashboard</a>
                <a href="{login_url}" class="button">Login Now</a>
            </div>
            
            <h3>💰 Partnership Benefits:</h3>
            <ul>
                <li>✅ Reach thousands of potential customers</li>
                <li>✅ Easy-to-use restaurant management dashboard</li>
                <li>✅ Real-time order notifications</li>
                <li>✅ Detailed sales analytics and reports</li>
                <li>✅ Marketing support and promotions</li>
                <li>✅ 24/7 technical support</li>
            </ul>
            
            <p><strong>📞 Need Help?</strong> Our restaurant onboarding team is here to assist you every step of the way!</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Restaurant Support: <a href="mailto:{contact_email}">{contact_email}</a> | Partner Portal: <a href="{site_url}">{site_url}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getRestaurantRegisteredText(): string
    {
        return '🎉 WELCOME TO EATZHUB!

Congratulations {owner_name}!

Your restaurant "{restaurant_name}" has been successfully registered with EatzHub!
🚀 Your journey as our restaurant partner begins now!

🎯 WHAT HAPPENS NEXT?
Your restaurant is now active and ready to start receiving orders! Here\'s what you can do immediately:

📋 NEXT STEPS:
1. Complete Your Menu: Add your dishes, prices, and mouth-watering photos
2. Set Operating Hours: Configure when you\'re available for orders  
3. Upload Restaurant Photos: Showcase your restaurant\'s atmosphere
4. Configure Delivery Settings: Set your delivery radius and fees
5. Start Receiving Orders: Begin serving hungry customers!

RESTAURANT DASHBOARD: {dashboard_url}
LOGIN: {login_url}

💰 PARTNERSHIP BENEFITS:
✅ Reach thousands of potential customers
✅ Easy-to-use restaurant management dashboard
✅ Real-time order notifications
✅ Detailed sales analytics and reports
✅ Marketing support and promotions
✅ 24/7 technical support

📞 Need Help? Our restaurant onboarding team is here to assist you every step of the way!

---
EatzHub™ - Restaurant Partner Platform
Restaurant Support: {contact_email} | Partner Portal: {site_url}
© {current_year} All rights reserved.';
    }

    protected function getRestaurantApprovedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .success-box { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Restaurant Approved!</h1>
            <p>EatzHub™ - Restaurant Partner Platform</p>
        </div>
        <div class="content">
            <div class="success-box">
                <h2>Excellent News {owner_name}!</h2>
                <p>Your restaurant <strong>"{restaurant_name}"</strong> has been approved and is now live on EatzHub!</p>
                <p>🚀 You can start receiving orders immediately!</p>
            </div>
            
            <p>Congratulations on joining the EatzHub restaurant network! Your restaurant is now visible to thousands of hungry customers in your area.</p>
            
            <div style="text-align: center;">
                <a href="{dashboard_url}" class="button">Go to Restaurant Dashboard</a>
                <a href="{login_url}" class="button">Login to Your Account</a>
            </div>
            
            <p><strong>🎯 Ready to Start?</strong> Make sure your menu is complete and your restaurant settings are configured to begin receiving orders today!</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Restaurant Support: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getRestaurantApprovedText(): string
    {
        return '🎉 RESTAURANT APPROVED!

Excellent News {owner_name}!

Your restaurant "{restaurant_name}" has been approved and is now live on EatzHub!
🚀 You can start receiving orders immediately!

Congratulations on joining the EatzHub restaurant network! Your restaurant is now visible to thousands of hungry customers in your area.

RESTAURANT DASHBOARD: {dashboard_url}
LOGIN: {login_url}

🎯 Ready to Start? Make sure your menu is complete and your restaurant settings are configured to begin receiving orders today!

---
EatzHub™ - Restaurant Partner Platform
Restaurant Support: {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getRestaurantRejectedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Application Status</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .warning-box { background-color: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .info-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Application Update</h1>
            <p>EatzHub™ - Restaurant Partner Platform</p>
        </div>
        <div class="content">
            <h2>Hello {owner_name},</h2>
            
            <div class="warning-box">
                <h3>📋 Application Status Update</h3>
                <p>We have reviewed your restaurant application for <strong>"{restaurant_name}"</strong> and unfortunately, we cannot approve it at this time.</p>
            </div>
            
            <div class="info-box">
                <h3>🔍 Reason for Decision</h3>
                <p><strong>Details:</strong> {rejection_reason}</p>
            </div>
            
            <p>Please don\'t be discouraged! This decision is not final. You can address the issues mentioned above and reapply when ready.</p>
            
            <h3>🛠️ What You Can Do:</h3>
            <ul>
                <li>Review the feedback provided above</li>
                <li>Make the necessary improvements</li>
                <li>Gather any missing documentation</li>
                <li>Submit a new application when ready</li>
            </ul>
            
            <div style="text-align: center;">
                <a href="{reapply_url}" class="button">Submit New Application</a>
            </div>
            
            <p>Our team is here to help you succeed. If you have questions about the requirements or need guidance, please don\'t hesitate to contact us.</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Restaurant Support: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getRestaurantRejectedText(): string
    {
        return '📝 APPLICATION UPDATE

Hello {owner_name},

📋 APPLICATION STATUS UPDATE
We have reviewed your restaurant application for "{restaurant_name}" and unfortunately, we cannot approve it at this time.

🔍 REASON FOR DECISION:
{rejection_reason}

Please don\'t be discouraged! This decision is not final. You can address the issues mentioned above and reapply when ready.

🛠️ WHAT YOU CAN DO:
- Review the feedback provided above
- Make the necessary improvements
- Gather any missing documentation
- Submit a new application when ready

REAPPLY: {reapply_url}

Our team is here to help you succeed. If you have questions about the requirements or need guidance, please don\'t hesitate to contact us.

---
EatzHub™ - Restaurant Partner Platform
Restaurant Support: {contact_email}
© {current_year} All rights reserved.';
    }

    protected function getRestaurantSuspendedHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Suspended</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .warning-box { background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .info-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .button { display: inline-block; background-color: #8cc63f; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Restaurant Suspended</h1>
            <p>EatzHub™ - Restaurant Partner Platform</p>
        </div>
        <div class="content">
            <h2>Hello {owner_name},</h2>
            
            <div class="warning-box">
                <h3>🚫 Suspension Notice</h3>
                <p>We regret to inform you that your restaurant <strong>"{restaurant_name}"</strong> has been temporarily suspended from the EatzHub platform.</p>
            </div>
            
            <div class="info-box">
                <h3>📋 Suspension Details</h3>
                <p><strong>Restaurant:</strong> {restaurant_name}</p>
                <p><strong>Reason:</strong> {suspension_reason}</p>
                <p><strong>Status:</strong> Temporarily Suspended</p>
                <p><strong>Effect:</strong> Your restaurant is no longer visible to customers and cannot receive new orders</p>
            </div>
            
            <p>If you believe this suspension was made in error or if you have questions about this decision, you can appeal through our resolution process.</p>
            
            <div style="text-align: center;">
                <a href="{appeal_url}" class="button">Submit Appeal</a>
            </div>
            
            <h3>📞 Contact Information:</h3>
            <p>For urgent matters or additional questions:<br>
            Email: {contact_email}<br>
            Response time: Within 24 hours</p>
            
            <p>We value our restaurant partners and hope to resolve this matter quickly and fairly.</p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>Restaurant Support: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getRestaurantSuspendedText(): string
    {
        return '⚠️ RESTAURANT SUSPENDED

Hello {owner_name},

🚫 SUSPENSION NOTICE
We regret to inform you that your restaurant "{restaurant_name}" has been temporarily suspended from the EatzHub platform.

📋 SUSPENSION DETAILS:
- Restaurant: {restaurant_name}
- Reason: {suspension_reason}
- Status: Temporarily Suspended
- Effect: Your restaurant is no longer visible to customers and cannot receive new orders

If you believe this suspension was made in error or if you have questions about this decision, you can appeal through our resolution process.

SUBMIT APPEAL: {appeal_url}

📞 CONTACT INFORMATION:
Email: {contact_email}
Response time: Within 24 hours

We value our restaurant partners and hope to resolve this matter quickly and fairly.

---
EatzHub™ - Restaurant Partner Platform
Restaurant Support: {contact_email}
© {current_year} All rights reserved.';
    }

    // ===== SYSTEM EMAIL CONTENT =====
    protected function getSystemTestHtml(): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Test Email</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #8cc63f; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .test-box { background-color: #e1f5fe; border: 1px solid #81c784; color: #1b5e20; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
        .info-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .footer { background-color: #333; color: white; padding: 20px; text-align: center; font-size: 14px; }
        .footer a { color: #8cc63f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔧 System Test Email</h1>
            <p>EatzHub™ - Email System Test</p>
        </div>
        <div class="content">
            <div class="test-box">
                <h2>✅ Email System Test Successful!</h2>
                <p>This is a test email from the EatzHub email template system.</p>
                <p>If you receive this message, the email configuration is working correctly.</p>
            </div>
            
            <div class="info-box">
                <h3>📋 Test Information</h3>
                <p><strong>Test Initiated By:</strong> {admin_name}</p>
                <p><strong>Test Time:</strong> {test_time}</p>
                <p><strong>Test Date:</strong> {current_date}</p>
                <p><strong>System Status:</strong> Operational</p>
            </div>
            
            <h3>📊 System Components Tested:</h3>
            <ul>
                <li>✅ SMTP Configuration</li>
                <li>✅ Email Template Engine</li>
                <li>✅ Variable Substitution</li>
                <li>✅ HTML Email Rendering</li>
                <li>✅ Database Connection</li>
            </ul>
            
            <p><strong>📧 Template System:</strong> All email templates are loading correctly and variables are being processed as expected.</p>
            
            <p><em>This test email confirms that the EatzHub notification system is functioning properly.</em></p>
        </div>
        <div class="footer">
            <p>&copy; {current_year} EatzHub™. All rights reserved.</p>
            <p>System Admin: <a href="mailto:{contact_email}">{contact_email}</a></p>
        </div>
    </div>
</body>
</html>';
    }

    protected function getSystemTestText(): string
    {
        return '🔧 SYSTEM TEST EMAIL

✅ EMAIL SYSTEM TEST SUCCESSFUL!

This is a test email from the EatzHub email template system.
If you receive this message, the email configuration is working correctly.

📋 TEST INFORMATION:
- Test Initiated By: {admin_name}
- Test Time: {test_time}
- Test Date: {current_date}
- System Status: Operational

📊 SYSTEM COMPONENTS TESTED:
✅ SMTP Configuration
✅ Email Template Engine  
✅ Variable Substitution
✅ HTML Email Rendering
✅ Database Connection

📧 Template System: All email templates are loading correctly and variables are being processed as expected.

This test email confirms that the EatzHub notification system is functioning properly.

---
EatzHub™ - Email System Test
System Admin: {contact_email}
© {current_year} All rights reserved.';
    }
} 