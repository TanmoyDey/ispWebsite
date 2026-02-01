# Baizid Online (BOL) - Production Deployment Guide

## 🚀 Quick Deployment

### 1. Upload Files
Upload these files to your web server's public directory:
- `index.html` - Main website with chat widget
- `ai-chat.php` - Chat API endpoint  
- `config.php` - Configuration settings
- `.htaccess` - Apache configuration (optional but recommended)

### 2. Set File Permissions
```bash
chmod 644 index.html
chmod 644 ai-chat.php  
chmod 600 config.php  # Secure configuration file
chmod 755 .htaccess
```

### 3. Configure API (Optional)
If using real AI service, edit `config.php`:
```php
define('AI_API_KEY', 'your-actual-api-key');
define('AI_API_URL', 'https://your-ai-provider.com/v1/chat/completions');
define('AI_MODEL', 'your-model-name');
```

### 4. Test Deployment
1. Open `index.html` in browser
2. Click chat widget (bottom-right)
3. Test with: "প্যাকেজ কি?" or "What packages?"

## 🔧 Server Requirements

### Minimum Requirements
- PHP 7.4+
- cURL extension enabled
- Apache/Nginx web server
- 50MB disk space

### Recommended
- PHP 8.0+
- SSL certificate
- Gzip compression enabled

## 📁 File Structure
```
/your-web-root/
├── index.html          # Main website
├── ai-chat.php         # Chat API
├── config.php          # Configuration (secure)
├── chat_logs.txt       # Auto-generated logs
└── .htaccess           # Apache config
```

## 🛡️ Security Checklist

- ✅ API keys stored server-side only
- ✅ Input sanitization enabled  
- ✅ Rate limiting active (10 req/min)
- ✅ Config file permissions set to 600
- ✅ Error display disabled in production
- ✅ CORS headers properly configured

## 🌐 Integration Options

### Option 1: Full Page
Use as complete ISP website with integrated chat.

### Option 2: Chat Widget Only
Extract chat widget code to embed in existing site:

```html
<!-- Add to your existing site's head -->
<style>
/* Copy CSS from index.html .chat-widget section */
</style>

<!-- Add before closing body tag -->
<script>
/* Copy JavaScript from index.html */
</script>

<!-- Chat widget HTML -->
<div class="chat-widget">
    <!-- Copy widget HTML from index.html -->
</div>
```

## 🔍 Testing Checklist

- [ ] Chat widget loads properly
- [ ] Messages send/receive work
- [ ] Bengali responses work correctly
- [ ] English responses work correctly  
- [ ] Non-ISP queries are redirected
- [ ] Rate limiting functions
- [ ] Mobile responsive design
- [ ] No PHP errors in logs

## 📊 Monitoring

### Log Files
- Chat logs: `chat_logs.txt`
- PHP errors: Server error logs
- Apache/Nginx access logs

### Performance
- Monitor response times
- Check rate limiting effectiveness
- Review chat logs for common issues

## 🔄 Updates

### To Update Responses
Edit `ai-chat.php` mock responses array:
```php
$mockResponses = [
    'keyword' => 'New response text',
    // Add more as needed
];
```

### To Add Real AI
1. Get API key from provider
2. Update `config.php` 
3. Test API connection
4. Deploy with backup

## 🚨 Troubleshooting

### Common Issues

**Chat not working:**
1. Check PHP error logs
2. Verify cURL extension
3. Check file permissions
4. Test API endpoint directly

**Slow responses:**
1. Enable caching
2. Check server resources
3. Optimize PHP settings
4. Consider CDN

**Security warnings:**
1. Update `config.php` permissions
2. Check for exposed API keys
3. Review server security settings

---

**Deployment Status:** ✅ Ready for production
**Support:** Contact your web hosting provider if issues persist