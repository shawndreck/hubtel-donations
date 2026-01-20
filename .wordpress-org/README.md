# WordPress.org Plugin Assets

This directory contains assets for the WordPress.org plugin listing.

## Required Assets

### Plugin Icon
- **icon-128x128.png** - Small icon (128x128px)
- **icon-256x256.png** - Large icon (256x256px)
- SVG format also supported: **icon.svg**

### Plugin Banner
- **banner-772x250.png** - Standard banner (772x250px)
- **banner-1544x500.png** - Retina banner (1544x500px)

### Screenshots
- **screenshot-1.png** - Donation form on frontend
- **screenshot-2.png** - Admin donations list
- **screenshot-3.png** - Individual donation details
- **screenshot-4.png** - Plugin settings page
- **screenshot-5.png** - Email confirmation example

## Creating Assets

### Icon Guidelines
- Square format (1:1 ratio)
- PNG or SVG format
- Transparent background recommended
- Simple, recognizable design
- Include Hubtel branding/colors

### Banner Guidelines
- 772x250px (standard) or 1544x500px (retina)
- Highlight key features
- Include plugin name
- Use eye-catching colors
- Maintain professionalism

### Screenshot Guidelines
- Actual plugin screenshots
- High resolution (1280x800 or larger)
- Show real functionality
- No placeholder text
- Clean, professional appearance

## Upload to WordPress.org

These assets are uploaded separately via SVN to:
```
https://plugins.svn.wordpress.org/hubtel-donations/assets/
```

NOT included in the plugin ZIP file.

## Tools for Creating Assets

- **Canva** - Easy banner/icon creation
- **Figma** - Professional design tool
- **GIMP** - Free image editor
- **Photoshop** - Professional image editor

## Example Structure

```
.wordpress-org/
├── README.md (this file)
├── icon-128x128.png
├── icon-256x256.png
├── banner-772x250.png
├── banner-1544x500.png
├── screenshot-1.png
├── screenshot-2.png
├── screenshot-3.png
├── screenshot-4.png
└── screenshot-5.png
```

## Notes

- Create placeholder images for now
- Professional assets can be created before WordPress.org submission
- Screenshot descriptions are in readme.txt file
- Assets directory is NOT included in distributed plugin ZIP
