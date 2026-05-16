<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Frontend Routes
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('projects', 'Home::projects');
$routes->get('projects/(:any)', 'Home::project_detail/$1');
$routes->get('blog', 'Blog::index');
$routes->get('blog/category/(:segment)', 'Blog::category/$1');
$routes->get('blog/(:any)', 'Blog::detail/$1');
$routes->get('gallery', 'Home::latest_updates'); // Redirect or reuse method
$routes->get('latest-updates', 'Home::latest_updates');
$routes->get('latest-updates/(:segment)', 'Home::update_detail/$1');
$routes->get('contact', 'Home::contact');
$routes->post('contact/submit', 'Home::submitEnquiry');
$routes->get('become-a-partner', 'Home::become_a_partner');
$routes->post('become-a-partner/submit', 'Home::submitAgentRegistration');
$routes->get('page/(:any)', 'Home::page/$1');
$routes->get('property-type/(:segment)', 'Home::projectsByType/$1');
$routes->get('location/(:segment)', 'Home::projectsByLocation/$1');
$routes->get('approval/(:segment)', 'Home::projectsByApproval/$1');

// Admin Routes
$routes->get('admin', function() {
    return redirect()->to(base_url('admin/dashboard'));
});

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    // Public admin routes (No Filter)
    $routes->get('login', 'Auth::login');
    $routes->get('auth/login', 'Auth::login'); // Added to handle GET requests to this URL
    $routes->post('auth/login', 'Auth::attemptLogin');
    
    // Protected admin routes (Wrapped with adminAuth filter)
    $routes->group('', ['filter' => 'adminAuth'], function($routes) {
        $routes->get('logout', 'Auth::logout');
        $routes->get('dashboard', 'Dashboard::index');
        
        // Projects CRUD
        $routes->get('projects', 'Projects::index');
        $routes->get('projects/create', 'Projects::create');
        $routes->post('projects/store', 'Projects::store');
        $routes->get('projects/edit/(:num)', 'Projects::edit/$1');
        $routes->post('projects/update/(:num)', 'Projects::update/$1');
        $routes->get('projects/delete/(:num)', 'Projects::delete/$1');

        // Blogs CRUD
        $routes->get('blogs', 'Blogs::index');
        $routes->get('blogs/create', 'Blogs::create');
        $routes->post('blogs/store', 'Blogs::store');
        $routes->get('blogs/edit/(:num)', 'Blogs::edit/$1');
        $routes->post('blogs/update/(:num)', 'Blogs::update/$1');
        $routes->get('blogs/delete/(:num)', 'Blogs::delete/$1');

        // Enquiries
        $routes->get('enquiries', 'Enquiries::index');
        $routes->get('enquiries/export/(:segment)', 'Enquiries::export/$1');
        $routes->post('enquiries/store', 'Enquiries::store');
        $routes->get('enquiries/delete/(:num)', 'Enquiries::delete/$1');

        // Properties Metadata
        $routes->get('property-types', 'PropertyTypes::index');
        $routes->get('property-types/create', 'PropertyTypes::create');
        $routes->post('property-types/store', 'PropertyTypes::store');
        $routes->get('property-types/edit/(:num)', 'PropertyTypes::edit/$1');
        $routes->post('property-types/update/(:num)', 'PropertyTypes::update/$1');
        $routes->get('property-types/delete/(:num)', 'PropertyTypes::delete/$1');

        $routes->get('cities', 'Cities::index');
        $routes->get('cities/create', 'Cities::create');
        $routes->post('cities/store', 'Cities::store');
        $routes->get('cities/edit/(:num)', 'Cities::edit/$1');
        $routes->post('cities/update/(:num)', 'Cities::update/$1');
        $routes->get('cities/delete/(:num)', 'Cities::delete/$1');

        $routes->get('approval-types', 'ApprovalTypes::index');
        $routes->get('approval-types/create', 'ApprovalTypes::create');
        $routes->post('approval-types/store', 'ApprovalTypes::store');
        $routes->get('approval-types/edit/(:num)', 'ApprovalTypes::edit/$1');
        $routes->post('approval-types/update/(:num)', 'ApprovalTypes::update/$1');
        $routes->get('approval-types/delete/(:num)', 'ApprovalTypes::delete/$1');

        // CRM & Plot Management
        $routes->get('plot-management', 'PlotManagement::index');
        $routes->get('plot-management/create', 'PlotManagement::create');
        $routes->post('plot-management/store', 'PlotManagement::store');
        $routes->post('plot-management/update/(:num)', 'PlotManagement::update/$1');
        $routes->get('plot-management/delete/(:num)', 'PlotManagement::delete/$1');

        $routes->get('customers', 'Customers::index');
        $routes->get('customers/create', 'Customers::create');
        $routes->post('customers/store', 'Customers::store');
        $routes->get('customers/view/(:num)', 'Customers::view/$1');
        $routes->post('customers/store_interaction/(:num)', 'Customers::store_interaction/$1');
        $routes->post('customers/assign_plot/(:num)', 'Customers::assign_plot/$1');
        $routes->get('customers/get_available_plots/(:num)', 'Customers::get_available_plots/$1');
        $routes->get('customers/edit/(:num)', 'Customers::edit/$1');
        $routes->post('customers/update/(:num)', 'Customers::update/$1');
        $routes->get('customers/delete/(:num)', 'Customers::delete/$1');

        $routes->get('plot-allotments', 'PlotAllotments::index');
        $routes->get('plot-allotments/create', 'PlotAllotments::create');
        $routes->post('plot-allotments/store', 'PlotAllotments::store');
        $routes->get('plot-allotments/api-plots/(:num)', 'PlotAllotments::get_plots_by_project/$1');

        $routes->get('invoices', 'Invoices::index');
        $routes->get('invoices/edit/(:num)', 'Invoices::edit/$1');
        $routes->post('invoices/update/(:num)', 'Invoices::update/$1');
        $routes->get('invoices/delete/(:num)', 'Invoices::delete/$1');

        // SEO Tools Dashboard
        $routes->get('seo-tools', 'SeoTools::index');
        $routes->post('seo-tools/toggle-module', 'SeoTools::toggleModule');
        
        // SEO Module Pages
        $routes->get('seo-tools/sitemap', 'SeoTools::sitemap');
        $routes->get('seo-tools/robots', 'SeoTools::robots');
        $routes->get('seo-tools/webmaster', 'SeoTools::webmaster');
        $routes->get('seo-tools/indexing', 'SeoTools::indexing');

        $routes->get('seo-tools/analytics', 'SeoTools::analytics');
        $routes->get('seo-tools/instant-indexing', 'SeoTools::instantIndexing');
        $routes->post('seo-tools/submit-indexing', 'SeoTools::submitIndexing');
        $routes->get('seo-tools/search-console', 'SeoTools::searchConsole');


        $routes->get('seo-tools/schema', 'SeoTools::schema');
        $routes->get('seo-tools/local-seo', 'SeoTools::localSeo');
        $routes->get('seo-tools/image-seo', 'SeoTools::imageSeo');

        // Actions
        $routes->post('seo-tools/update-settings', 'SeoTools::updateSettings');
        $routes->get('seo-tools/generate-sitemap', 'SeoTools::generateSitemap');



        // Blog Management
        $routes->group('blog', function($routes) {
            $routes->get('posts', 'Blog\Posts::index');
            $routes->get('posts/create', 'Blog\Posts::create');
            $routes->post('posts/save', 'Blog\Posts::save');
            $routes->get('posts/edit/(:num)', 'Blog\Posts::edit/$1');
            $routes->get('posts/delete/(:num)', 'Blog\Posts::delete/$1');

            $routes->get('categories', 'Blog\Categories::index');
            $routes->post('categories/save', 'Blog\Categories::save');
            $routes->get('categories/delete/(:num)', 'Blog\Categories::delete/$1');

            $routes->get('tags', 'Blog\Tags::index');
            $routes->post('tags/save', 'Blog\Tags::save');
            $routes->get('tags/delete/(:num)', 'Blog\Tags::delete/$1');
        });


        // Settings

        $routes->get('settings', 'Settings::index');
        $routes->post('settings/update', 'Settings::update');
        $routes->post('settings/test-email', 'Settings::testEmail');

        // CRM Module
        $routes->get('followups', 'Followups::index');
        $routes->post('followups/store', 'Followups::store');
        $routes->get('followups/complete/(:num)', 'Followups::complete/$1');

        $routes->get('bookings', 'Bookings::index');
        $routes->get('bookings/convert/(:num)', 'Bookings::convertToCustomer/$1');

        $routes->get('payments', 'Payments::index');
        $routes->get('payments/create', 'Payments::create');
        $routes->post('payments/store', 'Payments::store');

        $routes->get('registrations', 'Registrations::index');
        $routes->post('registrations/store', 'Registrations::store');

        $routes->get('documents', 'Documents::index');
        $routes->post('documents/upload', 'Documents::upload');
        $routes->get('documents/delete/(:num)', 'Documents::delete/$1');

        $routes->get('reports', 'Reports::index');

        // User Management
        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/delete/(:num)', 'Users::delete/$1');

        // Roles & Permissions
        $routes->get('roles', 'Roles::index');
        $routes->get('roles/create', 'Roles::create');
        $routes->post('roles/store', 'Roles::store');
        $routes->get('roles/edit/(:num)', 'Roles::edit/$1');
        $routes->post('roles/update/(:num)', 'Roles::update/$1');
        $routes->get('roles/delete/(:num)', 'Roles::delete/$1');

        // Channel Partners (Agents)
        $routes->get('agents', 'Agents::index');
        $routes->post('agents/update-status/(:num)', 'Agents::updateStatus/$1');
        $routes->get('agents/delete/(:num)', 'Agents::delete/$1');


        // AI Tools
        $routes->post('ai/generate-description', 'AiController::generateProjectDescription');
        $routes->post('ai/generate-seo', 'AiController::generateSeo');
        $routes->post('ai/generate-blog', 'AiController::generateBlog');

        // Latest Updates CRUD
        $routes->get('latest-updates', 'LatestUpdates::index');
        $routes->get('latest-updates/create', 'LatestUpdates::create');
        $routes->post('latest-updates/store', 'LatestUpdates::store');
        $routes->get('latest-updates/edit/(:num)', 'LatestUpdates::edit/$1');
        $routes->post('latest-updates/update/(:num)', 'LatestUpdates::update/$1');
        $routes->get('latest-updates/delete/(:num)', 'LatestUpdates::delete/$1');
        $routes->get('latest-updates/delete-image/(:num)', 'LatestUpdates::deleteImage/$1');

        // Static Pages Management
        $routes->get('pages', 'Pages::index');
        $routes->get('pages/create', 'Pages::create');
        $routes->post('pages/store', 'Pages::store');
        $routes->get('pages/edit/(:num)', 'Pages::edit/$1');
        $routes->post('pages/update/(:num)', 'Pages::update/$1');
        $routes->get('pages/delete/(:num)', 'Pages::delete/$1');

        // Media Library
        $routes->get('media', 'Media::index');
        $routes->post('media/upload', 'Media::upload');
        $routes->get('media/delete/(:num)', 'Media::delete/$1');
        $routes->get('media/api-list', 'Media::apiList');
        $routes->post('media/create-folder', 'Media::createFolder');
        $routes->get('media/api-folders', 'Media::apiFolders');

        // CMS Content Management
        $routes->get('cms/home', 'Cms::home');
        $routes->post('cms/home/update', 'Cms::updateHome');
        $routes->get('cms/about', 'Cms::about');
        $routes->post('cms/about/update', 'Cms::updateAbout');
        
        // Home Banners
        $routes->get('cms/banners', 'HomeBanners::index');
        $routes->post('cms/banners/store', 'HomeBanners::store');
        $routes->post('cms/banners/update', 'HomeBanners::update');
        $routes->get('cms/banners/delete/(:num)', 'HomeBanners::delete/$1');

        // Maintenance
        $routes->get('maintenance/convert-webp', 'Maintenance::convertExistingToWebp');
        $routes->get('maintenance/force-fix-webp', 'Maintenance::forceFixDbWebp');

    });
});
