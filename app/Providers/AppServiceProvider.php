<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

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
    Paginator::defaultView('vendor.pagination.brand');
    ResetPassword::toMailUsing(function ($notifiable, string $token) {
    $url = route('password.reset', [
        'token' => $token,
        'email' => $notifiable->getEmailForPasswordReset(),
    ]);

    return (new MailMessage)
        ->subject('Atur ulang password Brawchandise')
        ->greeting('Halo '.$notifiable->name.',')
        ->line('Kami menerima permintaan untuk mengatur ulang password akunmu.')
        ->action('Atur ulang password', $url)
        ->line('Tautan ini berlaku selama 60 menit.')
        ->line('Jika bukan kamu yang meminta, abaikan email ini.')
        ->salutation('Salam, Brawchandise');
});
}
}
