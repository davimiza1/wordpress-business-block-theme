# Elevate Business — WordPress Block Theme

An original full-site-editing WordPress theme for agencies, consultants, technology firms, and modern service businesses.

Built by [Muhammad Dawood](https://github.com/davimiza1), Senior WordPress Developer at [Tvoxel Technologies](https://tvoxel.com/).

![Elevate Business homepage](screenshot.png)

## Highlights

- Native WordPress block theme with no page-builder dependency
- Conversion-focused business homepage
- Responsive navigation and mobile layouts
- Four reusable block patterns
- Page, post, archive, search, blog, and 404 templates
- Fluid typography and spacing
- Accessible color contrast and visible keyboard focus
- Reduced-motion support
- Editor styles that match the front end
- Lightweight PHP and CSS with no JavaScript dependency

## Included patterns

1. Hero with business dashboard
2. Three business services
3. Results and testimonial
4. Consultation call to action

Patterns are available in the Site Editor under the **Elevate Business** category.

## Installation

1. Download the repository as a ZIP.
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
3. Upload and activate the theme.
4. Open **Appearance → Editor**.
5. Add your logo, navigation, business details, and real content.
6. Create posts with featured images to populate the homepage insights section.

## Customization

The theme exposes its design tokens through `theme.json`:

- Navy, teal, mint, orange, sand, cloud, ink, and white palette
- Fluid display and content typography
- Consistent spacing scale
- Content width of 760px and wide width of 1180px

Change these global values in the Site Editor or adapt `theme.json` for a child project.

## Structure

```text
wordpress-business-block-theme/
├── parts/             Header and footer
├── patterns/          Reusable business sections
├── templates/         Site templates
├── preview/           Standalone portfolio preview
├── functions.php      Theme setup
├── style.css          Theme metadata and custom styles
└── theme.json         Global design system
```

## Requirements

- WordPress 6.4+
- PHP 7.4+

## Portfolio note

All names, metrics, testimonials, and contact details are fictional demonstration content. Replace them before using the theme for a real organization.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

