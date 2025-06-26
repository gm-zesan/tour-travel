<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\AirTicket;
use App\Models\Blog;
use App\Models\Company;
use App\Models\ContactBook;
use App\Models\Currency;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PermissionTableSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(ContactBookSeeder::class);
        $this->call(CreateAdminUserSeeder::class);
        $this->call(BlogCategorySeeder::class);
        $this->call(BlogSeeder::class);
        $this->call(ThemeColorSetSeeder::class);
        $this->call(ThemeSeeder::class);
        $this->call(ThemePreviewSeeder::class);
        $this->call(CommonTypeSeeder::class);
        $this->call(WebsiteContentSeeder::class);
        $this->call(OurTeamSeeder::class);

        $this->call(CountriesSeeder::class);
        $this->call(CitySeeder::class);
        $this->call(PlaceSeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(AirportSeeder::class);
        $this->call(AirlinesSeeder::class);
        
        $this->call(ServiceCategorySeeder::class);
        $this->call(ServiceSeeder::class);
        $this->call(ServiceCategoryServiceSeeder::class);
        

        $this->call(DepartmentSeeder::class);
        $this->call(VisaTypeSeeder::class);
        $this->call(RoomTypeSeeder::class);
        $this->call(DesignationSeeder::class);
        $this->call(CompanySeeder::class);
        $this->call(EmployeeSeeder::class);

        
        $this->call(VendorSeeder::class);
        // $this->call(VendorServiceSeeder::class);
        

        
        $this->call(AgentSeeder::class);
        
        
        $this->call(ClientTypeSeeder::class);
        $this->call(ClientSeeder::class);
        // $this->call(ClientServiceSeeder::class);




        $this->call(TourPackageCategoriesTableSeeder::class);
        $this->call(TourPackagesTableSeeder::class);
        $this->call(TourPackageImagesTableSeeder::class);
        $this->call(HotelSeeder::class);
        $this->call(HotelImageSeeder::class);

        $this->call(HotelRoomTypeSeeder::class);

        $this->call(TransportTypeSeeder::class);

        $this->call(AirTicketSeeder::class);
        $this->call(PaymentMethodSeeder::class);
        $this->call(PaymentAccountSeeder::class);
        $this->call(PassengerSeeder::class);


        // $this->call(VisaSeeder::class);
        // $this->call(VisaStatusSeeder::class);
        // $this->call(VisaPaymentSeeder::class);
        // $this->call(VisaDocumentSeeder::class);



        $this->call(ExpenseCategorySeeder::class);
        $this->call(ExpenseSeeder::class);

        $this->call(PackageCategorySeeder::class);
        $this->call(PackageSeeder::class);
        $this->call(PackageServicesSeeder::class);
        $this->call(PackageAirlineSeeder::class);
        $this->call(PackageTransportTypeSeeder::class);

        
        $this->call(BookingSeeder::class);
        $this->call(BookingPassengerSeeder::class);
        $this->call(BookingAirlineSeeder::class);
        $this->call(BookingHotelSeeder::class);
        $this->call(BookingTransportTypeSeeder::class);
        $this->call(BookingPaymentSeeder::class);

    }
}
