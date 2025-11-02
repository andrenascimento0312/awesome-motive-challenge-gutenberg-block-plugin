# André Nascimento - Awesome Motive Challenge Plugin

A WordPress plugin that retrieves data from a remote API endpoint and displays it via Gutenberg block and admin page.

## Features

- **API Integration**: Fetches data from external API with 1-hour caching
- **AJAX Endpoint**: WordPress AJAX endpoint accessible with or without authentication
- **Gutenberg Block**: Custom block with column visibility controls
- **Admin Dashboard**: WP Mail SMTP-style admin page with refresh capability
- **WP-CLI Command**: Force refresh data via command line
- **Modern Architecture**: MVC pattern with PSR-4 autoloading
- **Security**: Proper sanitization, validation, and nonce verification
- **Internationalization**: All strings are translatable

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher
- Node.js 14+ and npm (for building blocks)
- Composer (for autoloading)

## Installation

1. Clone or download this repository to your WordPress plugins directory:
   ```bash
   cd wp-content/plugins/
   git clone [repository-url] awesome-motive-plugin
   cd awesome-motive-plugin
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node.js dependencies:
   ```bash
   npm install
   ```

4. Build the Gutenberg block:
   ```bash
   npm run build
   ```

5. Activate the plugin in WordPress admin panel

## Usage

### Admin Dashboard

1. Navigate to **Challenge Data** in the WordPress admin menu
2. View the data retrieved from the API
3. Click **Refresh Data** to force a fresh fetch from the API

### Gutenberg Block

1. Create or edit a post/page
2. Add the **Challenge Data Table** block
3. Use the block settings sidebar to toggle column visibility
4. Publish/update the post to see the data on the frontend

### WP-CLI Command

Force refresh the cached data:

```bash
wp awesome-motive refresh-data
```

### AJAX Endpoint

The plugin exposes a public AJAX endpoint that can be accessed via:

```javascript
jQuery.ajax({
    url: ajaxurl,
    type: 'POST',
    data: {
        action: 'awesome_motive_get_data'
    },
    success: function(response) {
        console.log(response.data);
    }
});
```

## Development

### Project Structure

```
awesome-motive-plugin/
├── src/
│   ├── Core/           # Plugin initialization and loader
│   ├── Controller/     # AJAX, Admin, and Block controllers
│   ├── Model/          # Data models
│   ├── Service/        # API service with caching
│   ├── CLI/            # WP-CLI commands
│   └── View/           # Admin page templates
├── blocks/
│   └── challenge-data/ # Gutenberg block source
│       ├── src/        # React/JS source files
│       └── build/      # Compiled files
├── assets/
│   ├── css/            # Admin styles
│   └── js/             # Admin scripts
└── languages/          # Translation files
```

### Architecture

The plugin follows **MVC (Model-View-Controller)** architecture with **PSR-4** autoloading:

- **Models**: Handle data structure and validation
- **Views**: Render HTML templates
- **Controllers**: Handle requests and responses
- **Services**: Business logic and external integrations

### Building for Development

Start the development server with hot reload:

```bash
npm start
```

### Building for Production

Build optimized files:

```bash
npm run build
```

### Code Quality

Run PHP CodeSniffer:

```bash
composer phpcs
```

Run PHPStan:

```bash
composer phpstan
```

Run JavaScript linting:

```bash
npm run lint:js
```

## API Endpoint

The plugin fetches data from:
- **URL**: `https://miusage.com/v1/challenge/1/`
- **Method**: GET
- **Cache Duration**: 1 hour

## Security

- All user inputs are sanitized using WordPress functions
- AJAX requests use nonce verification
- Admin actions require `manage_options` capability
- Data is escaped on output

## Internationalization

All user-facing strings are wrapped with translation functions:
- `__()` for simple strings
- `esc_html__()` for escaped strings
- `sprintf()` for dynamic content

Text domain: `awesome-motive-plugin`

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- WordPress Gutenberg editor requirements

## Author

**André Nascimento**
- GitHub: [@andrenascimento](https://github.com/andrenascimento)

## License

GPL v2 or later

## Changelog

### 1.0.0
- Initial release
- API integration with caching
- Gutenberg block with column controls
- Admin dashboard page
- WP-CLI command support
