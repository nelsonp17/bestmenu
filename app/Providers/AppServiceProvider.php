<?php

namespace App\Providers;

use App\Models\MethodPayment;
use App\Models\PersonalAccessToken;
use App\Observers\MethodPaymentObserver;
use Laravel\Sanctum\Sanctum;
use App\Models\Branch;
use App\Models\CompanyTypeRestaurant;
use App\Models\DiningTable;
use App\Models\Item;
use App\Models\LetterSection;
use App\Models\LetterSectionItem;
use App\Models\MenuFood;
use App\Models\Offer;
use App\Models\ProductBranch;
use App\Models\SiteAdmin;
use App\Models\Stool;
use App\Models\Zone;
use App\Models\ZoneStool;
use App\Observers\BranchObserver;
use App\Observers\CompanyTypeRestaurantObserver;
use App\Observers\DiningTableObserver;
use App\Observers\ItemObserver;
use App\Observers\LetterSectionItemObserver;
use App\Observers\LetterSectionObserver;
use App\Observers\MenuFoodObserver;
use App\Observers\OfferObserver;
use App\Observers\ProductBranchObserver;
use App\Observers\SiteAdminObserver;
use App\Observers\StoolObserver;
use App\Observers\ZoneObserver;
use App\Observers\ZoneStoolObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
        if(env('APP_FORCE_SSL', false)) {
            URL::forceScheme('https');
        }

        Branch::observe(BranchObserver::class);
        Zone::observe(ZoneObserver::class);
        DiningTable::observe(DiningTableObserver::class);
//        Item::observe(ItemObserver::class);
//        MenuFood::observe(MenuFoodObserver::class);
        ZoneStool::observe(ZoneStoolObserver::class);
        Stool::observe(StoolObserver::class);
        LetterSection::observe(LetterSectionObserver::class);
        LetterSectionItem::observe(LetterSectionItemObserver::class);
        CompanyTypeRestaurant::observe(CompanyTypeRestaurantObserver::class);
        Offer::observe(OfferObserver::class);
        ProductBranch::observe(ProductBranchObserver::class);
        SiteAdmin::observe(SiteAdminObserver::class);
        MethodPayment::observe(MethodPaymentObserver::class);

//        \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::except([
//            'submit'
//        ]);
     }
}
