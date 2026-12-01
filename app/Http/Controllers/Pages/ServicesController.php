<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Enums\FaqPage;
use App\Models\Faq;
use App\Models\Reference;
use App\Settings\SiteSettings;
use Illuminate\Contracts\View\View;

class ServicesController
{
    public function __invoke(SiteSettings $site): View
    {
        return view('pages.services', [
            'showPricing' => $site->show_pricing,
            'references' => $site->show_references ? Reference::query()->published()->get() : collect(),
            'faqs' => Faq::query()->publishedFor(FaqPage::Services)->get(),
            'companies' => ['DES Solutions', 'Chegg.net', 'Topforsport / 11teamsports', 'iÚčto', 'NEXGEN IT'],
        ]);
    }
}
