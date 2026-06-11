# Paddle Payment Setup Guide

## Current Status ✅
Your premium.php file already has full Paddle integration implemented! The "Yükselt" buttons are configured to open Paddle checkout.

## Recent Fix 🔧
- Added error handling for missing Paddle configuration
- Added console logging for debugging
- Added user-friendly error messages in Turkish
- Set default test values in config.php

## Setup Steps

### 1. Create .env File
Create a `.env` file in your project root with:

```env
# Environment
ENVIRONMENT=development

# Database
DB_HOST=localhost
DB_NAME=dreamlock
DB_USER=root
DB_PASS=


OPENROUTER_API_KEY=
OPENROUTER_MODEL=deepseek/deepseek-chat-v3-0324

# Paddle Configuration
PADDLE_VENDOR_ID=
PADDLE_CLIENT_SIDE_TOKEN=
PADDLE_API_KEY=
PADDLE_ENVIRONMENT=sandbox
PADDLE_PRODUCT_ID=your_paddle_product_id_here
```

### 2. Get Paddle Credentials
1. Go to https://vendors.paddle.com/
2. Create account or login
3. Get your Vendor ID, Client Side Token, and API Key from Settings
4. Create two products:
   - Monthly plan with ID ending in `_monthly`
   - Yearly plan with ID ending in `_yearly`

### 3. Configure Webhook
In Paddle dashboard, set webhook URL to:
```
https://yourdomain.com/paddle-webhook.php
```

### 4. Test the Integration
1. Set `PADDLE_ENVIRONMENT=sandbox` for testing
2. Click "Yükselt" buttons on premium.php
3. Paddle checkout should open
4. Test with sandbox payment methods

### 5. Go Live
1. Set `PADDLE_ENVIRONMENT=production`
2. Update webhook URL to production domain
3. Test with real payment methods

## Features Already Implemented
- ✅ Geo-based pricing (Turkey, US, EU, UK)
- ✅ Monthly and yearly plans
- ✅ Paddle checkout integration
- ✅ Webhook handling for payments
- ✅ Premium status management
- ✅ Subscription management

The integration is ready to use once you add your Paddle credentials!
