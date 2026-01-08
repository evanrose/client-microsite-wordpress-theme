# Health Care Services Microsite WordPress Theme

This "sub-theme" adds a completely differently branded health care microsite theme within an existing theme. The existing theme may only be minimally modified.

The Health Care Services microsite theme assumes the installation of Advanced Custom Fields Pro as well as the current site's data and functionality.

## Installation

Do not replace the `acf-json` directory. Copy the `.json` file(s) inside the directory to the existing `acf-json` directory and then "sync" within the ACF tab in wp-admin.

Drop the remaining files into the current theme and add `include('functions-hcs.php');` to the theme's `functions.php` file.
