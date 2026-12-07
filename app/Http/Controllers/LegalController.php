<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class LegalController extends Controller
{
    public function terms(): View
    {
        return view('legal.terms', $this->sharedLegalData());
    }

    public function privacy(): View
    {
        return view('legal.privacy', $this->sharedLegalData());
    }

    public function cookies(): View
    {
        return view('legal.cookies', $this->sharedLegalData());
    }

    /**
     * @return array{
     *     settings: SiteSetting,
     *     categories: Collection<int, Category>,
     *     legal: array{
     *         brand: string,
     *         rut: string,
     *         address: string,
     *         email: string,
     *         hours: string,
     *         coverage: string,
     *     }
     * }
     */
    private function sharedLegalData(): array
    {
        $settings = SiteSetting::current();

        $categories = Category::query()
            ->withCount(['products' => static fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $rawAddress = trim((string) ($settings->company_address ?? ''));
        $address = ($rawAddress === '' || str_contains($rawAddress, 'Av. El Parque 4120'))
            ? 'Central Nino García 3541, Santiago, Región Metropolitana'
            : $rawAddress;

        $rawEmail = trim((string) ($settings->company_email ?? ''));
        $email = ($rawEmail === '' || str_contains($rawEmail, 'arriendoseventos.cl'))
            ? 'productoraeventosvys@gmail.com'
            : $rawEmail;

        $rawHours = trim((string) ($settings->business_hours ?? ''));
        $hours = ($rawHours === '' || str_contains($rawHours, '09:00 a 19:00'))
            ? 'Lunes a Viernes de 09:00 a 17:00 hrs.'
            : $rawHours;

        return [
            'settings' => $settings,
            'categories' => $categories,
            'legal' => [
                'brand' => $settings->site_name ?: 'VYS · Productora de Eventos',
                'rut' => '13.697.300-2',
                'address' => $address,
                'email' => $email,
                'hours' => $hours,
                'coverage' => 'Toda la Región Metropolitana y Regiones de Chile (servicio con despacho y retiro coordinado)',
            ],
        ];
    }
}
