<?php

namespace App\Enums;

use App\Http\Controllers\SettingController;
use App\Models\Company;
use App\Models\Page;

class EmailData
{
    public string $company = "";
    public string $faq = "faq";
    public string $emailSupport = "";
    public string $emailSales = "";
    public string $billing = "";
    public string $urlProduction = "https://bestmenu.site/";
    public string $urlLocal = "http://localhost:8001/";
    public string $env = "production";
    public string $portLocal = "8001";
    public array $pages = [];
    public function __construct()
    {
        $this->env = env('MAIL_ENV'); // local o production
        $this->faq = $this->url($this->faq);
        $this->emailSupport = SettingController::get('customer_support_email', 'support') ?? "support@example.com";
        $this->billing = SettingController::get('customer_support_email', 'billing') ?? "billing@example.com";
        $this->emailSales = SettingController::get('customer_support_email', 'sales') ?? "sales@example.com";

        $company = Company::first();
        $this->company = $company->name;

        $pages = Page::select('slug', 'title')->get();
        foreach ($pages as $page) {
            $this->pages[$page->title] = $this->url('#/pages/'.$page->slug);
            if($page->slug == 'faq'){
                $this->faq = $page->slug;
            }
        }
    }

    public function baseUrl():string
    {
        return $this->env == "production" ? $this->urlProduction : $this->urlLocal;
    }
    public function url(string $url):string
    {
        return $this->baseUrl().$url;
    }
    public function constructURL(string $domain):string
    {
        return $this->env == "production" ? "https://$domain" : "http://$domain:$this->portLocal";
    }

}
