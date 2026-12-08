# Aashvi Designs website

WordPress + WooCommerce store for **Aashvi Designs** (handwoven Kuthampully sarees, delivered across the UAE), hosted on Hostinger.

This repository holds the **Aashvi Designs child theme** for the free Twenty Twenty-Five parent theme. WordPress core, WooCommerce and the parent theme are never modified.

## What is here

| Path | What it is |
| --- | --- |
| `aashvi-designs/` | The child theme (upload as a zip in Appearance > Themes > Add New Theme > Upload Theme) |
| `aashvi-designs/theme.json` | Brand colours, fonts, spacing and button styles (from the brand kit) |
| `aashvi-designs/patterns/` | Homepage sections, header and footer as editable block patterns |
| `aashvi-designs/templates/front-page.html` | Homepage template |
| `aashvi-designs/inc/` | Aashvi Settings (WhatsApp, AED label), WhatsApp enquiry buttons, saree product fields, Aashvi Store admin panel |
| `brand/` | Transparent logo and brand kit colour tokens |
| `scripts/build-zip.sh` | Builds the installable zip into `dist/` |

## Install or update the theme

1. Run `scripts/build-zip.sh` (or download the zip from the project Library).
2. WordPress admin > Appearance > Themes > Add New Theme > Upload Theme > choose the zip > Install Now.
3. For an update, choose **Replace current with uploaded**.

Twenty Twenty-Five and WooCommerce must be installed. Full setup and admin instructions are in the project's setup guide.

## Requirements

WordPress 6.7+ (tested with 7.2), PHP 7.4+ (8.3 recommended; WooCommerce 11.6 needs 8.1+), WooCommerce.

Fonts: Cormorant Garamond, Mulish and Noto Serif Malayalam, self-hosted, SIL Open Font License 1.1.
