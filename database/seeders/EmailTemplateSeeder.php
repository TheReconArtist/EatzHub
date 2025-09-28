<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Instalar todas las plantillas por defecto
        foreach (EmailTemplate::DEFAULT_TEMPLATES as $key => $templateData) {
            EmailTemplate::updateOrCreate(
                ['key' => $key],
                [
                    'name' => $templateData['name'],
                    'description' => $templateData['description'],
                    'category' => $templateData['category'],
                    'subject' => $templateData['subject'],
                    'html_content' => $this->getDefaultHtmlContent($key, $templateData),
                    'text_content' => $this->getDefaultTextContent($key, $templateData),
                    'variables' => $templateData['variables'],
                    'is_system' => true,
                    'is_active' => true,
                    'language' => 'en',
                    'sort_order' => $templateData['sort_order']
                ]
            );
        }

        $this->command->info('Plantillas de email instaladas exitosamente.');
    }

    /**
     * Get default HTML content for templates
     */
    protected function getDefaultHtmlContent($key, $templateData)
    {
        $siteName = \App\Models\Setting::getValue('site_name', 'EatzHub');
        
        $baseHtml = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{subject}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; }
        .header { background: #4F46E5; color: white; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .content { padding: 40px 30px; background: #ffffff; }
        .content h2 { color: #4F46E5; margin-top: 0; }
        .footer { background: #f8f9fa; padding: 30px 20px; text-align: center; font-size: 14px; color: #666; }
        .button { display: inline-block; padding: 12px 24px; background: #4F46E5; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .button:hover { background: #3730A3; }
        .info-box { background: #f0f9ff; border-left: 4px solid #0ea5e9; padding: 15px; margin: 20px 0; }
        .warning-box { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; }
        .success-box { background: #ecfdf5; border-left: 4px solid #10b981; padding: 15px; margin: 20px 0; }
        ul { padding-left: 20px; }
        li { margin: 8px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>' . $siteName . '</h1>
        </div>
        <div class="content">
            {{CONTENT}}
        </div>
        <div class="footer">
            <p><strong>{site_name}</strong></p>
            <p>&copy; {current_year} All rights reserved.</p>
            <p>If you have questions, contact us at <a href="mailto:{contact_email}">{contact_email}</a></p>
            <p>Visit us at <a href="{site_url}">{site_url}</a></p>
        </div>
    </div>
</body>
</html>';

        $content = $this->getContentByKey($key);
        return str_replace('{{CONTENT}}', $content, $baseHtml);
    }

    /**
     * Get default text content for templates
     */
    protected function getDefaultTextContent($key, $templateData)
    {
        $content = $this->getContentByKey($key, false);
        
        return $content . "\n\n" .
               "---\n" .
               "{site_name}\n" .
               "Email: {contact_email}\n" .
               "Web: {site_url}\n" .
               "© {current_year} All rights reserved.";
    }

    /**
     * Get content by template key
     */
    protected function getContentByKey($key, $html = true)
    {
        $contents = [
            'order.new' => [
                'html' => '<h2>New Order Received!</h2>
                          <p>Hello,</p>
                          <p>A new order has been received with the following details:</p>
                          <div class="info-box">
                              <ul>
                                  <li><strong>Order number:</strong> #{order_number}</li>
                                  <li><strong>Customer:</strong> {customer_name}</li>
                                  <li><strong>Restaurant:</strong> {restaurant_name}</li>
                                  <li><strong>Total:</strong> {total_amount}</li>
                                  <li><strong>Items:</strong> {order_items}</li>
                                  <li><strong>Delivery address:</strong> {delivery_address}</li>
                                  <li><strong>Payment method:</strong> {payment_method}</li>
                              </ul>
                          </div>
                          <p>Please review and process this order as soon as possible from your control panel.</p>',
                'text' => 'New Order Received!

Hello,

A new order has been received with the following details:
- Order number: #{order_number}
- Customer: {customer_name}
- Restaurant: {restaurant_name}
- Total: {total_amount}
- Items: {order_items}
- Delivery address: {delivery_address}
- Payment method: {payment_method}

Please review and process this order as soon as possible from your control panel.'
            ],
            
            'order.approved' => [
                'html' => '<h2>Your Order has been Approved!</h2>
                          <p>Hello <strong>{customer_name}</strong>,</p>
                          <p>We are pleased to inform you that your order <strong>#{order_number}</strong> has been approved by <strong>{restaurant_name}</strong> and is being processed.</p>
                          <div class="success-box">
                              <p><strong>Estimated delivery time:</strong> {estimated_time}</p>
                              <p><strong>Order total:</strong> {total_amount}</p>
                          </div>
                          <p>You will receive automatic updates about your order status. Thank you for choosing our service!</p>',
                'text' => 'Your Order has been Approved!

Hello {customer_name},

We are pleased to inform you that your order #{order_number} has been approved by {restaurant_name} and is being processed.

Estimated delivery time: {estimated_time}
Order total: {total_amount}

You will receive automatic updates about your order status. Thank you for choosing our service!'
            ],
            
            'order.status' => [
                'html' => '<h2>Order Update</h2>
                          <p>Hello <strong>{customer_name}</strong>,</p>
                          <p>Your order <strong>#{order_number}</strong> from <strong>{restaurant_name}</strong> has been updated:</p>
                          <div class="info-box">
                              <p><strong>Current status:</strong> {status}</p>
                              <p>{status_message}</p>
                          </div>
                          <p>You can track your order progress in real-time from your customer panel.</p>',
                'text' => 'Order Update

Hello {customer_name},

Your order #{order_number} from {restaurant_name} has been updated:
Current status: {status}
{status_message}

You can track your order progress in real-time from your customer panel.'
            ],
            
            'order.cancelled' => [
                'html' => '<h2>Order Cancelled</h2>
                          <p>Hello <strong>{customer_name}</strong>,</p>
                          <p>We regret to inform you that your order <strong>#{order_number}</strong> from <strong>{restaurant_name}</strong> has been cancelled.</p>
                          <div class="warning-box">
                              <p><strong>Cancellation reason:</strong> {cancel_reason}</p>
                              <p><strong>Refund information:</strong> {refund_info}</p>
                          </div>
                          <p>We apologize for any inconvenience caused. If you have any questions, please do not hesitate to contact our support team.</p>',
                'text' => 'Order Cancelled

Hello {customer_name},

We regret to inform you that your order #{order_number} from {restaurant_name} has been cancelled.

Cancellation reason: {cancel_reason}
Refund information: {refund_info}

We apologize for any inconvenience caused. If you have any questions, please do not hesitate to contact our support team.'
            ],
            
            'order.completed' => [
                'html' => '<h2>Your Order has been Delivered!</h2>
                          <p>Hello <strong>{customer_name}</strong>,</p>
                          <p>Excellent! Your order <strong>#{order_number}</strong> from <strong>{restaurant_name}</strong> has been successfully delivered.</p>
                          <div class="success-box">
                              <p><strong>Delivery time:</strong> {delivery_time}</p>
                              <p>We hope you enjoy your meal!</p>
                          </div>
                          <p>Your feedback is very important to us. Would you like to rate your experience?</p>
                          <p style="text-align: center;">
                              <a href="{rating_link}" class="button">Rate Order</a>
                          </p>',
                'text' => 'Your Order has been Delivered!

Hello {customer_name},

Excellent! Your order #{order_number} from {restaurant_name} has been successfully delivered.

Delivery time: {delivery_time}
We hope you enjoy your meal!

Your feedback is very important to us. Rate your experience at: {rating_link}'
            ],
            
            'user.registered' => [
                'html' => '<h2>Welcome to {site_name}!</h2>
                          <p>Hello <strong>{user_name}</strong>,</p>
                          <p>Thank you for registering at {site_name}! Your account as <strong>{user_role}</strong> has been created successfully.</p>
                          <div class="success-box">
                              <p>You can now start to:</p>
                              <ul>
                                  <li>Explore restaurants and menus</li>
                                  <li>Place online orders</li>
                                  <li>Track your order status</li>
                                  <li>Manage your profile and preferences</li>
                              </ul>
                          </div>
                          <p style="text-align: center;">
                              <a href="{login_url}" class="button">Login</a>
                          </p>',
                'text' => 'Welcome to {site_name}!

Hello {user_name},

Thank you for registering at {site_name}! Your account as {user_role} has been created successfully.

You can now start to:
- Explore restaurants and menus
- Place online orders
- Track your order status
- Manage your profile and preferences

Login at: {login_url}'
            ],
            
            'user.verified' => [
                'html' => '<h2>Account Verified!</h2>
                          <p>Hello <strong>{user_name}</strong>,</p>
                          <p>Your account at {site_name} has been successfully verified. Welcome officially to our platform!</p>
                          <div class="success-box">
                              <p>You now have full access to all features:</p>
                              <ul>
                                  <li>Place orders without restrictions</li>
                                  <li>Access special offers</li>
                                  <li>Receive personalized notifications</li>
                                  <li>Participate in loyalty programs</li>
                              </ul>
                          </div>
                          <p style="text-align: center;">
                              <a href="{dashboard_url}" class="button">Go to Dashboard</a>
                          </p>',
                'text' => 'Account Verified!

Hello {user_name},

Your account at {site_name} has been successfully verified. Welcome officially to our platform!

You now have full access to all features:
- Place orders without restrictions
- Access special offers
- Receive personalized notifications
- Participate in loyalty programs

Access your dashboard at: {dashboard_url}'
            ],
            
            'user.suspended' => [
                'html' => '<h2>Account Suspended</h2>
                          <p>Hello <strong>{user_name}</strong>,</p>
                          <p>We inform you that your account at {site_name} has been temporarily suspended.</p>
                          <div class="warning-box">
                              <p><strong>Suspension reason:</strong> {suspension_reason}</p>
                              <p>During this period, you will not be able to access certain platform features.</p>
                          </div>
                          <p>If you believe this is an error or wish to appeal this decision, please contact our support team at <a href="mailto:{contact_email}">{contact_email}</a>.</p>',
                'text' => 'Account Suspended

Hello {user_name},

We inform you that your account at {site_name} has been temporarily suspended.

Suspension reason: {suspension_reason}
During this period, you will not be able to access certain platform features.

If you believe this is an error or wish to appeal this decision, please contact our support team at {contact_email}.'
            ],
            
            'restaurant.approved' => [
                'html' => '<h2>Restaurant Approved!</h2>
                          <p>Hello <strong>{owner_name}</strong>,</p>
                          <p>Congratulations! Your restaurant <strong>"{restaurant_name}"</strong> has been approved and is now active on our platform.</p>
                          <div class="success-box">
                              <p>You can now start to:</p>
                              <ul>
                                  <li>Receive customer orders</li>
                                  <li>Manage your menu and prices</li>
                                  <li>Set operating hours</li>
                                  <li>Access reports and statistics</li>
                              </ul>
                          </div>
                          <p>We recommend completing your profile and menu setup to maximize your sales.</p>
                          <p style="text-align: center;">
                              <a href="{dashboard_url}" class="button">Go to Restaurant Panel</a>
                          </p>',
                'text' => 'Restaurant Approved!

Hello {owner_name},

Congratulations! Your restaurant "{restaurant_name}" has been approved and is now active on our platform.

You can now start to:
- Receive customer orders
- Manage your menu and prices
- Set operating hours
- Access reports and statistics

We recommend completing your profile and menu setup to maximize your sales.

Access your panel at: {dashboard_url}'
            ],
            
            'restaurant.rejected' => [
                'html' => '<h2>Restaurant Application Status</h2>
                          <p>Hello <strong>{owner_name}</strong>,</p>
                          <p>We regret to inform you that your application for restaurant <strong>"{restaurant_name}"</strong> has not been approved at this time.</p>
                          <div class="warning-box">
                              <p><strong>Rejection reason:</strong> {rejection_reason}</p>
                          </div>
                          <p>Don\'t be discouraged. You can correct the mentioned issues and resubmit your application. Our team will be happy to review your new application.</p>
                          <p style="text-align: center;">
                              <a href="{reapply_url}" class="button">Apply Again</a>
                          </p>',
                'text' => 'Restaurant Application Status

Hello {owner_name},

We regret to inform you that your application for restaurant "{restaurant_name}" has not been approved at this time.

Rejection reason: {rejection_reason}

Don\'t be discouraged. You can correct the mentioned issues and resubmit your application. Our team will be happy to review your new application.

Apply again at: {reapply_url}'
            ],
            
            'restaurant.suspended' => [
                'html' => '<h2>Restaurant Suspended</h2>
                          <p>Hello <strong>{owner_name}</strong>,</p>
                          <p>We inform you that your restaurant <strong>"{restaurant_name}"</strong> has been temporarily suspended from our platform.</p>
                          <div class="warning-box">
                              <p><strong>Suspension reason:</strong> {suspension_reason}</p>
                              <p>During this period, your restaurant will not appear in search results and you will not be able to receive new orders.</p>
                          </div>
                          <p>If you wish to appeal this decision or need more information, you can contact our team or submit a formal appeal.</p>
                          <p style="text-align: center;">
                              <a href="{appeal_url}" class="button">Appeal Suspension</a>
                          </p>',
                'text' => 'Restaurant Suspended

Hello {owner_name},

We inform you that your restaurant "{restaurant_name}" has been temporarily suspended from our platform.

Suspension reason: {suspension_reason}
During this period, your restaurant will not appear in search results and you will not be able to receive new orders.

If you wish to appeal this decision or need more information, you can contact our team or submit a formal appeal.

Appeal suspension at: {appeal_url}'
            ],
            
            'system.test' => [
                'html' => '<h2>System Test Email</h2>
                          <p>This is a test email from the <strong>{site_name}</strong> system.</p>
                          <div class="info-box">
                              <p><strong>Test information:</strong></p>
                              <ul>
                                  <li>Send time: {test_time}</li>
                                  <li>Administrator: {admin_name}</li>
                                  <li>Date: {current_date}</li>
                              </ul>
                          </div>
                          <p>If you receive this message, it means the email configuration is working correctly and templates are rendering appropriately.</p>',
                'text' => 'System Test Email

This is a test email from the {site_name} system.

Test information:
- Send time: {test_time}
- Administrator: {admin_name}
- Date: {current_date}

If you receive this message, it means the email configuration is working correctly and templates are rendering appropriately.'
            ]
        ];

        $content = $contents[$key] ?? [
            'html' => '<p>Template content not found for key: ' . $key . '</p>',
            'text' => 'Template content not found for key: ' . $key
        ];

        return $html ? $content['html'] : $content['text'];
    }
}
