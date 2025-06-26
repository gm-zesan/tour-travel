<?php

use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AgentPaymentController;
use App\Http\Controllers\AirlinesController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\AirTicketController;
use App\Http\Controllers\AssignRoleController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingAjaxCallController;
use App\Http\Controllers\BookingInvoiceController;
use App\Http\Controllers\BookingPaymentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CkeditorController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientTypeController;
use App\Http\Controllers\CommonTypeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactBookController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\OurTeamController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\PassportController;
use App\Http\Controllers\PassportStatusController;
use App\Http\Controllers\PaymentAccountController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\TicketCostController;
use App\Http\Controllers\TourGroupController;
use App\Http\Controllers\TourPackageCategoryController;
use App\Http\Controllers\TourPackageController;
use App\Http\Controllers\TourTicketController;
use App\Http\Controllers\TourTransportController;
use App\Http\Controllers\TransportTypeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingPassengerController;
use App\Http\Controllers\customerBookingController;
use App\Http\Controllers\PackageFilterController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorPaymentController;
use App\Http\Controllers\VendorReturnController;
use App\Http\Controllers\VisaController;
use App\Http\Controllers\VisaDocumentController;
use App\Http\Controllers\VisaStatusController;
use App\Http\Controllers\VisaTypeController;
use App\Http\Controllers\WebsiteContentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PageController::class,'index'])->name('home');
Route::get('/about', [PageController::class,'about'])->name('about');
Route::get('/blogs', [PageController::class, 'blogList'])->name('blog.list');
Route::get('/blog_list/{category_id}', [PageController::class, 'categoryWiseBlog'])->name('category.wise.blog');
Route::get('/blog-details/{id}', [PageController::class,'blogDetails'])->name('blog.details');
Route::get('/contact', [PageController::class,'contact'])->name('contact');
Route::post('/contact/store', [ContactFormController::class, 'store'])->name('contact.message.store');


// visa-doc
Route::get('/ourTeam', [PageController::class,'ourTeam'])->name('ourTeam');
Route::get('/single_team/{id}', [PageController::class,'single_team'])->name('single_team');
Route::get('/our_service', [PageController::class,'our_service'])->name('our_service');
Route::get('/faq', [PageController::class,'faq'])->name('faq');
Route::get('/privacy', [PageController::class,'privacy'])->name('privacy');
Route::get('/termsofuse', [PageController::class,'termsofuse'])->name('termsofuse');
Route::get('/cookie', [PageController::class,'cookie'])->name('cookie');
Route::get('/helpcenter', [PageController::class,'helpcenter'])->name('helpcenter');
Route::get('/country/{id}', [PageController::class,'country'])->name('country');
Route::get('/visa/{slug}', [PageController::class,'visa'])->name('visa');


// hajj-umrah
Route::get('/package-filtering', [PackageFilterController::class,'packageFiltering'])->name('package.filtering');
Route::get('/package-details/{id}', [PageController::class,'packageDetails'])->name('package.details');

// ajax call
Route::get('/packages-advanced-search', [PackageFilterController::class, 'packageAdvancedFiltering'])->name('packages.advanced.filter');


Route::post('/package-booking', [customerBookingController::class,'create'])->name('customer.package.booking');
Route::post('/package-booking-store', [customerBookingController::class,'store'])->name('customer.package.booking.store');




Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/password-change', [DashboardController::class, 'changePassword'])->name('password-change.profile');
    Route::get('/my-profile', [DashboardController::class, 'myProfile'])->name('profile.view');
    Route::patch('/profile', [ProfileController::class, 'myProfileUpdate'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/dashboard/cache-clear', [DashboardController::class,'cacheClear'])->name('cache-clear');


    // Ck editor routes
    Route::get('ckeditor', [CkeditorController::class, 'index']);
    Route::post('ckeditor/upload', [CkeditorController::class, 'upload'])->name('ckeditor.upload');


    
    // theme Route
    Route::get('/dashboard/theme', [ThemeController::class,'index'])->name('theme');
    Route::get('/dashboard/theme/create', [ThemeController::class,'create'])->name('theme.create');
    Route::post('/dashboard/theme/store', [ThemeController::class,'store'])->name('theme.store');
    Route::get('/dashboard/theme/edit/{id}', [ThemeController::class,'edit'])->name('theme.edit');
    Route::post('/dashboard/theme/update/{id}', [ThemeController::class,'update'])->name('theme.update');
    Route::get('/dashboard/theme/delete/{id}', [ThemeController::class,'delete'])->name('theme.delete');
    Route::get('/dashboard/theme/activate/{id}', [ThemeController::class,'activate'])->name('theme.active');
    Route::get('/dashboard/theme_preview/{themeId}', [ThemeController::class,'ThemePreview'])->name('theme.preview');
    

    

    // commontype Route
    Route::get('/dashboard/common-type', [CommonTypeController::class,'index'])->name('commontypes');
    Route::get('/dashboard/common-type/create', [CommonTypeController::class,'create'])->name('commontype.create');
    Route::post('/dashboard/common-type/store', [CommonTypeController::class,'store'])->name('commontype.store');
    Route::get('/dashboard/common-type/edit/{id}', [CommonTypeController::class,'edit'])->name('commontype.edit');
    Route::post('/dashboard/common-type/update/{id}', [CommonTypeController::class,'update'])->name('commontype.update');
    Route::get('/dashboard/common-type/delete/{id}', [CommonTypeController::class,'delete'])->name('commontype.delete');


    // website.content Route
    Route::get('/dashboard/website-content', [WebsiteContentController::class,'index'])->name('website-contents');
    Route::get('/dashboard/website-content/create', [WebsiteContentController::class,'create'])->name('website-content.create');
    Route::post('/dashboard/website-content/store', [WebsiteContentController::class,'store'])->name('website-content.store');
    Route::get('/dashboard/website-content/edit/{id}', [WebsiteContentController::class,'edit'])->name('website-content.edit');
    Route::post('/dashboard/website-content/update/{id}', [WebsiteContentController::class,'update'])->name('website-content.update');
    Route::get('/dashboard/website-content/delete/{id}', [WebsiteContentController::class,'delete'])->name('website-content.delete');

    // our_team Route
    Route::get('/dashboard/our-team', [OurTeamController::class,'index'])->name('our-team');
    Route::get('/dashboard/our-team/create', [OurTeamController::class,'create'])->name('our-team.create');
    Route::post('/dashboard/our-team/store', [OurTeamController::class,'store'])->name('our-team.store');
    Route::get('/dashboard/our-team/edit/{id}', [OurTeamController::class,'edit'])->name('our-team.edit');
    Route::post('/dashboard/our-team/update/{id}', [OurTeamController::class,'update'])->name('our-team.update');
    Route::get('/dashboard/our-team/delete/{id}', [OurTeamController::class,'delete'])->name('our-team.delete');


    // User Route
    Route::get('/dashboard/users', [UserController::class,'index'])->name('users');
    Route::get('/dashboard/user/create', [UserController::class,'create'])->name('user.create');
    Route::post('/dashboard/user/store', [UserController::class,'store'])->name('user.store');
    Route::get('/dashboard/user/edit/{id}', [UserController::class,'edit'])->name('user.edit');
    Route::post('/dashboard/user/update/{id}', [UserController::class,'update'])->name('user.update');
    Route::get('/dashboard/user/delete/{id}', [UserController::class,'delete'])->name('user.delete');

    // Role Route
    Route::get('/dashboard/role', [RoleController::class,'index'])->name('role.index');
    Route::get('/dashboard/role/create', [RoleController::class,'create'])->name('role.create');
    Route::post('/dashboard/role/store', [RoleController::class,'store'])->name('role.store');
    Route::get('/dashboard/role/edit/{id}', [RoleController::class,'edit'])->name('role.edit');
    Route::post('/dashboard/role/update/{id}', [RoleController::class,'update'])->name('role.update');
    Route::get('/dashboard/role/delete/{id}', [RoleController::class,'destroy'])->name('role.delete');

    // Assign Role Route
    Route::get('/dashboard/assign-role', [AssignRoleController::class,'index'])->name('assignrole.index');
    Route::post('/dashboard/assign-role/store', [AssignRoleController::class,'assignRole'])->name('assignrole.store');

    // Blog Category Route
    Route::get('/dashboard/blog-category', [BlogCategoryController::class,'index'])->name('blog-category');
    Route::get('/dashboard/blog-category/create', [BlogCategoryController::class,'create'])->name('blog-category.create');
    Route::post('/dashboard/blog-category/store', [BlogCategoryController::class,'store'])->name('blog-category.store');
    Route::get('/dashboard/blog-category/edit/{id}', [BlogCategoryController::class,'edit'])->name('blog-category.edit');
    Route::post('/dashboard/blog-category/update/{id}', [BlogCategoryController::class,'update'])->name('blog-category.update');
    Route::get('/dashboard/blog-category/delete/{id}', [BlogCategoryController::class,'delete'])->name('blog-category.delete');


    // BLog Route
    Route::get('/dashboard/blogs', [BlogController::class,'index'])->name('blogs');
    Route::get('/dashboard/blog/create', [BlogController::class,'create'])->name('blog.create');
    Route::post('/dashboard/blog/store', [BlogController::class,'store'])->name('blog.store');
    Route::get('/dashboard/blog/edit/{id}', [BlogController::class,'edit'])->name('blog.edit');
    Route::post('/dashboard/blog/update/{id}', [BlogController::class,'update'])->name('blog.update');
    Route::get('/dashboard/blog/delete/{id}', [BlogController::class,'delete'])->name('blog.delete');

    //message Route
    Route::get('/dashboard/message', [ContactFormController::class,'index'])->name('message');
    Route::get('/dashboard/message/read/', [ContactFormController::class, 'read'])->name('message.read');
    Route::get('/dashboard/message/important/', [ContactFormController::class, 'important'])->name('message.important');
    Route::get('/dashboard/message/delete/{id}', [ContactFormController::class,'delete'])->name('message.delete');



    // main
    // category Route
    Route::get('/dashboard/categories', [CategoryController::class,'index'])->name('categories');
    Route::get('/dashboard/category/create', [CategoryController::class,'create'])->name('category.create');
    Route::post('/dashboard/category/store', [CategoryController::class,'store'])->name('category.store');
    Route::get('/dashboard/category/edit/{id}', [CategoryController::class,'edit'])->name('category.edit');
    Route::post('/dashboard/category/update/{id}', [CategoryController::class,'update'])->name('category.update');
    Route::get('/dashboard/category/delete/{id}', [CategoryController::class,'delete'])->name('category.delete');

    // service Route
    Route::get('/dashboard/services', [ServiceController::class,'index'])->name('services');
    Route::get('/dashboard/service/create', [ServiceController::class,'create'])->name('service.create');
    Route::post('/dashboard/service/store', [ServiceController::class,'store'])->name('service.store');
    Route::get('/dashboard/service/edit/{id}', [ServiceController::class,'edit'])->name('service.edit');
    Route::post('/dashboard/service/update/{id}', [ServiceController::class,'update'])->name('service.update');
    Route::get('/dashboard/service/delete/{id}', [ServiceController::class,'delete'])->name('service.delete');



    // service-category routes
    Route::get('/dashboard/service-category', [ServiceCategoryController::class,'index'])->name('service-category');
    Route::get('/dashboard/service-category/create', [ServiceCategoryController::class,'create'])->name('service-category.create');
    Route::post('/dashboard/service-category/store', [ServiceCategoryController::class,'store'])->name('service-category.store');
    Route::get('/dashboard/service-category/edit/{id}', [ServiceCategoryController::class,'edit'])->name('service-category.edit');
    Route::post('/dashboard/service-category/update/{id}', [ServiceCategoryController::class,'update'])->name('service-category.update');
    Route::get('/dashboard/service-category/delete/{id}', [ServiceCategoryController::class,'delete'])->name('service-category.delete');


    // Airlines Route
    Route::get('/dashboard/airlines', [AirlinesController::class,'index'])->name('airlines');
    Route::get('/dashboard/airlines/create', [AirlinesController::class,'create'])->name('airlines.create');
    Route::post('/dashboard/airlines/store', [AirlinesController::class,'store'])->name('airlines.store');
    Route::get('/dashboard/airlines/edit/{id}', [AirlinesController::class,'edit'])->name('airlines.edit');
    Route::post('/dashboard/airlines/update/{id}', [AirlinesController::class,'update'])->name('airlines.update');
    Route::get('/dashboard/airlines/delete/{id}', [AirlinesController::class,'delete'])->name('airlines.delete');

    // Airport Route
    Route::get('/dashboard/airports', [AirportController::class,'index'])->name('airport');
    Route::get('/dashboard/airports/create', [AirportController::class,'create'])->name('airport.create');
    Route::post('/dashboard/airports/store', [AirportController::class,'store'])->name('airport.store');
    Route::get('/dashboard/airports/edit/{id}', [AirportController::class,'edit'])->name('airport.edit');
    Route::post('/dashboard/airports/update/{id}', [AirportController::class,'update'])->name('airport.update');
    Route::get('/dashboard/airports/delete/{id}', [AirportController::class,'delete'])->name('airport.delete');



    // visa type routes
    Route::get('/dashboard/visa_type', [VisaTypeController::class,'index'])->name('visa_type');
    Route::get('/dashboard/visa_type/create', [VisaTypeController::class,'create'])->name('visa_type.create');
    Route::post('/dashboard/visa_type/store', [VisaTypeController::class,'store'])->name('visa_type.store');
    Route::get('/dashboard/visa_type/edit/{id}', [VisaTypeController::class,'edit'])->name('visa_type.edit');
    Route::post('/dashboard/visa_type/update/{id}', [VisaTypeController::class,'update'])->name('visa_type.update');
    Route::get('/dashboard/visa_type/delete/{id}', [VisaTypeController::class,'delete'])->name('visa_type.delete');

    // Department Route
    Route::get('/dashboard/department', [DepartmentController::class,'index'])->name('department');
    Route::get('/dashboard/department/create', [DepartmentController::class,'create'])->name('department.create');
    Route::post('/dashboard/department/store', [DepartmentController::class,'store'])->name('department.store');
    Route::get('/dashboard/department/edit/{id}', [DepartmentController::class,'edit'])->name('department.edit');
    Route::post('/dashboard/department/update/{id}', [DepartmentController::class,'update'])->name('department.update');
    Route::get('/dashboard/department/delete/{id}', [DepartmentController::class,'delete'])->name('department.delete');

    // Room type Route
    Route::get('/dashboard/room_type', [RoomTypeController::class,'index'])->name('room_type');
    Route::get('/dashboard/room_type/create', [RoomTypeController::class,'create'])->name('room_type.create');
    Route::post('/dashboard/room_type/store', [RoomTypeController::class,'store'])->name('room_type.store');
    Route::get('/dashboard/room_type/edit/{id}', [RoomTypeController::class,'edit'])->name('room_type.edit');
    Route::post('/dashboard/room_type/update/{id}', [RoomTypeController::class,'update'])->name('room_type.update');
    Route::get('/dashboard/room_type/delete/{id}', [RoomTypeController::class,'delete'])->name('room_type.delete');

    // Transport Route
    Route::get('/dashboard/transport_type', [TransportTypeController::class,'index'])->name('transport_type');
    Route::get('/dashboard/transport_type/create', [TransportTypeController::class,'create'])->name('transport_type.create');
    Route::post('/dashboard/transport_type/store', [TransportTypeController::class,'store'])->name('transport_type.store');
    Route::get('/dashboard/transport_type/edit/{id}', [TransportTypeController::class,'edit'])->name('transport_type.edit');
    Route::post('/dashboard/transport_type/update/{id}', [TransportTypeController::class,'update'])->name('transport_type.update');
    Route::get('/dashboard/transport_type/delete/{id}', [TransportTypeController::class,'delete'])->name('transport_type.delete');

    // Group Route
    Route::get('/dashboard/group', [GroupController::class,'index'])->name('group');
    Route::get('/dashboard/group/create', [GroupController::class,'create'])->name('group.create');
    Route::post('/dashboard/group/store', [GroupController::class,'store'])->name('group.store');
    Route::get('/dashboard/group/edit/{id}', [GroupController::class,'edit'])->name('group.edit');
    Route::post('/dashboard/group/update/{id}', [GroupController::class,'update'])->name('group.update');
    Route::get('/dashboard/group/delete/{id}', [GroupController::class,'delete'])->name('group.delete');




    // Designation Route
    Route::get('/dashboard/designation', [DesignationController::class,'index'])->name('designation');
    Route::get('/dashboard/designation/create', [DesignationController::class,'create'])->name('designation.create');
    Route::post('/dashboard/designation/store', [DesignationController::class,'store'])->name('designation.store');
    Route::get('/dashboard/designation/edit/{id}', [DesignationController::class,'edit'])->name('designation.edit');
    Route::post('/dashboard/designation/update/{id}', [DesignationController::class,'update'])->name('designation.update');
    Route::get('/dashboard/designation/delete/{id}', [DesignationController::class,'delete'])->name('designation.delete');


    // employee Route
    Route::get('/dashboard/employee', [EmployeeController::class,'index'])->name('employee');
    Route::get('/dashboard/employee/create', [EmployeeController::class,'create'])->name('employee.create');
    Route::post('/dashboard/employee/store', [EmployeeController::class,'store'])->name('employee.store');
    Route::get('/dashboard/employee/edit/{id}', [EmployeeController::class,'edit'])->name('employee.edit');
    Route::post('/dashboard/employee/update/{id}', [EmployeeController::class,'update'])->name('employee.update');
    Route::get('/dashboard/employee/delete/{id}', [EmployeeController::class,'delete'])->name('employee.delete');

    // tour package category routes
    Route::get('/dashboard/tour-package-category', [TourPackageCategoryController::class,'index'])->name('tour-package-category');
    Route::get('/dashboard/tour-package-category/create', [TourPackageCategoryController::class,'create'])->name('tour-package-category.create');
    Route::post('/dashboard/tour-package-category/store', [TourPackageCategoryController::class,'store'])->name('tour-package-category.store');
    Route::get('/dashboard/tour-package-category/edit/{id}', [TourPackageCategoryController::class,'edit'])->name('tour-package-category.edit');
    Route::post('/dashboard/tour-package-category/update/{id}', [TourPackageCategoryController::class,'update'])->name('tour-package-category.update');
    Route::get('/dashboard/tour-package-category/delete/{id}', [TourPackageCategoryController::class,'delete'])->name('tour-package-category.delete');



    // tour-package Route
    Route::get('/dashboard/tour-package', [TourPackageController::class,'index'])->name('tour-package');
    Route::get('/dashboard/tour-package/create', [TourPackageController::class,'create'])->name('tour-package.create');
    Route::post('/dashboard/tour-package/store', [TourPackageController::class,'store'])->name('tour-package.store');
    Route::get('/dashboard/tour-package/edit/{id}', [TourPackageController::class,'edit'])->name('tour-package.edit');
    Route::post('/dashboard/tour-package/update/{id}', [TourPackageController::class,'update'])->name('tour-package.update');
    Route::get('/dashboard/tour-package/delete/{id}', [TourPackageController::class,'delete'])->name('tour-package.delete');

    // tour_group Route
    Route::get('/dashboard/tour_group', [TourGroupController::class,'index'])->name('tour_group');
    Route::get('/dashboard/tour_group/create', [TourGroupController::class,'create'])->name('tour_group.create');
    Route::post('/dashboard/tour_group/store', [TourGroupController::class,'store'])->name('tour_group.store');
    Route::get('/dashboard/tour_group/edit/{id}', [TourGroupController::class,'edit'])->name('tour_group.edit');
    Route::post('/dashboard/tour_group/update/{id}', [TourGroupController::class,'update'])->name('tour_group.update');
    Route::get('/dashboard/tour_group/delete/{id}', [TourGroupController::class,'delete'])->name('tour_group.delete');

    //ticket_cost Route
    Route::get('/dashboard/ticket_cost', [TicketCostController::class,'index'])->name('ticket_cost');
    Route::get('/dashboard/ticket_cost/create', [TicketCostController::class,'create'])->name('ticket_cost.create');
    Route::post('/dashboard/ticket_cost/store', [TicketCostController::class,'store'])->name('ticket_cost.store');
    Route::get('/dashboard/ticket_cost/edit/{id}', [TicketCostController::class,'edit'])->name('ticket_cost.edit');
    Route::post('/dashboard/ticket_cost/update/{id}', [TicketCostController::class,'update'])->name('ticket_cost.update');
    Route::get('/dashboard/ticket_cost/delete/{id}', [TicketCostController::class,'delete'])->name('ticket_cost.delete');

    // tour_ticket Route
    Route::get('/dashboard/tour_ticket', [TourTicketController::class,'index'])->name('tour_ticket');
    Route::get('/dashboard/tour_ticket/create', [TourTicketController::class,'create'])->name('tour_ticket.create');
    Route::post('/dashboard/tour_ticket/store', [TourTicketController::class,'store'])->name('tour_ticket.store');
    Route::get('/dashboard/tour_ticket/edit/{id}', [TourTicketController::class,'edit'])->name('tour_ticket.edit');
    Route::post('/dashboard/tour_ticket/update/{id}', [TourTicketController::class,'update'])->name('tour_ticket.update');
    Route::get('/dashboard/tour_ticket/delete/{id}', [TourTicketController::class,'delete'])->name('tour_ticket.delete');


    // guide Route
    Route::get('/dashboard/guide', [GuideController::class,'index'])->name('guide');
    Route::get('/dashboard/guide/create', [GuideController::class,'create'])->name('guide.create');
    Route::post('/dashboard/guide/store', [GuideController::class,'store'])->name('guide.store');
    Route::get('/dashboard/guide/edit/{id}', [GuideController::class,'edit'])->name('guide.edit');
    Route::post('/dashboard/guide/update/{id}', [GuideController::class,'update'])->name('guide.update');
    Route::get('/dashboard/guide/delete/{id}', [GuideController::class,'delete'])->name('guide.delete');


    // tour_transport Route
    Route::get('/dashboard/tour_transport', [TourTransportController::class,'index'])->name('tour_transport');
    Route::get('/dashboard/tour_transport/create', [TourTransportController::class,'create'])->name('tour_transport.create');
    Route::post('/dashboard/tour_transport/store', [TourTransportController::class,'store'])->name('tour_transport.store');
    Route::get('/dashboard/tour_transport/edit/{id}', [TourTransportController::class,'edit'])->name('tour_transport.edit');
    Route::post('/dashboard/tour_transport/update/{id}', [TourTransportController::class,'update'])->name('tour_transport.update');
    Route::get('/dashboard/tour_transport/delete/{id}', [TourTransportController::class,'delete'])->name('tour_transport.delete');


    // food Route
    Route::get('/dashboard/food', [FoodController::class,'index'])->name('food');
    Route::get('/dashboard/food/create', [FoodController::class,'create'])->name('food.create');
    Route::post('/dashboard/food/store', [FoodController::class,'store'])->name('food.store');
    Route::get('/dashboard/food/edit/{id}', [FoodController::class,'edit'])->name('food.edit');
    Route::post('/dashboard/food/update/{id}', [FoodController::class,'update'])->name('food.update');
    Route::get('/dashboard/food/delete/{id}', [FoodController::class,'delete'])->name('food.delete');

    // accommodation Route
    Route::get('/dashboard/accommodation', [AccommodationController::class,'index'])->name('accommodation');
    Route::get('/dashboard/accommodation/create', [AccommodationController::class,'create'])->name('accommodation.create');
    Route::post('/dashboard/accommodation/store', [AccommodationController::class,'store'])->name('accommodation.store');
    Route::get('/dashboard/accommodation/edit/{id}', [AccommodationController::class,'edit'])->name('accommodation.edit');
    Route::post('/dashboard/accommodation/update/{id}', [AccommodationController::class,'update'])->name('accommodation.update');
    Route::get('/dashboard/accommodation/delete/{id}', [AccommodationController::class,'delete'])->name('accommodation.delete');


    // Country Route
    Route::get('/dashboard/countries', [CountriesController::class,'index'])->name('countries');

    // city Route
    Route::get('/dashboard/city', [CityController::class,'index'])->name('city');
    Route::get('/dashboard/city/create', [CityController::class,'create'])->name('city.create');
    Route::post('/dashboard/city/store', [CityController::class,'store'])->name('city.store');
    Route::get('/dashboard/city/edit/{id}', [CityController::class,'edit'])->name('city.edit');
    Route::post('/dashboard/city/update/{id}', [CityController::class,'update'])->name('city.update');
    Route::get('/dashboard/city/delete/{id}', [CityController::class,'delete'])->name('city.delete');


    // place Route
    Route::get('/dashboard/place', [PlaceController::class,'index'])->name('place');
    Route::get('/dashboard/place/create', [PlaceController::class,'create'])->name('place.create');
    Route::post('/dashboard/place/store', [PlaceController::class,'store'])->name('place.store');
    Route::get('/dashboard/place/edit/{id}', [PlaceController::class,'edit'])->name('place.edit');
    Route::post('/dashboard/place/update/{id}', [PlaceController::class,'update'])->name('place.update');
    Route::get('/dashboard/place/delete/{id}', [PlaceController::class,'delete'])->name('place.delete');
    Route::get('/dashboard/place/get-city-by-country', [PlaceController::class,'getCityByCountry'])->name('get-city-by-country');



    // Hotel Route
    Route::get('/dashboard/hotel', [HotelController::class,'index'])->name('hotel');
    Route::get('/dashboard/hotel/create', [HotelController::class,'create'])->name('hotel.create');
    Route::post('/dashboard/hotel/store', [HotelController::class,'store'])->name('hotel.store');
    Route::get('/dashboard/hotel/edit/{id}', [HotelController::class,'edit'])->name('hotel.edit');
    Route::post('/dashboard/hotel/update/{id}', [HotelController::class,'update'])->name('hotel.update');
    Route::get('/dashboard/hotel/delete/{id}', [HotelController::class,'delete'])->name('hotel.delete');



    //passport_status Route
    Route::get('/dashboard/passport_status', [PassportStatusController::class,'index'])->name('passport_status');
    Route::get('/dashboard/passport_status/create', [PassportStatusController::class,'create'])->name('passport_status.create');
    Route::post('/dashboard/passport_status/store', [PassportStatusController::class,'store'])->name('passport_status.store');
    Route::get('/dashboard/passport_status/edit/{id}', [PassportStatusController::class,'edit'])->name('passport_status.edit');
    Route::post('/dashboard/passport_status/update/{id}', [PassportStatusController::class,'update'])->name('passport_status.update');
    Route::get('/dashboard/passport_status/delete/{id}', [PassportStatusController::class,'delete'])->name('passport_status.delete');


    // agency Route
    Route::get('/dashboard/agency', [AgencyController::class,'index'])->name('agency');
    Route::get('/dashboard/agency/create', [AgencyController::class,'create'])->name('agency.create');
    Route::post('/dashboard/agency/store', [AgencyController::class,'store'])->name('agency.store');
    Route::get('/dashboard/agency/edit/{id}', [AgencyController::class,'edit'])->name('agency.edit');
    Route::post('/dashboard/agency/update/{id}', [AgencyController::class,'update'])->name('agency.update');
    Route::get('/dashboard/agency/delete/{id}', [AgencyController::class,'delete'])->name('agency.delete');


    // Company Route
    Route::get('/dashboard/company', [CompanyController::class,'index'])->name('company');
    Route::get('/dashboard/company/create', [CompanyController::class,'create'])->name('company.create');
    Route::post('/dashboard/company/store', [CompanyController::class,'store'])->name('company.store');
    Route::get('/dashboard/company/edit/{id}', [CompanyController::class,'edit'])->name('company.edit');
    Route::post('/dashboard/company/update/{id}', [CompanyController::class,'update'])->name('company.update');
    Route::get('/dashboard/company/delete/{id}', [CompanyController::class,'delete'])->name('company.delete');


    // client_type Route
    Route::get('/dashboard/client_type', [ClientTypeController::class,'index'])->name('client_type');
    Route::get('/dashboard/client_type/create', [ClientTypeController::class,'create'])->name('client_type.create');
    Route::post('/dashboard/client_type/store', [ClientTypeController::class,'store'])->name('client_type.store');
    Route::get('/dashboard/client_type/edit/{id}', [ClientTypeController::class,'edit'])->name('client_type.edit');
    Route::post('/dashboard/client_type/update/{id}', [ClientTypeController::class,'update'])->name('client_type.update');
    Route::get('/dashboard/client_type/delete/{id}', [ClientTypeController::class,'delete'])->name('client_type.delete');


    // client Route
    Route::get('/dashboard/client', [ClientController::class,'index'])->name('client');
    Route::get('/dashboard/client/create', [ClientController::class,'create'])->name('client.create');
    Route::post('/dashboard/client/store', [ClientController::class,'store'])->name('client.store');
    Route::get('/dashboard/client/edit/{id}', [ClientController::class,'edit'])->name('client.edit');
    Route::get('/dashboard/client/show/{id}', [ClientController::class,'show'])->name('client.show');
    Route::post('/dashboard/client/update/{id}', [ClientController::class,'update'])->name('client.update');
    Route::get('/dashboard/client/delete/{id}', [ClientController::class,'delete'])->name('client.delete');
    // Route::get('/dashboard/client/service-booking/{id}', [ClientController::class,'serviceBooking'])->name('service-booking');
    // Route::post('/dashboard/client/service-booking/store/{id}', [ClientController::class,'serviceBookingStore'])->name('service-booking.store');
    Route::get('/dashboard/client/get-service-by-category', [ClientController::class,'getServiceByCategory'])->name('get-service-by-category');


    // vendor Route
    Route::get('/dashboard/vendor', [VendorController::class,'index'])->name('vendor');
    Route::get('/dashboard/vendor/create', [VendorController::class,'create'])->name('vendor.create');
    Route::post('/dashboard/vendor/store', [VendorController::class,'store'])->name('vendor.store');
    Route::get('/dashboard/vendor/edit/{id}', [VendorController::class,'edit'])->name('vendor.edit');
    Route::post('/dashboard/vendor/update/{id}', [VendorController::class,'update'])->name('vendor.update');
    Route::get('/dashboard/vendor/delete/{id}', [VendorController::class,'delete'])->name('vendor.delete');

    // vendor_payment Route
    Route::get('/dashboard/vendor_payment', [VendorPaymentController::class,'index'])->name('vendor_payment');
    Route::get('/dashboard/vendor_payment/create', [VendorPaymentController::class,'create'])->name('vendor_payment.create');
    Route::post('/dashboard/vendor_payment/store', [VendorPaymentController::class,'store'])->name('vendor_payment.store');
    Route::get('/dashboard/vendor_payment/edit/{id}', [VendorPaymentController::class,'edit'])->name('vendor_payment.edit');
    Route::post('/dashboard/vendor_payment/update/{id}', [VendorPaymentController::class,'update'])->name('vendor_payment.update');
    Route::get('/dashboard/vendor_payment/delete/{id}', [VendorPaymentController::class,'delete'])->name('vendor_payment.delete');

    // vendor_return Route
    Route::get('/dashboard/vendor_return', [VendorReturnController::class,'index'])->name('vendor_return');
    Route::get('/dashboard/vendor_return/create', [VendorReturnController::class,'create'])->name('vendor_return.create');
    Route::post('/dashboard/vendor_return/store', [VendorReturnController::class,'store'])->name('vendor_return.store');
    Route::get('/dashboard/vendor_return/edit/{id}', [VendorReturnController::class,'edit'])->name('vendor_return.edit');
    Route::post('/dashboard/vendor_return/update/{id}', [VendorReturnController::class,'update'])->name('vendor_return.update');
    Route::get('/dashboard/vendor_return/delete/{id}', [VendorReturnController::class,'delete'])->name('vendor_return.delete');


    // agent Route
    Route::get('/dashboard/agent', [AgentController::class,'index'])->name('agent');
    Route::get('/dashboard/agent/create', [AgentController::class,'create'])->name('agent.create');
    Route::post('/dashboard/agent/store', [AgentController::class,'store'])->name('agent.store');
    Route::get('/dashboard/agent/show/{id}', [AgentController::class,'show'])->name('agent.show');
    Route::get('/dashboard/agent/edit/{id}', [AgentController::class,'edit'])->name('agent.edit');
    Route::post('/dashboard/agent/update/{id}', [AgentController::class,'update'])->name('agent.update');
    Route::get('/dashboard/agent/delete/{id}', [AgentController::class,'delete'])->name('agent.delete');



    // agent_payment Route
    Route::get('/dashboard/agent_payment', [AgentPaymentController::class,'index'])->name('agent_payment');
    Route::get('/dashboard/agent_payment/create', [AgentPaymentController::class,'create'])->name('agent_payment.create');
    Route::post('/dashboard/agent_payment/store', [AgentPaymentController::class,'store'])->name('agent_payment.store');
    Route::get('/dashboard/agent_payment/edit/{id}', [AgentPaymentController::class,'edit'])->name('agent_payment.edit');
    Route::post('/dashboard/agent_payment/update/{id}', [AgentPaymentController::class,'update'])->name('agent_payment.update');
    Route::get('/dashboard/agent_payment/delete/{id}', [AgentPaymentController::class,'delete'])->name('agent_payment.delete');
    Route::get('/dashboard/agent_payment/get-booking-no', [AgentPaymentController::class,'getBookingNo'])->name('agent_payment.get_booking_no');


    // passport Route
    Route::get('/dashboard/passport', [PassportController::class,'index'])->name('passport');
    Route::get('/dashboard/passport/create', [PassportController::class,'create'])->name('passport.create');
    Route::post('/dashboard/passport/store', [PassportController::class,'store'])->name('passport.store');
    Route::get('/dashboard/passport/edit/{id}', [PassportController::class,'edit'])->name('passport.edit');
    Route::post('/dashboard/passport/update/{id}', [PassportController::class,'update'])->name('passport.update');
    Route::get('/dashboard/passport/delete/{id}', [PassportController::class,'delete'])->name('passport.delete');


    // air_ticket Route
    Route::get('/dashboard/air_ticket', [AirTicketController::class,'index'])->name('air_ticket');
    Route::get('/dashboard/air_ticket/create', [AirTicketController::class,'create'])->name('air_ticket.create');
    Route::post('/dashboard/air_ticket/store', [AirTicketController::class,'store'])->name('air_ticket.store');
    Route::get('/dashboard/air_ticket/edit/{id}', [AirTicketController::class,'edit'])->name('air_ticket.edit');
    Route::post('/dashboard/air_ticket/update/{id}', [AirTicketController::class,'update'])->name('air_ticket.update');
    Route::get('/dashboard/air_ticket/delete/{id}', [AirTicketController::class,'delete'])->name('air_ticket.delete');


    // passenger Route
    Route::get('/dashboard/passenger', [PassengerController::class,'index'])->name('passenger');
    Route::get('/dashboard/passenger/create', [PassengerController::class,'create'])->name('passenger.create');
    Route::post('/dashboard/passenger/store', [PassengerController::class,'store'])->name('passenger.store');
    Route::get('/dashboard/passenger/edit/{id}', [PassengerController::class,'edit'])->name('passenger.edit');
    Route::post('/dashboard/passenger/update/{id}', [PassengerController::class,'update'])->name('passenger.update');
    Route::get('/dashboard/passenger/delete/{id}', [PassengerController::class,'delete'])->name('passenger.delete');


    // flight Route
    Route::get('/dashboard/flight', [FlightController::class,'index'])->name('flight');
    Route::get('/dashboard/flight/create', [FlightController::class,'create'])->name('flight.create');
    Route::post('/dashboard/flight/store', [FlightController::class,'store'])->name('flight.store');
    Route::get('/dashboard/flight/edit/{id}', [FlightController::class,'edit'])->name('flight.edit');
    Route::post('/dashboard/flight/update/{id}', [FlightController::class,'update'])->name('flight.update');
    Route::get('/dashboard/flight/delete/{id}', [FlightController::class,'delete'])->name('flight.delete');


    // payment_method Route
    Route::get('/dashboard/payment_method', [PaymentMethodController::class,'index'])->name('payment_method');
    Route::get('/dashboard/payment_method/create', [PaymentMethodController::class,'create'])->name('payment_method.create');
    Route::post('/dashboard/payment_method/store', [PaymentMethodController::class,'store'])->name('payment_method.store');
    Route::get('/dashboard/payment_method/edit/{id}', [PaymentMethodController::class,'edit'])->name('payment_method.edit');
    Route::post('/dashboard/payment_method/update/{id}', [PaymentMethodController::class,'update'])->name('payment_method.update');
    Route::get('/dashboard/payment_method/delete/{id}', [PaymentMethodController::class,'delete'])->name('payment_method.delete');

    // payment_account Route
    Route::get('/dashboard/payment_account', [PaymentAccountController::class,'index'])->name('payment_account');
    Route::get('/dashboard/payment_account/create', [PaymentAccountController::class,'create'])->name('payment_account.create');
    Route::post('/dashboard/payment_account/store', [PaymentAccountController::class,'store'])->name('payment_account.store');
    Route::get('/dashboard/payment_account/edit/{id}', [PaymentAccountController::class,'edit'])->name('payment_account.edit');
    Route::post('/dashboard/payment_account/update/{id}', [PaymentAccountController::class,'update'])->name('payment_account.update');
    Route::get('/dashboard/payment_account/delete/{id}', [PaymentAccountController::class,'delete'])->name('payment_account.delete');
    Route::get('/dashboard/visa/get-account-by-method', [PaymentAccountController::class,'getPaymentAccountByPaymentMethod'])->name('get-account-by-method');

    // visa Route
    Route::get('/dashboard/visa', [VisaController::class,'index'])->name('visa');
    Route::get('/dashboard/visa/create', [VisaController::class,'create'])->name('visa.create');
    Route::post('/dashboard/visa/store', [VisaController::class,'store'])->name('visa.store');
    Route::get('/dashboard/visa/show/{id}', [VisaController::class,'show'])->name('visa.show');
    Route::get('/dashboard/visa/edit/{id}', [VisaController::class,'edit'])->name('visa.edit');
    Route::post('/dashboard/visa/update/{id}', [VisaController::class,'update'])->name('visa.update');
    Route::get('/dashboard/visa/delete/{id}', [VisaController::class,'delete'])->name('visa.delete');
    Route::get('/dashboard/visa/make-payment/{id}', [VisaController::class,'makePayment'])->name('visa.make.payment');
    Route::post('/dashboard/visa/payment/store', [VisaController::class,'paymentStore'])->name('visa.payment.store');
    Route::get('/dashboard/visa/print/{id}', [VisaController::class,'printVisaInvoice'])->name('visa.invoice.print');
    Route::get('/dashboard/visa/receipt/{id}', [VisaController::class,'receipt'])->name('visa.receipt');
    Route::get('/dashboard/visa/payment/receipt/print/{id}', [VisaController::class,'printVisaPaymentMoneyReceipt'])->name('visa.money-receipt.print');
    Route::get('/dashboard/visa/show/{id}/individual-payment/{payment_id}', [VisaController::class,'individualPayment'])->name('visa.individual-payment');
    // visa-status
    Route::get('/dashboard/visa-status', [VisaStatusController::class,'index'])->name('visa-status');
    Route::get('/dashboard/visa-status/create', [VisaStatusController::class,'create'])->name('visa-status.create');
    Route::post('/dashboard/visa-status/store/{id}', [VisaStatusController::class,'store'])->name('visa-status.store');
    Route::get('/dashboard/visa-status/edit/{id}', [VisaStatusController::class,'edit'])->name('visa-status.edit');
    Route::post('/dashboard/visa-status/update/{id}', [VisaStatusController::class,'update'])->name('visa-status.update');
    Route::get('/dashboard/visa-status/delete/{id}', [VisaStatusController::class,'delete'])->name('visa-status.delete');


    // visa-document
    Route::get('/dashboard/visa-document', [VisaDocumentController::class,'index'])->name('visa-document');
    Route::get('/dashboard/visa-document/create', [VisaDocumentController::class,'create'])->name('visa-document.create');
    Route::post('/dashboard/visa-document/store', [VisaDocumentController::class,'store'])->name('visa-document.store');
    Route::get('/dashboard/visa-document/show/{visa_id}', [VisaDocumentController::class,'show'])->name('visa-document.show');
    Route::get('/dashboard/visa-document/edit/{visa_id}', [VisaDocumentController::class,'edit'])->name('visa-document.edit');
    Route::post('/dashboard/visa-document/update/{visa_id}', [VisaDocumentController::class,'update'])->name('visa-document.update');
    Route::get('/dashboard/visa-document/delete/{visa_id}', [VisaDocumentController::class,'delete'])->name('visa-document.delete');
    Route::get('/dashboard/visa-document/get-passenger-by-client', [VisaDocumentController::class,'getPassengerByClient'])->name('get-passenger-by-client');


    // Expense Category Route
    Route::get('/dashboard/expense-category', [ExpenseCategoryController::class,'index'])->name('expense-category');
    Route::get('/dashboard/expense-category/create', [ExpenseCategoryController::class,'create'])->name('expense-category.create');
    Route::post('/dashboard/expense-category/store', [ExpenseCategoryController::class,'store'])->name('expense-category.store');
    Route::get('/dashboard/expense-category/edit/{id}', [ExpenseCategoryController::class,'edit'])->name('expense-category.edit');
    Route::post('/dashboard/expense-category/update/{id}', [ExpenseCategoryController::class,'update'])->name('expense-category.update');
    Route::get('/dashboard/expense-category/delete/{id}', [ExpenseCategoryController::class,'delete'])->name('expense-category.delete');
    
    // Expense Route
    Route::get('/dashboard/expense', [ExpenseController::class,'index'])->name('expense');
    Route::get('/dashboard/expense/create', [ExpenseController::class,'create'])->name('expense.create');
    Route::post('/dashboard/expense/store', [ExpenseController::class,'store'])->name('expense.store');
    Route::get('/dashboard/expense/edit/{id}', [ExpenseController::class,'edit'])->name('expense.edit');
    Route::post('/dashboard/expense/update/{id}', [ExpenseController::class,'update'])->name('expense.update');
    Route::get('/dashboard/expense/delete/{id}', [ExpenseController::class,'delete'])->name('expense.delete');

    // settings Route
    Route::get('/dashboard/settings', [DashboardController::class,'settings'])->name('settings');
    //currency Route
    Route::get('/dashboard/currency', [CurrencyController::class,'index'])->name('currency');
    Route::post('/dashboard/currency/update', [CurrencyController::class,'update'])->name('currency.update');

    // contact-book return view
    Route::get('/dashboard/contact-book', [ContactBookController::class, 'index'])->name('contact-book');
    Route::get('/dashboard/contact-book/create', [ContactBookController::class, 'create'])->name('contact-book.create');
    Route::post('/dashboard/contact-book/store', [ContactBookController::class, 'store'])->name('contact-book.store');
    Route::get('/dashboard/contact-book/edit/{id}', [ContactBookController::class, 'edit'])->name('contact-book.edit');
    Route::post('/dashboard/contact-book/update/{id}', [ContactBookController::class, 'update'])->name('contact-book.update');
    Route::get('/dashboard/contact-book/delete/{id}', [ContactBookController::class, 'delete'])->name('contact-book.delete');

    


    // package Route
    Route::get('/dashboard/package', [PackageController::class,'index'])->name('package');
    Route::get('/dashboard/package/create', [PackageController::class,'create'])->name('package.create');
    Route::post('/dashboard/package/store', [PackageController::class,'store'])->name('package.store');
    Route::get('/dashboard/package/edit/{id}', [PackageController::class,'edit'])->name('package.edit');
    Route::post('/dashboard/package/update/{id}', [PackageController::class,'update'])->name('package.update');
    Route::get('/dashboard/package/delete/{id}', [PackageController::class,'delete'])->name('package.delete');
    Route::get('/dashboard/get-services-by-category/{serviceCategoryId}', [PackageController::class,'getServicesByCategory'])->name('get-services-by-category');
    Route::get('/dashboard/dynamic-filtering', [PackageController::class,'dynamicFiltering'])->name('dynamic.filtering');




    // booking Route for package
    Route::get('/dashboard/umrah-booking/list', [BookingController::class,'index'])->name('umrah_booking.list');
    Route::get('/dashboard/umrah-booking/create', [BookingController::class,'create'])->name('umrah_booking.create');
    Route::post('/dashboard/umrah-booking/store', [BookingController::class,'store'])->name('umrah_booking.store');
    Route::get('/dashboard/umrah-booking/show/{id}', [BookingController::class,'show'])->name('umrah_booking.show');
    Route::get('/dashboard/umrah-booking/cancelation-list', [BookingController::class,'cancelationList'])->name('umrah_booking_cancel.list');
    // booking Route for custom-booking
    Route::get('/dashboard/custom-booking/create', [BookingController::class,'customBookingCreate'])->name('custom_booking.create');
    Route::post('/dashboard/custom-booking/store', [BookingController::class, 'customBookingStore'])->name('custom_booking.store');


    // ajax call for booking
    Route::get('/dashboard/umrah-booking/get-all-service-by-package', [BookingAjaxCallController::class, 'getAllServiceByPackage'])->name('get-all-service-by-package');
    Route::get('/dashboard/umrah-booking/get-biller-info', [BookingAjaxCallController::class, 'getBillerInfo'])->name('get.biller.info');
    Route::get('/dashboard/umrah-booking/passenger-info', [BookingAjaxCallController::class, 'passengerInfo'])->name('get.passenger.info');
    Route::get('/dashboard/umrah-booking/get-transport-seat-info', [BookingAjaxCallController::class, 'getTransportSeatInfo'])->name('get-transport-seat-info');
    Route::get('/dashboard/umrah-booking/status/{id}', [BookingAjaxCallController::class, 'changeBookingStatus'])->name('umrah_booking.status');


    // Booking Passenger Route
    Route::post('/dashboard/umrah-booking/create-passenger', [BookingPassengerController::class, 'createPassenger'])->name('create.passenger');
    Route::get('/dashboard/umrah-booking/passenger-info-edit/{id}', [BookingPassengerController::class, 'passengerInfoEdit'])->name('umrah_booking.passenger.info.edit');
    Route::post('/dashboard/umrah-booking/passenger-info-update/{id}', [BookingPassengerController::class, 'passengerInfoUpdate'])->name('umrah_booking.passenger.info.update');



    // Booking Invoice Route
    Route::get('/dashboard/umrah-booking/invoice/print/{id}', [BookingInvoiceController::class, 'printBookingInvoice'])->name('booking.invoice.print');
    Route::get('/dashboard/umrah-booking/invoice/download/{id}', [BookingInvoiceController::class, 'downloadBookingInvoice'])->name('booking.invoice.download');
    Route::get('/dashboard/umrah-booking/invoice/{id}', [BookingInvoiceController::class, 'invoice'])->name('umrah_booking.invoice');


    // Booking Payment Route
    Route::get('/dashboard/umrah-booking/payment/{id}', [BookingPaymentController::class, 'payment'])->name('umrah_booking.payment');
    Route::post('/dashboard/umrah-booking/payment/store/{id}', [BookingPaymentController::class, 'bookingPaymentStore'])->name('umrah_booking.payment.store');
    Route::get('/dashboard/umrah-booking/payment/cancel/{id}', [BookingPaymentController::class, 'bookingPaymentCancel'])->name('booking.payment-cancel');
    Route::get('/dashboard/umrah-booking/payment/{id}/payment-receipt/{payment_id}', [BookingPaymentController::class, 'paymentReceipt'])->name('booking.payment-receipt');
    Route::get('/dashboard/umrah-booking/payment/receipt/print/{id}', [BookingPaymentController::class, 'printBookingPaymentMoneyReceipt'])->name('booking.money-receipt.print');
    


});

require __DIR__.'/auth.php';
