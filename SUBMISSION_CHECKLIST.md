# WordPress.org Submission Checklist

## Pre-Submission Requirements

### Code Quality
- [ ] All PHP files follow WordPress Coding Standards
- [ ] No PHP errors or warnings
- [ ] All user input is sanitized
- [ ] All output is escaped
- [ ] Nonces used for all form submissions
- [ ] No SQL injection vulnerabilities
- [ ] No XSS vulnerabilities
- [ ] GPL v2+ license included

### Functionality
- [ ] Plugin activates without errors
- [ ] Plugin deactivates without errors
- [ ] Uninstall removes all data (uninstall.php works)
- [ ] Settings page works correctly
- [ ] Donation form displays properly
- [ ] Payment integration works
- [ ] Webhooks receive callbacks
- [ ] Email notifications sent
- [ ] Admin panel shows donations correctly

### Documentation
- [ ] readme.txt follows WordPress.org format
- [ ] Installation instructions are clear
- [ ] FAQ section answers common questions
- [ ] Screenshots section describes all images
- [ ] Changelog is up-to-date
- [ ] README.md explains developer setup
- [ ] All functions have docblocks

### Assets
- [ ] Plugin icon created (128x128 and 256x256)
- [ ] Plugin banner created (772x250 and 1544x500)
- [ ] Screenshots taken (at least 3)
- [ ] Screenshots are high quality
- [ ] All images optimized

### Testing
- [ ] Tested on PHP 7.4, 8.0, 8.1, 8.2
- [ ] Tested on WordPress 5.8, 6.0, 6.2, 6.4
- [ ] Tested with default theme (Twenty Twenty-Four)
- [ ] Tested with popular themes (Astra, GeneratePress)
- [ ] Tested with Elementor
- [ ] Tested with Classic Editor
- [ ] Tested with Gutenberg
- [ ] No JavaScript console errors
- [ ] Mobile responsive
- [ ] Cross-browser tested (Chrome, Firefox, Safari, Edge)

### Security Review
- [ ] No hardcoded credentials
- [ ] API keys stored securely
- [ ] No eval() or similar dangerous functions
- [ ] File uploads are validated (if applicable)
- [ ] Remote requests use wp_remote_* functions
- [ ] Database queries use $wpdb->prepare()
- [ ] Current user capabilities checked
- [ ] CSRF protection implemented

### Accessibility
- [ ] Forms have proper labels
- [ ] Keyboard navigation works
- [ ] ARIA labels where appropriate
- [ ] Color contrast meets WCAG standards
- [ ] Screen reader friendly

## Submission Process

### 1. Create ZIP File
```bash
cd /path/to/hubtel-donations
./build.sh
```

### 2. Test ZIP Installation
- [ ] Upload ZIP to test WordPress site
- [ ] Activate plugin
- [ ] Test all functionality
- [ ] Test deactivation
- [ ] Test deletion (uninstall)

### 3. Prepare WordPress.org Assets
- [ ] Upload icon-128x128.png
- [ ] Upload icon-256x256.png
- [ ] Upload banner-772x250.png
- [ ] Upload banner-1544x500.png
- [ ] Upload all screenshots

### 4. Submit to WordPress.org
1. Go to https://wordpress.org/plugins/developers/add/
2. Upload ZIP file
3. Fill out submission form
4. Submit for review

### 5. Wait for Review
- Usually takes 2-14 days
- Check email for review feedback
- Address any issues raised by reviewers

### 6. After Approval
- [ ] Set up SVN repository
- [ ] Commit plugin files to trunk
- [ ] Tag first release
- [ ] Upload assets to /assets/ directory
- [ ] Announce launch

## WordPress.org Guidelines Compliance

### Must Have
- [x] Unique functionality
- [x] GPL compatible license
- [x] No obfuscated code
- [x] No phone-home code (except Hubtel API)
- [x] Proper naming (no WordPress in plugin name)
- [x] No including external code/libraries without license
- [x] Readme.txt file
- [x] Stable version tag
- [x] Tested up to version

### Must Not Have
- [x] No spam/malware
- [x] No affiliate links in code
- [x] No undisclosed premium features
- [x] No trademark infringement
- [x] No direct selling in plugin
- [x] No calling external APIs without permission (Hubtel is expected)

## Post-Submission Maintenance

### Regular Updates
- [ ] Test with new WordPress versions
- [ ] Test with new PHP versions
- [ ] Update "Tested up to" in readme.txt
- [ ] Address support forum questions
- [ ] Fix reported bugs
- [ ] Add requested features (if appropriate)

### Version Control
- [ ] Use semantic versioning (MAJOR.MINOR.PATCH)
- [ ] Update CHANGELOG.md with each release
- [ ] Tag releases in SVN
- [ ] Maintain backward compatibility

## Resources

- **WordPress.org Plugin Guidelines:** https://developer.wordpress.org/plugins/wordpress-org/
- **Plugin Handbook:** https://developer.wordpress.org/plugins/
- **Coding Standards:** https://developer.wordpress.org/coding-standards/
- **Plugin Security:** https://developer.wordpress.org/plugins/security/
- **SVN Documentation:** https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/

## Support Channels

After approval, monitor these regularly:
- WordPress.org support forum
- GitHub issues (if you create a repo)
- Email from users
- Social media mentions

## Notes

- First submission can take up to 14 days for review
- Respond promptly to reviewer feedback
- Be professional and courteous
- Read the plugin guidelines thoroughly
- Join WordPress.org Slack for plugin developer community
