<?php



namespace Database\Seeders;



use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Permission;



class PermissionTableSeeder extends Seeder

{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $permissions = [
            // role
            ['name' => 'role-list', 'display_name' => 'Role list', 'module' => 'role'],
            ['name' => 'role-create', 'display_name' => 'Role create', 'module' => 'role'],
            ['name' => 'role-edit', 'display_name' => 'Role edit', 'module' => 'role'],
            ['name' => 'role-delete', 'display_name' => 'Role delete', 'module' => 'role'],

            // user
            ['name' => 'user-list', 'display_name' => 'User list', 'module' => 'user'],
            ['name' => 'user-create', 'display_name' => 'User create', 'module' => 'user'],
            ['name' => 'user-edit', 'display_name' => 'User edit', 'module' => 'user'],
            ['name' => 'user-delete', 'display_name' => 'User delete', 'module' => 'user'],


            // commontype
            ['name' => 'commontype-list', 'display_name' => 'Common Type list', 'module' => 'commontype'],
            ['name' => 'commontype-create', 'display_name' => 'Common Type create', 'module' => 'commontype'],
            ['name' => 'commontype-edit', 'display_name' => 'Common Type edit', 'module' => 'commontype'],
            ['name' => 'commontype-delete', 'display_name' => 'Common Type delete', 'module' => 'commontype'],


            // website-content
            ['name' => 'website-content-list', 'display_name' => 'Website Content list', 'module' => 'website-content'],
            ['name' => 'website-content-create', 'display_name' => 'Website Content create', 'module' => 'website-content'],
            ['name' => 'website-content-edit', 'display_name' => 'Website Content edit', 'module' => 'website-content'],
            ['name' => 'website-content-delete', 'display_name' => 'Website Content delete', 'module' => 'website-content'],

            
            // contact
            ['name' => 'contact-list', 'display_name' => 'Contact list', 'module' => 'contact'],
            ['name' => 'contact-delete', 'display_name' => 'Contact delete', 'module' => 'contact'],


            // blog
            ['name' => 'blog-list', 'display_name' => 'Blog list', 'module' => 'blog'],
            ['name' => 'blog-create', 'display_name' => 'Blog create', 'module' => 'blog'],
            ['name' => 'blog-edit', 'display_name' => 'Blog edit', 'module' => 'blog'],
            ['name' => 'blog-delete', 'display_name' => 'Blog delete', 'module' => 'blog'],

            // category
            ['name' => 'blog-category-list', 'display_name' => 'Blog Category list', 'module' => 'blog-category'],
            ['name' => 'blog-category-create', 'display_name' => 'Blog Category create', 'module' => 'blog-category'],
            ['name' => 'blog-category-edit', 'display_name' => 'Blog Category edit', 'module' => 'blog-category'],
            ['name' => 'blog-category-delete', 'display_name' => 'Blog Category delete', 'module' => 'blog-category'],

            
            //service-category
            ['name' => 'service-category-list', 'display_name' => 'Service Category list', 'module' => 'service-category'],
            ['name' => 'service-category-create', 'display_name' => 'Service Category create', 'module' => 'service-category'],
            ['name' => 'service-category-edit', 'display_name' => 'Service Category edit', 'module' => 'service-category'],
            ['name' => 'service-category-delete', 'display_name' => 'Service Category delete', 'module' => 'service-category'],

            //contact-book
            ['name' => 'contact-book-list', 'display_name' => 'Contact Book list', 'module' => 'contact-book'],
            ['name' => 'contact-book-create', 'display_name' => 'Contact Book create', 'module' => 'contact-book'],
            ['name' => 'contact-book-edit', 'display_name' => 'Contact Book edit', 'module' => 'contact-book'],
            ['name' => 'contact-book-delete', 'display_name' => 'Contact Book delete', 'module' => 'contact-book'],

            // theme
            ['name' => 'theme-list', 'display_name' => 'Theme list', 'module' => 'theme'],
            ['name' => 'theme-create', 'display_name' => 'Theme create', 'module' => 'theme'],
            ['name' => 'theme-edit', 'display_name' => 'Theme edit', 'module' => 'theme'],
            ['name' => 'theme-delete', 'display_name' => 'Theme delete', 'module' => 'theme'],

            // currency
            ['name' => 'currency', 'display_name' => 'Currency Modify', 'module' => 'currency'],
            

            // package
            ['name' => 'package-list', 'display_name' => 'Package list', 'module' => 'package'],
            ['name' => 'package-create', 'display_name' => 'Package create', 'module' => 'package'],
            ['name' => 'package-edit', 'display_name' => 'Package edit', 'module' => 'package'],
            ['name' => 'package-delete', 'display_name' => 'Package delete', 'module' => 'package'],
            

            // booking
            ['name' => 'booking-list', 'display_name' => 'Booking list', 'module' => 'booking'],
            ['name' => 'booking-cancel-list', 'display_name' => 'Booking cancel list', 'module' => 'booking'],
            ['name' => 'booking-payment', 'display_name' => 'Booking payment', 'module' => 'booking'],
            ['name' => 'booking-create', 'display_name' => 'Booking create', 'module' => 'booking'],
            ['name' => 'booking-edit', 'display_name' => 'Booking edit', 'module' => 'booking'],
            ['name' => 'booking-cancel', 'display_name' => 'Booking cancel', 'module' => 'booking'],


            // service
            ['name' => 'service-list', 'display_name' => 'Service list', 'module' => 'service'],
            ['name' => 'service-create', 'display_name' => 'Service create', 'module' => 'service'],
            ['name' => 'service-edit', 'display_name' => 'Service edit', 'module' => 'service'],
            ['name' => 'service-delete', 'display_name' => 'Service delete', 'module' => 'service'],

            //airlines
            ['name' => 'airlines-list', 'display_name' => 'Airlines list', 'module' => 'airlines'],
            ['name' => 'airlines-create', 'display_name' => 'Airlines create', 'module' => 'airlines'],
            ['name' => 'airlines-edit', 'display_name' => 'Airlines edit', 'module' => 'airlines'],
            ['name' => 'airlines-delete', 'display_name' => 'Airlines delete', 'module' => 'airlines'],

            //airport
            ['name' => 'airport-list', 'display_name' => 'Airport list', 'module' => 'airport'],
            ['name' => 'airport-create', 'display_name' => 'Airport create', 'module' => 'airport'],
            ['name' => 'airport-edit', 'display_name' => 'Airport edit', 'module' => 'airport'],
            ['name' => 'airport-delete', 'display_name' => 'Airport delete', 'module' => 'airport'],

            //visa_type
            ['name' => 'visa_type-list', 'display_name' => 'Visa Type list', 'module' => 'visa_type'],
            ['name' => 'visa_type-create', 'display_name' => 'Visa Type create', 'module' => 'visa_type'],
            ['name' => 'visa_type-edit', 'display_name' => 'Visa Type edit', 'module' => 'visa_type'],
            ['name' => 'visa_type-delete', 'display_name' => 'Visa Type delete', 'module' => 'visa_type'],

            // department
            ['name' => 'department-list', 'display_name' => 'Department list', 'module' => 'department'],
            ['name' => 'department-create', 'display_name' => 'Department create', 'module' => 'department'],
            ['name' => 'department-edit', 'display_name' => 'Department edit', 'module' => 'department'],
            ['name' => 'department-delete', 'display_name' => 'Department delete', 'module' => 'department'],

            //room_type
            ['name' => 'room_type-list', 'display_name' => 'Room Type list', 'module' => 'room_type'],
            ['name' => 'room_type-create', 'display_name' => 'Room Type create', 'module' => 'room_type'],
            ['name' => 'room_type-edit', 'display_name' => 'Room Type edit', 'module' => 'room_type'],
            ['name' => 'room_type-delete', 'display_name' => 'Room Type delete', 'module' => 'room_type'],

            // transport_type
            ['name' => 'transport_type-list', 'display_name' => 'Transport Type list', 'module' => 'transport_type'],
            ['name' => 'transport_type-create', 'display_name' => 'Transport Type create', 'module' => 'transport_type'],
            ['name' => 'transport_type-edit', 'display_name' => 'Transport Type edit', 'module' => 'transport_type'],
            ['name' => 'transport_type-delete', 'display_name' => 'Transport Type delete', 'module' => 'transport_type'],

            //group
            ['name' => 'group-list', 'display_name' => 'Group list', 'module' => 'group'],
            ['name' => 'group-create', 'display_name' => 'Group create', 'module' => 'group'],
            ['name' => 'group-edit', 'display_name' => 'Group edit', 'module' => 'group'],
            ['name' => 'group-delete', 'display_name' => 'Group delete', 'module' => 'group'],

            // designation
            ['name' => 'designation-list', 'display_name' => 'Designation list', 'module' => 'designation'],
            ['name' => 'designation-create', 'display_name' => 'Designation create', 'module' => 'designation'],
            ['name' => 'designation-edit', 'display_name' => 'Designation edit', 'module' => 'designation'],
            ['name' => 'designation-delete', 'display_name' => 'Designation delete', 'module' => 'designation'],

            // employee
            ['name' => 'employee-list', 'display_name' => 'Employee list', 'module' => 'employee'],
            ['name' => 'employee-create', 'display_name' => 'Employee create', 'module' => 'employee'],
            ['name' => 'employee-edit', 'display_name' => 'Employee edit', 'module' => 'employee'],
            ['name' => 'employee-delete', 'display_name' => 'Employee delete', 'module' => 'employee'],

            // tour-package-category
            ['name' => 'tour-package-category-list', 'display_name' => 'Tour Package Category list', 'module' => 'tour-package-category'],
            ['name' => 'tour-package-category-create', 'display_name' => 'Tour Package Category create', 'module' => 'tour-package-category'],
            ['name' => 'tour-package-category-edit', 'display_name' => 'Tour Package Category edit', 'module' => 'tour-package-category'],
            ['name' => 'tour-package-category-delete', 'display_name' => 'Tour Package Category delete', 'module' => 'tour-package-category'],

            // tour-package
            ['name' => 'tour-package-list', 'display_name' => 'Tour Package list', 'module' => 'tour-package'],
            ['name' => 'tour-package-create', 'display_name' => 'Tour Package create', 'module' => 'tour-package'],
            ['name' => 'tour-package-edit', 'display_name' => 'Tour Package edit', 'module' => 'tour-package'],
            ['name' => 'tour-package-delete', 'display_name' => 'Tour Package delete', 'module' => 'tour-package'],

            // tour_group
            ['name' => 'tour_group-list', 'display_name' => 'Tour Group list', 'module' => 'tour_group'],
            ['name' => 'tour_group-create', 'display_name' => 'Tour Group create', 'module' => 'tour_group'],
            ['name' => 'tour_group-edit', 'display_name' => 'Tour Group edit', 'module' => 'tour_group'],
            ['name' => 'tour_group-delete', 'display_name' => 'Tour Group delete', 'module' => 'tour_group'],

            // ticket_cost
            ['name' => 'ticket_cost-list', 'display_name' => 'Ticket Cost list', 'module' => 'ticket_cost'],
            ['name' => 'ticket_cost-create', 'display_name' => 'Ticket Cost create', 'module' => 'ticket_cost'],
            ['name' => 'ticket_cost-edit', 'display_name' => 'Ticket Cost edit', 'module' => 'ticket_cost'],
            ['name' => 'ticket_cost-delete', 'display_name' => 'Ticket Cost delete', 'module' => 'ticket_cost'],

            // tour_ticket
            ['name' => 'tour_ticket-list', 'display_name' => 'Tour Ticket list', 'module' => 'tour_ticket'],
            ['name' => 'tour_ticket-create', 'display_name' => 'Tour Ticket create', 'module' => 'tour_ticket'],
            ['name' => 'tour_ticket-edit', 'display_name' => 'Tour Ticket edit', 'module' => 'tour_ticket'],
            ['name' => 'tour_ticket-delete', 'display_name' => 'Tour Ticket delete', 'module' => 'tour_ticket'],

            // guide
            ['name' => 'guide-list', 'display_name' => 'Guide list', 'module' => 'guide'],
            ['name' => 'guide-create', 'display_name' => 'Guide create', 'module' => 'guide'],
            ['name' => 'guide-edit', 'display_name' => 'Guide edit', 'module' => 'guide'],
            ['name' => 'guide-delete', 'display_name' => 'Guide delete', 'module' => 'guide'],

            // tour_transport
            ['name' => 'tour_transport-list', 'display_name' => 'Tour Transport list', 'module' => 'tour_transport'],
            ['name' => 'tour_transport-create', 'display_name' => 'Tour Transport create', 'module' => 'tour_transport'],
            ['name' => 'tour_transport-edit', 'display_name' => 'Tour Transport edit', 'module' => 'tour_transport'],
            ['name' => 'tour_transport-delete', 'display_name' => 'Tour Transport delete', 'module' => 'tour_transport'],

            // food
            ['name' => 'food-list', 'display_name' => 'Food list', 'module' => 'food'],
            ['name' => 'food-create', 'display_name' => 'Food create', 'module' => 'food'],
            ['name' => 'food-edit', 'display_name' => 'Food edit', 'module' => 'food'],
            ['name' => 'food-delete', 'display_name' => 'Food delete', 'module' => 'food'],

            // accommodation
            ['name' => 'accommodation-list', 'display_name' => 'Accommodation list', 'module' => 'accommodation'],
            ['name' => 'accommodation-create', 'display_name' => 'Accommodation create', 'module' => 'accommodation'],
            ['name' => 'accommodation-edit', 'display_name' => 'Accommodation edit', 'module' => 'accommodation'],
            ['name' => 'accommodation-delete', 'display_name' => 'Accommodation delete', 'module' => 'accommodation'],

            // countries
            ['name' => 'country-list', 'display_name' => 'Countries list', 'module' => 'countries'],

            // city
            ['name' => 'city-list', 'display_name' => 'City list', 'module' => 'city'],
            ['name' => 'city-create', 'display_name' => 'City create', 'module' => 'city'],
            ['name' => 'city-edit', 'display_name' => 'City edit', 'module' => 'city'],
            ['name' => 'city-delete', 'display_name' => 'City delete', 'module' => 'city'],

            // place
            ['name' => 'place-list', 'display_name' => 'Place list', 'module' => 'place'],
            ['name' => 'place-create', 'display_name' => 'Place create', 'module' => 'place'],
            ['name' => 'place-edit', 'display_name' => 'Place edit', 'module' => 'place'],
            ['name' => 'place-delete', 'display_name' => 'Place delete', 'module' => 'place'],

            // hotel
            ['name' => 'hotel-list', 'display_name' => 'Hotel list', 'module' => 'hotel'],
            ['name' => 'hotel-create', 'display_name' => 'Hotel create', 'module' => 'hotel'],
            ['name' => 'hotel-edit', 'display_name' => 'Hotel edit', 'module' => 'hotel'],
            ['name' => 'hotel-delete', 'display_name' => 'Hotel delete', 'module' => 'hotel'],

            // passport_status
            ['name' => 'passport_status-list', 'display_name' => 'Passport Status list', 'module' => 'passport_status'],
            ['name' => 'passport_status-create', 'display_name' => 'Passport Status create', 'module' => 'passport_status'],
            ['name' => 'passport_status-edit', 'display_name' => 'Passport Status edit', 'module' => 'passport_status'],
            ['name' => 'passport_status-delete', 'display_name' => 'Passport Status delete', 'module' => 'passport_status'],

            // agency
            ['name' => 'agency-list', 'display_name' => 'Agency list', 'module' => 'agency'],
            ['name' => 'agency-create', 'display_name' => 'Agency create', 'module' => 'agency'],
            ['name' => 'agency-edit', 'display_name' => 'Agency edit', 'module' => 'agency'],
            ['name' => 'agency-delete', 'display_name' => 'Agency delete', 'module' => 'agency'],

            // company
            ['name' => 'company-list', 'display_name' => 'Company list', 'module' => 'company'],
            ['name' => 'company-create', 'display_name' => 'Company create', 'module' => 'company'],
            ['name' => 'company-edit', 'display_name' => 'Company edit', 'module' => 'company'],
            ['name' => 'company-delete', 'display_name' => 'Company delete', 'module' => 'company'],

            // client_type
            ['name' => 'client_type-list', 'display_name' => 'Client Type list', 'module' => 'client_type'],
            ['name' => 'client_type-create', 'display_name' => 'Client Type create', 'module' => 'client_type'],
            ['name' => 'client_type-edit', 'display_name' => 'Client Type edit', 'module' => 'client_type'],
            ['name' => 'client_type-delete', 'display_name' => 'Client Type delete', 'module' => 'client_type'],

            // client
            ['name' => 'client-list', 'display_name' => 'Client list', 'module' => 'client'],
            ['name' => 'client-create', 'display_name' => 'Client create', 'module' => 'client'],
            ['name' => 'client-edit', 'display_name' => 'Client edit', 'module' => 'client'],
            ['name' => 'client-delete', 'display_name' => 'Client delete', 'module' => 'client'],

            // vendor
            ['name' => 'vendor-list', 'display_name' => 'Vendor list', 'module' => 'vendor'],
            ['name' => 'vendor-create', 'display_name' => 'Vendor create', 'module' => 'vendor'],
            ['name' => 'vendor-edit', 'display_name' => 'Vendor edit', 'module' => 'vendor'],
            ['name' => 'vendor-delete', 'display_name' => 'Vendor delete', 'module' => 'vendor'],

            // vendor_payment
            ['name' => 'vendor_payment-list', 'display_name' => 'Vendor Payment list', 'module' => 'vendor_payment'],
            ['name' => 'vendor_payment-create', 'display_name' => 'Vendor Payment create', 'module' => 'vendor_payment'],
            ['name' => 'vendor_payment-edit', 'display_name' => 'Vendor Payment edit', 'module' => 'vendor_payment'],
            ['name' => 'vendor_payment-delete', 'display_name' => 'Vendor Payment delete', 'module' => 'vendor_payment'],

            // vendor_return
            ['name' => 'vendor_return-list', 'display_name' => 'Vendor Return list', 'module' => 'vendor_return'],
            ['name' => 'vendor_return-create', 'display_name' => 'Vendor Return create', 'module' => 'vendor_return'],
            ['name' => 'vendor_return-edit', 'display_name' => 'Vendor Return edit', 'module' => 'vendor_return'],
            ['name' => 'vendor_return-delete', 'display_name' => 'Vendor Return delete', 'module' => 'vendor_return'],

            // agent
            ['name' => 'agent-list', 'display_name' => 'Agent list', 'module' => 'agent'],
            ['name' => 'agent-create', 'display_name' => 'Agent create', 'module' => 'agent'],
            ['name' => 'agent-edit', 'display_name' => 'Agent edit', 'module' => 'agent'],
            ['name' => 'agent-delete', 'display_name' => 'Agent delete', 'module' => 'agent'],

            // agent_payment
            ['name' => 'agent_payment-list', 'display_name' => 'Agent Payment list', 'module' => 'agent_payment'],
            ['name' => 'agent_payment-create', 'display_name' => 'Agent Payment create', 'module' => 'agent_payment'],
            ['name' => 'agent_payment-edit', 'display_name' => 'Agent Payment edit', 'module' => 'agent_payment'],
            ['name' => 'agent_payment-delete', 'display_name' => 'Agent Payment delete', 'module' => 'agent_payment'],

            // passport
            ['name' => 'passport-list', 'display_name' => 'Passport list', 'module' => 'passport'],
            ['name' => 'passport-create', 'display_name' => 'Passport create', 'module' => 'passport'],
            ['name' => 'passport-edit', 'display_name' => 'Passport edit', 'module' => 'passport'],
            ['name' => 'passport-delete', 'display_name' => 'Passport delete', 'module' => 'passport'],

            // air_ticket
            ['name' => 'air_ticket-list', 'display_name' => 'Air Ticket list', 'module' => 'air_ticket'],
            ['name' => 'air_ticket-create', 'display_name' => 'Air Ticket create', 'module' => 'air_ticket'],
            ['name' => 'air_ticket-edit', 'display_name' => 'Air Ticket edit', 'module' => 'air_ticket'],
            ['name' => 'air_ticket-delete', 'display_name' => 'Air Ticket delete', 'module' => 'air_ticket'],

            // passenger
            ['name' => 'passenger-list', 'display_name' => 'Passenger list', 'module' => 'passenger'],
            ['name' => 'passenger-create', 'display_name' => 'Passenger create', 'module' => 'passenger'],
            ['name' => 'passenger-edit', 'display_name' => 'Passenger edit', 'module' => 'passenger'],
            ['name' => 'passenger-delete', 'display_name' => 'Passenger delete', 'module' => 'passenger'],

            // flight
            ['name' => 'flight-list', 'display_name' => 'Flight list', 'module' => 'flight'],
            ['name' => 'flight-create', 'display_name' => 'Flight create', 'module' => 'flight'],
            ['name' => 'flight-edit', 'display_name' => 'Flight edit', 'module' => 'flight'],
            ['name' => 'flight-delete', 'display_name' => 'Flight delete', 'module' => 'flight'],

            // payment_method
            ['name' => 'payment_method-list', 'display_name' => 'Payment Method list', 'module' => 'payment_method'],
            ['name' => 'payment_method-create', 'display_name' => 'Payment Method create', 'module' => 'payment_method'],
            ['name' => 'payment_method-edit', 'display_name' => 'Payment Method edit', 'module' => 'payment_method'],
            ['name' => 'payment_method-delete', 'display_name' => 'Payment Method delete', 'module' => 'payment_method'],

            // payment_account
            ['name' => 'payment_account-list', 'display_name' => 'Payment Account list', 'module' => 'payment_account'],
            ['name' => 'payment_account-create', 'display_name' => 'Payment Account create', 'module' => 'payment_account'],
            ['name' => 'payment_account-edit', 'display_name' => 'Payment Account edit', 'module' => 'payment_account'],
            ['name' => 'payment_account-delete', 'display_name' => 'Payment Account delete', 'module' => 'payment_account'],

            // visa
            ['name' => 'visa-list', 'display_name' => 'Visa list', 'module' => 'visa'],
            ['name' => 'visa-create', 'display_name' => 'Visa create', 'module' => 'visa'],
            ['name' => 'visa-edit', 'display_name' => 'Visa edit', 'module' => 'visa'],
            ['name' => 'visa-show', 'display_name' => 'Visa show', 'module' => 'visa'],
            ['name' => 'visa-make-payment', 'display_name' => 'Visa make payment', 'module' => 'visa'],
            ['name' => 'visa-delete', 'display_name' => 'Visa delete', 'module' => 'visa'],

            // expense-category
            ['name' => 'expense-category-list', 'display_name' => 'Expense Category list', 'module' => 'expense-category'],
            ['name' => 'expense-category-create', 'display_name' => 'Expense Category create', 'module' => 'expense-category'],
            ['name' => 'expense-category-edit', 'display_name' => 'Expense Category edit', 'module' => 'expense-category'],
            ['name' => 'expense-category-delete', 'display_name' => 'Expense Category delete', 'module' => 'expense-category'],

            // expense
            ['name' => 'expense-list', 'display_name' => 'Expense list', 'module' => 'expense'],
            ['name' => 'expense-create', 'display_name' => 'Expense create', 'module' => 'expense'],
            ['name' => 'expense-edit', 'display_name' => 'Expense edit', 'module' => 'expense'],
            ['name' => 'expense-delete', 'display_name' => 'Expense delete', 'module' => 'expense'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }

}
