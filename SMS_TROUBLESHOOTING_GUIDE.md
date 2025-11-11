# SMS System Troubleshooting Guide

## Issue: SMS Not Sending from /sms/create

### ✅ What's Working:
- SMS balance check: **927 credits available** ✓
- API connection: **Connected successfully** ✓
- Page loads without errors ✓

### ❌ Problem:
SMS messages are not being sent when clicking "Send SMS" button

---

## 🔍 Debugging Steps

### **Step 1: Check Browser Console**

1. Open the SMS create page:
   ```
   http://127.0.0.1:8000/sms/create
   ```

2. Open browser Developer Tools (F12 or Right-click → Inspect)

3. Go to **Console** tab

4. Try sending an SMS and look for errors

**Common Console Errors:**
- `422 Unprocessable Entity` - Validation failed
- `500 Internal Server Error` - Server error
- `CSRF token mismatch` - Token issue
- `Network error` - Connection issue

---

### **Step 2: Check Required Fields**

Before sending SMS, ensure you have:

1. **✅ Title** - Campaign title filled
2. **✅ Message** - SMS message written
3. **✅ Recipients** - At least one recipient selected
4. **✅ Recipient Type** - Selected (all/program/faculty/etc.)

**How to Select Recipients:**
1. Use filters to find alumni
2. Click checkboxes next to names
3. Or click "Select All Filtered"
4. Verify count shows: "X recipients selected"

---

### **Step 3: Check Form Validation**

The form validates:
- Title: Required, max 255 characters
- Message: Required, max 1600 characters
- Recipients: At least 1 required
- Sender ID: Optional, max 11 characters
- Schedule: If scheduling, date/time required

**Validation Errors Will Show:**
- Red border on invalid fields
- Error message below field
- Notification at top of page

---

### **Step 4: Test with Minimal Data**

Try sending a simple test SMS:

1. **Title:** Test SMS
2. **Message:** This is a test message
3. **Recipients:** Select just 1 alumni
4. **Delivery:** Send Now
5. Click "Send SMS"

---

### **Step 5: Check Laravel Logs**

View recent errors:
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/Ammusted_alumni
tail -f storage/logs/laravel.log
```

Look for:
- Validation errors
- Database errors
- API errors
- Exception traces

---

### **Step 6: Check Network Tab**

In Browser Developer Tools:

1. Go to **Network** tab
2. Try sending SMS
3. Look for POST request to `/sms`
4. Click on the request
5. Check:
   - **Status Code:** Should be 200
   - **Response:** Check for errors
   - **Payload:** Verify data sent

---

## 🐛 Common Issues & Solutions

### **Issue 1: No Recipients Selected**

**Symptoms:**
- Button disabled
- Error: "Please select at least one recipient"

**Solution:**
1. Use filters to find alumni
2. Click checkboxes to select
3. Or click "Select All Filtered"
4. Verify count updates

---

### **Issue 2: Validation Errors**

**Symptoms:**
- Form doesn't submit
- Red borders on fields
- Error messages shown

**Solution:**
- Fill all required fields
- Check character limits
- Ensure message not empty
- Verify recipients selected

---

### **Issue 3: CSRF Token Mismatch**

**Symptoms:**
- 419 error
- "CSRF token mismatch"

**Solution:**
1. Refresh the page
2. Clear browser cache
3. Try again

---

### **Issue 4: No Alumni with Phone Numbers**

**Symptoms:**
- "0 members found"
- No alumni to select

**Solution:**
1. Check if alumni have phone numbers in database
2. Go to Alumni Directory
3. Verify alumni exist
4. Add phone numbers if missing

---

### **Issue 5: API Key Invalid**

**Symptoms:**
- "Invalid API credentials"
- SMS not sent but no error

**Solution:**
1. Go to API Configuration:
   ```
   http://127.0.0.1:8000/admin/api-config
   ```
2. Verify API key is correct
3. Test connection
4. Update if needed

---

### **Issue 6: Insufficient Balance**

**Symptoms:**
- "Insufficient balance"
- Balance shows 0

**Solution:**
1. Top up MNotify account
2. Minimum GHS 1 required
3. Check balance in API config page

---

### **Issue 7: JavaScript Errors**

**Symptoms:**
- Button doesn't respond
- Form doesn't submit
- Console shows errors

**Solution:**
1. Clear browser cache
2. Hard refresh (Ctrl+Shift+R)
3. Try different browser
4. Check console for specific error

---

## 🧪 Manual Testing Steps

### **Test 1: Single SMS**

1. Go to `/sms/create`
2. Fill form:
   - Title: "Test Single SMS"
   - Message: "Hello, this is a test"
3. Select 1 recipient
4. Click "Send SMS"
5. Check for success message

**Expected Result:**
- Success notification
- Redirect to SMS history
- SMS appears in history
- Recipient receives SMS

---

### **Test 2: Bulk SMS**

1. Go to `/sms/create`
2. Fill form:
   - Title: "Test Bulk SMS"
   - Message: "Bulk test message"
3. Select multiple recipients (3-5)
4. Click "Send SMS"
5. Verify all receive SMS

**Expected Result:**
- Success notification
- All recipients listed
- All marked as "sent"
- All receive SMS

---

### **Test 3: Filtered Recipients**

1. Go to `/sms/create`
2. Use filters:
   - Program: Select a program
   - Or Faculty: Select a faculty
3. Click "Select All Filtered"
4. Send SMS

**Expected Result:**
- Only filtered alumni selected
- SMS sent to correct group
- Filters work correctly

---

### **Test 4: Scheduled SMS**

1. Go to `/sms/create`
2. Fill form
3. Select recipients
4. Choose "Schedule for Later"
5. Set future date/time
6. Click "Schedule SMS"

**Expected Result:**
- Success notification
- SMS marked as "scheduled"
- Will send at specified time

---

## 📊 Verification Checklist

After sending SMS, verify:

- [ ] Success notification appears
- [ ] Redirected to SMS history page
- [ ] SMS appears in history list
- [ ] Status shows "sent" or "sending"
- [ ] Recipient count is correct
- [ ] Cost is calculated
- [ ] SMS balance decreased
- [ ] Recipients actually receive SMS

---

## 🔧 Quick Fixes

### **Fix 1: Clear All Caches**

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/Ammusted_alumni
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### **Fix 2: Check Database**

Verify tables exist:
```sql
SHOW TABLES LIKE 'sms%';
```

Should show:
- sms_messages
- sms_templates
- sms_recipients
- sms_credits
- sms_credit_transactions
- sms_pricing

### **Fix 3: Check Alumni Data**

```sql
SELECT COUNT(*) FROM members WHERE phone IS NOT NULL;
```

Should return number > 0

### **Fix 4: Test API Directly**

```bash
curl "https://sms.pastechsolutions.com/smsapi?key=YOUR_API_KEY&to=233241234567&msg=Test&sender_id=AAMUSTED"
```

Replace YOUR_API_KEY with actual key

---

## 📞 Support

### **If Issue Persists:**

1. **Check Laravel Log:**
   ```bash
   tail -100 storage/logs/laravel.log
   ```

2. **Check Browser Console:**
   - Look for JavaScript errors
   - Check network requests
   - Verify responses

3. **Test API Configuration:**
   ```
   http://127.0.0.1:8000/admin/api-config
   ```
   - Test SMS connection
   - Send test SMS
   - Verify balance

4. **Verify Routes:**
   ```bash
   php artisan route:list | grep sms
   ```

---

## 🎯 Most Likely Causes

Based on the log showing successful balance check but no SMS sent:

1. **No recipients selected** (90% likely)
   - Solution: Select at least one alumni

2. **Validation error** (5% likely)
   - Solution: Check all required fields

3. **JavaScript error** (3% likely)
   - Solution: Check browser console

4. **Form not submitting** (2% likely)
   - Solution: Check network tab

---

## ✅ Success Indicators

You'll know SMS is working when:

1. ✅ Success notification appears
2. ✅ Page redirects to `/sms` (history)
3. ✅ SMS appears in history with "sent" status
4. ✅ Recipient receives the SMS
5. ✅ Balance decreases by cost
6. ✅ No errors in console or logs

---

## 🚀 Next Steps

1. **Open browser console** (F12)
2. **Go to SMS create page**
3. **Try sending a test SMS**
4. **Check console for errors**
5. **Report specific error message**

---

**The most common issue is forgetting to select recipients!**

Make sure you:
1. Use filters to find alumni
2. Click checkboxes to select them
3. Verify "X recipients selected" shows count > 0
4. Then click "Send SMS"

---

**Need more help?** Provide:
- Browser console errors
- Laravel log errors
- Screenshots of the page
- Steps you followed
