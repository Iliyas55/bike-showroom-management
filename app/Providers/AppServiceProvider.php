<?php

namespace App\Providers;

use App\Models\ShowroomSetting;
use App\Models\EnquiryMessage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('setting', ShowroomSetting::getSetting());
        });
                View::composer('layouts.admin', function ($view) {
            $unreadEnquiryIds = \App\Models\EnquiryMessage::whereNull('user_id')
                ->where('is_read', false)
                ->pluck('enquiry_id')
                ->unique()
                ->toArray();
                
            $view->with('globalUnreadEnquiryIds', $unreadEnquiryIds);
        });

        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $userUnreadCount = \App\Models\EnquiryMessage::whereHas('enquiry', function($q) {
                    $q->where('user_id', auth()->id())
                      ->where('is_deleted_by_user', false);
                })->whereNull('user_id')->where('is_read', false)->count();
                
                $globalSellUpdatesCount = \App\Models\SellRequest::where('user_id', auth()->id())
                    ->where('status', '!=', 'pending')
                    ->where('is_read_by_user', false)
                    ->count();
                
                $view->with('globalUserUnreadCount', $userUnreadCount);
                $view->with('globalSellUpdatesCount', $globalSellUpdatesCount);
            }
        });

        // Bootstrap 5 Pagination
        \Illuminate\Pagination\Paginator::useBootstrapFive();
    }
}