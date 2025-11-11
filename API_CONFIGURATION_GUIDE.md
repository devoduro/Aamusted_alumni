# AAMUSTED Alumni - API Configuration Guide

## Overview
Comprehensive guide for configuring and managing SMS (MNotify) and Payment (Paystack) APIs in the AAMUSTED Alumni Management System.

---

## 🎯 Features

### **SMS API Management (MNotify)**
- ✅ Configure API credentials through admin interface
- ✅ Test connection and check SMS balance
- ✅ Send test SMS messages
- ✅ Real-time status monitoring
- ✅ Automatic phone number formatting
- ✅ Error logging and debugging

### **Payment API Management (Paystack)**
- ✅ Configure API credentials through admin interface
- ✅ Test connection to Paystack
- ✅ Support for test and live modes
- ✅ Webhook configuration
- ✅ Transaction monitoring
- ✅ Error logging and debugging

---

## 📍 Access Points

### **Admin API Configuration Page:**
```
http://127.0.0.1:8000/admin/api-config
```

**Requirements:**
- Must be logged in as admin
- Admin role required

---

## 🔧 SMS Configuration (MNotify)

### **Step 1: Get MNotify API Credentials**

1. **Create Account:**
   - Visit: https://mnotify.com
   - Sign up for an account
   - Verify your email

2. **Get API Key:**
   - Login to MNotify dashboard
   - Navigate to: Settings → API Keys
   - Copy your API Key

3. **Register Sender ID:**
   - Go to: Sender IDs
   - Register "AAMUSTED" or your preferred sender ID
   - Wait for approval (usually 24-48 hours)

### **Step 2: Configure in System**

1. **Access Configuration Page:**
   ```
   http://127.0.0.1:8000/admin/api-config
   ```

2. **Enter Credentials:**
   - **API Key:** Your MNotify API key
   - **Sender ID:** AAMUSTED (or approved sender ID)

3. **Save Configuration**

4. **Test Connection:**
   - Click "Test" button
   - Should show: "Connected successfully"
   - Display SMS balance

### **Step 3: Send Test SMS**

1. **Enter Test Details:**
   - Phone Number: e.g., 0241234567
   - Message: Test message

2. **Click "Send Test SMS"**

3. **Verify:**
   - Check if SMS received
   - Verify sender ID displays correctly

### **SMS API Endpoints:**

**Get Balance:**
```
GET https://sms.pastechsolutions.com/smsapi?key={API_KEY}&action=balance
```

**Send SMS:**
```
GET https://sms.pastechsolutions.com/smsapi?key={API_KEY}&to={PHONE}&msg={MESSAGE}&sender_id={SENDER_ID}
```

### **Phone Number Format:**
- **Input:** 0241234567 or 241234567
- **Output:** 233241234567 (automatically formatted)

### **Pricing:**
- **Cost:** ~GHS 0.03 per SMS
- **Minimum Top-up:** GHS 10
- **Payment Methods:** Mobile Money, Bank Transfer, Card

---

## 💳 Payment Configuration (Paystack)

### **Step 1: Get Paystack API Credentials**

1. **Create Account:**
   - Visit: https://paystack.com
   - Sign up for business account
   - Complete KYC verification

2. **Get API Keys:**
   - Login to Paystack dashboard
   - Navigate to: Settings → API Keys & Webhooks
   - Copy both Public and Secret keys

3. **Test vs Live Keys:**
   - **Test Keys:** Start with `pk_test_` and `sk_test_`
   - **Live Keys:** Start with `pk_live_` and `sk_live_`
   - Use test keys for development

### **Step 2: Configure in System**

1. **Access Configuration Page:**
   ```
   http://127.0.0.1:8000/admin/api-config
   ```

2. **Enter Credentials:**
   - **Public Key:** pk_test_... or pk_live_...
   - **Secret Key:** sk_test_... or sk_live_...
   - **Merchant Email:** Your business email

3. **Save Configuration**

4. **Test Connection:**
   - Click "Test" button
   - Should show: "Connected successfully"

### **Step 3: Configure Webhook**

1. **In Paystack Dashboard:**
   - Go to: Settings → API Keys & Webhooks
   - Click "Add Webhook URL"

2. **Enter Webhook URL:**
   ```
   https://yourdomain.com/api/paystack/webhook
   ```

3. **Select Events:**
   - ✅ charge.success
   - ✅ transfer.success
   - ✅ transfer.failed

4. **Save Webhook**

### **Payment Flow:**

1. **Initialize Transaction:**
   ```php
   POST https://api.paystack.co/transaction/initialize
   Headers: Authorization: Bearer {SECRET_KEY}
   Body: {
       "email": "user@example.com",
       "amount": 10000,  // in pesewas (GHS 100)
       "callback_url": "https://yourdomain.com/payment/callback"
   }
   ```

2. **Redirect User:**
   - User redirected to Paystack payment page
   - Completes payment

3. **Handle Callback:**
   - Paystack redirects back to callback URL
   - Verify transaction
   - Update database

### **Pricing:**
- **Local Cards:** 1.5% + GHS 0.50
- **International Cards:** 3.9% + GHS 0.50
- **Mobile Money:** 1.5% + GHS 0.50
- **Bank Transfer:** GHS 50 flat fee

---

## 🔒 Security Best Practices

### **Environment Variables:**

Always store API credentials in `.env` file:

```env
# SMS Configuration (MNotify)
MNOTIFY_API_KEY=your_api_key_here
MNOTIFY_SENDER_ID=AAMUSTED

# Payment Configuration (Paystack)
PAYSTACK_PUBLIC_KEY=pk_test_xxxxxxxxxxxxx
PAYSTACK_SECRET_KEY=sk_test_xxxxxxxxxxxxx
PAYSTACK_MERCHANT_EMAIL=finance@aamusted.edu.gh
```

### **Never:**
- ❌ Commit `.env` file to version control
- ❌ Share API keys publicly
- ❌ Use live keys in development
- ❌ Store keys in database
- ❌ Log sensitive credentials

### **Always:**
- ✅ Use environment variables
- ✅ Rotate keys periodically
- ✅ Use test keys for development
- ✅ Monitor API usage
- ✅ Enable webhook security

---

## 🧪 Testing

### **SMS Testing:**

1. **Test Connection:**
   ```bash
   curl "https://sms.pastechsolutions.com/smsapi?key=YOUR_KEY&action=balance"
   ```

2. **Send Test SMS:**
   ```bash
   curl "https://sms.pastechsolutions.com/smsapi?key=YOUR_KEY&to=233241234567&msg=Test&sender_id=AAMUSTED"
   ```

### **Payment Testing:**

1. **Test Connection:**
   ```bash
   curl https://api.paystack.co/transaction \
     -H "Authorization: Bearer YOUR_SECRET_KEY"
   ```

2. **Test Cards:**
   - **Success:** 4084084084084081
   - **Declined:** 4084080000000408
   - **Insufficient Funds:** 4084081111111112

---

## 📊 Monitoring & Logs

### **SMS Logs:**
Location: `/storage/logs/laravel.log`

```
[2025-11-10 08:00:00] local.INFO: SMS sent successfully
{
    "recipient": "233241234567",
    "message_id": "MSG123456",
    "cost": 0.03
}
```

### **Payment Logs:**
Location: `/storage/logs/laravel.log`

```
[2025-11-10 08:00:00] local.INFO: Payment initialized
{
    "reference": "TRX123456",
    "amount": 10000,
    "email": "user@example.com"
}
```

### **Error Logs:**
```
[2025-11-10 08:00:00] local.ERROR: SMS sending failed
{
    "error": "Insufficient balance",
    "balance": 0
}
```

---

## 🐛 Troubleshooting

### **SMS Issues:**

**Problem:** "Invalid API credentials"
- ✅ Verify API key is correct
- ✅ Check if key is active in MNotify dashboard
- ✅ Ensure no extra spaces in key

**Problem:** "Insufficient balance"
- ✅ Top up MNotify account
- ✅ Check balance in dashboard
- ✅ Minimum balance: GHS 1

**Problem:** "Invalid sender ID"
- ✅ Verify sender ID is approved
- ✅ Check spelling matches registered ID
- ✅ Maximum 11 characters

**Problem:** "SMS not received"
- ✅ Check phone number format
- ✅ Verify network coverage
- ✅ Check spam/blocked messages
- ✅ Try different number

### **Payment Issues:**

**Problem:** "Invalid API credentials"
- ✅ Verify public/secret keys match
- ✅ Check if using test vs live keys correctly
- ✅ Ensure keys are active

**Problem:** "Webhook not working"
- ✅ Verify webhook URL is correct
- ✅ Check if URL is accessible publicly
- ✅ Ensure HTTPS is enabled (for live)
- ✅ Check webhook logs in Paystack

**Problem:** "Payment fails"
- ✅ Check if test card is valid
- ✅ Verify amount is correct (in pesewas)
- ✅ Check callback URL is set
- ✅ Review error logs

---

## 📱 Usage in System

### **Sending Bulk SMS:**

1. **Navigate to:**
   ```
   http://127.0.0.1:8000/sms/create
   ```

2. **Select Recipients:**
   - All alumni
   - Filter by chapter, gender, etc.
   - Custom selection

3. **Compose Message:**
   - Use templates
   - Add variables
   - Preview message

4. **Send:**
   - Immediate or scheduled
   - Track delivery status

### **Processing Payments:**

1. **Contribution Page:**
   ```
   http://127.0.0.1:8000/contributions/create
   ```

2. **Enter Details:**
   - Amount
   - Contribution type
   - Personal info

3. **Pay:**
   - Redirected to Paystack
   - Complete payment
   - Receive receipt

---

## 🔄 Switching to Live Mode

### **When Ready for Production:**

1. **SMS (MNotify):**
   - Already in live mode
   - Just ensure sufficient balance

2. **Payment (Paystack):**
   - Replace test keys with live keys
   - Update `.env`:
     ```env
     PAYSTACK_PUBLIC_KEY=pk_live_xxxxxxxxxxxxx
     PAYSTACK_SECRET_KEY=sk_live_xxxxxxxxxxxxx
     ```
   - Clear config cache:
     ```bash
     php artisan config:clear
     ```
   - Update webhook URL to production domain

---

## 📞 Support

### **MNotify Support:**
- **Email:** support@mnotify.com
- **Phone:** +233 XX XXX XXXX
- **Website:** https://mnotify.com/support

### **Paystack Support:**
- **Email:** support@paystack.com
- **Phone:** +234 1 888 3888
- **Website:** https://paystack.com/support
- **Slack:** paystack-community.slack.com

### **System Support:**
- **Email:** support@aamusted.edu.gh
- **Documentation:** `/docs`

---

## ✅ Checklist

### **Initial Setup:**
- [ ] Create MNotify account
- [ ] Get MNotify API key
- [ ] Register sender ID
- [ ] Create Paystack account
- [ ] Get Paystack API keys
- [ ] Configure credentials in system
- [ ] Test SMS connection
- [ ] Test payment connection
- [ ] Send test SMS
- [ ] Process test payment
- [ ] Configure webhook
- [ ] Top up SMS balance
- [ ] Complete Paystack KYC

### **Production Ready:**
- [ ] Switch to live Paystack keys
- [ ] Update webhook to production URL
- [ ] Ensure sufficient SMS balance
- [ ] Test all integrations
- [ ] Monitor logs
- [ ] Set up alerts
- [ ] Document procedures
- [ ] Train staff

---

## 🎉 Summary

The API Configuration system provides:

✅ **Easy Setup** - Configure APIs through admin interface
✅ **Real-time Testing** - Test connections before going live
✅ **Monitoring** - Track SMS balance and payment status
✅ **Security** - Credentials stored securely in environment
✅ **Error Handling** - Comprehensive logging and debugging
✅ **Documentation** - Complete setup and troubleshooting guides

**Access the configuration page:**
```
http://127.0.0.1:8000/admin/api-config
```

**Everything you need to manage SMS and Payment APIs in one place!** 🚀
