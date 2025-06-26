import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/app.scss',
                'resources/scss/admin/style.scss',
                'resources/scss/admin/table.scss',
                'resources/scss/admin/settings.scss',
                'resources/scss/admin/visa-detail-view.scss',
                'resources/scss/admin/booking.scss',
                'resources/scss/admin/package.scss',
                'resources/scss/admin/invoice.scss',
                'resources/scss/admin/theme.scss',
                'resources/js/app.js',
                // 'resources/js/booking.js',



                //light mode
                'resources/scss/frontend/visadoc-theme/styles.scss',
                'resources/scss/frontend/visadoc-theme/home.scss',
                'resources/scss/frontend/visadoc-theme/about.scss',
                'resources/scss/frontend/visadoc-theme/ourTeam.scss',
                'resources/scss/frontend/visadoc-theme/single_team.scss',
                'resources/scss/frontend/visadoc-theme/our_service.scss',
                'resources/scss/frontend/visadoc-theme/contact.scss',
                'resources/scss/frontend/visadoc-theme/faq.scss',
                'resources/scss/frontend/visadoc-theme/single_blog.scss',
                'resources/scss/frontend/visadoc-theme/country.scss',
                'resources/scss/frontend/visadoc-theme/visa.scss',
                'resources/scss/frontend/visadoc-theme/blog_list.scss',
                'resources/scss/frontend/visadoc-theme/helpcenter.scss',
                'resources/scss/frontend/visadoc-theme/responsive.scss',
                'resources/scss/frontend/visadoc-theme/helper.scss',
                // dark mode
                'resources/scss/frontend/visadoc-theme-dark/styles-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/home-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/about-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/contact-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/our_service-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/single_team-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/country-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/single_blog-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/faq-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/helpcenter-dark.scss',
                'resources/scss/frontend/visadoc-theme-dark/responsive.scss',
                'resources/scss/frontend/visadoc-theme-dark/helper.scss',
            ],
            refresh: true,
        }),
    ],
});
