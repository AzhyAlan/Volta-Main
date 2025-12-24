# Brevo Email Setup Guide

## Step 1: Create a Brevo Account

1. Sign up for a free Brevo account at https://www.brevo.com/
2. Verify your email address

## Step 2: Get Your SMTP Credentials

1. Log in to your Brevo account
2. Go to **Settings** → **SMTP & API**
3. Click on **SMTP** tab
4. You'll see:
   - **SMTP Server**: `smtp-relay.brevo.com`
   - **Port**: `587` (or `465` for SSL)
   - **Login**: Your SMTP login (usually your email)
   - **Password**: Your SMTP key (click "Generate" if you don't have one)

## Step 3: Add to .env File

Add these lines to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=your_smtp_login@brevo.com
MAIL_PASSWORD=your_smtp_key_here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Replace:**
- `your_smtp_login@brevo.com` with your actual Brevo SMTP login
- `your_smtp_key_here` with your actual SMTP key
- `noreply@yourdomain.com` with your sender email (must be verified in Brevo)

## Step 4: Verify Your Sender Email

1. In Brevo, go to **Settings** → **Senders**
2. Add and verify your sender email address
3. Use this verified email in `MAIL_FROM_ADDRESS`

## Step 5: Clear Configuration Cache

Run this command:

```bash
php artisan config:clear
```

## Step 6: Test

1. Try signing up with an email address
2. Check your email inbox (and spam folder)
3. You should receive the verification code

## Important Notes

- **Free Tier**: Brevo free tier allows 300 emails per day
- **Sender Verification**: You must verify your sender email in Brevo
- **Development Mode**: If mail is not configured, the system will show codes on screen for testing

## Troubleshooting

If emails don't arrive:
1. Check `storage/logs/laravel.log` for errors
2. Verify your SMTP credentials are correct
3. Make sure your sender email is verified in Brevo
4. Check spam/junk folder
5. Verify you haven't exceeded daily email limit



