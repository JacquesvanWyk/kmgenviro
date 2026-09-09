<?php

function rentalEquipmentNames(): array
{
    return [
        '6-in-1 Multiparameter Water Quality Meter',
        'Borehole Water-Level Dip Meter – 100 m / 200 m',
        'Groundwater Sampling Bailer',
        'Complete Borehole Yield-Testing Trailer',
        'Casella Type 1 Sound Level Meter',
        'Portable PM2.5 / PM10 Particle Counter',
        'Safewill Portable PM2.5 / PM10 Dust Monitor',
        'Safewill Environmental Air Quality Monitoring Station',
        'Safewill ES60A Portable Multi-Gas / PID Detector',
        'Safewill Portable 6-in-1 Multi-Gas Detector',
        'Wireless Anemometer / Weather Sensor',
        'Portable Anemometer',
        'Soil pH Meter',
        'Soil Auger and Soil Sample Bags',
        'Adjustable Equipment Tripod',
        'Heat Stress Monitor',
        'Light Level Meter',
        'Personal Dust Sampler',
        'Personal Noise Dosimeter',
    ];
}

function rentalEquipmentImageNames(): array
{
    return [
        'multiparameter-water-quality-meter.png',
        'borehole-water-level-dip-meter.jpeg',
        'groundwater-sampling-bailer.jpeg',
        'borehole-yield-testing-trailer.jpeg',
        'casella-type-1-sound-level-meter.jpg',
        'portable-particle-counter.png',
        'safewill-portable-dust-monitor.jpg',
        'safewill-air-quality-monitoring-station.jpg',
        'safewill-es60a-multi-gas-pid-detector.jpeg',
        'safewill-6-in-1-multi-gas-detector.jpg',
        'wireless-anemometer-weather-sensor.png',
        'portable-anemometer.jpeg',
        'soil-ph-meter.png',
        'soil-auger-and-sample-bags.jpeg',
        'adjustable-equipment-tripod.jpg',
    ];
}

function rentalPageXPath(string $html): DOMXPath
{
    $document = new DOMDocument;
    @$document->loadHTML($html);

    return new DOMXPath($document);
}

test('equipment page displays the final rental catalogue with supplied images', function () {
    $response = $this->get(route('equipment.index'))->assertSuccessful();
    $xpath = rentalPageXPath($response->getContent());
    $catalogueNames = [];

    foreach ($xpath->query('//article//h3') as $heading) {
        $catalogueNames[] = trim($heading->textContent);
    }

    expect($catalogueNames)->toBe(rentalEquipmentNames());

    foreach (rentalEquipmentImageNames() as $image) {
        expect(public_path("images/equipment/{$image}"))->toBeFile();
        $response->assertSee(asset("images/equipment/{$image}"), false);
    }

    $response
        ->assertSee('NO₂, SO₂, O₃, CO, VOC, PM2.5, PM10, TSP and meteorological parameters')
        ->assertSee('Mounting sound level meters, air-quality monitors, dust monitors, anemometers and other field monitoring equipment during surveys')
        ->assertDontSee('Dust Fallout Monitoring Kits')
        ->assertDontSee('GPS Survey Tools');
});

test('equipment required options exactly match the final catalogue', function () {
    $response = $this->get(route('equipment.index'))->assertSuccessful();
    $xpath = rentalPageXPath($response->getContent());
    $optionNames = [];

    foreach ($xpath->query('//select[@id="equipmentNeeded"]/option[@value != ""]') as $option) {
        $optionNames[] = $option->getAttribute('value');
    }

    expect($optionNames)->toBe(rentalEquipmentNames());
});

test('equipment rental is a top-level desktop and mobile navigation item', function () {
    $response = $this->get(route('home'))->assertSuccessful();
    $xpath = rentalPageXPath($response->getContent());
    $equipmentUrl = route('equipment.index');

    $desktopLinks = $xpath->query('//nav[contains(concat(" ", normalize-space(@class), " "), " lg:flex ")]/a[@href="'.$equipmentUrl.'"]');
    $mobileLinks = $xpath->query('//div[@id="mobile-navigation"]/nav/a[@href="'.$equipmentUrl.'"]');
    $resourceDropdownLinks = $xpath->query('//a[normalize-space()="Resources"]/following-sibling::div[1]//a[@href="'.$equipmentUrl.'"]');
    $desktopQuoteLinks = $xpath->query('//header//a[@href="'.route('contact').'" and normalize-space()="Get a Quote" and not(ancestor::nav)]');

    expect($desktopLinks)->toHaveCount(1)
        ->and($mobileLinks)->toHaveCount(1)
        ->and($resourceDropdownLinks)->toHaveCount(0)
        ->and($desktopQuoteLinks)->toHaveCount(1);
});

test('homepage promotes equipment rentals through the named route', function () {
    $response = $this->get(route('home'))->assertSuccessful();
    $xpath = rentalPageXPath($response->getContent());
    $links = $xpath->query('//a[@href="'.route('equipment.index').'" and contains(normalize-space(.), "Browse Equipment Rentals")]');

    expect($links)->toHaveCount(1);
});
