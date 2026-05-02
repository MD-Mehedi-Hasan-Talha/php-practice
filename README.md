# PHP Practice Hub

A dynamic, self-updating practice repository for learning and experimenting with PHP concepts. This project serves as a personal learning studio where new practice files are automatically discovered and displayed on an elegant web interface.

## Purpose

This repository was created to provide a structured and organized way to track PHP learning progress. Rather than keeping scattered practice files, this hub offers:

- **Centralized Practice Management**: All PHP practice files in one place
- **Automatic File Discovery**: No manual updates needed - files are automatically detected
- **Smart Date Parsing**: Files are automatically sorted by date and displayed in Bengali
- **Professional UI**: A modern, responsive interface for browsing practice files
- **Learning Progression**: Visual history of practice sessions organized chronologically

## Features

- **Automatic File Detection**: Scans directory for PHP files (except index.php)
- **Smart Date Recognition**: Parses filenames in format `d-m-Y.php` and converts to Bengali dates
- **Bengali Localization**: Month names and numerals displayed in Bengali
- **Chronological Sorting**: Files displayed in descending order (newest first)
- **Modern UI**: Responsive grid-based card layout with hover effects
- **Direct Access**: One-click access to any practice file
- **Mobile Friendly**: Works seamlessly on all devices

## Getting Started

### Prerequisites

- **PHP 7.0+**: Required for running PHP files
- **Web Server**: Apache (XAMPP), Nginx, or any PHP-enabled server
- **Browser**: Any modern web browser (Chrome, Firefox, Safari, Edge)

### Installation

1. **Clone or Download the Repository**
   ```bash
   git clone https://github.com/MD-Mehedi-Hasan-Talha/php-practice.git
   # or download as ZIP and extract
   ```

2. **Place in Web Root**
   - If using XAMPP: Move to `C:\xampp\htdocs\php\`
   - If using other servers: Place in your web directory

3. **Access via Browser**
   ```
   http://localhost/php/
   # or
   http://localhost:8000/php/index.php
   ```

4. **That's it!** The index page will automatically load and display all practice files.

## How to Use

### Creating New Practice Files

1. **Create a new PHP file** with the naming convention: `d-m-Y.php`
   - Example: `5-5-2026.php` (May 5, 2026)
   - Example: `15-6-2026.php` (June 15, 2026)

2. **Add your PHP code** to the file
   ```php
   <?php
   // Your practice code here
   echo "Hello, PHP!";
   ?>
   ```

3. **Save the file** in the same directory as `index.php`

4. **Visit the index page** - your new file will automatically appear!

### File Naming Convention

The system recognizes files with the pattern: `d-m-Y.php` or `dd-mm-yyyy.php`

| Format | Example | Display |
|--------|---------|---------|
| `d-m-Y.php` | `2-5-2026.php` | ২ মে ২০২৬ |
| `dd-mm-yyyy.php` | `05-05-2026.php` | ৫ মে ২০২৬ |

**Non-standard filenames** (e.g., `practice.php`, `test.php`) will display as-is without date parsing.

### File Sorting

Files are automatically sorted by:
1. **Parsed Date** (if filename matches the date pattern)
2. **File Modification Time** (as fallback)
3. **Descending Order** (newest first)

## Project Structure

```
php/
├── index.php             # Main hub - displays practice files
├── 2-5-2026.php          # Practice file (May 2, 2026)
├── 15-5-2026.php         # Practice file (May 15, 2026)
├── README.md             # This file
└── .git/                 # Git repository
```

## Learning Topics

This hub is used to practice and learn:

- PHP Data Types (strings, integers, floats, arrays, objects)
- Variables and Constants
- Control Structures (if/else, switch, loops)
- Functions and Scope
- Arrays and Associative Arrays
- String Manipulation
- Form Handling
- Database Operations
- Object-Oriented Programming (OOP)
- Error Handling and Debugging

## Technical Details

### How It Works

1. **getPracticeFiles()** function scans the directory
2. For each `.php` file (except index.php):
   - Attempts to parse date from filename using regex
   - Extracts day, month, year
   - Creates timestamp for sorting
3. **formatDateInBengali()** converts dates to Bengali format
4. Files are sorted in descending order (newest first)
5. **HTML template** renders the files as clickable cards

### Key Functions

- `getPracticeFiles()` - Scans directory and returns sorted file array
- `formatDateInBengali($year, $month, $day)` - Converts dates to Bengali format
- `convertToBengaliNumerals($number)` - Converts English digits to Bengali numerals

## Live Access

**Local Development**:
```
http://localhost/php/
http://localhost/php/index.php
```

**Production** (when deployed):
- Will be accessible at your domain
- Ensure proper file permissions are set

## Example Practice File

Here's a simple example of what a practice file might contain:

```php
<?php
// Practice: Working with Arrays
$fruits = ['Apple', 'Banana', 'Orange'];

echo "<h1>My Fruit List</h1>";
echo "<ul>";
foreach ($fruits as $fruit) {
    echo "<li>$fruit</li>";
}
echo "</ul>";
?>
```

## Configuration

The system requires no configuration by default. However, you can customize:

- **Month Names**: Edit the `$bengaliMonths` array in the `formatDateInBengali()` function
- **Styling**: Modify CSS in the `<style>` section of `index.php`
- **File Extension**: Change `glob($currentDir . '/*.php')` to scan for different file types

## Troubleshooting

**Problem**: Files not showing up
- **Solution**: Ensure filenames end with `.php` and aren't named `index.php`

**Problem**: Dates showing incorrectly
- **Solution**: Use the format `d-m-Y.php` (e.g., `2-5-2026.php`)

**Problem**: 404 Error when accessing a file
- **Solution**: Check file permissions and ensure the file exists in the same directory

## License

This project is released under the **MIT License**.

```
MIT License

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
```

See [LICENSE](LICENSE) file for complete details.

## Author

**MD. Mehedi Hasan Talha**
- 📧 Email: [[mdmehedihasantalha2006@gmail.com](mailto:mdmehedihasantalha2006@gmail.com)]
- 🔗 GitHub: [[MD-Mehedi-Hasan-Talha](https://github.com/MD-Mehedi-Hasan-Talha)]
- 💼 Portfolio: [[Portfolio](https://md-talha.vercel.app/)]

## Contributing

This is a personal learning project, but contributions and suggestions are welcome!

To contribute:
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/improvement`)
3. Commit your changes (`git commit -m 'Add improvement'`)
4. Push to the branch (`git push origin feature/improvement`)
5. Open a Pull Request

## Support

If you encounter any issues or have questions:
- Check the Troubleshooting section above
- Review the code comments in `index.php`
- Create an issue in the repository

## Changelog

### Version 1.0
- ✅ Initial project creation
- ✅ Automatic file discovery system
- ✅ Bengali date formatting
- ✅ Responsive UI with card layout
- ✅ README documentation

## Resources

Helpful PHP learning resources:

- [PHP Official Documentation](https://www.php.net/docs.php)
- [W3Schools PHP Tutorial](https://www.w3schools.com/php/)
- [PHP The Right Way](https://phptherightway.com/)
- [Modern PHP Best Practices](https://www.laravelio.com/)

## Acknowledgments

- Inspired by the need for organized learning
- Built with PHP and modern web standards
- Special thanks to the PHP community

---

**Happy Learning!**

*Last Updated: May 2, 2026*
