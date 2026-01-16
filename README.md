# Šinterice Dobra Srca

Custom WordPress theme and functionality for Šinterice Dobra Srca, a cat 
rescue nonprofit in Croatia.

## About the Project

Built on Astra, this custom theme provides a complete adoption management 
system with advanced search capabilities and automated features to help 
connect abandoned cats with loving homes.

## Built With

- WordPress
- Astra Theme (parent)
- PHP, JavaScript, CSS

## Custom Development

### Cat Management System (Macke CPT)

**Custom Post Type** with specialized features:
- Dynamic age calculation from birth date
- Custom taxonomies (gender, birth year)
- Gallery management
- Custom fields (location, sponsor, birth date with datepicker)
- Custom single template for adoption listings

**Key Feature:** Age automatically updates based on stored birth date

### Cat Search & Filter Plugin

Custom-built plugin enabling visitors to find adoptable cats by:
- Gender (Spol)
- Birth year ranges
- Search functionality

### News System (Novosti CPT)

Custom post type with sticky post functionality for highlighting important 
updates and rescue stories.

### Extensible Framework

Projects and Activities post types with year-based organization and custom 
menu walker, ready for future content expansion.

## Theme Components

Custom templates and functionality:
- functions.php - Core customizations and integrations
- style.css - Brand styling
- Custom page templates (activities, projects)
- Custom archive templates
- Taxonomy templates for year-based filtering

## Live Site

https://sintericedobrasrca.hr/