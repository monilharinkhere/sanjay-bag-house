@include('errors.minimal-luxury', [
    'code' => '503',
    'heading' => 'Seasonal Atelier Maintenance',
    'message' => $siteSettings['maintenance_message'] ?? 'Our digital studio is briefly updating its seasonal archive and will return momentarily.',
])
