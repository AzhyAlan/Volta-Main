# Twilio WhatsApp Setup Guide

## Step 1: Get Twilio Credentials

1. Sign up for a free Twilio account at https://www.twilio.com/try-twilio
2. Go to your Twilio Console: https://console.twilio.com/
3. Find your **Account SID** and **Auth Token** on the dashboard

## Step 2: Configure WhatsApp Sandbox

1. Go to https://console.twilio.com/us1/develop/sms/try-it-out/whatsapp-learn
2. Click "Get started with WhatsApp Sandbox"
3. You'll see a sandbox number (usually `+14155238886`)
4. Send the join code to that number from your WhatsApp

## Step 3: Add to .env File

Add these lines to your `.env` file:

```env
TWILIO_ACCOUNT_SID=your_account_sid_here
TWILIO_AUTH_TOKEN=your_auth_token_here
TWILIO_WHATSAPP_FROM=whatsapp:+14155238886
```

Replace:
- `your_account_sid_here` with your actual Account SID
- `your_auth_token_here` with your actual Auth Token
- `+14155238886` with your Twilio WhatsApp Sandbox number (if different)

## Step 4: Test

1. Clear config cache: `php artisan config:clear`
2. Try signing up with a phone number
3. Make sure the phone number is registered with the WhatsApp Sandbox first!

## Important Notes

- **Sandbox Mode**: In sandbox mode, you can only send messages to phone numbers that have joined your sandbox
- To send to any number, you need to get your WhatsApp Business Account approved by Twilio
- Check `storage/logs/laravel.log` for detailed error messages

## Troubleshooting

If you get "Failed to send verification code":
1. Check that all three environment variables are set in `.env`
2. Run `php artisan config:clear` to refresh config
3. Check `storage/logs/laravel.log` for specific error messages
4. Make sure your phone number has joined the WhatsApp Sandbox



