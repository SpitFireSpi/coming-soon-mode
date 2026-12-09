# Coming Soon Mode

A WordPress maintenance mode plugin that displays a Coming Soon message to website visitors.

**Type:** Plugin  
**Author:** Charlie Vazquez  
**Course:** COSW 240  
**Version:** 0.1.0

## Overview

Coming Soon Mode is a WordPress plugin that allows administrators to display a Coming Soon or maintenance message while their website is being developed or updated.

The goal is to give visitors a professional message explaining that the website is temporarily unavailable while administrators continue working behind the scenes.

## Planned Features

- Coming Soon / Maintenance Mode toggle
- Customizable background image and message
- Notification signup for visitors
- Contact Us button
- Timer showing how long the site has been in maintenance mode

## How It Will Work

### For Visitors

Visitors will see a Coming Soon page with a background image, message, timer, notification signup, and Contact Us option.

### Behind the Scenes

Administrators will be able to enable or disable Coming Soon Mode through the WordPress dashboard.

The plugin will use PHP for WordPress functionality, CSS for styling, and JavaScript for interactive features.

## Planned File Structure

```text
coming-soon-mode/
├── .gitignore
├── README.md
└── coming-soon-mode.php
```

## Project Milestones

- [x] Write the project plan in README.md
- [ ] Research WordPress plugin development
- [ ] Create the plugin code
- [ ] Test the plugin

## Questions and Challenges

I will need to learn how to create a plugin settings page, enable and disable maintenance mode, and display a custom Coming Soon page to visitors.

## Resources

- [WordPress Plugin Developer Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Plugin Basics](https://developer.wordpress.org/plugins/plugin-basics/)



## Alpha Status

### Working Features
- [x] Coming Soon landing page displays to website visitors.
- [x] WordPress administrators can access the normal website.
- [x] Live elapsed-time timer.
- [x] Email notification form displays a confirmation message.
- [x] Contact Us button with placeholder email address.
- [x] Responsive layout with dark gradient background.

### Placeholder Features
- [ ] Email addresses are not saved or sent.
- [ ] Contact email still uses hello@example.com.
- [ ] Background image customization is not implemented.
- [ ] Timer currently tracks elapsed time rather than counting down to a launch date.

### Known Limitations
- The plugin does not yet include a settings page.
- Notification functionality is currently a visual demonstration only.

### Alpha Testing
- [x] Plugin activates successfully in WordPress.
- [x] Coming Soon page displays correctly.
- [x] Timer works.
- [x] Notification form displays confirmation.
- [x] Plugin tested on a second WordPress installation.
