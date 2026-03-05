# Living Heritage Events

A WordPress plugin designed for nurseries to manage and display upcoming and past events. It features a custom post type, flexible shortcode layouts (Cards & Carousel), and dedicated event pages.

## Features

- **Custom Post Type**: Easily manage events from the WordPress admin menu.
- **Event Meta**: Dedicated fields for Event Date, Start Time, and End Time.
- **Shortcode Layouts**: Display events in a modern Grid (Cards) or an Autoplaying Carousel.
- **Automatic Filtering**: Events are automatically categorized into "Upcoming" and "Past" sections.
- **Single Event Pages**: Custom-designed templates for individual events, including fixed location details and a "Register Interest" mailto link.
- **Responsive Design**: Mobile-friendly UI that adapts to all screen sizes.

## Installation

1. Upload the `living-heritage-events.php` file and the `includes/`, `assets/`, and `templates/` directories to the `/wp-content/plugins/living-heritage-events/` directory (or keep in root if used as a single file plugin).
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Events > Add New** to create your first event.

## Shortcode Usage

Display events on any page or post using the `[lh_events]` shortcode.

### Basic Usage
```
[lh_events]
```

### Advanced Options

- **Layout**: Choose between `cards` (default) or `carousel`.
  ```
  [lh_events layout="carousel"]
  ```
- **Limit**: Set the maximum number of events to show in each section.
  ```
  [lh_events limit="3"]
  ```

## Customization

The plugin uses the **Poppins** font and follow the branding guidelines of Living Heritage. Styles can be further customized in `assets/css/event-frontend.css`.

## Location Details
Events are pinned to the following fixed location:
- **Address**: 19-20 St. Mary's Place, SO14 3HY, Southampton
- **Phone**: 0238 202 5228
- **Registration**: Email via "Register Interest" button.
