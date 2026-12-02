<?php

use App\Mail\NewFormSubmission;
use Illuminate\Support\Facades\Mail;

use function Livewire\Volt\layout;
use function Livewire\Volt\state;
use function Livewire\Volt\title;

layout('components.layouts.public');
title('Equipment Rental | Environmental & Scientific Equipment | KMG');


state([
    // Quote form fields
    'quoteName' => '',
    'quoteEmail' => '',
    'quotePhone' => '',
    'quoteCompany' => '',
    'equipmentNeeded' => '',
    'rentalDuration' => '',
    'deliveryLocation' => '',
    'additionalNotes' => '',
    'quoteSubmitted' => false,
    // FAQ
    'openFaq' => null,
]);


$submitQuote = function () {
    $this->validate([
        'quoteName' => 'required|string|max:255',
        'quoteEmail' => 'required|email|max:255',
        'quotePhone' => 'required|string|max:20',
        'quoteCompany' => 'nullable|string|max:255',
        'equipmentNeeded' => 'required|string|max:500',
        'rentalDuration' => 'required|string|max:100',
        'deliveryLocation' => 'required|string|max:255',
        'additionalNotes' => 'nullable|string|max:2000',
    ]);

    \App\Models\ContactSubmission::create([
        'type' => 'equipment_inquiry',
        'name' => $this->quoteName,
        'email' => $this->quoteEmail,
        'phone' => $this->quotePhone,
        'company' => $this->quoteCompany,
        'subject' => 'Equipment Rental Quote Request',
        'message' => "Equipment Needed: {$this->equipmentNeeded}\nRental Duration: {$this->rentalDuration}\nDelivery Location: {$this->deliveryLocation}\n\nAdditional Notes: {$this->additionalNotes}",
        'status' => 'new',
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    Mail::to(config('forms.emails.equipment', config('forms.default')))
        ->send(new NewFormSubmission('equipment', [
            'Name' => $this->quoteName,
            'Email' => $this->quoteEmail,
            'Phone' => $this->quotePhone,
            'Company' => $this->quoteCompany,
            'Equipment Needed' => $this->equipmentNeeded,
            'Rental Duration' => $this->rentalDuration,
            'Delivery Location' => $this->deliveryLocation,
            'Additional Notes' => $this->additionalNotes,
        ], $this->quoteEmail, $this->quoteName));

    $this->quoteSubmitted = true;
    $this->reset(['quoteName', 'quoteEmail', 'quotePhone', 'quoteCompany', 'equipmentNeeded', 'rentalDuration', 'deliveryLocation', 'additionalNotes']);
};

$resetQuoteForm = fn () => $this->quoteSubmitted = false;

?>

<x-slot:keywords>environmental equipment rental, scientific equipment hire, air quality monitor rental, noise meter hire, water sampling equipment, environmental monitoring equipment South Africa, laboratory equipment rental</x-slot:keywords>

@php
$equipmentCatalogue = [
    [
        'name' => '6-in-1 Multiparameter Water Quality Meter',
        'capability' => 'DO, pH, EC, TDS, salinity and temperature',
        'application' => 'Borehole, surface water, effluent and potable-water monitoring',
        'image' => 'multiparameter-water-quality-meter.png',
    ],
    [
        'name' => 'Borehole Water-Level Dip Meter – 100 m / 200 m',
        'capability' => 'Static and dynamic water levels, drawdown',
        'application' => 'Groundwater monitoring, borehole investigations and pumping tests',
        'image' => 'borehole-water-level-dip-meter.jpeg',
    ],
    [
        'name' => 'Groundwater Sampling Bailer',
        'capability' => 'Collection of groundwater samples from boreholes',
        'application' => 'Groundwater-quality monitoring and contamination investigations',
        'image' => 'groundwater-sampling-bailer.jpeg',
    ],
    [
        'name' => 'Complete Borehole Yield-Testing Trailer',
        'capability' => 'Pump, flow measurement, discharge system and associated testing equipment',
        'application' => 'Step-drawdown, constant-discharge, recovery and borehole yield tests',
        'image' => 'borehole-yield-testing-trailer.jpeg',
    ],
    [
        'name' => 'Casella Type 1 Sound Level Meter',
        'capability' => 'Precision Type/Class 1 noise measurements',
        'application' => 'Environmental noise assessments, baseline surveys and compliance monitoring',
        'image' => 'casella-type-1-sound-level-meter.jpg',
    ],
    [
        'name' => 'Portable PM2.5 / PM10 Particle Counter',
        'capability' => 'PM2.5 and PM10',
        'application' => 'Ambient particulate and air-quality monitoring',
        'image' => 'portable-particle-counter.png',
    ],
    [
        'name' => 'Safewill Portable PM2.5 / PM10 Dust Monitor',
        'capability' => 'PM2.5, PM10, GPS and associated environmental measurements',
        'application' => 'Mining, construction, industrial and environmental dust monitoring',
        'image' => 'safewill-portable-dust-monitor.jpg',
    ],
    [
        'name' => 'Safewill Environmental Air Quality Monitoring Station',
        'capability' => 'NO₂, SO₂, O₃, CO, VOC, PM2.5, PM10, TSP and meteorological parameters',
        'application' => 'Comprehensive ambient air-quality monitoring',
        'image' => 'safewill-air-quality-monitoring-station.jpg',
    ],
    [
        'name' => 'Safewill ES60A Portable Multi-Gas / PID Detector',
        'capability' => 'Multi-gas and VOC/PID monitoring',
        'application' => 'Industrial, mining, landfill and contaminated-site investigations',
        'image' => 'safewill-es60a-multi-gas-pid-detector.jpeg',
    ],
    [
        'name' => 'Safewill Portable 6-in-1 Multi-Gas Detector',
        'capability' => 'Multiple gases including combustible gases',
        'application' => 'Mining, industrial and environmental gas monitoring',
        'image' => 'safewill-6-in-1-multi-gas-detector.jpg',
    ],
    [
        'name' => 'Wireless Anemometer / Weather Sensor',
        'capability' => 'Wind speed and associated meteorological parameters',
        'application' => 'Continuous meteorological monitoring supporting air-quality studies',
        'image' => 'wireless-anemometer-weather-sensor.png',
    ],
    [
        'name' => 'Portable Anemometer',
        'capability' => 'Handheld wind speed; other parameters depending on unit',
        'application' => 'Field meteorological, air-quality and dust surveys',
        'image' => 'portable-anemometer.jpeg',
    ],
    [
        'name' => 'Soil pH Meter',
        'capability' => 'Soil pH and other parameters depending on model',
        'application' => 'Agricultural, soil, rehabilitation and environmental assessments',
        'image' => 'soil-ph-meter.png',
    ],
    [
        'name' => 'Soil Auger and Soil Sample Bags',
        'capability' => 'Manual collection of soil samples at different depths',
        'application' => 'Soil profiling, agricultural and contaminated-land assessments',
        'image' => 'soil-auger-and-sample-bags.jpeg',
    ],
    [
        'name' => 'Adjustable Equipment Tripod',
        'capability' => 'Stable, height-adjustable mounting platform for environmental monitoring instruments',
        'application' => 'Mounting sound level meters, air-quality monitors, dust monitors, anemometers and other field monitoring equipment during surveys',
        'image' => 'adjustable-equipment-tripod.jpg',
    ],
    [
        'name' => 'Casella CEL-246 I.S. Sound Level Meter',
        'capability' => 'Workplace noise level measurement. Includes software, cable and protective pouch',
        'application' => 'Occupational noise monitoring and workplace noise level assessments',
        'image' => 'casella-cel-246-sound-level-meter.jpeg',
    ],
    [
        'name' => 'Casella CEL-120/2 Acoustic Calibrator',
        'capability' => 'Field calibration checks',
        'application' => 'Calibration checks of compatible sound level meters and noise dosimeters',
        'image' => 'casella-cel-120-2-acoustic-calibrator.jpeg',
    ],
    [
        'name' => 'Casella dBadge2 I.S. Personal Noise Dosimeter',
        'capability' => 'Individual employee noise exposure throughout a working shift',
        'application' => 'Occupational noise exposure monitoring',
        'image' => 'casella-dbadge2-personal-noise-dosimeter.jpeg',
    ],
    [
        'name' => 'Casella dBadge2 Three-Way Docking Station',
        'capability' => 'Charges up to three personal noise dosimeters and transfers monitoring data',
        'application' => 'Charging and data download for dBadge2 personal noise dosimeters',
        'image' => 'casella-dbadge2-three-way-docking-station.jpeg',
    ],
    [
        'name' => 'Casella Apex2 I.S. Personal Air Sampling Pump',
        'capability' => 'Sampling of inhalable dust, respirable dust, fumes and other airborne contaminants using appropriate sampling media',
        'application' => 'Occupational exposure sampling',
        'image' => 'casella-apex2-personal-air-sampling-pump.jpeg',
    ],
    [
        'name' => 'Casella Apex2 Single Docking Station',
        'capability' => 'Charges and connects the Apex2 personal air sampling pump',
        'application' => 'Charging and connection for Apex2 personal air sampling pumps',
        'image' => 'casella-apex2-single-docking-station.jpeg',
    ],
    [
        'name' => 'Casella Flow Detective Plus Calibrator',
        'capability' => 'Verifies and calibrates airflow rates',
        'application' => 'Calibration of personal air sampling pumps before and after sampling',
        'image' => 'casella-flow-detective-plus-calibrator.jpeg',
    ],
    [
        'name' => 'TSI Airflow 7545 Indoor Air Quality Meter',
        'capability' => 'Carbon monoxide (CO), carbon dioxide (CO₂), temperature and relative humidity',
        'application' => 'Indoor air quality assessments',
        'image' => 'tsi-airflow-7545-indoor-air-quality-meter.jpeg',
    ],
    [
        'name' => 'TSI VelociCalc 9515 Air Velocity Meter',
        'capability' => 'Air velocity measurements',
        'application' => 'Workplace ventilation assessments and ventilation system performance evaluations',
        'image' => 'tsi-velocicalc-9515-air-velocity-meter.jpeg',
    ],
    [
        'name' => 'Personal Particulate Monitor',
        'capability' => 'Airborne particulate matter monitoring',
        'application' => 'Assessing workplace dust concentrations',
        'image' => 'personal-particulate-monitor.jpeg',
    ],
    [
        'name' => 'X4 Leather Carrying Bag',
        'capability' => 'Protective carrying accessory',
        'application' => 'Carrying and protecting the X4 portable gas detection instrument',
        'image' => 'x4-leather-carrying-bag.jpeg',
    ],
    [
        'name' => 'X4 Single-Point Charger',
        'capability' => 'Charging and download of recorded monitoring data',
        'application' => 'Charging the X4 portable gas detector and downloading its data',
        'image' => 'x4-single-point-charger.jpeg',
    ],
    [
        'name' => 'Heat Stress Monitor',
        'capability' => 'WBGT measurement for heat-stress risk assessment',
        'application' => 'Mining operations and outdoor workplace assessments',
        'image' => null,
    ],
    [
        'name' => 'Light Level Meter',
        'capability' => 'Workplace illumination measurement',
        'application' => 'Workplace lighting surveys and OHS compliance',
        'image' => null,
    ],
];
@endphp

<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative py-24 bg-zinc-900 overflow-hidden">
        @if(file_exists(public_path('images/equipment/hero.jpg')))
            <img src="{{ asset('images/equipment/hero.jpg') }}"
                 alt="Environmental monitoring equipment"
                 class="absolute inset-0 w-full h-full object-cover opacity-30">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-zinc-900/80 to-zinc-900/95"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4">
            <x-public.breadcrumb :items="[
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Equipment Rental']
            ]" class="mb-8" />

            <div class="max-w-4xl">
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6">
                    Environmental & Scientific <span class="text-green-500">Equipment Rental</span>
                </h1>
                <p class="text-xl text-zinc-300 leading-relaxed mb-8">
                    Rent high-quality, professionally calibrated field instruments for environmental and occupational studies. Affordable rates with expert support.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#quote-form"
                       class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-zinc-950 bg-green-500 hover:bg-green-400 transition-all">
                        <x-solar-icon name="document-text" size="24" />
                        <span>Request Rental Quote</span>
                    </a>
                    <a href="https://wa.me/+27725463191?text=Hi%20KMG%2C%20I%20would%20like%20to%20enquire%20about%20equipment%20rental."
                       target="_blank"
                       class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-white bg-[#25D366] hover:bg-[#20BD5A] transition-all">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span>WhatsApp Us</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Rent From KMG Section -->
    <section class="py-24">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black text-zinc-950 mb-4">
                    Why Choose <span class="text-green-500">KMG</span> Rental Services?
                </h2>
                <p class="text-xl text-zinc-600 max-w-3xl mx-auto">
                    Professional equipment, expert support, and flexible terms to suit your project needs.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="verified-check" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Professionally Calibrated</h3>
                    <p class="text-sm text-zinc-600">All instruments calibrated and maintained to manufacturer specifications.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="wallet-money" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Affordable Rates</h3>
                    <p class="text-sm text-zinc-600">Competitive daily, weekly, and monthly rental options to fit your budget.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="graduation-cap" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Training Available</h3>
                    <p class="text-sm text-zinc-600">Optional on-site or virtual training on instrument operation.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="delivery" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Delivery Available</h3>
                    <p class="text-sm text-zinc-600">Nationwide delivery and collection services available.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="chat-round-dots" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">24/7 WhatsApp Support</h3>
                    <p class="text-sm text-zinc-600">Field support available when you need it most.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="users-group-rounded" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Ideal For Everyone</h3>
                    <p class="text-sm text-zinc-600">Consultants, contractors, municipalities, and students welcome.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="box" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Large Inventory</h3>
                    <p class="text-sm text-zinc-600">Wide selection of environmental monitoring equipment.</p>
                </div>

                <div class="text-center p-6 bg-zinc-50 rounded-lg border border-zinc-100">
                    <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <x-solar-icon name="map-point" size="32" class="text-white" />
                    </div>
                    <h3 class="font-bold text-zinc-950 mb-2">Countrywide Coverage</h3>
                    <p class="text-sm text-zinc-600">Serving clients across all nine provinces of South Africa.</p>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#quote-form"
                   class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-zinc-950 bg-green-500 hover:bg-green-400 transition-all">
                    <x-solar-icon name="document-text" size="24" />
                    <span>Request a Rental Quote</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Equipment Catalogue Section -->
    <section class="py-24 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-black text-zinc-950 mb-4 text-balance">
                    Available Equipment
                </h2>
                <p class="text-xl text-zinc-600 max-w-3xl mx-auto text-pretty">
                    Browse our environmental monitoring equipment and request the instruments your project needs.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($equipmentCatalogue as $item)
                    <article class="bg-white border border-zinc-200 flex flex-col" wire:key="equipment-{{ Str::slug($item['name']) }}">
                        <div class="aspect-[4/3] bg-zinc-100 overflow-hidden">
                            @if($item['image'])
                                <img
                                    src="{{ asset('images/equipment/'.$item['image']) }}"
                                    alt="{{ $item['name'] }}"
                                    class="w-full h-full object-contain p-4"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center" role="img" aria-label="{{ $item['name'] }}">
                                    <x-solar-icon name="settings" size="64" class="text-zinc-400" />
                                </div>
                            @endif
                        </div>

                        <div class="p-6 flex flex-col gap-4 grow">
                            <h3 class="text-xl font-bold text-zinc-950 text-balance">{{ $item['name'] }}</h3>

                            <dl class="flex flex-col gap-4 grow">
                                <div>
                                    <dt class="font-semibold text-zinc-950">Main capability</dt>
                                    <dd class="text-sm text-zinc-700">{{ $item['capability'] }}</dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-zinc-950">Typical rental application</dt>
                                    <dd class="text-sm text-zinc-700">{{ $item['application'] }}</dd>
                                </div>
                            </dl>

                            <button
                                type="button"
                                wire:click="$set('equipmentNeeded', @js($item['name']))"
                                x-on:click="document.getElementById('quote-form').scrollIntoView({ behavior: 'smooth' })"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-green-500 hover:bg-green-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 text-zinc-950 font-bold transition-colors"
                            >
                                <span>Request Quote</span>
                                <x-solar-icon name="arrow-right" size="20" />
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-24">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black text-zinc-950 mb-4">
                    How Our Rental Process Works
                </h2>
                <p class="text-xl text-zinc-600 max-w-3xl mx-auto">
                    Simple, straightforward, and designed for your convenience.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $steps = [
                        ['num' => '1', 'title' => 'Browse Equipment', 'desc' => 'Explore our range of available equipment and identify what you need.'],
                        ['num' => '2', 'title' => 'Request a Quote', 'desc' => 'Submit your requirements using our simple quote form.'],
                        ['num' => '3', 'title' => 'Confirm Availability', 'desc' => 'We confirm availability and send you our competitive rates.'],
                        ['num' => '4', 'title' => 'Sign Rental Form', 'desc' => 'Complete our simple rental agreement and payment.'],
                        ['num' => '5', 'title' => 'Collect or Delivery', 'desc' => 'Collect from our office or request delivery to your site.'],
                        ['num' => '6', 'title' => 'Training (Optional)', 'desc' => 'Free demonstration on equipment use available on request.'],
                        ['num' => '7', 'title' => 'Return & Closeout', 'desc' => 'Return equipment and we handle the closeout check.'],
                    ];
                @endphp

                @foreach($steps as $index => $step)
                    <div class="relative {{ $index === 6 ? 'lg:col-start-2' : '' }}">
                        <div class="bg-zinc-50 rounded-lg p-6 border border-zinc-100 h-full">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-zinc-950 font-black text-xl mb-4">
                                {{ $step['num'] }}
                            </div>
                            <h3 class="font-bold text-zinc-950 mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-zinc-600">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-zinc-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black text-zinc-950 mb-4">
                    Frequently Asked Questions
                </h2>
                <p class="text-xl text-zinc-600">
                    Common questions about our equipment rental services.
                </p>
            </div>

            @php
                $faqs = [
                    ['q' => 'What if I need the equipment longer than expected?', 'a' => 'No problem! Simply contact us to extend your rental period. We\'ll confirm availability and adjust your invoice accordingly. Extensions are subject to availability.'],
                    ['q' => 'Do you offer a discount on long-term rentals?', 'a' => 'Yes! We offer discounted rates for weekly and monthly rentals compared to daily rates. Contact us for custom quotes on extended rental periods or ongoing projects.'],
                    ['q' => 'Is training included with the rental?', 'a' => 'Basic operational training is available free of charge. For more comprehensive training or on-site demonstrations, we can arrange this at an additional cost. Just ask when requesting your quote.'],
                    ['q' => 'Do you deliver countrywide?', 'a' => 'Yes, we deliver to all nine provinces of South Africa. Delivery costs are calculated based on location and urgency. Collection from our Johannesburg office is also available.'],
                    ['q' => 'What happens if equipment is damaged?', 'a' => 'Normal wear and tear is expected and covered. For significant damage, the renter is responsible for repair or replacement costs. We recommend discussing insurance options for high-value equipment.'],
                    ['q' => 'How do I know the equipment is properly calibrated?', 'a' => 'All our equipment is professionally calibrated and maintained according to manufacturer specifications. Calibration certificates can be provided upon request for compliance purposes.'],
                    ['q' => 'Can I rent equipment for student projects?', 'a' => 'Absolutely! We welcome students and offer student-friendly rates for academic projects. A valid student ID and supervisor approval may be required.'],
                    ['q' => 'What forms of payment do you accept?', 'a' => 'We accept EFT, company purchase orders, and credit card payments. For new clients, payment may be required upfront. Established clients may qualify for account terms.'],
                ];
            @endphp

            <div class="space-y-4">
                @foreach($faqs as $index => $faq)
                    <div class="bg-white rounded-lg border border-zinc-200 overflow-hidden"
                         x-data="{ open: @entangle('openFaq').live === {{ $index }} }">
                        <button wire:click="$set('openFaq', {{ $openFaq === $index ? 'null' : $index }})"
                                class="w-full flex items-center justify-between p-6 text-left hover:bg-zinc-50 transition-colors group">
                            <span class="font-bold text-zinc-950 pr-4">{{ $faq['q'] }}</span>
                            <span class="w-8 h-8 rounded-full bg-green-100 group-hover:bg-green-500 flex items-center justify-center flex-shrink-0 transition-colors">
                                @if($openFaq === $index)
                                    <x-solar-icon name="alt-arrow-up" size="16" class="text-green-600 group-hover:text-white" />
                                @else
                                    <x-solar-icon name="alt-arrow-down" size="16" class="text-green-600 group-hover:text-white" />
                                @endif
                            </span>
                        </button>
                        @if($openFaq === $index)
                            <div class="px-6 pb-6 text-zinc-600 border-t border-zinc-100 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Quick Rental Quote Form -->
    <section class="py-24" id="quote-form">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-black text-zinc-950 mb-4">
                    Quick Rental Quote
                </h2>
                <p class="text-xl text-zinc-600">
                    Fill in your requirements and we'll get back to you with availability and rates.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 border border-zinc-200">
                @if($quoteSubmitted)
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <x-solar-icon name="check-circle" size="48" class="text-green-500" />
                        </div>
                        <h3 class="text-2xl font-bold text-zinc-950 mb-4">Quote Request Submitted!</h3>
                        <p class="text-zinc-600 mb-8">Thank you for your enquiry. We'll check availability and get back to you within 24 hours with our rates.</p>
                        <button wire:click="resetQuoteForm"
                                class="px-6 py-3 bg-zinc-900 text-white font-semibold rounded-lg hover:bg-zinc-800 transition-colors">
                            Submit Another Request
                        </button>
                    </div>
                @else
                    <form wire:submit="submitQuote" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-zinc-700 mb-1">Full Name *</label>
                                <input type="text" wire:model="quoteName"
                                       class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Your name">
                                @error('quoteName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-700 mb-1">Company / Organisation</label>
                                <input type="text" wire:model="quoteCompany"
                                       class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="Your company">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-700 mb-1">Email Address *</label>
                                <input type="email" wire:model="quoteEmail"
                                       class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="your@email.com">
                                @error('quoteEmail') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-700 mb-1">Phone Number *</label>
                                <input type="tel" wire:model="quotePhone"
                                       class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="011 000 0000">
                                @error('quotePhone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="equipmentNeeded" class="block text-sm font-medium text-zinc-700 mb-1">Equipment Required *</label>
                            <select
                                wire:model="equipmentNeeded"
                                id="equipmentNeeded"
                                required
                                @error('equipmentNeeded') aria-invalid="true" aria-describedby="equipmentNeeded-error" @enderror
                                class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                            >
                                <option value="">Select equipment</option>
                                @foreach($equipmentCatalogue as $item)
                                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                                @endforeach
                            </select>
                            @error('equipmentNeeded')
                                <span id="equipmentNeeded-error" class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-zinc-700 mb-1">Rental Duration *</label>
                                <select wire:model="rentalDuration"
                                        class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                    <option value="">Select duration</option>
                                    <option value="1 Day">1 Day</option>
                                    <option value="2-3 Days">2-3 Days</option>
                                    <option value="1 Week">1 Week</option>
                                    <option value="2 Weeks">2 Weeks</option>
                                    <option value="1 Month">1 Month</option>
                                    <option value="Ongoing / Long-term">Ongoing / Long-term</option>
                                </select>
                                @error('rentalDuration') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-700 mb-1">Delivery Location *</label>
                                <input type="text" wire:model="deliveryLocation"
                                       class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                       placeholder="City / Province or 'Collection'">
                                @error('deliveryLocation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-700 mb-1">Additional Notes / Specific Requirements</label>
                            <textarea wire:model="additionalNotes" rows="4"
                                      class="w-full px-4 py-3 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none"
                                      placeholder="Specify any additional equipment, project details, or special requirements..."></textarea>
                        </div>

                        <button type="submit"
                                class="w-full px-8 py-4 bg-green-500 text-zinc-950 font-bold text-lg hover:bg-green-400 transition-colors flex items-center justify-center gap-3"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-75 cursor-not-allowed">
                            <span wire:loading.remove>Submit Quote Request</span>
                            <span wire:loading>Submitting...</span>
                            <x-solar-icon name="arrow-right" size="20" wire:loading.remove />
                        </button>

                        <p class="text-center text-sm text-zinc-500 mt-4">
                            Need urgent confirmation? Email <a href="mailto:marabekg@kmgenviro.co.za" class="text-green-600 font-semibold hover:text-green-700">marabekg@kmgenviro.co.za</a> or
                            <a href="https://wa.me/+27725463191?text=Hi%20KMG%2C%20I%20need%20urgent%20equipment%20rental%20assistance."
                               target="_blank"
                               class="text-green-600 font-semibold hover:text-green-700">
                                Chat on WhatsApp
                            </a>
                        </p>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-zinc-900">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-4">
                Ready to Rent? <span class="text-green-500">Let's Get Started</span>
            </h2>
            <p class="text-lg text-zinc-400 mb-8">
                Professional equipment, competitive rates, expert support.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#quote-form"
                   class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-zinc-950 bg-green-500 hover:bg-green-400 transition-all">
                    <x-solar-icon name="document-text" size="24" />
                    <span>Request Rental Quote</span>
                </a>

                <a href="tel:0114804822"
                   class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-white border-2 border-zinc-600 hover:border-green-500 transition-all">
                    <x-solar-icon name="phone-calling" size="24" />
                    <span>011 480 4822</span>
                </a>

                <a href="mailto:marabekg@kmgenviro.co.za"
                   class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-white border-2 border-zinc-600 hover:border-green-500 transition-all">
                    <x-solar-icon name="letter" size="24" />
                    <span>marabekg@kmgenviro.co.za</span>
                </a>

                <a href="https://wa.me/+27725463191?text=Hi%20KMG%2C%20I%20would%20like%20to%20enquire%20about%20equipment%20rental."
                   target="_blank"
                   class="inline-flex items-center justify-center gap-3 px-8 py-4 text-lg font-bold text-white bg-[#25D366] hover:bg-[#20BD5A] transition-all">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span>WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
</div>
