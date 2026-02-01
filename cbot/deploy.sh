#!/bin/bash

# Baizid Online (BOL) Chatbot Deployment Script
# Usage: ./deploy.sh

set -e  # Exit on any error

echo "========================================"
echo " Baizid Online (BOL) Chatbot Deployment"
echo "========================================"
echo

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if running from correct directory
if [ ! -f "production/index.html" ]; then
    print_error "Please run this script from the project root directory"
    exit 1
fi

# Create backup of existing deployment if it exists
if [ -d "deployed" ]; then
    print_status "Creating backup of existing deployment..."
    if [ -d "backup" ]; then
        rm -rf backup
    fi
    cp -r deployed backup
    print_status "Backup created in 'backup' folder"
fi

# Create fresh deployment directory
print_status "Creating deployment directory..."
rm -rf deployed
mkdir -p deployed

# Copy production files
print_status "Copying production files..."
cp production/index.html deployed/
cp production/ai-chat.php deployed/
cp production/config.php deployed/
cp production/.htaccess deployed/
cp production/DEPLOYMENT.md deployed/

# Verify file copies
files_to_check=("index.html" "ai-chat.php" "config.php" ".htaccess" "DEPLOYMENT.md")
for file in "${files_to_check[@]}"; do
    if [ ! -f "deployed/$file" ]; then
        print_error "Failed to copy $file"
        exit 1
    fi
done

print_status "All files copied successfully"

# Set appropriate permissions
print_status "Setting file permissions..."
chmod 644 deployed/index.html
chmod 644 deployed/ai-chat.php
chmod 600 deployed/config.php  # Secure configuration file
chmod 644 deployed/.htaccess
chmod 644 deployed/DEPLOYMENT.md

print_status "File permissions set"

# Create deployment info
print_status "Creating deployment manifest..."
cat > deployed/DEPLOYMENT_INFO.txt << EOF
Baizid Online (BOL) Chatbot Deployment
Deployment Date: $(date)
Files:
$(ls -la deployed/*.html deployed/*.php deployed/.htaccess 2>/dev/null || true)

Permissions:
index.html: 644
ai-chat.php: 644
config.php: 600 (secure)
.htaccess: 644
DEPLOYMENT.md: 644
EOF

# Validate deployment
print_status "Validating deployment..."

# Check if all required files exist and are readable
validation_failed=0

for file in "deployed/index.html" "deployed/ai-chat.php" "deployed/config.php"; do
    if [ ! -f "$file" ]; then
        print_error "$(basename $file) missing"
        validation_failed=1
    elif [ ! -r "$file" ]; then
        print_error "$(basename $file) not readable"
        validation_failed=1
    fi
done

# Check PHP syntax
if command -v php >/dev/null 2>&1; then
    print_status "Checking PHP syntax..."
    if php -l deployed/ai-chat.php && php -l deployed/config.php; then
        print_status "PHP syntax is valid"
    else
        print_error "PHP syntax error found"
        validation_failed=1
    fi
else
    print_warning "PHP not found for syntax checking"
fi

if [ $validation_failed -ne 0 ]; then
    print_error "Deployment validation failed"
    exit 1
fi

print_status "Validation passed"

# Create upload script for convenience
print_status "Creating upload helper..."
cat > deployed/upload.sh << 'EOF'
#!/bin/bash
# Upload script for BOL Chatbot
# Configure your server details below

SERVER="your-server.com"
USER="your-username"
REMOTE_PATH="/var/www/html/"

echo "Uploading BOL Chatbot to $SERVER..."
scp -r ./* $USER@$SERVER:$REMOTE_PATH

echo "Setting permissions on server..."
ssh $USER@$SERVER "cd $REMOTE_PATH && chmod 644 index.html ai-chat.php .htaccess DEPLOYMENT.md && chmod 600 config.php"

echo "Upload complete!"
EOF

chmod +x deployed/upload.sh

# Summary
echo
echo "========================================"
echo "  DEPLOYMENT COMPLETED SUCCESSFULLY!"
echo "========================================"
echo
echo "📁 Deployment folder: ./deployed/"
echo "📋 Instructions: deployed/DEPLOYMENT.md"
echo "🔧 Upload helper: deployed/upload.sh"
echo
if [ -d "backup" ]; then
    echo "💾 Backup created: ./backup/"
fi
echo
print_status "Next Steps:"
echo "1. Review files in 'deployed' folder"
echo "2. Configure API key in config.php (optional)"
echo "3. Upload files to your web server"
echo "4. Set proper permissions on server"
echo "5. Test the chatbot"
echo
print_status "Quick Test Command:"
echo "cd deployed && python3 -m http.server 8000"
echo "Then visit: http://localhost:8000"
echo

# Ask if user wants to test locally
if command -v python3 >/dev/null 2>&1; then
    read -p "Start local test server? (y/n): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        cd deployed
        print_status "Starting local test server on http://localhost:8000"
        print_status "Press Ctrl+C to stop"
        python3 -m http.server 8000
    fi
fi

echo "Deployment ready for production!"