#!/bin/bash

###############################################################################
# Hubtel Donations - Build Script
# Creates a distributable ZIP file ready for WordPress.org or manual installation
###############################################################################

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
PLUGIN_SLUG="hubtel-donations"
VERSION="1.0.0"
BUILD_DIR="build"
DIST_DIR="dist"

echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}  Hubtel Donations - Build Script${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""

# Clean previous build
echo -e "${YELLOW}→${NC} Cleaning previous build..."
rm -rf "$BUILD_DIR"
rm -rf "$DIST_DIR"
mkdir -p "$BUILD_DIR"
mkdir -p "$DIST_DIR"

# Copy plugin files
echo -e "${YELLOW}→${NC} Copying plugin files..."
mkdir -p "$BUILD_DIR/$PLUGIN_SLUG"

# Copy main files
cp hubtel-donations.php "$BUILD_DIR/$PLUGIN_SLUG/"
cp readme.txt "$BUILD_DIR/$PLUGIN_SLUG/"
cp LICENSE.txt "$BUILD_DIR/$PLUGIN_SLUG/"
cp README.md "$BUILD_DIR/$PLUGIN_SLUG/"
cp CHANGELOG.md "$BUILD_DIR/$PLUGIN_SLUG/"
cp uninstall.php "$BUILD_DIR/$PLUGIN_SLUG/"

# Copy directories
cp -r includes "$BUILD_DIR/$PLUGIN_SLUG/"
cp -r assets "$BUILD_DIR/$PLUGIN_SLUG/"

# Remove development files
echo -e "${YELLOW}→${NC} Removing development files..."
find "$BUILD_DIR/$PLUGIN_SLUG" -name ".DS_Store" -delete
find "$BUILD_DIR/$PLUGIN_SLUG" -name "Thumbs.db" -delete
find "$BUILD_DIR/$PLUGIN_SLUG" -name ".git*" -delete
find "$BUILD_DIR/$PLUGIN_SLUG" -name ".php-cs-fixer*" -delete
find "$BUILD_DIR/$PLUGIN_SLUG" -name "*.log" -delete

# Create ZIP file
echo -e "${YELLOW}→${NC} Creating ZIP file..."
cd "$BUILD_DIR"
zip -r "../$DIST_DIR/${PLUGIN_SLUG}-${VERSION}.zip" "$PLUGIN_SLUG" -q
cd ..

# Calculate file size
FILE_SIZE=$(du -h "$DIST_DIR/${PLUGIN_SLUG}-${VERSION}.zip" | cut -f1)

# Success message
echo ""
echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}  Build Complete!${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
echo -e "  ${GREEN}✓${NC} ZIP file created: ${GREEN}$DIST_DIR/${PLUGIN_SLUG}-${VERSION}.zip${NC}"
echo -e "  ${GREEN}✓${NC} File size: ${GREEN}$FILE_SIZE${NC}"
echo ""
echo -e "${YELLOW}Next Steps:${NC}"
echo "  1. Test the ZIP file by uploading to WordPress"
echo "  2. Take screenshots for WordPress.org listing"
echo "  3. Submit to WordPress.org plugin repository"
echo ""
echo -e "${YELLOW}WordPress.org Submission:${NC}"
echo "  https://wordpress.org/plugins/developers/add/"
echo ""

# Cleanup build directory (keep dist)
rm -rf "$BUILD_DIR"

exit 0
